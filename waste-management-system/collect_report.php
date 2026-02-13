<?php
session_start();

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'collector') {
    header("Location: login.php");
    exit;
}

$reportFile = 'reports.json';
$recordFile = 'collected_waste.json';

$index = $_POST['index'];

/* Load reports */
$reports = file_exists($reportFile)
    ? json_decode(file_get_contents($reportFile), true)
    : [];

$records = file_exists($recordFile)
    ? json_decode(file_get_contents($recordFile), true)
    : [];

if (!is_array($reports))
    $reports = [];
if (!is_array($records))
    $records = [];

/* Get selected report */
$report = $reports[$index];

/* Add to collected waste */
$records[] = [
    "date" => date("Y-m-d"),
    "type" => $report['type'],
    "location" => $report['location'],
    "quantity" => $report['quantity'] ?? 0,
    "collector" => $_SESSION['username']
];

/* Update report status */
$reports[$index]['status'] = "done";

/* Save files */
file_put_contents($recordFile, json_encode($records, JSON_PRETTY_PRINT));
file_put_contents($reportFile, json_encode($reports, JSON_PRETTY_PRINT));

header("Location: collector_dashboard.php");
exit;
