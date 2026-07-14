<?php
session_start();
header("Content-Type: application/json");

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(["error" => "Unauthorized"]);
    exit;
}

/*
Later you can store sessions in DB.
For now return 1 device = current session.
*/

echo json_encode([
  "count" => 1,
  "devices" => [
    [
      "device" => "Current Device",
      "browser" => $_SERVER['HTTP_USER_AGENT'],
      "current" => true
    ]
  ]
]);
