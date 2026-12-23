<?php
// The production and local servers both expose only files under public/.
$root = getenv('SUCCESSHR_ROOT') ?: dirname(__DIR__);
$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '');
if (PHP_SAPI === 'cli-server' && !str_contains($path, "\0")) {
    $asset = realpath(__DIR__ . $path);
    if ($asset && str_starts_with($asset, __DIR__ . DIRECTORY_SEPARATOR) && is_file($asset)
        && preg_match('/\.(css|js|png|jpe?g|gif|webp|mp4|woff2?|eot|ttf|svg)$/i', $asset)) {
        return false;
    }
}
require_once $root . '/app/uploads.php';
require_once $root . '/app/forms.php';
if ($path === '/admin') {
    header('Location: /admin/', true, 308);
    exit;
}
$pages = ['index','about','contact','team','gallery','career','feedback','form','thankyou','soon'];
$adminPages = ['index','dashboard','form','view_form','feedback','team','gallery','career','fetch_events','save_schedule','update_status','register','logout','resume'];
$admin = str_starts_with($path, '/admin/');
$prefix = $admin ? '/admin/' : '/';
$page = substr($path, strlen($prefix));
$page = $page === '' ? 'index' : preg_replace('/\.php$/D', '', $page);
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');
date_default_timezone_set('Asia/Kolkata');
set_exception_handler(static function (Throwable $error): void {
    if (ob_get_level()) ob_clean();
    if ($error instanceof InvalidArgumentException) {
        http_response_code(422);
        echo htmlspecialchars($error->getMessage()) . ' <a href="javascript:history.back()">Go back</a>';
        return;
    }
    error_log(get_class($error) . ' in ' . basename($error->getFile()) . ':' . $error->getLine());
    http_response_code(503);
    echo 'The service is temporarily unavailable. Please try again later.';
});
ob_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && (int)($_SERVER['CONTENT_LENGTH'] ?? 0) > 4 * 1024 * 1024) {
    http_response_code(413);
    exit('Please keep the entire upload under 4 MB.');
}
if (preg_match('~^/admin/uploads/(team/)?([a-f0-9]{32}\.[a-z0-9]+)$~D', $path, $media)) {
    require $root . '/admin/common/db_connection.php';
    sendUpload($conn, $media[2], empty($media[1]) ? 'gallery' : 'team');
}
if (!in_array($page, $admin ? $adminPages : $pages, true)) {
    http_response_code(404);
    exit('Page not found.');
}
if ($admin) {
    require $root . '/admin/common/db_connection.php';
    require $root . '/app/auth.php';
    $user = currentAdmin($conn);
    if ($page !== 'index' && !$user) {
        header('Location: /admin/index.php', true, 303);
        exit;
    }
    if ($page !== 'index' && $_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals(hash('sha256', 'csrf:' . $_COOKIE['successhr_admin']), (string)($_POST['_csrf'] ?? ''))) {
        http_response_code(403);
        exit('Please reload the page and try again.');
    }
}
chdir($admin ? $root . '/admin' : $root);
require getcwd() . '/' . $page . '.php';
