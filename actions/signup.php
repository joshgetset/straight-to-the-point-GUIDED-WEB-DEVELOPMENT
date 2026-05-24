<?php
require_once __DIR__ . '/auth.php';
mysqli_report(MYSQLI_REPORT_OFF);
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$confirmPassword = $_POST['confirm_password'] ?? '';
$archeryStatus = trim($_POST['archery_status'] ?? '');

function redirect_with_error($mode, $code) {
    $referrer = $_SERVER['HTTP_REFERER'] ?? '';
    $redirect = '/index.html';
    if ($referrer) {
        $parsed = parse_url($referrer);
        if (!empty($parsed['path'])) {
            $redirect = $parsed['path'];
        }
    }
    header('Location: ' . $redirect . '?auth=' . $mode . '&error=' . $code);
    exit;
}

$allowedStatuses = ['Beginner', 'Intermediate', 'Experienced'];

if (!$name || !$email || !$password || !$confirmPassword || !$archeryStatus) {
    redirect_with_error('signup', 'missing');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    redirect_with_error('signup', 'invalid_email');
}

if ($password !== $confirmPassword) {
    redirect_with_error('signup', 'password_mismatch');
}

if (strlen($password) < 8) {
    redirect_with_error('signup', 'password_length');
}

if (!preg_match('/[A-Z]/', $password)) {
    redirect_with_error('signup', 'password_uppercase');
}

if (!preg_match('/\d/', $password)) {
    redirect_with_error('signup', 'password_number');
}

if (!preg_match('/[^a-zA-Z\d]/', $password)) {
    redirect_with_error('signup', 'password_special');
}

if (!in_array($archeryStatus, $allowedStatuses, true)) {
    redirect_with_error('signup', 'invalid_status');
}

try {
    $mysqli = db_connect();
    $stmt = $mysqli->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
    if (!$stmt) {
        redirect_with_error('signup', 'server');
    }
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $stmt->close();
        $mysqli->close();
        redirect_with_error('signup', 'exists');
    }
    $stmt->close();

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $mysqli->prepare('INSERT INTO users (name,email,password_hash,archery_status,created_at) VALUES (?,?,?,?,NOW())');
    if (!$stmt) {
        $mysqli->close();
        redirect_with_error('signup', 'server');
    }
    $stmt->bind_param('ssss', $name, $email, $passwordHash, $archeryStatus);
    $ok = $stmt->execute();
    $userId = $stmt->insert_id;
    $stmt->close();
    $mysqli->close();
} catch (mysqli_sql_exception $ex) {
    redirect_with_error('signup', 'server');
}

if (!$ok) {
    redirect_with_error('signup', 'failed');
}

$_SESSION['user'] = [
    'id' => $userId,
    'name' => $name,
    'email' => $email,
    'archery_status' => $archeryStatus,
];
setcookie('user_initials', user_initials($name), time() + 60 * 60 * 24 * 30, '/');

$referrer = $_SERVER['HTTP_REFERER'] ?? '';
$redirect = '/index.html';
if ($referrer) {
    $parsed = parse_url($referrer);
    if (!empty($parsed['path'])) {
        $redirect = $parsed['path'];
    }
}
header('Location: ' . $redirect . '?signup=success');
exit;
