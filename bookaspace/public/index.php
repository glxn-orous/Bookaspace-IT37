<?php
require __DIR__ . '/../includes/header.php';
?>
<div class="hero mb-4">
  <h1 class="display-6">Find your perfect function room</h1>
  <p class="lead">Search by date, time, capacity, and amenities.</p>
  <form class="row gy-2 gx-2" action="rooms.php" method="get">
    <div class="col-12 col-md-3">
      <label class="form-label">Date</label>
      <input type="date" class="form-control" name="date" required>
    </div>
    <div class="col-12 col-md-2">
      <label class="form-label">Start</label>
      <input type="time" class="form-control" name="start" required>
    </div>
    <div class="col-12 col-md-2">
      <label class="form-label">End</label>
      <input type="time" class="form-control" name="end" required>
    </div>
    <div class="col-12 col-md-2">
      <label class="form-label">Capacity</label>
      <select class="form-select" name="capacity">
        <option value="">Any</option>
        <option value="small">Small (10-25)</option>
        <option value="medium">Medium (26-50)</option>
      </select>
    </div>
    <div class="col-12 col-md-3 d-flex align-items-end">
      <div class="form-check me-3">
        <input class="form-check-input" type="checkbox" name="amenities[]" value="wifi" id="wifi">
        <label class="form-check-label" for="wifi">Wifi</label>
      </div>
      <div class="form-check me-3">
        <input class="form-check-input" type="checkbox" name="amenities[]" value="projector" id="projector">
        <label class="form-check-label" for="projector">Projector</label>
      </div>
      <div class="form-check me-3">
        <input class="form-check-input" type="checkbox" name="amenities[]" value="sound" id="sound">
        <label class="form-check-label" for="sound">Sound</label>
      </div>
    </div>
    <div class="col-12">
      <button type="submit" class="btn btn-primary">Search</button>
    </div>
  </form>
</div>
<?php
require __DIR__ . '/../includes/footer.php';
