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

// USER
$user = $conn->query(
  "SELECT name, email, plan, plan_expiry FROM users WHERE id=$userId"
)->fetch_assoc();

// USAGE
$usageResult = $conn->query(
  "SELECT used_characters FROM usage_stats WHERE user_id=$userId"
);

$used = ($usageResult && $usageResult->num_rows > 0)
  ? (int)$usageResult->fetch_assoc()['used_characters']
  : 0;

// PLAN LIMITS
$PLAN_LIMITS = [
  "free" => 1000,
  "starter" => 1000000,
  "pro" => 5000000,
  "enterprise" => 12000000
];

$planKey = strtolower($user['plan']);
$total = $PLAN_LIMITS[$planKey] ?? 0;
$remaining = max(0, $total - $used);

// ---------- EXPIRY LOGIC ----------
$today = date("Y-m-d");
$expiry = $user['plan_expiry'];

$isExpired = false;
$daysLeft = null;

if ($expiry) {
  if ($expiry < $today) {
    $isExpired = true;
    $daysLeft = 0;
  } else {
    $daysLeft = (int)((strtotime($expiry) - strtotime($today)) / 86400);
  }
}

// RESPONSE
echo json_encode([
  "user" => [
    "name" => $user['name'],
    "email" => $user['email'],
    "plan" => $user['plan'],
    "plan_expiry" => $expiry,
    "days_left" => $daysLeft,
    "expired" => $isExpired
  ],
  "usage" => [
    "used_characters" => $used,
    "remaining_credits" => $remaining,
    "voice_cloning" => true
  ]
]);
