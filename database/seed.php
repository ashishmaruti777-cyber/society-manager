<?php
/**
 * Seed default roles, permissions, and a super admin user.
 */
require_once __DIR__ . '/../app/Config/Database.php';
require_once __DIR__ . '/../app/Middleware/Auth.php';

// Permission modules and keys
$modules = [
    'society'      => ['society.view','society.create','society.edit','society.delete'],
    'block'        => ['block.view','block.create','block.edit','block.delete'],
    'flat'         => ['flat.view','flat.create','flat.edit','flat.delete'],
    'resident'     => ['resident.view','resident.create','resident.edit','resident.delete'],
    'staff'        => ['staff.view','staff.create','staff.edit','staff.delete','staff.attendance'],
    'security'     => ['visitor.view','visitor.create','visitor.edit'],
    'vehicle'      => ['vehicle.view','vehicle.create','vehicle.edit','vehicle.delete'],
    'complaint'    => ['complaint.view','complaint.create','complaint.assign','complaint.resolve'],
    'finance'      => ['finance.view','bill.generate','payment.record','expense.create'],
    'notice'       => ['notice.view','notice.create','notice.edit','notice.delete'],
    'booking'      => ['booking.view','booking.create','booking.approve'],
    'document'     => ['document.view','document.upload','document.delete'],
    'report'       => ['report.view','report.export'],
    'backup'       => ['backup.view','backup.create','backup.download','backup.delete'],
    'user'         => ['user.view','user.create','user.edit','user.delete','role.manage'],
];

$permIds = [];
foreach ($modules as $module => $keys) {
    foreach ($keys as $key) {
        $existing = Database::fetch("SELECT id FROM permissions WHERE `key` = ?", [$key]);
        if ($existing) {
            $permIds[$key] = $existing['id'];
        } else {
            $id = Database::insert('permissions', [
                'module' => $module,
                'name' => ucwords(str_replace('.', ' ', $key)),
                'key' => $key,
            ]);
            $permIds[$key] = $id;
        }
    }
}

$roles = [
    'super_admin'     => ['name' => 'Super Admin', 'super' => 1, 'perms' => array_keys($permIds)],
    'society_admin'   => ['name' => 'Society Admin', 'super' => 0, 'perms' => array_keys($permIds)],
    'committee'       => ['name' => 'Committee Member', 'super' => 0, 'perms' => ['society.view','flat.view','resident.view','complaint.view','complaint.resolve','notice.view','notice.create','finance.view','booking.view','document.view','report.view']],
    'accountant'      => ['name' => 'Accountant', 'super' => 0, 'perms' => ['finance.view','bill.generate','payment.record','expense.create','report.view','resident.view']],
    'security'        => ['name' => 'Security Guard', 'super' => 0, 'perms' => ['visitor.view','visitor.create','visitor.edit','vehicle.view']],
    'resident'        => ['name' => 'Resident', 'super' => 0, 'perms' => ['complaint.create','complaint.view','notice.view','booking.view','document.view','finance.view']],
    'tenant'          => ['name' => 'Tenant', 'super' => 0, 'perms' => ['complaint.create','complaint.view','notice.view','booking.view','document.view']],
    'owner'           => ['name' => 'Owner', 'super' => 0, 'perms' => ['complaint.create','complaint.view','notice.view','booking.view','document.view','finance.view','vehicle.create']],
    'staff'           => ['name' => 'Staff', 'super' => 0, 'perms' => ['staff.attendance']],
    'vendor'          => ['name' => 'Vendor', 'super' => 0, 'perms' => []],
    'visitor'         => ['name' => 'Visitor', 'super' => 0, 'perms' => []],
];

$roleIds = [];
foreach ($roles as $slug => $r) {
    $existing = Database::fetch("SELECT id FROM roles WHERE slug = ?", [$slug]);
    if ($existing) {
        $roleIds[$slug] = $existing['id'];
        $roleId = $existing['id'];
    } else {
        $roleId = Database::insert('roles', [
            'name' => $r['name'],
            'slug' => $slug,
            'is_super_admin' => $r['super'],
        ]);
        $roleIds[$slug] = $roleId;
    }
    // Assign permissions
    foreach ($r['perms'] as $key) {
        if (!isset($permIds[$key])) continue;
        $dup = Database::fetch("SELECT 1 FROM role_permissions WHERE role_id=? AND permission_id=?", [$roleId, $permIds[$key]]);
        if (!$dup) {
            Database::insert('role_permissions', ['role_id' => $roleId, 'permission_id' => $permIds[$key]]);
        }
    }
}

// Create super admin user
$existingAdmin = Database::fetch("SELECT id FROM users WHERE email = ?", ['admin@society.com']);
if (!$existingAdmin) {
    Database::insert('users', [
        'society_id' => null,
        'role_id' => $roleIds['super_admin'],
        'name' => 'System Administrator',
        'email' => 'admin@society.com',
        'phone' => '0000000000',
        'password' => password_hash('admin123', PASSWORD_BCRYPT, ['cost' => 12]),
        'is_super_admin' => 1,
        'status' => 'active',
    ]);
    echo "Super admin created: admin@society.com / admin123\n";
}

// Default settings
$defaults = ['currency' => 'INR', 'language' => 'en', 'theme' => 'light', 'maintenance_rate' => '10'];
foreach ($defaults as $k => $v) {
    $dup = Database::fetch("SELECT 1 FROM settings WHERE society_id IS NULL AND `key` = ?", [$k]);
    if (!$dup) {
        Database::insert('settings', ['society_id' => null, 'key' => $k, 'value' => $v]);
    }
}

echo "Seed complete. Roles and permissions created.\n";
