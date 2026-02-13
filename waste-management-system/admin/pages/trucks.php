<?php
include("../../config/db.php");
$trucks = $conn->query("SELECT * FROM trucks ORDER BY name ASC");
?>
<div class="container-fluid">
<h3 class="mb-3">🚚 Trucks</h3>
<button class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#addTruckModal">Add Truck</button>

<table class="table table-striped table-bordered">
<thead>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Plate Number</th>
</tr>
</thead>
<tbody>
<?php while($t = $trucks->fetch_assoc()): ?>
<tr>
    <td><?= $t['id'] ?></td>
    <td><?= $t['name'] ?></td>
    <td><?= $t['plate_number'] ?></td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>

<!-- Add Truck Modal -->
<div class="modal fade" id="addTruckModal" tabindex="-1">
<div class="modal-dialog">
<div class="modal-content">
<div class="modal-header">
    <h5 class="modal-title">Add Truck</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>
<form id="addTruckForm">
<div class="modal-body">
    <div class="mb-3">
        <label>Truck Name</label>
        <input type="text" name="name" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Plate Number</label>
        <input type="text" name="plate_number" class="form-control" required>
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
$("#addTruckForm").submit(function(e){
    e.preventDefault();
    $.post("../ajax_truck.php", $(this).serialize(), function(res){
        alert(res);
        $("#addTruckModal").modal('hide');
        location.reload();
    });
});
</script>
