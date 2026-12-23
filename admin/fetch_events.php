<?php
include 'common/db_connection.php';

$events = [];
$res = $conn->query("SELECT * FROM schedule");

while($row = $res->fetch_assoc()){
    $events[] = [
        'id' => $row['id'],
        'title' => $row['title'],
        'start' => $row['date'] . 'T' . $row['time'],
        'description' => $row['description'],
        'type' => $row['type'],
        'time' => $row['time'],
        'status' => $row['status']
    ];
}

header('Content-Type: application/json');
echo json_encode($events);
