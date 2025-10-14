<?php
require __DIR__ . '/../includes/header.php';
?>
<div class="hero mb-4 p-4 p-md-5 bg-light border rounded-3">
  <h1 class="display-6 mb-2">Find your perfect function room</h1>
  <p class="lead mb-4">Search by date, time, capacity, and amenities.</p>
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

<section class="my-5">
  <div class="row g-4">
    <div class="col-12 col-md-4">
      <div class="card h-100 shadow-sm feature-card">
        <div class="ratio ratio-4x3 bg-secondary bg-opacity-10"></div>
        <div class="card-body">
          <h5 class="card-title">Small Rooms</h5>
          <p class="card-text text-muted">Perfect for 10–25 guests. Ideal for meetings and workshops.</p>
          <a href="rooms.php?capacity=small" class="btn btn-dark btn-sm">Explore</a>
        </div>
      </div>
    </div>
    <div class="col-12 col-md-4">
      <div class="card h-100 shadow-sm feature-card">
        <div class="ratio ratio-4x3 bg-secondary bg-opacity-10"></div>
        <div class="card-body">
          <h5 class="card-title">Medium Rooms</h5>
          <p class="card-text text-muted">Great for 26–50 guests with flexible seating layouts.</p>
          <a href="rooms.php?capacity=medium" class="btn btn-dark btn-sm">Explore</a>
        </div>
      </div>
    </div>
    <div class="col-12 col-md-4">
      <div class="card h-100 shadow-sm feature-card">
        <div class="ratio ratio-4x3 bg-secondary bg-opacity-10"></div>
        <div class="card-body">
          <h5 class="card-title">Top Amenities</h5>
          <p class="card-text text-muted">Sound system, projector, and fast wifi available.</p>
          <a href="rooms.php?amenities%5B%5D=wifi&amenities%5B%5D=projector&amenities%5B%5D=sound" class="btn btn-dark btn-sm">See Options</a>
        </div>
      </div>
    </div>
  </div>
  </section>

<section class="mt-5">
  <div class="bg-light p-4 rounded-3">
    <div class="row g-3 align-items-stretch">
      <div class="col-md-4">
        <div class="placeholder-wave bg-white border rounded-2 h-100 p-3">
          <div class="placeholder col-8 mb-2"></div>
          <div class="placeholder col-10"></div>
          <a class="btn btn-dark btn-sm mt-3">Learn more</a>
        </div>
      </div>
      <div class="col-md-4">
        <div class="placeholder-wave bg-white border rounded-2 h-100 p-3">
          <div class="placeholder col-8 mb-2"></div>
          <div class="placeholder col-10"></div>
          <a class="btn btn-dark btn-sm mt-3">Learn more</a>
        </div>
      </div>
      <div class="col-md-4">
        <div class="placeholder-wave bg-white border rounded-2 h-100 p-3">
          <div class="placeholder col-8 mb-2"></div>
          <div class="placeholder col-10"></div>
          <a class="btn btn-dark btn-sm mt-3">Learn more</a>
        </div>
      </div>
    </div>
  </div>
</section>
<?php
require __DIR__ . '/../includes/footer.php';
