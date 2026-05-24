<?php
session_start();
function db_connect(){
    mysqli_report(MYSQLI_REPORT_OFF);
    $cfg = require __DIR__ . '/config.php';
    $mysqli = new mysqli($cfg['host'], $cfg['user'], $cfg['pass'], $cfg['db']);
    if ($mysqli->connect_errno) {
        throw new mysqli_sql_exception($mysqli->connect_error, $mysqli->connect_errno);
    }
    $mysqli->set_charset('utf8mb4');
    return $mysqli;
}
function current_user(){
    return $_SESSION['user'] ?? null;
}
function user_initials(string $name): string {
    $parts = preg_split('/\s+/', trim($name));
    if (!$parts) {
        return '';
    }
    $first = strtoupper($parts[0][0] ?? '');
    $second = strtoupper($parts[1][0] ?? '');
    return $first . $second;
}
function require_login(){
    if (empty($_SESSION['user'])) {
        $referrer = $_SERVER['HTTP_REFERER'] ?? '';
        $redirect = '/index.html';
        if ($referrer) {
            $parsed = parse_url($referrer);
            if (!empty($parsed['path'])) {
                $redirect = $parsed['path'];
            }
        }
        header('Location: ' . $redirect . '?auth=login&error=login_required');
        exit;
    }
}
