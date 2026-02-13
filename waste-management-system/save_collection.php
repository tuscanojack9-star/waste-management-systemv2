<?php
session_start();

if ($_SESSION['role'] !== 'collector') {
    header('Location: login.php');
    exit;
}

$collectionsFile = 'collections.json';
$collections = [];

if (file_exists($collectionsFile)) {
    $collections = json_decode(file_get_contents($collectionsFile), true);
    if (!is_array($collections)) {
        $collections = [];
    }
}

$newRecord = [
    'date' => date('Y-m-d H:i:s'),
    'collector' => $_SESSION['username'],
    'location' => $_POST['location'],
    'type' => $_POST['type'],
    'weight' => $_POST['weight'],
    'truck' => $_POST['truck']
];

$collections[] = $newRecord;

file_put_contents($collectionsFile, json_encode($collections, JSON_PRETTY_PRINT));

header("Location: collector_waste_records.php?success=Collection saved");
exit;
