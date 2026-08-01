<?php
$emsRoot = __DIR__;
$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

// Debug
if (isset($_GET['debug'])) {
    header('Content-Type: text/plain');
    echo "emsRoot: $emsRoot\n";
    echo "uri: $uri\n";
    exit;
}

// Redirect root to /ems/login
if ($uri === '/' || $uri === '') {
    header('Location: /ems/login');
    exit;
}

// Handle /ems/ prefix - strip it
if (strpos($uri, '/ems/') === 0) {
    $relative = substr($uri, 5); // strip "/ems/"
} elseif ($uri === '/ems') {
    header('Location: /ems/login');
    exit;
} else {
    $relative = $uri;
}

// Serve static files from public/
$publicFile = $emsRoot . '/public' . '/' . $relative;
if ($relative !== '' && $relative !== '/' && is_file($publicFile)) {
    $ext = strtolower(pathinfo($publicFile, PATHINFO_EXTENSION));
    $mimeTypes = [
        'css'  => 'text/css',
        'js'   => 'application/javascript',
        'json' => 'application/json',
        'png'  => 'image/png',
        'jpg'  => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'gif'  => 'image/gif',
        'svg'  => 'image/svg+xml',
        'ico'  => 'image/x-icon',
        'woff' => 'font/woff',
        'woff2'=> 'font/woff2',
        'ttf'  => 'font/ttf',
        'webp' => 'image/webp',
        'pdf'  => 'application/pdf',
        'txt'  => 'text/plain',
    ];
    header('Content-Type: ' . ($mimeTypes[$ext] ?? 'application/octet-stream'));
    readfile($publicFile);
    exit;
}

// Serve uploads
$uploadFile = $emsRoot . '/public/uploads' . '/' . $relative;
if (is_file($uploadFile)) {
    $ext = strtolower(pathinfo($uploadFile, PATHINFO_EXTENSION));
    $mimeTypes = [
        'css'  => 'text/css',
        'js'   => 'application/javascript',
        'json' => 'application/json',
        'png'  => 'image/png',
        'jpg'  => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'gif'  => 'image/gif',
        'svg'  => 'image/svg+xml',
        'ico'  => 'image/x-icon',
        'webp' => 'image/webp',
        'pdf'  => 'application/pdf',
    ];
    header('Content-Type: ' . ($mimeTypes[$ext] ?? 'application/octet-stream'));
    readfile($uploadFile);
    exit;
}

// Route everything else through MVC front controller
$_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['SCRIPT_FILENAME'] = $emsRoot . '/public/index.php';
require $emsRoot . '/public/index.php';
