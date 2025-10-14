<?php
require __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/functions.php';

$criteria = [
  'date' => $_GET['date'] ?? '',
  'start' => $_GET['start'] ?? '',
  'end' => $_GET['end'] ?? '',
  'capacity' => $_GET['capacity'] ?? '',
  'amenities' => $_GET['amenities'] ?? []
];

$rooms = search_rooms($criteria);
?>
<h2 class="mb-3">Available Rooms</h2>
<?php if (!$rooms): ?>
  <div class="alert alert-info">No rooms found for your criteria.</div>
<?php endif; ?>
<div class="row g-3">
  <?php foreach ($rooms as $room): ?>
    <div class="col-12 col-md-4">
      <div class="card room-card h-100">
        <?php if (!empty($room['image'])): ?>
          <img src="<?= h($room['image']) ?>" class="card-img-top" alt="<?= h($room['name']) ?>">
        <?php else: ?>
          <svg class="bd-placeholder-img card-img-top" width="100%" height="160" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Placeholder" preserveAspectRatio="xMidYMid slice" focusable="false"><title>Placeholder</title><rect width="100%" height="100%" fill="#e9ecef"></rect></svg>
        <?php endif; ?>
        <div class="card-body d-flex flex-column">
          <h5 class="card-title"><?= h($room['name']) ?></h5>
          <p class="card-text text-muted small mb-2">Capacity: <?= (int)$room['capacity_min'] ?>-<?= (int)$room['capacity_max'] ?> pax</p>
          <p class="card-text flex-grow-1"><?= h(mb_strimwidth($room['description'] ?? '', 0, 120, '…')) ?></p>
          <div class="mb-3 small">
            <?php if ($room['has_wifi']): ?><span class="badge bg-secondary me-1">Wifi</span><?php endif; ?>
            <?php if ($room['has_projector']): ?><span class="badge bg-secondary me-1">Projector</span><?php endif; ?>
            <?php if ($room['has_sound']): ?><span class="badge bg-secondary me-1">Sound</span><?php endif; ?>
          </div>
          <div class="d-flex justify-content-between align-items-center">
            <div class="fw-bold">₱<?= money_format_php((float)$room['price_per_hour']) ?>/hr</div>
            <a class="btn btn-primary btn-sm" href="room.php?id=<?= (int)$room['id'] ?>&date=<?= h($criteria['date']) ?>&start=<?= h($criteria['start']) ?>&end=<?= h($criteria['end']) ?>">View</a>
          </div>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>
<?php require __DIR__ . '/../includes/footer.php';
