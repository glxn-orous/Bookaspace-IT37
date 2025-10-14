<?php
require __DIR__ . '/auth.php';
require_admin();
require __DIR__ . '/../includes/db.php';
require __DIR__ . '/layout.php';

$action = $_GET['action'] ?? 'list';

if ($action === 'save' && $_SERVER['REQUEST_METHOD'] === 'POST') {
  $id = (int)($_POST['id'] ?? 0);
  $name = trim($_POST['name'] ?? '');
  $description = trim($_POST['description'] ?? '');
  $capacity_min = (int)($_POST['capacity_min'] ?? 0);
  $capacity_max = (int)($_POST['capacity_max'] ?? 0);
  $price_per_hour = (float)($_POST['price_per_hour'] ?? 0);
  $has_wifi = isset($_POST['has_wifi']) ? 1 : 0;
  $has_projector = isset($_POST['has_projector']) ? 1 : 0;
  $has_sound = isset($_POST['has_sound']) ? 1 : 0;
  $is_active = isset($_POST['is_active']) ? 1 : 0;

  if ($id) {
    $stmt = db()->prepare('UPDATE rooms SET name=?, description=?, capacity_min=?, capacity_max=?, price_per_hour=?, has_wifi=?, has_projector=?, has_sound=?, is_active=? WHERE id=?');
    $stmt->bind_param('ssiiidddii', $name, $description, $capacity_min, $capacity_max, $price_per_hour, $has_wifi, $has_projector, $has_sound, $is_active, $id);
  } else {
    $stmt = db()->prepare('INSERT INTO rooms (name, description, capacity_min, capacity_max, price_per_hour, has_wifi, has_projector, has_sound, is_active) VALUES (?,?,?,?,?,?,?,?,?)');
    $stmt->bind_param('ssiiidddi', $name, $description, $capacity_min, $capacity_max, $price_per_hour, $has_wifi, $has_projector, $has_sound, $is_active);
  }
  $stmt->execute();
  header('Location: /bookaspace/admin/rooms.php');
  exit;
}

if ($action === 'delete' && isset($_GET['id'])) {
  $id = (int)$_GET['id'];
  $stmt = db()->prepare('DELETE FROM rooms WHERE id=?');
  $stmt->bind_param('i', $id);
  $stmt->execute();
  header('Location: /bookaspace/admin/rooms.php');
  exit;
}

if ($action === 'edit') {
  $id = (int)($_GET['id'] ?? 0);
  $room = ['id'=>0,'name'=>'','description'=>'','capacity_min'=>10,'capacity_max'=>25,'price_per_hour'=>0,'has_wifi'=>0,'has_projector'=>0,'has_sound'=>0,'is_active'=>1];
  if ($id) {
    $stmt = db()->prepare('SELECT * FROM rooms WHERE id=?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $room = $stmt->get_result()->fetch_assoc();
  }
  ?>
  <h2><?= $id ? 'Edit Room' : 'Add Room' ?></h2>
  <form method="post" action="/bookaspace/admin/rooms.php?action=save">
    <input type="hidden" name="id" value="<?= (int)$room['id'] ?>">
    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label">Name</label>
        <input type="text" name="name" class="form-control" value="<?= h($room['name']) ?>" required>
      </div>
      <div class="col-md-3">
        <label class="form-label">Capacity Min</label>
        <input type="number" name="capacity_min" class="form-control" value="<?= (int)$room['capacity_min'] ?>" required>
      </div>
      <div class="col-md-3">
        <label class="form-label">Capacity Max</label>
        <input type="number" name="capacity_max" class="form-control" value="<?= (int)$room['capacity_max'] ?>" required>
      </div>
      <div class="col-md-3">
        <label class="form-label">Price per Hour</label>
        <input type="number" step="0.01" name="price_per_hour" class="form-control" value="<?= h($room['price_per_hour']) ?>" required>
      </div>
      <div class="col-12">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" rows="4"><?= h($room['description']) ?></textarea>
      </div>
      <div class="col-12">
        <div class="form-check form-check-inline">
          <input class="form-check-input" type="checkbox" name="has_wifi" value="1" <?= $room['has_wifi']?'checked':'' ?>>
          <label class="form-check-label">Wifi</label>
        </div>
        <div class="form-check form-check-inline">
          <input class="form-check-input" type="checkbox" name="has_projector" value="1" <?= $room['has_projector']?'checked':'' ?>>
          <label class="form-check-label">Projector</label>
        </div>
        <div class="form-check form-check-inline">
          <input class="form-check-input" type="checkbox" name="has_sound" value="1" <?= $room['has_sound']?'checked':'' ?>>
          <label class="form-check-label">Sound</label>
        </div>
        <div class="form-check form-switch ms-3">
          <input class="form-check-input" type="checkbox" name="is_active" value="1" <?= $room['is_active']?'checked':'' ?>>
          <label class="form-check-label">Active</label>
        </div>
      </div>
      <div class="col-12">
        <button class="btn btn-primary">Save</button>
        <a class="btn btn-secondary" href="/bookaspace/admin/rooms.php">Cancel</a>
      </div>
    </div>
  </form>
  <?php
  echo '</main></div><script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script></body></html>';
  exit;
}

// List view
$result = db()->query('SELECT * FROM rooms ORDER BY created_at DESC');
$rooms = $result->fetch_all(MYSQLI_ASSOC);
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2>Rooms</h2>
  <a class="btn btn-primary" href="/bookaspace/admin/rooms.php?action=edit">Add Room</a>
</div>
<table class="table table-striped">
  <thead>
    <tr>
      <th>Name</th><th>Capacity</th><th>Rate</th><th>Amenities</th><th>Status</th><th></th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($rooms as $r): ?>
      <tr>
        <td><?= h($r['name']) ?></td>
        <td><?= (int)$r['capacity_min'] ?>-<?= (int)$r['capacity_max'] ?></td>
        <td>₱<?= money_format_php((float)$r['price_per_hour']) ?>/hr</td>
        <td>
          <?php if ($r['has_wifi']): ?>Wifi <?php endif; ?>
          <?php if ($r['has_projector']): ?>Projector <?php endif; ?>
          <?php if ($r['has_sound']): ?>Sound <?php endif; ?>
        </td>
        <td><?= $r['is_active'] ? 'Active' : 'Inactive' ?></td>
        <td class="text-end">
          <a class="btn btn-sm btn-outline-primary" href="/bookaspace/admin/rooms.php?action=edit&id=<?= (int)$r['id'] ?>">Edit</a>
          <a class="btn btn-sm btn-outline-danger" href="/bookaspace/admin/rooms.php?action=delete&id=<?= (int)$r['id'] ?>" onclick="return confirm('Delete this room?')">Delete</a>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?php echo '</main></div><script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script></body></html>';
