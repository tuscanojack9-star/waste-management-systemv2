<?php
include("../../config/db.php");
$users = $conn->query("SELECT id, name, email, role, created_at FROM users ORDER BY created_at DESC");
?>
<div class="container-fluid">
<h3 class="mb-3">👤 Users</h3>
<button class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#addUserModal">Add User</button>

<table class="table table-striped table-bordered">
<thead>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Role</th>
    <th>Created At</th>
</tr>
</thead>
<tbody>
<?php while($u = $users->fetch_assoc()): ?>
<tr>
    <td><?= $u['id'] ?></td>
    <td><?= $u['name'] ?></td>
    <td><?= $u['email'] ?></td>
    <td><?= $u['role'] ?></td>
    <td><?= $u['created_at'] ?></td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>

<!-- Add User Modal -->
<div class="modal fade" id="addUserModal" tabindex="-1">
<div class="modal-dialog">
<div class="modal-content">
<div class="modal-header">
    <h5 class="modal-title">Add User</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>
<form id="addUserForm">
<div class="modal-body">
    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Password</label>
        <input type="password" name="password" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Role</label>
        <select name="role" class="form-select" required>
            <option value="admin">Admin</option>
            <option value="staff">Staff</option>
        </select>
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
$("#addUserForm").submit(function(e){
    e.preventDefault();
    $.post("../ajax_user.php", $(this).serialize(), function(res){
        alert(res);
        $("#addUserModal").modal('hide');
        location.reload();
    });
});
</script>
