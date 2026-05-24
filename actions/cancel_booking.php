<?php
require_once __DIR__ . '/auth.php';
require_login();
header('Content-Type: application/json; charset=utf-8');

$bookingId = intval($_POST['id'] ?? 0);
if (!$bookingId) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'missing_booking_id']);
    exit;
}

try {
    $mysqli = db_connect();
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'db_error', 'message' => $e->getMessage()]);
    exit;
}

$user = current_user();
$stmt = $mysqli->prepare('DELETE FROM bookings WHERE id = ? AND user_id = ?');
$stmt->bind_param('ii', $bookingId, $user['id']);
$ok = $stmt->execute();
if (!$ok) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'db_error']);
    $stmt->close();
    $mysqli->close();
    exit;
}

$affected = $stmt->affected_rows;
$stmt->close();
$mysqli->close();

if ($affected === 0) {
    http_response_code(404);
    echo json_encode(['success' => false, 'error' => 'not_found']);
    exit;
}

echo json_encode(['success' => true]);
exit;
