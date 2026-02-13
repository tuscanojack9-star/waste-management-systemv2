<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

// Load users from JSON
$usersFile = 'users.json';
$users = [];
if (file_exists($usersFile)) {
    $users = json_decode(file_get_contents($usersFile), true);
    if (!is_array($users)) {
        $users = [];
    }
}

// Load reports
$reportsFile = 'reports.json';
$reports = [];
if (file_exists($reportsFile)) {
    $reports = json_decode(file_get_contents($reportsFile), true);
    if (!is_array($reports)) {
        $reports = [];
    }
}

// Calculate report statistics
$totalReports = count($reports);
$pendingReports = count(array_filter($reports, function ($r) {
    return $r['status'] === 'pending'; }));
$resolvedReports = count(array_filter($reports, function ($r) {
    return $r['status'] === 'resolved'; }));

$reportsByType = [];
foreach ($reports as $report) {
    $type = $report['type'];
    if (!isset($reportsByType[$type])) {
        $reportsByType[$type] = 0;
    }
    $reportsByType[$type]++;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Dashboard - Waste Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 font-sans">
    <nav class="bg-green-700 text-white p-4">
        <div class="max-w-6xl mx-auto flex justify-between items-center">
            <h1 class="text-lg font-bold">Admin Dashboard</h1>
            <div class="space-x-4">
                <span>Signed in as <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                <a href="logout.php" class="bg-white text-green-700 px-3 py-1 rounded">Logout</a>
            </div>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto p-6">
        <h2 class="text-2xl font-semibold mb-6">Admin Dashboard</h2>

        <?php
        $error = isset($_GET['error']) ? $_GET['error'] : '';
        $success = isset($_GET['success']) ? $_GET['success'] : '';
        ?>

        <?php if ($success): ?>
            <div class="bg-green-100 text-green-700 p-4 rounded mb-4"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="bg-red-100 text-red-700 p-4 rounded mb-4"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <!-- System Statistics -->
        <div class="grid md:grid-cols-4 gap-4 mb-6">
            <div class="bg-white p-6 rounded shadow">
                <h3 class="text-gray-600 text-sm font-semibold">Total Reports</h3>
                <p class="text-3xl font-bold text-green-700"><?php echo $totalReports; ?></p>
            </div>
            <div class="bg-white p-6 rounded shadow">
                <h3 class="text-gray-600 text-sm font-semibold">Pending</h3>
                <p class="text-3xl font-bold text-yellow-700"><?php echo $pendingReports; ?></p>
            </div>
            <div class="bg-white p-6 rounded shadow">
                <h3 class="text-gray-600 text-sm font-semibold">Resolved</h3>
                <p class="text-3xl font-bold text-blue-700"><?php echo $resolvedReports; ?></p>
            </div>
            <div class="bg-white p-6 rounded shadow">
                <h3 class="text-gray-600 text-sm font-semibold">Total Users</h3>
                <p class="text-3xl font-bold text-purple-700"><?php echo count($users); ?></p>
            </div>
        </div>

        <!-- Reports by Type -->
        <div class="bg-white p-6 rounded shadow mb-6">
            <h3 class="text-xl font-semibold mb-4 text-green-700">Reports by Waste Type</h3>
            <?php if (count($reportsByType) > 0): ?>
                <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                    <?php foreach ($reportsByType as $type => $count): ?>
                        <div class="text-center">
                            <p class="text-2xl font-bold text-green-700"><?php echo $count; ?></p>
                            <p class="text-sm text-gray-600"><?php echo htmlspecialchars($type); ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="text-gray-500">No reports submitted yet</p>
            <?php endif; ?>
        </div>

        <!-- Manage Users Section -->
        <div class="bg-white p-6 rounded shadow mb-6">
            <h3 class="text-xl font-semibold mb-4 text-green-700">Registered Users</h3>
            <div class="overflow-x-auto">
                <table class="w-full border-collapse">
                    <thead>
                        <tr class="bg-green-100">
                            <th class="border p-3 text-left">Username</th>
                            <th class="border p-3 text-left">Email</th>
                            <th class="border p-3 text-left">Role</th>
                            <th class="border p-3 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($users) > 0): ?>
                            <?php foreach ($users as $index => $user): ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="border p-3"><?php echo htmlspecialchars($user['username']); ?></td>
                                    <td class="border p-3"><?php echo htmlspecialchars($user['email']); ?></td>
                                    <td class="border p-3">
                                        <span
                                            class="px-3 py-1 rounded text-sm font-semibold <?php echo $user['role'] === 'admin' ? 'bg-red-200 text-red-800' : 'bg-blue-200 text-blue-800'; ?>">
                                            <?php echo ucfirst(htmlspecialchars($user['role'])); ?>
                                        </span>
                                    </td>
                                    <td class="border p-3 text-center">
                                        <a href="edit_user.php?index=<?php echo $index; ?>"
                                            class="bg-blue-500 text-white px-3 py-1 rounded text-sm hover:bg-blue-600">Edit</a>
                                        <button onclick="deleteUser(<?php echo $index; ?>)"
                                            class="bg-red-500 text-white px-3 py-1 rounded text-sm hover:bg-red-600 ml-2">Delete</button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="border p-3 text-center text-gray-500">No users registered</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <p class="text-sm text-gray-600 mt-4">Total Users: <?php echo count($users); ?></p>
        </div>
    </main>

    <script>
        function deleteUser(index) {
            if (confirm('Are you sure you want to delete this user?')) {
                window.location.href = 'delete_user.php?index=' + index;
            }
        }
    </script>
</body>

</html>