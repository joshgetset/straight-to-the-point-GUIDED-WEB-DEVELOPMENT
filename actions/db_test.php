<?php
// Simple DB connection test. Visit this file in the browser to verify.
$cfg = require __DIR__ . '/config.php';
$mysqli = new mysqli($cfg['host'],$cfg['user'],$cfg['pass'],$cfg['db']);
if($mysqli->connect_errno){
  echo "Connection failed: (".$mysqli->connect_errno.") ".$mysqli->connect_error;
  exit;
}
echo "Connected to database '".htmlspecialchars($cfg['db'],ENT_QUOTES,'UTF-8')."' successfully.";
$mysqli->close();
