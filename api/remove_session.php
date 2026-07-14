<?php
session_start();
header("Content-Type: application/json");

$conn = new mysqli("localhost","root","@Meshi2003","jsf_labs");

if (!isset($_SESSION['user_id'])) {
  http_response_code(401);
  exit;
}

$data = json_decode(file_get_contents("php://input"), true);
$sessionId = (int)($data['id'] ?? 0);

$conn->query("
  DELETE FROM user_sessions
  WHERE id = $sessionId
    AND user_id = {$_SESSION['user_id']}
");

echo json_encode(["success" => true]);
