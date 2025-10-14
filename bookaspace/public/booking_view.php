<?php
require __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/functions.php';
$ref = $_GET['ref'] ?? '';
if (!$ref) { echo '<div class="alert alert-warning">No reference code provided.</div>'; require __DIR__ . '/../includes/footer.php'; exit; }
$stmt = db()->prepare('SELECT r.*, rm.name AS room_name FROM reservations r JOIN rooms rm ON rm.id = r.room_id WHERE r.reference_code = ?');
$stmt->bind_param('s', $ref);
$stmt->execute();
$booking = $stmt->get_result()->fetch_assoc();
if (!$booking) { echo '<div class="alert alert-danger">Booking not found.</div>'; require __DIR__ . '/../includes/footer.php'; exit; }
?>
<h2>Booking Details</h2>
<div class="card">
  <div class="card-body">
    <p><strong>Reference:</strong> <?= h($booking['reference_code']) ?></p>
    <p><strong>Room:</strong> <?= h($booking['room_name']) ?></p>
    <p><strong>Date:</strong> <?= h($booking['date']) ?>, <?= h(substr($booking['time_start'],0,5)) ?> - <?= h(substr($booking['time_end'],0,5)) ?></p>
    <p><strong>Guest:</strong> <?= h($booking['guest_name']) ?> (<?= h($booking['guest_email']) ?>)</p>
    <p><strong>Status:</strong> <span class="badge bg-secondary"><?= h($booking['status']) ?></span></p>
    <p><strong>Total:</strong> ₱<?= money_format_php((float)$booking['total_amount']) ?></p>
  </div>
</div>
<?php require __DIR__ . '/../includes/footer.php';
