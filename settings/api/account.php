<?php
session_start();
header("Content-Type: application/json");

$conn = new mysqli("localhost", "root", "@Meshi2003", "jsf_labs");

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(["error" => "Unauthorized"]);
    exit;
}

$userId = $_SESSION['user_id'];

$stmt = $conn->prepare(
  "SELECT name, email, plan, plan_expiry FROM users WHERE id=?"
);
$stmt->bind_param("i", $userId);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

$daysLeft = null;
if ($user['plan_expiry']) {
    $today = new DateTime();
    $expiry = new DateTime($user['plan_expiry']);
    $daysLeft = max(0, $today->diff($expiry)->days);
}

echo json_encode([
  "name" => $user['name'],
  "email" => $user['email'],
  "plan" => $user['plan'],
  "days_left" => $daysLeft
]);
