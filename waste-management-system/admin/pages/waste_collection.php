<?php
include("../../config/db.php");
$wastes = $conn->query("SELECT wc.id, b.name AS barangay, wc.waste_type, wc.weight_kg, wc.date_collected 
                        FROM waste_collection wc 
                        JOIN barangay b ON wc.barangay_id = b.id 
                        ORDER BY wc.date_collected DESC");
?>
<div class="container-fluid">
<h3 class="mb-3">🗑️ Waste Collection</h3>

<button class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#addWasteModal">Add Waste</button>

<table class="table table-striped table-bordered">
<thead>
<tr>
    <th>ID</th>
    <th>Barangay</th>
    <th>Waste Type</th>
    <th>Weight (kg)</th>
    <th>Date Collected</th>
</tr>
</thead>
<tbody>
<?php while($row = $wastes->fetch_assoc()): ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['barangay'] ?></td>
    <td><?= $row['waste_type'] ?></td>
    <td><?= $row['weight_kg'] ?></td>
    <td><?= $row['date_collected'] ?></td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>

<!-- Add Waste Modal -->
<div class="modal fade" id="addWasteModal" tabindex="-1">
<div class="modal-dialog">
<div class="modal-content">
<div class="modal-header">
    <h5 class="modal-title">Add Waste</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>
<form id="addWasteForm">
<div class="modal-body">
    <div class="mb-3">
        <label>Barangay</label>
        <select name="barangay_id" class="form-select" required>
            <option value="">Select Barangay</option>
            <?php
            $barangays = $conn->query("SELECT * FROM barangay");
            while($b = $barangays->fetch_assoc()) echo "<option value='{$b['id']}'>{$b['name']}</option>";
            ?>
        </select>
    </div>
    <div class="mb-3">
        <label>Waste Type</label>
        <select name="waste_type" class="form-select" required>
            <option value="Plastic">Plastic</option>
            <option value="Biodegradable">Biodegradable</option>
            <option value="Hazardous">Hazardous</option>
        </select>
    </div>
    <div class="mb-3">
        <label>Weight (kg)</label>
        <input type="number" step="0.1" name="weight_kg" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Date Collected</label>
        <input type="date" name="date_collected" class="form-control" required>
    </div>
</div>
<div class="modal-footer">
    <button type="submit" class="btn btn-success">Save</button>
</div>
</form>
</div>
</div>
</div>

<script>
$("#addWasteForm").submit(function(e){
    e.preventDefault();
    $.post("../ajax_waste_collection.php", $(this).serialize(), function(res){
        alert(res);
        $("#addWasteModal").modal('hide');
        location.reload();
    });
});
</script>
