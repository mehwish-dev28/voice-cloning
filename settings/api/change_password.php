<?php
session_start();
header("Content-Type: application/json");

$conn = new mysqli("localhost", "root", "@Meshi2003", "jsf_labs");

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["error" => "Unauthorized"]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);
$current = $data['current'] ?? '';
$new = $data['new'] ?? '';

$userId = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT password FROM users WHERE id=?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (!password_verify($current, $user['password'])) {
    echo json_encode(["error" => "Current password incorrect"]);
    exit;
}

$newHash = password_hash($new, PASSWORD_DEFAULT);
$update = $conn->prepare("UPDATE users SET password=? WHERE id=?");
$update->bind_param("si", $newHash, $userId);
$update->execute();

echo json_encode(["success" => true]);
