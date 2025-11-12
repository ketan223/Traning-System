<?php
date_default_timezone_set('Asia/Kolkata');

$conn = new mysqli('localhost', 'root', '', 'training');
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$username = $_POST['username'] ?? '';
$field = $_POST['field'] ?? '';
$date = date('Y-m-d');
$time = date('H:i:s');

 
$res = $conn->query("SELECT t_name FROM training_types");
while ($row = $res->fetch_assoc()) {
  $t = $row['t_name'];
  $total = $_POST[$t . '_total'] ?? 0;
  $compiled = $_POST[$t . '_compiled'] ?? 0;
  $due = $_POST[$t . '_due'] ?? 0;

  $stmt = $conn->prepare("REPLACE INTO training_hse (Field, t_name, total, compiled, due, Insert_Date, Username, Insert_Time) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
  $stmt->bind_param("ssiiisss", $field, $t, $total, $compiled, $due, $date, $username, $time);
  $stmt->execute();
}

 
include 'view.php';
?>