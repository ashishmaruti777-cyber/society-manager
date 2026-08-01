<?php
/**
 * Role Based Access Control.
 */
class RBAC
{
    public static function can(string $permission): bool
    {
        $user = Auth::user();
        if (!$user) {
            return false;
        }
        // Super admin bypass
        if (!empty($user['is_super_admin'])) {
            return true;
        }
        static $cache = null;
        if ($cache === null) {
            $cache = self::loadPermissions($user['role_id']);
        }
        return in_array($permission, $cache, true);
    }

    public static function loadPermissions(int $roleId): array
    {
        return Database::fetchAll(
            "SELECT p.key FROM role_permissions rp
             JOIN permissions p ON p.id = rp.permission_id
             WHERE rp.role_id = ?",
            [$roleId]
        ) ?: [];
    }

    public static function permissions(): array
    {
        return array_column(Database::fetchAll("SELECT * FROM permissions ORDER BY module, name"), null, 'key');
    }

    public static function assignRole(int $userId, int $roleId): void
    {
        Database::update('users', ['role_id' => $roleId], ['id' => $userId]);
    }
}
