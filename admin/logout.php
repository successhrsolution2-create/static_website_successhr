<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn->execute_query('DELETE FROM admin_sessions WHERE token_hash=?', [hash('sha256', $_COOKIE['successhr_admin'])]);
    adminCookie('', time() - 3600);
}
header('Location: /admin/index.php', true, 303);
