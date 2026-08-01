<?php
/**
 * REST API entry point.
 */
require_once __DIR__ . '/../../app/Config/Database.php';
require_once __DIR__ . '/../../app/Helpers/Helpers.php';
require_once __DIR__ . '/../../app/Middleware/Auth.php';
require_once __DIR__ . '/../../app/Middleware/RBAC.php';
require_once __DIR__ . '/../../app/Middleware/AuditLog.php';
require_once __DIR__ . '/../../app/Helpers/QRCode.php';

Auth::startSession();

header('Content-Type: application/json');
$method = $_SERVER['REQUEST_METHOD'];
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$base = '/ems/api/';
$path = substr($uri, strlen($base));
$segments = explode('/', trim($path, '/'));

// Simple API key or session auth
$apiKey = $_GET['api_key'] ?? $_SERVER['HTTP_X_API_KEY'] ?? '';
$validKey = 'SOCIETY_API_DEMO_KEY';
$authed = Auth::check() || hash_equals($validKey, (string) $apiKey);

switch ($segments[0] ?? '') {
    case 'qr':
        $text = $_GET['text'] ?? 'SOCIETY';
        $qr = new QRCodeGenerator($text);
        ob_start();
        imagepng($qr->render(4, 4));
        $png = ob_get_clean();
        echo json_encode(['data' => 'data:image/png;base64,' . base64_encode($png)]);
        break;

    case 'login':
        if ($method !== 'POST') { http_response_code(405); echo json_encode(['error' => 'Method not allowed']); break; }
        $input = json_decode(file_get_contents('php://input'), true) ?: [];
        if (Auth::attempt($input['email'] ?? '', $input['password'] ?? '')) {
            echo json_encode(['token' => session_id(), 'user' => Auth::user()]);
        } else {
            http_response_code(401); echo json_encode(['error' => 'Invalid credentials']);
        }
        break;

    case 'societies':
        if (!$authed) { http_response_code(401); echo json_encode(['error' => 'Unauthorized']); break; }
        if ($method === 'GET') {
            echo json_encode(Database::fetchAll("SELECT * FROM societies WHERE deleted_at IS NULL LIMIT 100"));
        } elseif ($method === 'POST') {
            $i = json_decode(file_get_contents('php://input'), true) ?: [];
            $id = Database::insert('societies', ['name' => $i['name'] ?? 'Untitled', 'address' => $i['address'] ?? '', 'city' => $i['city'] ?? '', 'state' => $i['state'] ?? '', 'pincode' => $i['pincode'] ?? '', 'contact_email' => $i['contact_email'] ?? '', 'contact_phone' => $i['contact_phone'] ?? '']);
            echo json_encode(['id' => $id, 'status' => 'created']);
        }
        break;

    case 'flats':
        if (!$authed) { http_response_code(401); echo json_encode(['error' => 'Unauthorized']); break; }
        echo json_encode(Database::fetchAll("SELECT * FROM flats WHERE deleted_at IS NULL LIMIT 200"));
        break;

    case 'visitors':
        if (!$authed) { http_response_code(401); echo json_encode(['error' => 'Unauthorized']); break; }
        if ($method === 'POST') {
            $i = json_decode(file_get_contents('php://input'), true) ?: [];
            $id = Database::insert('visitors', ['society_id' => $i['society_id'] ?? 1, 'name' => $i['name'] ?? '', 'phone' => $i['phone'] ?? '', 'purpose' => $i['purpose'] ?? '', 'flat_id' => $i['flat_id'] ?? null, 'visitor_type' => $i['visitor_type'] ?? 'guest', 'qr_code' => Helpers::generateToken(16)]);
            echo json_encode(['id' => $id, 'status' => 'created']);
        } else {
            echo json_encode(Database::fetchAll("SELECT * FROM visitors WHERE deleted_at IS NULL ORDER BY entry_time DESC LIMIT 100"));
        }
        break;

    case 'dashboard':
        if (!$authed) { http_response_code(401); echo json_encode(['error' => 'Unauthorized']); break; }
        $stats = [
            'total_flats' => Database::fetch("SELECT COUNT(*) c FROM flats WHERE deleted_at IS NULL")['c'],
            'occupied' => Database::fetch("SELECT COUNT(*) c FROM flats WHERE status='occupied'")['c'],
            'pending_bills' => Database::fetch("SELECT COUNT(*) c FROM maintenance_bills WHERE status IN ('pending','overdue')")['c'],
            'open_complaints' => Database::fetch("SELECT COUNT(*) c FROM complaints WHERE status IN ('open','in_progress')")['c'],
        ];
        echo json_encode($stats);
        break;

    case 'docs':
        echo json_encode([
            'title' => 'SocietyManager REST API',
            'version' => '1.0',
            'auth' => 'Session cookie or header X-API-KEY: SOCIETY_API_DEMO_KEY',
            'endpoints' => [
                'GET /api/qr?text=...' => 'Generate QR code (returns data URI)',
                'POST /api/login' => 'Authenticate {email,password}',
                'GET /api/societies' => 'List societies',
                'POST /api/societies' => 'Create society',
                'GET /api/flats' => 'List flats',
                'GET/POST /api/visitors' => 'List/Create visitors',
                'GET /api/dashboard' => 'Dashboard stats',
            ],
        ]);
        break;

    default:
        http_response_code(404);
        echo json_encode(['error' => 'Not found', 'docs' => '/ems/api/docs']);
}
