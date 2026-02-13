<div class="card shadow-sm mb-4">
  <div class="card-body">
    <h5 class="card-title text-center">🗂️ Waste Collected Records</h5>
    <div class="table-responsive">
      <table class="table table-striped table-hover">
        <thead class="table-success">
          <tr>
            <th>#</th>
            <th>Barangay</th>
            <th>Waste Type</th>
            <th>Weight (kg)</th>
            <th>Date Collected</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $res = $conn->query("
            SELECT w.*, b.name AS barangay_name 
            FROM waste_collection w 
            JOIN barangay b ON w.barangay_id = b.id 
            ORDER BY w.collected_at DESC
          ");
          $count = 1;
          while($row = $res->fetch_assoc()):
          ?>
          <tr>
            <td><?= $count++ ?></td>
            <td><?= $row['barangay_name'] ?></td>
            <td><?= $row['waste_type'] ?></td>
            <td><?= number_format($row['weight_kg']) ?></td>
            <td><?= date('M d, Y', strtotime($row['collected_at'])) ?></td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
