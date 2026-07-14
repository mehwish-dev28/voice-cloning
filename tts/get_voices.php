<?php
require "../api/auth_check.php";
$conn = new mysqli("localhost","root","@Meshi2003","jsf_labs");
$userId = $_SESSION['user_id'];

$res = $conn->query(
  "SELECT id, voice_name FROM voices WHERE user_id=$userId"
);

echo json_encode($res->fetch_all(MYSQLI_ASSOC));
