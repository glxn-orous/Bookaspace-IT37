<?php
// Load config and database, define helpers, start session
$configPath = __DIR__ . '/config.php';
if (!file_exists($configPath)) {
  // Fallback to sample for first run
  $config = require __DIR__ . '/config.sample.php';
} else {
  $config = require $configPath;
}

// Session
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

// Helpers
function h($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function redirect($url) { header('Location: ' . $url); exit; }

// Database connection (lazy). If config.php missing DB may not be ready.
try {
  require_once __DIR__ . '/db.php';
} catch (Throwable $e) {
  // Ignore for pages that don't yet need DB
}
