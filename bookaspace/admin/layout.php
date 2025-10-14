<?php
require __DIR__ . '/auth.php';
require_admin();
$config = require __DIR__ . '/../includes/config.php';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin • Bookaspace</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= $config['base_url'] ?>/assets/css/styles.css" rel="stylesheet">
  <style>
    .admin-wrapper{display:grid;grid-template-columns:240px 1fr;min-height:100vh}
    .admin-sidebar{background:#343a40;color:#fff}
    .admin-sidebar a{color:#dee2e6;text-decoration:none;display:block;padding:.6rem 1rem;border-radius:.25rem}
    .admin-sidebar a.active,.admin-sidebar a:hover{background:#495057;color:#fff}
    .admin-topbar{background:#212529;color:#fff}
  </style>
</head>
<body>
<div class="admin-topbar py-2 px-3 d-flex justify-content-between align-items-center">
  <div class="fw-bold">Bookaspace Admin</div>
  <div class="small">Hello, <?= h($_SESSION['admin_name'] ?? 'Admin') ?> • <a class="link-light" href="/bookaspace/admin/auth.php?logout=1">Logout</a></div>
</div>
<div class="admin-wrapper">
  <aside class="admin-sidebar p-3">
    <div class="mb-3 text-center">
      <div class="rounded-circle bg-secondary mx-auto" style="width:64px;height:64px"></div>
    </div>
    <nav class="d-grid gap-1">
      <a href="/bookaspace/admin/index.php" class="<?= basename($_SERVER['PHP_SELF'])==='index.php'?'active':'' ?>">Dashboard</a>
      <a href="/bookaspace/admin/rooms.php" class="<?= basename($_SERVER['PHP_SELF'])==='rooms.php'?'active':'' ?>">Rooms</a>
      <a href="/bookaspace/admin/reservations.php" class="<?= basename($_SERVER['PHP_SELF'])==='reservations.php'?'active':'' ?>">Reservations</a>
      <a href="/bookaspace/admin/reports.php" class="<?= basename($_SERVER['PHP_SELF'])==='reports.php'?'active':'' ?>">Reports</a>
    </nav>
  </aside>
  <main class="p-4">
