<?php
// Initialize a new website database. Existing databases are never overwritten.
if (PHP_SAPI !== 'cli' || $argc !== 2) exit(1);
$path = $argv[1];
umask(0077);
$file = @fopen($path, 'x');
if (!$file) {
    fwrite(STDERR, "Choose a new database path.\n");
    exit(1);
}
fclose($file);
try {
    $db = new PDO('sqlite:' . $path, null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $db->exec('PRAGMA journal_mode=WAL');
    $db->exec('PRAGMA foreign_keys=ON');
    $db->beginTransaction();
    $dir = dirname(__DIR__) . '/database/';
    $db->exec(file_get_contents($dir . 'sqlite.sql'));
    $db->exec(file_get_contents($dir . 'public-content.sql'));
    $db->commit();
    echo "Website database initialized.\n";
} catch (Throwable $error) {
    if (isset($db) && $db->inTransaction()) $db->rollBack();
    unset($db);
    unlink($path);
    throw $error;
}
