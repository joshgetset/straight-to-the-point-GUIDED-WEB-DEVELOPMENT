<?php
require_once __DIR__ . '/auth.php';
require_login();
$mysqli = db_connect();

$user = current_user();
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$date = $_POST['date'] ?? '';
$class = $_POST['class'] ?? '';

if (!$name || !$email || !$date || !$class) {
    header('Location: ../classes.html?success=0&error=missing_fields');
    exit;
}

$stmt = $mysqli->prepare("INSERT INTO bookings (user_id,name,email,phone,preferred_date,`class`,created_at) VALUES (?,?,?,?,?,?,NOW())");
if (!$stmt) {
    header('Location: ../classes.html?success=0&error=prepare_failed');
    exit;
}
$stmt->bind_param('isssss', $user['id'], $name, $email, $phone, $date, $class);
$ok = $stmt->execute();
$stmt->close();
$mysqli->close();

if ($ok) {
    header('Location: ../classes.html?success=1');
    exit;
}
$errorCode = $mysqli->error ? 'execute_failed' : 'unknown_error';
header('Location: ../classes.html?success=0&error=' . urlencode($errorCode));
exit;
