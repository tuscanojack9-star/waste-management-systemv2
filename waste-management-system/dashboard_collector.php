<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'collector') {
    header('Location: login.php');
    exit;
}

$file = 'collected_waste.json';
$records = file_exists($file)
    ? json_decode(file_get_contents($file), true)
    : [];

if (!is_array($records)) {
    $records = [];
}
$wasteFile = 'collected_waste.json';
$wasteRecords = file_exists($wasteFile)
    ? json_decode(file_get_contents($wasteFile), true)
    : [];

if (!is_array($wasteRecords)) {
    $wasteRecords = [];
}

$totalPlastic = 0;

foreach ($wasteRecords as $w) {
    if (strtolower($w['type']) === 'plastic') {
        $totalPlastic += floatval($w['quantity']);
    }
}

$estimatedBricks = floor($totalPlastic / 0.5);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Collector Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 font-sans">
    <nav class="bg-green-700 text-white p-4">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <h1 class="text-lg font-bold">Waste Management System — Collector</h1>
            <div>
                <span class="mr-4">Collector: <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                <a href="logout.php" class="bg-white text-green-700 px-3 py-1 rounded">Logout</a>
            </div>
        </div>
    </nav>

    <div class="flex min-h-screen">

        <!-- Sidebar -->
        <aside class="w-64 bg-white shadow-md p-5">
            <h2 class="text-xl font-bold text-green-700 mb-6">Collector Panel</h2>

            <ul class="space-y-2">
                <li><button onclick="showSection('dashboard')" class="sidebar-btn">Dashboard</button></li>
                <li><button onclick="showSection('records')" class="sidebar-btn">Waste Records</button></li>
                <li><button onclick="showSection('reports')" class="sidebar-btn">Reports</button></li>
                <li><button onclick="showSection('truck')" class="sidebar-btn">Truck</button></li>
                <li><button onclick="showSection('schedule')" class="sidebar-btn">Scheduling</button></li>
                <li><button onclick="showSection('bricks')" class="sidebar-btn">Bricks Monitoring</button></li>
            </ul>

        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-6 max-w-6xl mx-auto">

            <!-- Dashboard -->
            <div id="dashboard" class="section">
                <h1 class="text-2xl font-semibold mb-4 text-green-700">Collector Dashboard</h1>

                <?php
                /* DASHBOARD STATS */
                $totalWaste = 0;
                $barangayTotals = [];

                foreach ($records as $r) {
                    $qty = floatval($r['quantity']);
                    $totalWaste += $qty;

                    $loc = $r['location'];
                    if (!isset($barangayTotals[$loc])) {
                        $barangayTotals[$loc] = 0;
                    }
                    $barangayTotals[$loc] += $qty;
                }

                arsort($barangayTotals);
                $topBarangays = array_slice($barangayTotals, 0, 3, true);
                ?>

                <!-- Stat Cards -->
                <div class="grid grid-cols-3 gap-4 mb-6">
                    <div class="bg-white p-4 rounded shadow">
                        <p class="text-gray-500">Total Waste Collected</p>
                        <p class="text-2xl font-bold text-green-700">
                            <?php echo number_format($totalWaste, 2); ?> kg
                        </p>
                    </div>

                    <div class="bg-white p-4 rounded shadow">
                        <p class="text-gray-500">Records Logged</p>
                        <p class="text-2xl font-bold text-green-700">
                            <?php echo count($records); ?>
                        </p>
                    </div>

                    <div class="bg-white p-4 rounded shadow">
                        <p class="text-gray-500">Collector</p>
                        <p class="text-2xl font-bold text-green-700">
                            <?php echo htmlspecialchars($_SESSION['username']); ?>
                        </p>
                    </div>
                </div>

                <!-- Top Barangays -->
                <div class="bg-white p-6 rounded shadow">
                    <h2 class="text-lg font-semibold text-green-700 mb-3">
                        Top Performing Barangays
                    </h2>

                    <?php if ($topBarangays): ?>
                        <ul class="space-y-2">
                            <?php foreach ($topBarangays as $barangay => $qty): ?>
                                <li class="flex justify-between border-b pb-2">
                                    <span><?php echo $barangay; ?></span>
                                    <span class="font-semibold text-green-700">
                                        <?php echo number_format($qty, 2); ?> kg
                                    </span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <p class="text-gray-500">No collection data yet.</p>
                    <?php endif; ?>
                </div>
            </div>


            <!-- Waste Records -->
            <div id="records" class="section hidden">
                <div class="flex justify-between items-center mb-4">
                    <h1 class="text-2xl font-semibold text-green-700">Collected Waste Records</h1>

                    <button onclick="openModal()" class="bg-green-700 text-white px-4 py-2 rounded hover:bg-green-800">
                        + Add Record
                    </button>
                </div>

                <div class="bg-white shadow rounded overflow-x-auto">
                    <table class="w-full border-collapse">
                        <thead class="bg-green-100">
                            <tr>
                                <th class="border p-3 text-left">Date</th>
                                <th class="border p-3 text-left">Type</th>
                                <th class="border p-3 text-left">Location</th>
                                <th class="border p-3 text-left">Quantity (kg)</th>
                                <th class="border p-3 text-left">Collector</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($records): ?>
                                <?php foreach ($records as $r): ?>
                                    <tr class="hover:bg-gray-50">
                                        <td class="border p-3"><?php echo $r['date']; ?></td>
                                        <td class="border p-3"><?php echo $r['type']; ?></td>
                                        <td class="border p-3"><?php echo $r['location']; ?></td>
                                        <td class="border p-3"><?php echo $r['quantity']; ?></td>
                                        <td class="border p-3"><?php echo $r['collector']; ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center p-4 text-gray-500">
                                        No records yet
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <!-- Bricks Monitoring -->
            <div id="bricks" class="section hidden">
                <h1 class="text-2xl font-semibold text-green-700 mb-4">Bricks Monitoring</h1>

                <?php
                $wasteFile = 'collected_waste.json';
                $wasteRecords = file_exists($wasteFile)
                    ? json_decode(file_get_contents($wasteFile), true)
                    : [];

                if (!is_array($wasteRecords)) {
                    $wasteRecords = [];
                }

                $totalPlastic = 0;

                foreach ($wasteRecords as $w) {
                    if (strtolower($w['type']) === 'plastic') {
                        $totalPlastic += floatval($w['quantity']);
                    }
                }

                $estimatedBricks = floor($totalPlastic / 0.5);
                ?>

                <div class="bg-white p-6 rounded shadow">
                    <p><strong>Total Plastic Collected:</strong> <?php echo $totalPlastic; ?> kg</p>
                    <p><strong>Estimated Bricks Produced:</strong> <?php echo $estimatedBricks; ?></p>
                    <p class="text-sm text-gray-500">1 eco-brick = 0.5kg plastic</p>
                    <!-- Brick Production Form -->
                    <!-- Brick Production Form -->
                    <div class="bg-white p-6 rounded shadow mt-6">
                        <h2 class="text-lg font-semibold text-green-700 mb-3">Record Brick Production</h2>

                        <form action="save_brick.php" method="post" class="grid md:grid-cols-3 gap-3">
                            <input type="number" name="plastic_used" step="0.01" placeholder="Plastic Used (kg)"
                                class="border p-2 rounded" required>

                            <input type="number" name="bricks" placeholder="Bricks Produced" class="border p-2 rounded"
                                required>

                            <input type="text" name="barangay" placeholder="Barangay" class="border p-2 rounded"
                                required>

                            <button class="bg-green-700 text-white px-4 py-2 rounded md:col-span-3">
                                Save Production
                            </button>
                        </form>
                    </div>

                    <?php
                    $brickFile = 'bricks.json';
                    $brickRecords = file_exists($brickFile)
                        ? json_decode(file_get_contents($brickFile), true)
                        : [];

                    if (!is_array($brickRecords)) {
                        $brickRecords = [];
                    }
                    ?>

                    <div class="bg-white p-6 rounded shadow mt-6">
                        <h2 class="text-lg font-semibold text-green-700 mb-3">Brick Inventory</h2>

                        <table class="w-full">
                            <thead class="bg-green-100">
                                <tr>
                                    <th class="border p-2">Date</th>
                                    <th class="border p-2">Plastic Used</th>
                                    <th class="border p-2">Bricks</th>
                                    <th class="border p-2">Barangay</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($brickRecords as $b): ?>
                                    <tr>
                                        <td class="border p-2"><?php echo $b['date']; ?></td>
                                        <td class="border p-2"><?php echo $b['plastic_used']; ?> kg</td>
                                        <td class="border p-2"><?php echo $b['bricks']; ?></td>
                                        <td class="border p-2"><?php echo $b['barangay']; ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>


                <!-- Placeholder Sections -->
                <div id="reports" class="section hidden">
                    <h1 class="text-2xl font-semibold text-green-700 mb-4">Waste Reports</h1>

                    <?php
                    $reportsFile = 'reports.json';
                    $reports = file_exists($reportsFile)
                        ? json_decode(file_get_contents($reportsFile), true)
                        : [];

                    if (!is_array($reports))
                        $reports = [];
                    ?>

                    <div class="bg-white shadow rounded overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-green-100">
                                <tr>
                                    <th class="p-3 border">Date</th>
                                    <th class="p-3 border">Type</th>
                                    <th class="p-3 border">Location</th>
                                    <th class="p-3 border">Status</th>
                                    <th class="p-3 border">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($reports as $index => $r): ?>
                                    <tr>
                                        <td class="border p-2">
                                            <?php echo $r['date']; ?>
                                        </td>
                                        <td class="border p-2">
                                            <?php echo $r['type']; ?>
                                        </td>
                                        <td class="border p-2">
                                            <?php echo $r['location']; ?>
                                        </td>
                                        <td class="border p-2">
                                            <?php echo $r['status']; ?>
                                        </td>

                                        <td class="border p-2">
                                            <?php if ($r['status'] === 'pending'): ?>
                                                <form method="post" action="collect_report.php">
                                                    <input type="hidden" name="index" value="<?php echo $index; ?>">
                                                    <button class="bg-green-700 text-white px-3 py-1 rounded">
                                                        Collect
                                                    </button>
                                                </form>
                                            <?php else: ?>
                                                <span class="text-green-700 font-semibold">Done</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>


                <div id="truck" class="section hidden">
                    <div class="bg-white p-6 rounded shadow">Truck Module</div>
                </div>

                <div id="schedule" class="section hidden">
                    <div class="bg-white p-6 rounded shadow">Scheduling Module</div>
                </div>

        </main>
    </div>

    <!-- Modal -->
    <div id="modal" class="hidden fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center">
        <div class="bg-white p-6 rounded shadow w-96">
            <h2 class="text-xl font-semibold mb-4 text-green-700">Add Waste Record</h2>

            <form action="save_waste_record.php" method="post" class="space-y-3">
                <input name="type" placeholder="Waste Type" class="w-full border p-2 rounded" required>
                <input name="location" placeholder="Location" class="w-full border p-2 rounded" required>
                <input name="quantity" type="number" step="0.01" placeholder="Quantity (kg)"
                    class="w-full border p-2 rounded" required>

                <div class="flex justify-end gap-2">
                    <button type="button" onclick="closeModal()" class="bg-gray-300 px-4 py-2 rounded">Cancel</button>
                    <button class="bg-green-700 text-white px-4 py-2 rounded">Save</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function showSection(id) {
            document.querySelectorAll('.section').forEach(sec => sec.classList.add('hidden'));
            document.getElementById(id).classList.remove('hidden');
        }

        function openModal() {
            document.getElementById('modal').classList.remove('hidden');
        }

        function closeModal() {
            document.getElementById('modal').classList.add('hidden');
        }
    </script>

    <style>
        .sidebar-btn {
            width: 100%;
            text-align: left;
            padding: 10px;
            border-radius: 6px;
        }

        .sidebar-btn:hover {
            background-color: #f3f4f6;
        }
    </style>

</body>

</html>