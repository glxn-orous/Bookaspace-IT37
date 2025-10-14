<?php
require __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/functions.php';

$roomId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$room = $roomId ? get_room_by_id($roomId) : null;
if (!$room) {
  echo '<div class="alert alert-danger">Room not found.</div>';
  require __DIR__ . '/../includes/footer.php';
  exit;
}

$date = $_GET['date'] ?? '';
$start = $_GET['start'] ?? '';
$end = $_GET['end'] ?? '';
$hours = ($date && $start && $end) ? hours_between($date, $start, $end) : 1;
$total = $hours * (float)$room['price_per_hour'];
$available = ($date && $start && $end) ? room_is_available($room['id'], $date, $start, $end) : true;
?>

<div class="stepper d-flex justify-content-center gap-4 mb-4">
  <div class="step done">1</div>
  <div class="step active">2</div>
  <div class="step">3</div>
  <div class="step">4</div>
  
</div>

<div class="row g-4">
  <div class="col-12 col-lg-8">
    <div class="card">
      <?php if (!empty($room['image'])): ?>
        <img src="<?= h($room['image']) ?>" class="card-img-top" alt="<?= h($room['name']) ?>">
      <?php endif; ?>
      <div class="card-body">
        <h3 class="card-title"><?= h($room['name']) ?></h3>
        <p class="text-muted">Capacity: <?= (int)$room['capacity_min'] ?>-<?= (int)$room['capacity_max'] ?> pax</p>
        <p><?= nl2br(h($room['description'])) ?></p>
        <div class="mb-3">
          <?php if ($room['has_wifi']): ?><span class="badge bg-secondary me-1">Wifi</span><?php endif; ?>
          <?php if ($room['has_projector']): ?><span class="badge bg-secondary me-1">Projector</span><?php endif; ?>
          <?php if ($room['has_sound']): ?><span class="badge bg-secondary me-1">Sound</span><?php endif; ?>
        </div>
      </div>
    </div>
  </div>
  <div class="col-12 col-lg-4">
    <div class="card">
      <div class="card-body">
        <h5>Book this room</h5>
        <form method="post" action="/bookaspace/public/submit_booking.php">
          <input type="hidden" name="room_id" value="<?= (int)$room['id'] ?>">
          <div class="mb-2">
            <label class="form-label">Date</label>
            <input type="date" name="date" class="form-control" value="<?= h($date) ?>" required>
          </div>
          <div class="row">
            <div class="col">
              <label class="form-label">Start</label>
              <input type="time" name="start" class="form-control" value="<?= h($start) ?>" required>
            </div>
            <div class="col">
              <label class="form-label">End</label>
              <input type="time" name="end" class="form-control" value="<?= h($end) ?>" required>
            </div>
          </div>
          <div class="mb-2 mt-2">
            <label class="form-label">Guest Name</label>
            <input type="text" name="guest_name" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Guest Email</label>
            <input type="email" name="guest_email" class="form-control" required>
          </div>
          <p class="mb-2">Rate: <strong>₱<?= money_format_php((float)$room['price_per_hour']) ?>/hr</strong></p>
          <?php if ($date && $start && $end): ?>
            <p class="mb-2">Hours: <strong><?= number_format($hours, 2) ?></strong></p>
            <p class="mb-3">Total: <strong>₱<?= money_format_php($total) ?></strong></p>
          <?php endif; ?>
          <?php if ($available): ?>
            <button class="btn btn-primary w-100" type="submit">Confirm Booking</button>
          <?php else: ?>
            <div class="alert alert-warning">Selected time is not available.</div>
          <?php endif; ?>
        </form>
      </div>
    </div>
  </div>
</div>
<?php require __DIR__ . '/../includes/footer.php';
