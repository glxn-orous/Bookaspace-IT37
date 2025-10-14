<?php
require __DIR__ . '/../includes/header.php';
?>
<h2>Find Your Booking</h2>
<form class="row gy-2 gx-2" method="get" action="booking_view.php">
  <div class="col-12 col-md-6">
    <label class="form-label">Reference Code</label>
    <input type="text" name="ref" class="form-control" placeholder="e.g., BAS-ABC123-251014" required>
  </div>
  <div class="col-12 col-md-2 d-flex align-items-end">
    <button class="btn btn-primary">View</button>
  </div>
  <div class="col-12 small text-muted">Your code is displayed on the confirmation page.</div>
</form>
<?php require __DIR__ . '/../includes/footer.php';
