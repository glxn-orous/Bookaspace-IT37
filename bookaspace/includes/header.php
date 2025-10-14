<?php
require __DIR__ . '/init.php';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Bookaspace</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= h($config['base_url']) ?>/assets/css/styles.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="<?= h($config['base_url']) ?>/public/index.php">Bookaspace</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarsExample" aria-controls="navbarsExample" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarsExample">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="<?= h($config['base_url']) ?>/public/index.php">Find a Room</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= h($config['base_url']) ?>/public/bookings.php">My Booking</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= h($config['base_url']) ?>/admin/login.php">Admin</a></li>
      </ul>
    </div>
  </div>
</nav>
<main class="py-4">
<div class="container">
