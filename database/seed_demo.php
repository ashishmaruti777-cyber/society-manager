<?php
/**
 * Demo data seeder — comprehensive data for ALL modules so Dashboard shows live stats.
 * Run: php database/seed_demo.php
 */
require_once __DIR__ . '/../app/Config/Database.php';

function demo_token(): string {
    return bin2hex(random_bytes(16));
}

function demo_date(int $daysAgo): string {
    return date('Y-m-d', strtotime("-{$daysAgo} days"));
}

function demo_datetime(int $daysAgo, int $hour = 10, int $min = 0): string {
    return date('Y-m-d H:i:s', strtotime("-{$daysAgo} days {$hour}:{$min}:00"));
}

// ─── SOCIETY ──────────────────────────────────────────────
$society = Database::insert('societies', [
    'name'           => 'Sunshine Residency',
    'address'        => '123 Palm Avenue, Near Metro Station',
    'city'           => 'Mumbai',
    'state'          => 'Maharashtra',
    'pincode'        => '400001',
    'contact_email'  => 'admin@sunshine.example',
    'contact_phone'  => '022-12345678',
    'registration_no'=> 'SOC/2026/001',
]);
echo "✅ Society created: Sunshine Residency (#$society)\n";

// ─── BLOCKS & FLOORS & FLATS ─────────────────────────────
$blocks = [
    ['name' => 'A', 'type' => 'block', 'floors' => 5],
    ['name' => 'B', 'type' => 'tower', 'floors' => 5],
    ['name' => 'C', 'type' => 'tower', 'floors' => 4],
];

$allFlatIds = [];
$allResidentIds = [];

foreach ($blocks as $blk) {
    $bid = Database::insert('blocks', [
        'society_id'    => $society,
        'name'          => $blk['name'],
        'type'          => $blk['type'],
        'total_floors'  => $blk['floors'],
    ]);

    for ($f = 0; $f < $blk['floors']; $f++) {
        $fid = Database::insert('floors', [
            'block_id'     => $bid,
            'floor_number' => $f,
            'name'         => $f === 0 ? 'Ground Floor' : $f . ($f == 1 ? 'st' : ($f == 2 ? 'nd' : ($f == 3 ? 'rd' : 'th'))) . ' Floor',
        ]);

        for ($n = 1; $n <= 6; $n++) {
            $flatNo = $blk['name'] . ($f * 100 + $n);
            $statusRoll = ($n % 3 === 0) ? 'vacant' : (($n % 5 === 0) ? 'maintenance' : 'occupied');
            $flatId = Database::insert('flats', [
                'society_id'  => $society,
                'block_id'    => $bid,
                'floor_id'    => $fid,
                'flat_number' => $flatNo,
                'type'        => $n <= 2 ? '1BHK' : ($n <= 4 ? '2BHK' : '3BHK'),
                'area_sqft'   => $n <= 2 ? 650 : ($n <= 4 ? 1050 : 1400),
                'status'      => $statusRoll,
            ]);
            $allFlatIds[] = $flatId;

            if ($statusRoll === 'occupied') {
                $isTenant = ($n % 4 === 0);
                $rid = Database::insert('residents', [
                    'society_id'  => $society,
                    'flat_id'     => $flatId,
                    'type'        => $isTenant ? 'tenant' : 'owner',
                    'name'        => ($isTenant ? 'Tenant ' : 'Owner ') . $flatNo,
                    'email'       => 'r' . $flatId . '@example.com',
                    'phone'       => '98' . str_pad($flatId, 8, '0', STR_PAD_LEFT),
                    'occupation'  => ['Engineer','Doctor','Teacher','Business','Manager','Lawyer'][$n % 6],
                    'move_in_date'=> demo_date(rand(30, 300)),
                    'emergency_contact_name'   => 'Emergency ' . $flatNo,
                    'emergency_contact_phone'  => '99' . str_pad($flatId, 8, '0', STR_PAD_LEFT),
                ]);
                $allResidentIds[] = $rid;

                // Family members
                if ($n % 2 === 0) {
                    Database::insert('family_members', [
                        'resident_id' => $rid,
                        'name'        => 'Spouse of ' . $flatNo,
                        'relation'    => 'Spouse',
                        'age'         => rand(25, 45),
                        'phone'       => '97' . str_pad($flatId, 8, '0', STR_PAD_LEFT),
                    ]);
                }

                // Vehicles
                Database::insert('vehicles', [
                    'society_id'    => $society,
                    'resident_id'   => $rid,
                    'flat_id'       => $flatId,
                    'vehicle_number'=> 'MH01' . str_pad($flatId, 6, '0', STR_PAD_LEFT),
                    'type'          => $n % 3 === 0 ? 'bike' : 'car',
                    'parking_slot'  => 'P' . $flatId,
                ]);
            }
        }
    }
}
echo "✅ Blocks, Floors, Flats, Residents, Vehicles created\n";

// ─── STAFF ────────────────────────────────────────────────
$staffMembers = [
    ['name' => 'Ravi Kumar',    'role' => 'Security Guard',  'salary' => 14000],
    ['name' => 'Suresh Patil',  'role' => 'Security Guard',  'salary' => 14000],
    ['name' => 'Mahesh Yadav',  'role' => 'Plumber',         'salary' => 16000],
    ['name' => 'Ganesh Jadhav', 'role' => 'Electrician',     'salary' => 18000],
    ['name' => 'Prakash Naik',  'role' => 'Housekeeping',    'salary' => 12000],
    ['name' => 'Sunil More',    'role' => 'Gardener',        'salary' => 11000],
];

$staffIds = [];
foreach ($staffMembers as $s) {
    $sid = Database::insert('staff', [
        'society_id' => $society,
        'name'       => $s['name'],
        'role'       => $s['role'],
        'phone'      => '97' . str_pad(count($staffIds) + 1, 8, '0', STR_PAD_LEFT),
        'salary'     => $s['salary'],
        'join_date'  => demo_date(rand(60, 365)),
        'status'     => 'active',
    ]);
    $staffIds[] = $sid;
}
echo "✅ Staff created: " . count($staffIds) . " members\n";

// ─── STAFF ATTENDANCE (last 15 days) ──────────────────────
foreach ($staffIds as $sid) {
    for ($d = 0; $d < 15; $d++) {
        $date = demo_date($d);
        $status = ($d === 0 && $sid % 3 === 0) ? 'leave' : (($d === 1 && $sid % 4 === 0) ? 'absent' : 'present');
        Database::insert('staff_attendance', [
            'staff_id'  => $sid,
            'date'      => $date,
            'status'    => $status,
            'check_in'  => $status === 'present' ? sprintf('%02d:%02d:00', 7 + ($sid % 2), rand(0, 30)) : null,
            'check_out' => $status === 'present' ? sprintf('%02d:%02d:00', 17 + ($sid % 2), rand(0, 30)) : null,
        ]);
    }
}
echo "✅ Staff attendance seeded (last 15 days)\n";

// ─── STAFF LEAVES ─────────────────────────────────────────
Database::insert('staff_leaves', [
    'staff_id' => $staffIds[0], 'start_date' => demo_date(2), 'end_date' => demo_date(2),
    'reason' => 'Personal work', 'status' => 'approved',
]);
Database::insert('staff_leaves', [
    'staff_id' => $staffIds[2], 'start_date' => demo_date(5), 'end_date' => demo_date(4),
    'reason' => 'Family function', 'status' => 'pending',
]);
echo "✅ Staff leaves created\n";

// ─── COMPLAINT CATEGORIES ─────────────────────────────────
$categories = ['Plumbing', 'Electrical', 'Housekeeping', 'Security', 'Parking', 'Lift', 'Garden', 'Others'];
$catIds = [];
foreach ($categories as $cat) {
    $cid = Database::insert('complaint_categories', ['society_id' => $society, 'name' => $cat]);
    $catIds[] = $cid;
}
echo "✅ Complaint categories created: " . count($catIds) . "\n";

// ─── COMPLAINTS ───────────────────────────────────────────
$complaintTitles = [
    ['Water leakage in kitchen', 'high'],
    ['Power outage in lobby', 'urgent'],
    ['Elevator not working', 'high'],
    ['CCTV camera damaged', 'medium'],
    ['Garbage not collected', 'medium'],
    ['Parking dispute', 'low'],
    ['Noise complaint', 'medium'],
    ['Garden maintenance needed', 'low'],
    ['Main gate stuck', 'high'],
    ['Staircase light broken', 'medium'],
    ['Water tank overflow', 'urgent'],
    ['Security guard absent', 'high'],
    ['Lobby painting needed', 'low'],
    ['Intercom not working', 'medium'],
    ['Fire alarm test pending', 'urgent'],
];

$compStatuses = ['open', 'in_progress', 'resolved', 'closed'];
$flatSamples = array_slice($allFlatIds, 0, 10);

for ($i = 0; $i < count($complaintTitles); $i++) {
    $daysAgo = rand(0, 30);
    $status = $compStatuses[$i % 4];
    Database::insert('complaints', [
        'society_id'   => $society,
        'flat_id'      => $flatSamples[$i % count($flatSamples)],
        'category_id'  => $catIds[$i % count($catIds)],
        'title'        => $complaintTitles[$i][0],
        'description'  => 'Description for: ' . $complaintTitles[$i][0] . '. Reported by resident.',
        'priority'     => $complaintTitles[$i][1],
        'status'       => $status,
        'assigned_to'  => $staffIds[$i % count($staffIds)],
        'rating'       => $status === 'resolved' ? rand(3, 5) : null,
        'feedback'     => $status === 'resolved' ? 'Good service' : null,
        'created_at'   => demo_datetime($daysAgo, rand(8, 18)),
    ]);
}
echo "✅ Complaints created: " . count($complaintTitles) . "\n";

// ─── VENDORS ──────────────────────────────────────────────
$vendors = [
    ['name' => 'Raj Electricals',    'service' => 'Electrical',  'phone' => '9820011111'],
    ['name' => 'Om Plumbing',        'service' => 'Plumbing',    'phone' => '9820022222'],
    ['name' => 'CleanPro Services',  'service' => 'Housekeeping','phone' => '9820033333'],
    ['name' => 'GreenGarden Landscaping','service' => 'Gardening','phone' => '9820044444'],
    ['name' => 'SecureTech Solutions','service' => 'Security',    'phone' => '9820055555'],
];

$vendorIds = [];
foreach ($vendors as $v) {
    $vid = Database::insert('vendors', [
        'society_id' => $society,
        'name'       => $v['name'],
        'service'    => $v['service'],
        'phone'      => $v['phone'],
        'email'      => strtolower(str_replace(' ', '', $v['name'])) . '@example.com',
    ]);
    $vendorIds[] = $vid;
}
echo "✅ Vendors created: " . count($vendorIds) . "\n";

// ─── VISITORS (today + last 7 days) ───────────────────────
$visitorNames = [
    ['Rajesh Sharma', 'guest'], ['Priya Mehta', 'delivery'], ['Amazon Delivery', 'delivery'],
    ['Swiggy Rider', 'delivery'], ['Dr. Anil Kapoor', 'guest'], ['Uber Cab', 'cab'],
    ['Plumber Ramu', 'vendor'], ['Mrs. Iyer', 'guest'], ['Flipkart Delivery', 'delivery'],
    ['Rahul Verma', 'guest'], ['Neeta courier', 'delivery'], ['Ola Cab', 'cab'],
    ['Carpenter Babu', 'vendor'], ['Guest Pooja', 'guest'], ['Zomato Rider', 'delivery'],
    ['Inspector Patil', 'other'], ['Friend Sanjay', 'guest'], ['AC Repair Guy', 'vendor'],
    ['Courier BlueDart', 'delivery'], ['Relatives', 'guest'],
];

$purposes = ['Personal Visit', 'Delivery', 'Cab Pickup', 'Maintenance', 'Inspection', 'Family Visit', 'Official Work'];

for ($d = 0; $d < 8; $d++) {
    $countToday = ($d === 0) ? 6 : rand(2, 5);
    for ($v = 0; $v < $countToday; $v++) {
        $vInfo = $visitorNames[($d * 3 + $v) % count($visitorNames)];
        $hour = ($d === 0) ? rand(7, 17) : rand(8, 20);
        $min = rand(0, 59);
        $exitHour = ($d === 0 && $v < 3) ? null : $hour + rand(1, 4);

        $flatIdx = ($d * 3 + $v) % count($flatSamples);
        Database::insert('visitors', [
            'society_id'   => $society,
            'name'         => $vInfo[0],
            'phone'        => '90' . str_pad($d * 10 + $v, 8, '0', STR_PAD_LEFT),
            'purpose'      => $purposes[array_rand($purposes)],
            'flat_id'      => $flatSamples[$flatIdx],
            'visitor_type' => $vInfo[1],
            'qr_code'      => demo_token(),
            'entry_time'   => demo_datetime($d, $hour, $min),
            'exit_time'    => $exitHour ? demo_datetime($d, min($exitHour, 23), $min) : null,
            'status'       => ($exitHour ? 'exited' : 'inside'),
        ]);
    }
}
echo "✅ Visitors seeded (8 days, ~30 entries)\n";

// ─── PARKING ──────────────────────────────────────────────
for ($p = 1; $p <= 20; $p++) {
    Database::insert('parking', [
        'society_id' => $society,
        'slot'       => 'P' . str_pad($p, 3, '0', STR_PAD_LEFT),
        'type'       => $p <= 15 ? 'resident' : 'guest',
        'flat_id'    => $p <= 15 ? $allFlatIds[$p - 1] : null,
        'status'     => $p <= 15 ? 'allocated' : ($p <= 18 ? 'free' : 'reserved'),
    ]);
}
echo "✅ Parking slots created: 20\n";

// ─── MAINTENANCE BILLS (last 6 months) ────────────────────
$occupiedFlats = array_slice($allFlatIds, 0, 30);
$billCount = 0;

for ($m = 5; $m >= 0; $m--) {
    $month = date('Y-m', strtotime("-{$m} months"));
    $dueDay = date('Y-m-d', strtotime("-{$m} months +5 days"));

    foreach ($occupiedFlats as $fi => $flatId) {
        $amount = 2500 + ($fi % 5) * 500;
        $lateFee = ($m === 0 && $fi % 7 === 0) ? 200 : 0;
        $status = ($m === 0) ? (($fi % 4 === 0) ? 'pending' : (($fi % 7 === 0) ? 'overdue' : 'paid'))
                             : (($fi % 5 === 0) ? 'pending' : 'paid');

        Database::insert('maintenance_bills', [
            'society_id'    => $society,
            'flat_id'       => $flatId,
            'billing_month' => $month,
            'amount'        => $amount,
            'late_fee'      => $lateFee,
            'due_date'      => $dueDay,
            'status'        => $status,
            'created_at'    => $month . '-01 00:00:00',
        ]);
        $billCount++;
    }
}
echo "✅ Maintenance bills created: $billCount\n";

// ─── PAYMENTS (income data for charts) ────────────────────
$paymentMethods = ['cash', 'upi', 'netbanking', 'card', 'cheque'];
$receiptNo = 1000;
$payCount = 0;

for ($m = 5; $m >= 0; $m--) {
    $month = date('Y-m', strtotime("-{$m} months"));
    $paidFlats = ($m === 0) ? array_slice($occupiedFlats, 0, 22) : array_slice($occupiedFlats, 0, rand(20, 28));

    foreach ($paidFlats as $fi => $flatId) {
        $amount = 2500 + ($fi % 5) * 500;
        $receiptNo++;
        Database::insert('payments', [
            'society_id'     => $society,
            'amount'         => $amount,
            'method'         => $paymentMethods[array_rand($paymentMethods)],
            'transaction_ref'=> 'TXN' . strtoupper(bin2hex(random_bytes(4))),
            'receipt_no'     => 'REC-' . $receiptNo,
            'paid_at'        => date('Y-m-d H:i:s', strtotime("-{$m} months " . rand(5, 25) . " days " . rand(8, 18) . ":" . str_pad(rand(0, 59), 2, '0', STR_PAD_LEFT) . ":00")),
        ]);
        $payCount++;
    }
}
echo "✅ Payments created: $payCount\n";

// ─── EXPENSES (expense data for charts) ───────────────────
$expenseCategories = ['Electricity', 'Water Supply', 'Security', 'Garden', 'Lift Maintenance', 'Housekeeping', 'Repairs', 'Insurance', 'Stationery', 'Miscellaneous'];
$expCount = 0;

for ($m = 5; $m >= 0; $m--) {
    $month = date('Y-m', strtotime("-{$m} months"));
    $expenseCount = rand(8, 15);

    for ($e = 0; $e < $expenseCount; $e++) {
        $cat = $expenseCategories[array_rand($expenseCategories)];
        $vendorId = $vendorIds[array_rand($vendorIds)];
        $amount = rand(500, 25000);
        Database::insert('expenses', [
            'society_id'   => $society,
            'category'     => $cat,
            'vendor_id'    => $vendorId,
            'amount'       => $amount,
            'description'  => $cat . ' expense for ' . $month,
            'expense_date' => date('Y-m-d', strtotime("-{$m} months " . rand(1, 28) . " days")),
        ]);
        $expCount++;
    }
}
echo "✅ Expenses created: $expCount\n";

// ─── NOTICES ──────────────────────────────────────────────
$notices = [
    ['Annual General Meeting', 'AGM scheduled for next Sunday at 10 AM in community hall. All members requested to attend.', 'event'],
    ['Water Supply Timings', 'Water supply will be available from 6 AM to 9 AM and 5 PM to 8 PM starting next week.', 'notice'],
    ['Security Deposit Update', 'Security deposit rules have been updated. Please check the notice board.', 'circular'],
    ['Diwali Celebration', 'Diwali celebration organized on 1st November at society garden. All residents welcome!', 'announcement'],
    ['Monthly Maintenance Due', 'Monthly maintenance bills have been generated. Please pay before 10th to avoid late fees.', 'notice'],
    ['New Parking Rules', 'Visitor parking after 10 PM is restricted. Please inform your guests in advance.', 'circular'],
    ['Planned Power Cut', 'Electricity board has informed about planned maintenance on 15th from 10 AM to 2 PM.', 'notice'],
    ['Security Awareness', 'Always verify visitors before granting entry. Report suspicious activity immediately.', 'notice'],
];

foreach ($notices as $i => $n) {
    Database::insert('notices', [
        'society_id'   => $society,
        'title'        => $n[0],
        'body'         => $n[1],
        'type'         => $n[2],
        'published_at' => demo_datetime($i * 2, 9, 0),
        'expires_at'   => date('Y-m-d H:i:s', strtotime("+{$i} months")),
        'created_by'   => 1,
    ]);
}
echo "✅ Notices created: " . count($notices) . "\n";

// ─── BOOKINGS ─────────────────────────────────────────────
$facilities = ['Community Hall', 'Swimming Pool', 'Rooftop', 'Gym', 'Party Room'];
$bookingStatuses = ['confirmed', 'pending', 'cancelled'];

for ($b = 0; $b < 10; $b++) {
    $flatId = $allFlatIds[array_rand($allFlatIds)];
    $resident = Database::fetch("SELECT id FROM residents WHERE flat_id = ? AND society_id = ? LIMIT 1", [$flatId, $society]);
    $daysFromNow = rand(-10, 15);

    Database::insert('bookings', [
        'society_id'    => $society,
        'facility'      => $facilities[array_rand($facilities)],
        'resident_id'   => $resident ? $resident['id'] : null,
        'flat_id'       => $flatId,
        'booking_date'  => demo_date($daysFromNow),
        'start_time'    => sprintf('%02d:00:00', rand(8, 18)),
        'end_time'      => sprintf('%02d:00:00', rand(19, 23)),
        'amount'        => [0, 500, 1000, 1500][array_rand([0, 500, 1000, 1500])],
        'status'        => $bookingStatuses[array_rand($bookingStatuses)],
    ]);
}
echo "✅ Bookings created: 10\n";

// ─── DOCUMENTS ────────────────────────────────────────────
$docs = [
    ['Society Registration Certificate', 'official'],
    ['Annual Budget 2026', 'finance'],
    ['Meeting Minutes - January', 'meeting'],
    ['Building Plan Approval', 'legal'],
    ['Fire NOC Certificate', 'legal'],
    ['Insurance Policy', 'finance'],
    ['Vendor Agreement - CleanPro', 'contract'],
    ['Staff Salary Structure', 'hr'],
];

foreach ($docs as $d) {
    Database::insert('documents', [
        'society_id'  => $society,
        'category'    => $d[1],
        'title'       => $d[0],
        'file_path'   => 'uploads/documents/' . strtolower(str_replace(' ', '_', $d[0])) . '.pdf',
        'uploaded_by' => 1,
    ]);
}
echo "✅ Documents created: " . count($docs) . "\n";

// ─── NOTIFICATIONS ────────────────────────────────────────
$channels = ['email', 'sms', 'whatsapp', 'push'];
for ($n = 0; $n < 10; $n++) {
    Database::insert('notifications', [
        'society_id' => $society,
        'user_id'    => 1,
        'channel'    => $channels[array_rand($channels)],
        'message'    => 'Demo notification #' . ($n + 1) . ' from Sunshine Residency.',
        'status'     => $n < 7 ? 'sent' : 'pending',
    ]);
}
echo "✅ Notifications created: 10\n";

// ─── SETTINGS ─────────────────────────────────────────────
$settings = [
    'currency'         => 'INR',
    'language'         => 'en',
    'theme'            => 'light',
    'maintenance_rate' => '10',
    'late_fee_percent' => '2%',
    'visitor_qr'       => 'enabled',
    'sms_gateway'      => 'twilio',
];
foreach ($settings as $k => $v) {
    $dup = Database::fetch("SELECT 1 FROM settings WHERE society_id = ? AND `key` = ?", [$society, $k]);
    if (!$dup) {
        Database::insert('settings', ['society_id' => $society, 'key' => $k, 'value' => $v]);
    }
}
echo "✅ Settings seeded\n";

// ─── SUMMARY ──────────────────────────────────────────────
echo "\n";
echo "═══════════════════════════════════════════════\n";
echo "  🎉 DEMO DATA SEEDED SUCCESSFULLY!\n";
echo "═══════════════════════════════════════════════\n";
echo "  Society:    Sunshine Residency (#$society)\n";
echo "  Blocks:     " . count($blocks) . " (A, B, C)\n";
echo "  Flats:      " . count($allFlatIds) . "\n";
echo "  Residents:  " . count($allResidentIds) . "\n";
echo "  Staff:      " . count($staffIds) . "\n";
echo "  Visitors:   ~30 (last 8 days)\n";
echo "  Complaints: " . count($complaintTitles) . "\n";
echo "  Bills:      $billCount (last 6 months)\n";
echo "  Payments:   $payCount\n";
echo "  Expenses:   $expCount\n";
echo "  Notices:    " . count($notices) . "\n";
echo "  Bookings:   10\n";
echo "  Documents:  " . count($docs) . "\n";
echo "  Vendors:    " . count($vendorIds) . "\n";
echo "  Parking:    20\n";
echo "═══════════════════════════════════════════════\n";
echo "  Login: admin@society.com / admin123\n";
echo "═══════════════════════════════════════════════\n";
