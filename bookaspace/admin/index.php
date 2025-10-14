<?php require __DIR__ . '/layout.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2>Admin Dashboard</h2>
  <a class="btn btn-outline-secondary" href="/bookaspace/admin/auth.php?logout=1">Logout</a>
</div>
<div class="row g-3">
  <div class="col-12 col-md-4">
    <div class="card h-100">
      <div class="card-body">
        <h5>Rooms</h5>
        <p class="text-muted">Manage function rooms and amenities.</p>
        <a class="btn btn-primary" href="/bookaspace/admin/rooms.php">Manage Rooms</a>
      </div>
    </div>
  </div>
  <div class="col-12 col-md-4">
    <div class="card h-100">
      <div class="card-body">
        <h5>Reservations</h5>
        <p class="text-muted">Approve or cancel booking requests.</p>
        <a class="btn btn-primary" href="/bookaspace/admin/reservations.php">Manage Reservations</a>
      </div>
    </div>
  </div>
  <div class="col-12 col-md-4">
    <div class="card h-100">
      <div class="card-body">
        <h5>Reports</h5>
        <p class="text-muted">Generate booking reports and export CSV.</p>
        <a class="btn btn-primary" href="/bookaspace/admin/reports.php">View Reports</a>
      </div>
    </div>
  </div>
</div>
  </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
