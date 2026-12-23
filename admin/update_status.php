<?php
include 'common/db_connection.php';

if(isset($_POST['id']) && isset($_POST['status'])){
    $id = (int)$_POST['id'];
    $status = $_POST['status'] === 'Completed' ? 'Completed' : 'Pending';

    $stmt = $conn->prepare("UPDATE schedule SET status=? WHERE id=?");
    $stmt->bind_param("si", $status, $id);
    $stmt->execute();
}

header("Location: dashboard.php");
exit;
?>
