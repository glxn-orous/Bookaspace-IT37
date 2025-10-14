<?php
require __DIR__ . '/../includes/init.php';
require __DIR__ . '/../includes/db.php';

function admin_logged_in(): bool { return !empty($_SESSION['admin_id']); }
function require_admin() { if (!admin_logged_in()) { redirect('/bookaspace/admin/login.php'); } }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = $_POST['email'] ?? '';
  $password = $_POST['password'] ?? '';
  $stmt = db()->prepare('SELECT id, password_hash, name FROM users WHERE email = ?');
  $stmt->bind_param('s', $email);
  $stmt->execute();
  $user = $stmt->get_result()->fetch_assoc();
  if ($user && password_verify($password, $user['password_hash'])) {
    $_SESSION['admin_id'] = (int)$user['id'];
    $_SESSION['admin_name'] = $user['name'];
    redirect('/bookaspace/admin/index.php');
  } else {
    $_SESSION['error'] = 'Invalid credentials';
    redirect('/bookaspace/admin/login.php');
  }
}

if (isset($_GET['logout'])) {
  session_destroy();
  redirect('/bookaspace/admin/login.php');
}
