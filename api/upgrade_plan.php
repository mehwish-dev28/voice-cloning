<?php
session_start();
$conn = new mysqli("localhost", "root", "@Meshi2003", "jsf_labs");

if (!isset($_SESSION['user_id'])) {
  http_response_code(401);
  exit;
}

$userId = $_SESSION['user_id'];
$newPlan = $_POST['plan']; // Free | Starter | Pro | Enterprise

// Normalize
$plan = ucfirst(strtolower($newPlan));

// 30 days from now
$expiry = date("Y-m-d", strtotime("+30 days"));

$stmt = $conn->prepare(
  "UPDATE users SET plan=?, plan_expiry=? WHERE id=?"
);
$stmt->bind_param("ssi", $plan, $expiry, $userId);
$stmt->execute();

echo json_encode(["success" => true]);
