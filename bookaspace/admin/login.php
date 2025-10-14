<?php
require __DIR__ . '/../includes/header.php';
?>
<div class="row justify-content-center">
  <div class="col-12 col-md-4">
    <h2 class="mb-3">Admin Login</h2>
    <?php if (!empty($_SESSION['error'])): ?><div class="alert alert-danger"><?php echo h($_SESSION['error']); unset($_SESSION['error']); ?></div><?php endif; ?>
    <form method="post" action="/bookaspace/admin/auth.php">
      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" required>
      </div>
      <button class="btn btn-primary w-100">Login</button>
    </form>
  </div>
</div>
<?php require __DIR__ . '/../includes/footer.php';
