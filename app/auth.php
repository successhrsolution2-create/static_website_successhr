<?php
function adminCookie(string $value, int $expires): void {
    setcookie('successhr_admin', $value, [
        'expires'=>$expires, 'path'=>'/admin', 'secure'=>PHP_SAPI !== 'cli-server',
        'httponly'=>true, 'samesite'=>'Strict'
    ]);
}

function signIn(mysqli $conn, int $userId): void {
    $token = bin2hex(random_bytes(32));
    $conn->execute_query('DELETE FROM admin_sessions WHERE expires_at <= UTC_TIMESTAMP()');
    $conn->execute_query('INSERT INTO admin_sessions (token_hash, user_id, expires_at) VALUES (?, ?, UTC_TIMESTAMP() + INTERVAL 8 HOUR)',
        [hash('sha256', $token), $userId]);
    adminCookie($token, time() + 28800);
}

function currentAdmin(mysqli $conn): ?array {
    $token = $_COOKIE['successhr_admin'] ?? '';
    if (!is_string($token) || !preg_match('/^[a-f0-9]{64}$/D', $token)) return null;
    return $conn->execute_query('SELECT users.id, users.name, users.number FROM admin_sessions JOIN users ON users.id = admin_sessions.user_id WHERE token_hash = ? AND expires_at > UTC_TIMESTAMP()',
        [hash('sha256', $token)])->fetch_assoc();
}

function csrfInput(): string {
    $value = hash('sha256', 'csrf:' . ($_COOKIE['successhr_admin'] ?? ''));
    return '<input type="hidden" name="_csrf" value="' . $value . '">';
}
