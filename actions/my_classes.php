<?php
require_once __DIR__ . '/auth.php';

header('Content-Type: application/json; charset=utf-8');

// If not logged in, return 401 so the client can show a sign-in prompt
if (empty($_SESSION['user'])) {
    http_response_code(401);
    echo json_encode(['error' => 'login_required']);
    exit;
}

try {
    $mysqli = db_connect();
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['error' => 'db_error', 'message' => $e->getMessage()]);
    exit;
}

$user = current_user();
$stmt = $mysqli->prepare("SELECT id, `class`, preferred_date, created_at FROM bookings WHERE user_id = ? ORDER BY preferred_date ASC");
$stmt->bind_param('i', $user['id']);
$stmt->execute();
$res = $stmt->get_result();
$rows = [];
while ($r = $res->fetch_assoc()) {
    $rows[] = $r;
}
$stmt->close();
$mysqli->close();

echo json_encode($rows);
exit;
