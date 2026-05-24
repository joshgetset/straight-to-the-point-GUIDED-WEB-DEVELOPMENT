<?php
require_once __DIR__ . '/auth.php';
mysqli_report(MYSQLI_REPORT_OFF);
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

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

if (!$email || !$password) {
    redirect_with_error('login', 'missing');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    redirect_with_error('login', 'invalid_email');
}

try {
    $mysqli = db_connect();
    $stmt = $mysqli->prepare('SELECT id,name,email,password_hash,archery_status FROM users WHERE email = ? LIMIT 1');
    if (!$stmt) {
        redirect_with_error('login', 'server');
    }
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();
    $mysqli->close();
} catch (mysqli_sql_exception $ex) {
    redirect_with_error('login', 'server');
}

if (!$user) {
    redirect_with_error('login', 'user_not_found');
}

if (!password_verify($password, $user['password_hash'])) {
    redirect_with_error('login', 'wrong_password');
}

$_SESSION['user'] = [
    'id' => $user['id'],
    'name' => $user['name'],
    'email' => $user['email'],
    'archery_status' => $user['archery_status'] ?? null,
];
setcookie('user_initials', user_initials($user['name']), time() + 60 * 60 * 24 * 30, '/');

$referrer = $_SERVER['HTTP_REFERER'] ?? '';
$redirect = '/index.html';
if ($referrer) {
    $parsed = parse_url($referrer);
    if (!empty($parsed['path'])) {
        $redirect = $parsed['path'];
    }
}
header('Location: ' . $redirect . '?login=success');
exit;
