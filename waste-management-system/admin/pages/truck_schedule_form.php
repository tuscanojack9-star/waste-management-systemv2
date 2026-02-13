<?php
include("../config/db.php");
$message = "";

// Handle form submission
if (isset($_POST['submit'])) {
    $truck_id = $_POST['truck_id'];
    $barangay_id = $_POST['barangay_id'];
    $waste_type = $_POST['waste_type'];
    $schedule_date = $_POST['schedule_date'];
    $time_slot = $_POST['time_slot'];

    if ($truck_id && $barangay_id && $waste_type && $schedule_date && $time_slot) {
        $stmt = $conn->prepare("
            INSERT INTO truck_schedule (truck_id, barangay_id, waste_type, schedule_date, time_slot)
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->bind_param("iisss", $truck_id, $barangay_id, $waste_type, $schedule_date, $time_slot);
        if ($stmt->execute()) {
            $message = "✅ Truck schedule created successfully!";
        } else {
            $message = "❌ Error creating schedule.";
        }
    } else {
        $message = "⚠️ Fill all fields.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Truck Schedule Form</title>
<style>
body { font-family: Arial; background:#f4f6f8; }
.container { max-width: 500px; margin: 40px auto; background:#fff; padding:25px; border-radius:10px; }
h2 { text-align:center; margin-bottom:20px; }
label { display:block; margin-top:10px; }
select, input { width:100%; padding:10px; margin-top:5px; }
button { margin-top:20px; width:100%; padding:12px; background:#16a34a; color:#fff; border:none; font-size:16px; cursor:pointer; }
.message { text-align:center; margin-bottom:10px; }
</style>
</head>
<body>

<div class="container">
  <h2>🚛 Truck Scheduling Form</h2>

  <?php if ($message): ?>
    <div class="message"><?= $message ?></div>
  <?php endif; ?>

  <form method="POST">

    <label>Truck</label>
    <select name="truck_id" required>
      <option value="">-- Select Truck --</option>
      <?php
      $trucks = $conn->query("SELECT * FROM trucks WHERE status='Active'");
      while ($row = $trucks->fetch_assoc()):
      ?>
      <option value="<?= $row['id'] ?>"><?= $row['plate_no'] ?> - <?= $row['driver_name'] ?></option>
      <?php endwhile; ?>
    </select>

    <label>Barangay</label>
    <select name="barangay_id" required>
      <option value="">-- Select Barangay --</option>
      <?php
      $barangays = $conn->query("SELECT * FROM barangay");
      while ($row = $barangays->fetch_assoc()):
      ?>
      <option value="<?= $row['id'] ?>"><?= $row['name'] ?></option>
      <?php endwhile; ?>
    </select>

    <label>Waste Type</label>
    <select name="waste_type" required>
      <option value="">-- Select Waste Type --</option>
      <option value="Plastic">Plastic</option>
      <option value="Biodegradable">Biodegradable</option>
      <option value="Hazardous">Hazardous</option>
    </select>

    <label>Schedule Date</label>
    <input type="date" name="schedule_date" required>

    <label>Time Slot</label>
    <input type="text" name="time_slot" placeholder="e.g., 8:00 AM - 12:00 PM" required>

    <button type="submit" name="submit">Create Schedule</button>

  </form>
</div>

</body>
</html>
