<?php
include 'common/db_connection.php';

if(isset($_POST['id']) && isset($_POST['status'])){
    $id = (int)$_POST['id'];
    $status = $_POST['status'] === 'Completed' ? 'Completed' : 'Pending';

    $conn->run("UPDATE schedule SET status=? WHERE id=?", [$status, $id]);
}

header("Location: dashboard.php");
exit;
?>
