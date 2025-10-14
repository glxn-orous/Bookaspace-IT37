<?php
require __DIR__ . '/auth.php';
require_admin();
require __DIR__ . '/../includes/db.php';
require __DIR__ . '/layout.php';

$from = $_GET['from'] ?? date('Y-m-01');
$to = $_GET['to'] ?? date('Y-m-t');
$csv = isset($_GET['csv']);

$sql = "SELECT r.reference_code, rm.name AS room_name, r.date, r.time_start, r.time_end, r.guest_name, r.guest_email, r.status, r.total_amount
        FROM reservations r JOIN rooms rm ON rm.id = r.room_id
        WHERE r.date BETWEEN ? AND ?
        ORDER BY r.date ASC, r.time_start ASC";
$stmt = db()->prepare($sql);
$stmt->bind_param('ss', $from, $to);
$stmt->execute();
$rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

if ($csv) {
  header('Content-Type: text/csv');
  header('Content-Disposition: attachment; filename="bookaspace-report-' . $from . '-to-' . $to . '.csv"');
  $out = fopen('php://output', 'w');
  fputcsv($out, array_keys($rows[0] ?? ['No data']));
  foreach ($rows as $row) { fputcsv($out, $row); }
  fclose($out);
  exit;
}
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2>Reports</h2>
</div>
<form class="row g-2 mb-3" method="get">
  <div class="col-md-3">
    <label class="form-label">From</label>
    <input type="date" name="from" class="form-control" value="<?= h($from) ?>">
  </div>
  <div class="col-md-3">
    <label class="form-label">To</label>
    <input type="date" name="to" class="form-control" value="<?= h($to) ?>">
  </div>
  <div class="col-md-6 d-flex align-items-end gap-2">
    <button class="btn btn-primary">Filter</button>
    <a class="btn btn-outline-secondary" href="?from=<?= h($from) ?>&to=<?= h($to) ?>&csv=1">Export CSV</a>
  </div>
</form>
<table class="table table-striped">
  <thead>
    <tr>
      <th>Reference</th><th>Room</th><th>Date</th><th>Time</th><th>Guest</th><th>Status</th><th>Total</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td><?= h($r['reference_code']) ?></td>
        <td><?= h($r['room_name']) ?></td>
        <td><?= h($r['date']) ?></td>
        <td><?= h(substr($r['time_start'],0,5)) ?>-<?= h(substr($r['time_end'],0,5)) ?></td>
        <td><?= h($r['guest_name']) ?> (<?= h($r['guest_email']) ?>)</td>
        <td><?= h($r['status']) ?></td>
        <td>₱<?= money_format_php((float)$r['total_amount']) ?></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?php echo '</main></div><script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script></body></html>';
