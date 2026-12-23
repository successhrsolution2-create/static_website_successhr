<?php
$id = (int)($_GET['id'] ?? 0);
$application = $conn->execute_query('SELECT resume FROM job_applications WHERE id=?', [$id])->fetch_assoc();
if (empty($application['resume'])) {
    http_response_code(404);
    exit('Resume not available.');
}
sendUpload($conn, $application['resume'], 'resume');
