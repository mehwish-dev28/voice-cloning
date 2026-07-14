<?php
session_start();
header("Content-Type: application/json; charset=UTF-8");

$conn = new mysqli("localhost","root","@Meshi2003","jsf_labs");
if ($conn->connect_error) {
  http_response_code(500);
  echo json_encode(["error"=>"DB error"]);
  exit;
}

if (!isset($_SESSION['user_id'])) {
  http_response_code(401);
  echo json_encode(["error"=>"Unauthorized"]);
  exit;
}

$userId = intval($_SESSION['user_id']);

$user = $conn->query(
  "SELECT name,email,plan FROM users WHERE id=$userId"
)->fetch_assoc();

$sessions = $conn->query(
  "SELECT id,user_agent,login_time
   FROM user_sessions
   WHERE user_id=$userId"
)->fetch_all(MYSQLI_ASSOC);

echo json_encode([
  "user" => $user,
  "sessions" => $sessions,
  "count" => count($sessions)
], JSON_UNESCAPED_UNICODE);
