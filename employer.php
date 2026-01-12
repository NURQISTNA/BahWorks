<?php
include 'db_connect.php';
include 'guard.php';
requireRole('employer');
include 'header.php';
?>
<div class="row">
  <div class="col-md-8">
    <div class="card-auth p-4">
      <h4 class="fw-bold mb-4">Employer Dashboard</h4>
      <button class="btn btn-success mb-4">+ Post a New Gig</button>
      <p class="text-muted italic">You haven't posted any jobs yet.</p>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card-auth p-4 bg-primary text-white">
      <h5>Hiring Tip</h5>
      <p class="small mb-0 opacity-75">Be clear about payment and duration to attract high-quality Sabah talent quickly.</p>
    </div>
  </div>
</div>
<?php include 'footer.php'; ?>