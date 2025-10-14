<?php
require __DIR__ . '/auth.php';
require_admin();
require __DIR__ . '/../includes/db.php';
require __DIR__ . '/layout.php';

if (isset($_POST['update_status'])) {
  $id = (int)$_POST['id'];
  $status = $_POST['status'];
  $stmt = db()->prepare("UPDATE reservations SET status=? WHERE id=?");
  $stmt->bind_param('si', $status, $id);
  $stmt->execute();
}

$sql = "SELECT r.*, rm.name AS room_name FROM reservations r JOIN rooms rm ON rm.id = r.room_id ORDER BY r.created_at DESC";
$res = db()->query($sql);
$rows = $res->fetch_all(MYSQLI_ASSOC);
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2>Reservations</h2>
</div>
<table class="table table-striped align-middle">
  <thead>
    <tr>
      <th>Reference</th><th>Room</th><th>Date/Time</th><th>Guest</th><th>Total</th><th>Status</th><th>Actions</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td><?= h($r['reference_code']) ?></td>
        <td><?= h($r['room_name']) ?></td>
        <td><?= h($r['date']) ?>, <?= h(substr($r['time_start'],0,5)) ?>-<?= h(substr($r['time_end'],0,5)) ?></td>
        <td><?= h($r['guest_name']) ?> (<?= h($r['guest_email']) ?>)</td>
        <td>₱<?= money_format_php((float)$r['total_amount']) ?></td>
        <td><span class="badge bg-secondary"><?= h($r['status']) ?></span></td>
        <td>
          <form method="post" class="d-flex gap-2">
            <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
            <select name="status" class="form-select form-select-sm" style="width:auto;">
              <?php foreach (['pending','confirmed','cancelled'] as $s): ?>
                <option value="<?= $s ?>" <?= $r['status']===$s? 'selected':'' ?>><?= ucfirst($s) ?></option>
              <?php endforeach; ?>
            </select>
            <button class="btn btn-sm btn-primary" name="update_status" value="1">Update</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?php echo '</main></div><script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script></body></html>';
