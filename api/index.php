<?php
// Set temporary session save path for Serverless / Cloud environments
$tmpSession = sys_get_temp_dir() . '/php_sessions';
if (!is_dir($tmpSession)) {
    @mkdir($tmpSession, 0777, true);
}
if (is_dir($tmpSession) && is_writable($tmpSession)) {
    @session_save_path($tmpSession);
}

$rootDir = dirname(__DIR__);

$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$uri = rawurldecode($uri);
$uri = ltrim($uri, '/');

// Block hidden dotfiles/dotfolders (.git, .agent, .env, etc.)
if ($uri !== '' && preg_match('#(^|/)\.#', $uri)) {
    http_response_code(403);
    echo "403 Forbidden";
    exit;
}

if ($uri === 'favicon.ico') {
    $icon = $rootDir . '/img/LumooCoffe.png';
    if (is_file($icon)) {
        header('Content-Type: image/png');
        header('Cache-Control: public, max-age=604800');
        readfile($icon);
        exit;
    }
}

if ($uri === '' || $uri === 'index.php') {
    $_SERVER['PHP_SELF'] = '/index.php';
    $_SERVER['SCRIPT_NAME'] = '/index.php';
    chdir($rootDir);
    require $rootDir . '/index.php';
    exit;
}

if ($uri === 'admin' || $uri === 'admin/') {
    header('Location: /admin/dashboard.php');
    exit;
}

if ($uri === 'user' || $uri === 'user/') {
    header('Location: /user/dashboard_user.php');
    exit;
}

$targetFile = realpath($rootDir . '/' . $uri);

// Prevent recursive self-include and directory traversal attacks
if ($targetFile && $targetFile !== __FILE__ && str_starts_with($targetFile, $rootDir) && is_file($targetFile)) {
    $ext = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
    
    if ($ext === 'php') {
        $_SERVER['PHP_SELF'] = '/' . $uri;
        $_SERVER['SCRIPT_NAME'] = '/' . $uri;
        chdir(dirname($targetFile));
        require $targetFile;
        exit;
    }
    
    // Fallback static mime types
    $mimes = [
        'css'  => 'text/css',
        'js'   => 'application/javascript',
        'jpg'  => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png'  => 'image/png',
        'gif'  => 'image/gif',
        'svg'  => 'image/svg+xml',
        'webp' => 'image/webp',
        'ico'  => 'image/x-icon',
        'sql'  => 'text/plain'
    ];
    if (isset($mimes[$ext])) {
        header('Content-Type: ' . $mimes[$ext]);
    }
    readfile($targetFile);
    exit;
}

http_response_code(404);
echo "404 Not Found";
