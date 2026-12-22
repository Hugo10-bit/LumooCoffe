<?php
// Cookie-based session persistence for Serverless / Cloud environments
define('LUMOO_AUTH_SECRET', 'lumoo_coffee_jwt_secret_token_2026_xyz');

function lumoo_is_https() {
    if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
        return true;
    }
    if (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && strtolower($_SERVER['HTTP_X_FORWARDED_PROTO']) === 'https') {
        return true;
    }
    return false;
}

function lumoo_save_auth_cookie($id, $level, $nama, $username = '') {
    $payload = json_encode([
        'id'       => $id,
        'level'    => $level,
        'nama'     => $nama,
        'username' => $username !== '' ? $username : $nama,
        'time'     => time()
    ]);
    $sig = hash_hmac('sha256', $payload, LUMOO_AUTH_SECRET);
    $val = base64_encode($payload . '::' . $sig);
    setcookie('lumoo_auth', $val, [
        'expires'  => time() + 86400 * 7,
        'path'     => '/',
        'secure'   => lumoo_is_https(),
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
}

function lumoo_restore_auth_session() {
    if (empty($_SESSION['status_login']) && !empty($_COOKIE['lumoo_auth'])) {
        $raw = base64_decode($_COOKIE['lumoo_auth']);
        if ($raw && str_contains($raw, '::')) {
            $parts = explode('::', $raw, 2);
            if (count($parts) === 2) {
                $payload = $parts[0];
                $sig = $parts[1];
                if (hash_equals(hash_hmac('sha256', $payload, LUMOO_AUTH_SECRET), $sig)) {
                    $data = json_decode($payload, true);
                    if (!empty($data['id']) && !empty($data['level'])) {
                        $_SESSION['id_login']     = $data['id'];
                        $_SESSION['level']        = $data['level'];
                        $_SESSION['status_login'] = true;
                        $_SESSION['nama']         = $data['nama'] ?? '';
                        $_SESSION['username']     = $data['username'] ?? ($data['nama'] ?? '');
                    }
                }
            }
        }
    }
}

function lumoo_clear_auth_cookie() {
    foreach ([true, false] as $isSecure) {
        setcookie('lumoo_auth', '', [
            'expires'  => time() - 42000,
            'path'     => '/',
            'secure'   => $isSecure,
            'httponly' => true,
            'samesite' => 'Lax'
        ]);
    }
    if (isset($_COOKIE['lumoo_auth'])) {
        unset($_COOKIE['lumoo_auth']);
    }
}
