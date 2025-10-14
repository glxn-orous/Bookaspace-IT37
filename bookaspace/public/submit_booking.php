<?php
require __DIR__ . '/../includes/init.php';
require __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Method Not Allowed'); }

$roomId = (int)($_POST['room_id'] ?? 0);
$date = $_POST['date'] ?? '';
$start = $_POST['start'] ?? '';
$end = $_POST['end'] ?? '';
$guestName = trim($_POST['guest_name'] ?? '');
$guestEmail = trim($_POST['guest_email'] ?? '');

$room = get_room_by_id($roomId);
if (!$room) { exit('Invalid room'); }

if (!$date || !$start || !$end || !$guestName || !$guestEmail) {
  exit('Missing fields');
}

if (!room_is_available($roomId, $date, $start, $end)) {
  exit('Time slot no longer available');
}

$hours = hours_between($date, $start, $end);
$total = $hours * (float)$room['price_per_hour'];
$ref = generate_reference_code();

$stmt = db()->prepare('INSERT INTO reservations (room_id, guest_name, guest_email, date, time_start, time_end, status, total_amount, reference_code) VALUES (?,?,?,?,?,?,"pending",?,?)');
$stmt->bind_param('isssssdss', $roomId, $guestName, $guestEmail, $date, $start, $end, $total, $ref);
$stmt->execute();

header('Location: /bookaspace/public/thank_you.php?ref=' . urlencode($ref));
