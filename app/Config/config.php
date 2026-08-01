<?php
/**
 * Core application configuration.
 */
return [
    'app' => [
        'name'        => 'SocietyManager',
        'url'         => (
            (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https')
            || (!empty($_SERVER['HTTP_X_FORWARDED_SSL']) && $_SERVER['HTTP_X_FORWARDED_SSL'] === 'on')
            || (!empty($_SERVER['HTTP_CF_VISITOR']) && strpos($_SERVER['HTTP_CF_VISITOR'], 'https') !== false)
            ? 'https' : 'http'
        ) . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . '/ems',
        'env'         => 'development', // development | production
        'timezone'    => 'Asia/Kolkata',
        'locale'      => 'en',
        'debug'       => true,
    ],
    'db' => [
        'host'     => '127.0.0.1',
        'port'     => 3306,
        'name'     => 'society_manager',
        'user'     => 'root',
        'pass'     => '',
        'charset'  => 'utf8mb4',
    ],
    'session' => [
        'name'     => 'SOCIETY_SESS',
        'lifetime' => 7200,
        'secure'   => false,
        'httponly' => true,
    ],
    'paths' => [
        'root'    => __DIR__ . '/../../',
        'app'     => __DIR__ . '/../',
        'storage' => __DIR__ . '/../../storage',
        'public'  => __DIR__ . '/../../public',
        'uploads' => __DIR__ . '/../../public/uploads',
    ],
    'security' => [
        'hash_cost'     => 12,
        'csrf_token_ttl' => 3600,
        'max_login_attempts' => 5,
        'lockout_time'  => 900,
    ],
    'upload' => [
        'max_size' => 10 * 1024 * 1024, // 10 MB
        'allowed'  => ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx', 'xls', 'xlsx', 'txt'],
    ],
];
