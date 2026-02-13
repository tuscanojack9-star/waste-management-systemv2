<?php
session_start();
if ($_SESSION['role'] !== 'collector') {
    header('Location: login.php');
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
?>

<!DOCTYPE html>
<html>

<head>
    <title>Collector Reports</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 p-6">

    <h1 class="text-2xl font-bold mb-4 text-green-700">Pending Waste Reports</h1>

    <table class="w-full bg-white shadow rounded">
        <thead>
            <tr class="bg-green-100">
                <th class="p-2 border">Type</th>
                <th class="p-2 border">Location</th>
                <th class="p-2 border">Date</th>
                <th class="p-2 border">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($reports as $index => $r): ?>
                <?php if ($r['status'] === 'pending'): ?>
                    <tr>
                        <td class="border p-2">
                            <?php echo $r['type']; ?>
                        </td>
                        <td class="border p-2">
                            <?php echo $r['location']; ?>
                        </td>
                        <td class="border p-2">
                            <?php echo $r['date']; ?>
                        </td>
                        <td class="border p-2">
                            <a href="collect_report.php?index=<?php echo $index; ?>"
                                class="bg-green-600 text-white px-3 py-1 rounded">
                                Collect
                            </a>
                        </td>
                    </tr>
                <?php endif; ?>
            <?php endforeach; ?>
        </tbody>
    </table>

</body>

</html>