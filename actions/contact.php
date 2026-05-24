<?php
$cfg = require __DIR__ . '/config.php';
$mysqli = new mysqli($cfg['host'],$cfg['user'],$cfg['pass'],$cfg['db']);
if($mysqli->connect_errno){
  http_response_code(500);
  echo "Database connection failed";
  exit;
}

$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$message = $_POST['message'] ?? '';

$stmt = $mysqli->prepare("INSERT INTO contacts (name,email,message,created_at) VALUES (?,?,?,NOW())");
$stmt->bind_param('sss',$name,$email,$message);
$ok = $stmt->execute();
$stmt->close();
$mysqli->close();

if($ok){
  header('Location: ../contact.html?sent=1');
  exit;
} else {
  header('Location: ../contact.html?sent=0');
  exit;
}
