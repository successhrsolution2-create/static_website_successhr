<?php
$id = (int)($_GET['id'] ?? 0);
$application = $conn->run('SELECT resume FROM job_applications WHERE id=?', [$id])->fetch();
if (empty($application['resume'])) {
    http_response_code(404);
    exit('Resume not available.');
}
sendUpload($conn, $application['resume'], 'resume');
