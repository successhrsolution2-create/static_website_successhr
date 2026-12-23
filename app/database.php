<?php
final class SiteDatabase extends PDO {
    public function run(string $sql, array $values = []): PDOStatement {
        $statement = $this->prepare($sql);
        $statement->execute($values);
        return $statement;
    }

    public function isSQLite(): bool {
        return $this->getAttribute(PDO::ATTR_DRIVER_NAME) === 'sqlite';
    }

    public function lockRow(string $sql, array $values): array|false {
        return $this->run($this->isSQLite() ? $sql : $sql . ' FOR UPDATE', $values)->fetch();
    }

    public function writeTransaction(callable $write): void {
        // Take SQLite's write lock before any read that will lead to an update.
        $sqlite = $this->isSQLite();
        if ($sqlite) $this->exec('BEGIN IMMEDIATE');
        else $this->beginTransaction();
        try {
            $write();
            if ($sqlite) $this->exec('COMMIT');
            else $this->commit();
        } catch (Throwable $error) {
            if ($sqlite) $this->exec('ROLLBACK');
            else $this->rollBack();
            throw $error;
        }
    }
}

function openSiteDatabase(): SiteDatabase {
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_TIMEOUT => 6,
    ];
    $path = getenv('SUCCESSHR_SQLITE_PATH');
    if ($path) {
        if (!is_file($path)) throw new RuntimeException('Website database has not been initialized.');
        $db = new SiteDatabase('sqlite:' . $path, null, null, $options);
        $db->exec('PRAGMA foreign_keys = ON');
        return $db;
    }

    $local = in_array(PHP_SAPI, ['cli-server', 'cli'], true);
    $host = getenv('DB_HOST') ?: ($local ? '127.0.0.1' : '');
    $database = getenv('DB_NAME') ?: ($local ? 'successhr_local' : '');
    $user = getenv('DB_USER') ?: ($local ? 'root' : '');
    $port = (int)(getenv('DB_PORT') ?: 3306);
    if (!$host || !$database || !$user) throw new RuntimeException('Database environment is incomplete.');
    $options[PDO::ATTR_EMULATE_PREPARES] = false;
    if (!in_array($host, ['localhost', '127.0.0.1', '::1'], true)) {
        $ca = getenv('DB_CA_CERT');
        $caFile = ini_get('openssl.cafile') ?: openssl_get_cert_locations()['default_cert_file'];
        if ($ca) {
            $caFile = sys_get_temp_dir() . '/successhr-ca-' . hash('sha256', $ca) . '.pem';
            if (!is_file($caFile)) file_put_contents($caFile, str_replace('\n', "\n", $ca), LOCK_EX);
        }
        $options[PDO::MYSQL_ATTR_SSL_CA] = $caFile;
        $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = true;
    }
    return new SiteDatabase("mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4", $user, getenv('DB_PASSWORD') ?: '', $options);
}
