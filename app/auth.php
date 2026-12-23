<?php
function adminCookie(string $value, int $expires): void {
    setcookie('successhr_admin', $value, [
        'expires'=>$expires, 'path'=>'/admin', 'secure'=>PHP_SAPI !== 'cli-server',
        'httponly'=>true, 'samesite'=>'Strict'
    ]);
}

function signIn(SiteDatabase $conn, int $userId): void {
    $token = bin2hex(random_bytes(32));
    $conn->run('DELETE FROM admin_sessions WHERE expires_at <= ?', [gmdate('Y-m-d H:i:s')]);
    $conn->run('INSERT INTO admin_sessions (token_hash, user_id, expires_at) VALUES (?, ?, ?)',
        [hash('sha256', $token), $userId, gmdate('Y-m-d H:i:s', time() + 28800)]);
    adminCookie($token, time() + 28800);
}

function currentAdmin(SiteDatabase $conn): ?array {
    $token = $_COOKIE['successhr_admin'] ?? '';
    if (!is_string($token) || !preg_match('/^[a-f0-9]{64}$/D', $token)) return null;
    return $conn->run('SELECT users.id, users.name, users.number FROM admin_sessions JOIN users ON users.id = admin_sessions.user_id WHERE token_hash = ? AND expires_at > ?',
        [hash('sha256', $token), gmdate('Y-m-d H:i:s')])->fetch() ?: null;
}

function csrfInput(): string {
    $value = hash('sha256', 'csrf:' . ($_COOKIE['successhr_admin'] ?? ''));
    return '<input type="hidden" name="_csrf" value="' . $value . '">';
}
