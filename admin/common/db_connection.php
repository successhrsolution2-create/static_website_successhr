<?php
if (!isset($conn)) {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $local = PHP_SAPI === 'cli-server' || PHP_SAPI === 'cli';
    $host = getenv('DB_HOST') ?: ($local ? '127.0.0.1' : '');
    $user = getenv('DB_USER') ?: ($local ? 'root' : '');
    $database = getenv('DB_NAME') ?: ($local ? 'successhr_local' : '');
    if (!$host || !$user || !$database) {
        throw new RuntimeException('Database environment is incomplete.');
    }
    $conn = mysqli_init();
    $conn->options(MYSQLI_OPT_CONNECT_TIMEOUT, 6);
    $tls = !in_array($host, ['localhost', '127.0.0.1', '::1'], true);
    if ($tls) {
        $ca = getenv('DB_CA_CERT');
        $caFile = '/etc/ssl/certs/ca-certificates.crt';
        if ($ca) {
            $caFile = sys_get_temp_dir() . '/successhr-ca-' . hash('sha256', $ca) . '.pem';
            if (!is_file($caFile)) file_put_contents($caFile, str_replace('\n', "\n", $ca), LOCK_EX);
        }
        $conn->ssl_set(null, null, $caFile, null, null);
        $conn->options(MYSQLI_OPT_SSL_VERIFY_SERVER_CERT, true);
    }
    $conn->real_connect($host, $user, getenv('DB_PASSWORD') ?: '', $database, (int)(getenv('DB_PORT') ?: 3306), null, $tls ? MYSQLI_CLIENT_SSL : 0);
    $conn->set_charset('utf8mb4');
}
