<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: dashboard_user.php');
    exit;
}

$username = $_SESSION['username'];
$wasteType = isset($_POST['type']) ? trim($_POST['type']) : '';
$location = isset($_POST['location']) ? trim($_POST['location']) : '';
$description = isset($_POST['description']) ? trim($_POST['description']) : '';

// Validation
if (empty($wasteType) || empty($location)) {
    $error = urlencode('Waste type and location are required');
    header("Location: dashboard_user.php?error={$error}");
    exit;
}

$reportsFile = 'reports.json';
$reports = [];
if (file_exists($reportsFile)) {
    $reports = json_decode(file_get_contents($reportsFile), true);
    if (!is_array($reports)) {
        $reports = [];
    }
}

// Create new report
$newReport = [
    'id' => time(),
    'username' => $username,
    'type' => $wasteType,
    'location' => $location,
    'description' => $description,
    'status' => 'pending',
    'date' => date('Y-m-d H:i:s')
];

$reports[] = $newReport;

if (file_put_contents($reportsFile, json_encode($reports, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES))) {
    $success = urlencode('Waste report submitted successfully');
    header("Location: dashboard_user.php?success={$success}");
    exit;
} else {
    $error = urlencode('Could not submit report. Please try again.');
    header("Location: dashboard_user.php?error={$error}");
    exit;
}
