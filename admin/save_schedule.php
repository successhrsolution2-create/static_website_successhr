<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $date = field('date',10,true);
    $time = field('time',8,true);
    $type = field('type',10,true);
    if (!in_array($type, ['todo','meeting'], true)) throw new InvalidArgumentException('Choose a schedule type.');
    $conn->execute_query('INSERT INTO schedule (title,description,date,time,type) VALUES (?,?,?,?,?)', [field('title',255,true),field('description'),$date,$time,$type]);
}
header('Location: dashboard.php', true, 303);
