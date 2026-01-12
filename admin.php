<?php
include 'db_connect.php';
include 'guard.php';
requireRole('admin');
include 'header.php';
?>
<div class="row g-4">
  <div class="col-md-4">
    <div class="card-auth p-4 text-center">
      <h2 class="fw-bold text-primary">124</h2>
      <p class="text-muted small mb-0">Total Users</p>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card-auth p-4 text-center">
      <h2 class="fw-bold text-success">42</h2>
      <p class="text-muted small mb-0">Active Gigs</p>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card-auth p-4 text-center">
      <h2 class="fw-bold text-warning">8</h2>
      <p class="text-muted small mb-0">Reports</p>
    </div>
  </div>
</div>
<?php include 'footer.php'; ?>