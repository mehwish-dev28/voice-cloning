<?php
require "../api/auth_check.php";
$conn = new mysqli("localhost","root","@Meshi2003","jsf_labs");
$userId = $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

  $name = $_POST['name'];
  $gender = $_POST['gender'];

  $file = $_FILES['audio'];
  $filename = time()."_".$file['name'];
  move_uploaded_file($file['tmp_name'], "../uploads/voices/".$filename);

  $stmt = $conn->prepare(
    "INSERT INTO voices (user_id,voice_name,gender,audio_file)
     VALUES (?,?,?,?)"
  );
  $stmt->bind_param("isss",$userId,$name,$gender,$filename);
  $stmt->execute();
  exit;
}

/* FETCH VOICES */
$res = $conn->query(
  "SELECT * FROM voices WHERE user_id=$userId"
);
echo json_encode($res->fetch_all(MYSQLI_ASSOC));
