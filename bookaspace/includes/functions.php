<?php
require_once __DIR__ . '/db.php';

function get_room_by_id(int $roomId): ?array {
  $stmt = db()->prepare('SELECT * FROM rooms WHERE id = ? AND is_active = 1');
  $stmt->bind_param('i', $roomId);
  $stmt->execute();
  $result = $stmt->get_result();
  $room = $result->fetch_assoc();
  return $room ?: null;
}

function room_is_available(int $roomId, string $date, string $start, string $end): bool {
  $sql = "SELECT COUNT(*) AS c FROM reservations r
          WHERE r.room_id = ? AND r.date = ?
            AND r.status IN ('pending','confirmed')
            AND NOT (r.time_end <= ? OR r.time_start >= ?)";
  $stmt = db()->prepare($sql);
  $stmt->bind_param('isss', $roomId, $date, $start, $end);
  $stmt->execute();
  $count = (int)$stmt->get_result()->fetch_assoc()['c'];
  return $count === 0;
}

function search_rooms(array $criteria): array {
  $where = ['r.is_active = 1'];
  $params = [];
  $types = '';

  // Capacity category
  if (!empty($criteria['capacity'])) {
    if ($criteria['capacity'] === 'small') {
      $where[] = '(r.capacity_min >= 10 AND r.capacity_max <= 25)';
    } elseif ($criteria['capacity'] === 'medium') {
      $where[] = '(r.capacity_min >= 26 AND r.capacity_max <= 50)';
    }
  }

  // Amenities
  $amenityMap = [ 'wifi' => 'has_wifi', 'projector' => 'has_projector', 'sound' => 'has_sound' ];
  if (!empty($criteria['amenities']) && is_array($criteria['amenities'])) {
    foreach ($criteria['amenities'] as $a) {
      if (isset($amenityMap[$a])) { $where[] = 'r.' . $amenityMap[$a] . ' = 1'; }
    }
  }

  // Availability exclusion
  $checkAvailability = !empty($criteria['date']) && !empty($criteria['start']) && !empty($criteria['end']);
  if ($checkAvailability) {
    $where[] = 'NOT EXISTS (SELECT 1 FROM reservations x WHERE x.room_id = r.id AND x.date = ? AND x.status IN (\'pending\',\'confirmed\') AND NOT (x.time_end <= ? OR x.time_start >= ?))';
    $types .= 'sss';
    $params[] = $criteria['date'];
    $params[] = $criteria['start'];
    $params[] = $criteria['end'];
  }

  $sql = 'SELECT r.* FROM rooms r';
  if ($where) { $sql .= ' WHERE ' . implode(' AND ', $where); }
  $sql .= ' ORDER BY r.price_per_hour ASC, r.capacity_max ASC';

  $stmt = db()->prepare($sql);
  if ($types !== '') { $stmt->bind_param($types, ...$params); }
  $stmt->execute();
  $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
  return $rows ?: [];
}

function hours_between(string $date, string $start, string $end): float {
  $startDt = new DateTime($date . ' ' . $start);
  $endDt = new DateTime($date . ' ' . $end);
  $minutes = max(0, (int)round(($endDt->getTimestamp() - $startDt->getTimestamp()) / 60));
  return $minutes / 60.0;
}

function generate_reference_code(): string {
  return 'BAS-' . strtoupper(bin2hex(random_bytes(3))) . '-' . date('ymd');
}

function money_format_php(float $amount): string { return number_format($amount, 2); }
