<?php
require __DIR__ . '/../includes/header.php';
$ref = $_GET['ref'] ?? '';
?>
<div class="text-center py-5">
  <h2>Thank you!</h2>
  <p>Your booking request has been received.</p>
  <?php if ($ref): ?>
    <p>Reference Code: <span class="fw-bold"><?= h($ref) ?></span></p>
  <?php endif; ?>
  <a class="btn btn-primary" href="<?= h($config['base_url']) ?>/public/index.php">Back to Home</a>
</div>
<?php require __DIR__ . '/../includes/footer.php';
