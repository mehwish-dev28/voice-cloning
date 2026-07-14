<?php
require "../api/auth_check.php";

$conn = new mysqli("localhost","root","@Meshi2003","jsf_labs");
$userId = $_SESSION['user_id'];

$res = $conn->prepare(
  "SELECT voice_name, text_used, audio_file, created_at
   FROM voice_history
   WHERE user_id=?
   ORDER BY created_at DESC"
);
$res->bind_param("i", $userId);
$res->execute();

$data = $res->get_result()->fetch_all(MYSQLI_ASSOC);
echo json_encode($data);
