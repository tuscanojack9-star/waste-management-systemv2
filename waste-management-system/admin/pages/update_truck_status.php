<?php
include("../config/db.php");

if(isset($_GET['id']) && isset($_GET['status'])) {
    $id = intval($_GET['id']);
    $status = $_GET['status'];

    // Update truck schedule status
    $conn->query("UPDATE truck_schedule SET status='$status' WHERE id=$id");

    // If completed, create a notification for barangay
    if($status == 'Completed') {
        // Get barangay_id and truck info
        $res = $conn->query("
            SELECT ts.barangay_id, t.plate_no, b.name AS barangay_name
            FROM truck_schedule ts
            JOIN trucks t ON ts.truck_id = t.id
            JOIN barangay b ON ts.barangay_id = b.id
            WHERE ts.id=$id
        ")->fetch_assoc();

        $barangay_id = $res['barangay_id'];
        $truck_no = $res['plate_no'];
        $barangay_name = $res['barangay_name'];

        $title = "🚛 Waste Collection Completed";
        $message = "Truck $truck_no has completed its collection at Barangay $barangay_name.";

        $conn->query("
            INSERT INTO notifications (barangay_id, title, message)
            VALUES ($barangay_id, '$title', '$message')
        ");
    }

    // Redirect back to monitoring page
    header("Location: truck_schedule.php");
    exit;
}
?>
