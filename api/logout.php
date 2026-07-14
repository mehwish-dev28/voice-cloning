<?php
session_start();

// Clear all session variables
$_SESSION = [];

// Destroy the session
session_destroy();

// Return clean JSON
header("Content-Type: application/json");
echo json_encode(["success" => true]);
exit;
