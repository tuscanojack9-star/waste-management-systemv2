<?php
session_start();

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'collector') {
    header('Location: login.php');
    exit;
}

$file = 'bricks.json';

$data = file_exists($file)
    ? json_decode(file_get_contents($file), true)
    : [];

if (!is_array($data)) {
    $data = [];
}

$data[] = [
    'date' => date('Y-m-d H:i:s'),
    'plastic_used' => $_POST['plastic_used'],
    'bricks' => $_POST['bricks'],
    'barangay' => $_POST['barangay'],
    'collector' => $_SESSION['username']
];

file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));

header('Location: dashboard_collector.php');
exit;
