<?php
include 'db_connect.php';
include 'guard.php';
requireRole('freelancer');
include 'header.php';
?>
<div class="row">
  <div class="col-md-8">
    <div class="card-auth p-4">
      <h4 class="fw-bold mb-3">Available Gigs</h4>
      <div class="border rounded p-3 mb-2">
        <h6 class="fw-bold text-primary mb-1">Traditional Sumazau Dancer</h6>
        <p class="small text-muted mb-0">Location: Penampang • RM 150/event</p>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card-auth p-4">
      <h5 class="fw-bold">Welcome, Freelancer!</h5>
      <p class="small text-muted">Complete your profile to get matched with more local Sabah gigs.</p>
    </div>
  </div>
</div>
<?php include 'footer.php'; ?>