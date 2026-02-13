<?php
session_start();

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'collector') {
    header('Location: login.php');
    exit;
}

$location = $_POST['location'];
$waste_type = $_POST['waste_type'];
$weight = $_POST['weight'];

$file = 'collections.json';

$data = [];
if (file_exists($file)) {
    $data = json_decode(file_get_contents($file), true);
}

$data[] = [
    'collector' => $_SESSION['username'],
    'location' => $location,
    'waste_type' => $waste_type,
    'weight' => $weight,
    'date' => date('Y-m-d H:i:s')
];

file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));

header("Location: dashboard_collector.php");
exit;
