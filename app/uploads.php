<?php
function storeUpload(SiteDatabase $conn, array $file, string $purpose): ?string {
    $error = $file['error'] ?? UPLOAD_ERR_NO_FILE;
    if ($error === UPLOAD_ERR_NO_FILE) return null;
    if ($error !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name']) || $file['size'] > 3 * 1024 * 1024) {
        throw new InvalidArgumentException('Please upload a file of up to 3 MB.');
    }
    $types = $purpose === 'resume' ? ['application/pdf'=>'pdf'] :
        ['image/jpeg'=>'jpg', 'image/png'=>'png', 'image/webp'=>'webp', 'image/gif'=>'gif'];
    if ($purpose === 'gallery') {
        $types += ['video/mp4'=>'mp4', 'video/webm'=>'webm', 'video/ogg'=>'ogv', 'application/ogg'=>'ogg'];
    }
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    if (!isset($types[$mime])) {
        throw new InvalidArgumentException($purpose === 'resume' ? 'Please upload your resume as a PDF.' : 'Unsupported media format.');
    }
    $key = bin2hex(random_bytes(16)) . '.' . $types[$mime];
    $stmt = $conn->prepare('INSERT INTO site_uploads (file_key, purpose, mime, content) VALUES (?, ?, ?, ?)');
    $stmt->bindValue(1, $key);
    $stmt->bindValue(2, $purpose);
    $stmt->bindValue(3, $mime);
    $stmt->bindValue(4, file_get_contents($file['tmp_name']), PDO::PARAM_LOB);
    $stmt->execute();
    return $key;
}

function sendUpload(SiteDatabase $conn, string $key, string $purpose): never {
    $row = $conn->run('SELECT mime, content FROM site_uploads WHERE file_key=? AND purpose=?', [$key, $purpose])->fetch();
    if (!$row) {
        http_response_code(404);
        exit('File not found.');
    }
    header('Content-Type: ' . $row['mime']);
    header('X-Content-Type-Options: nosniff');
    if ($purpose === 'resume') header('Content-Disposition: attachment; filename="resume.pdf"');
    header('Content-Length: ' . strlen($row['content']));
    exit($row['content']);
}
