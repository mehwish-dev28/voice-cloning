<?php
session_start();

/* ---------- DB CONNECTION ---------- */
$conn = new mysqli("localhost", "root", "@Meshi2003", "jsf_labs");
if ($conn->connect_error) {
  die(json_encode(["success" => false, "message" => "DB connection failed"]));
}

/* ---------- AUTH ---------- */
if (!isset($_SESSION['user_id'])) {
  die(json_encode(["success" => false, "message" => "Unauthorized"]));
}
$userId = $_SESSION['user_id'];

/* ---------- INPUT ---------- */
$data = json_decode(file_get_contents("php://input"), true);
$text  = trim($data['text'] ?? '');
$voice = trim($data['voice'] ?? '');

if ($text === '' || $voice === '') {
  die(json_encode(["success" => false, "message" => "Missing text or voice"]));
}

/* ---------- HUGGING FACE ---------- */
$HF_API_KEY = "hf_xxxxxxxxxxxxxxxxxxxxxx";
$url = "https://api-inference.huggingface.co/models/$voice";

$payload = json_encode(["text" => $text]);

$ch = curl_init($url);
curl_setopt_array($ch, [
  CURLOPT_POST => true,
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_HTTPHEADER => [
    "Authorization: Bearer $HF_API_KEY",
    "Content-Type: application/json"
  ],
  CURLOPT_POSTFIELDS => $payload
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

/* ---------- ERROR ---------- */
if ($httpCode !== 200 || !$response) {
  die(json_encode([
    "success" => false,
    "message" => "Hugging Face TTS failed",
    "debug" => $response
  ]));
}

/* ---------- SAVE AUDIO ---------- */
$filename = "audio/tts_" . time() . ".wav";
file_put_contents("../$filename", $response);

/* ---------- SAVE HISTORY ---------- */
$stmt = $conn->prepare(
  "INSERT INTO voice_history (user_id, voice_name, text_used, audio_file)
   VALUES (?,?,?,?)"
);
$stmt->bind_param("isss", $userId, $voice, $text, $filename);
$stmt->execute();

/* ---------- SUCCESS ---------- */
echo json_encode([
  "success" => true,
  "file" => $filename
]);
