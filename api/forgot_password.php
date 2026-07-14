<?php
// 🔴 Always return JSON
header('Content-Type: application/json');

// 🔍 Enable errors (development only)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/../vendor/autoload.php';

/* ======================
   DATABASE CONNECTION
====================== */
$conn = new mysqli("localhost", "root", "@Meshi2003", "jsf_labs");

if ($conn->connect_error) {
    echo json_encode(["success" => false, "message" => "Database connection failed"]);
    exit;
}

/* ======================
   GET EMAIL
====================== */
$email = $_POST['email'] ?? '';

if (empty($email)) {
    echo json_encode(["success" => false, "message" => "Email is required"]);
    exit;
}

/* ======================
   CHECK EMAIL EXISTS
====================== */
$check = $conn->prepare("SELECT id FROM users WHERE email = ?");
$check->bind_param("s", $email);
$check->execute();
$result = $check->get_result();

if ($result->num_rows === 0) {
    // 🔐 Security: don’t reveal if email exists
    echo json_encode([
        "success" => true,
        "message" => "If this email exists, a reset link has been sent."
    ]);
    exit;
}

/* ======================
   GENERATE TOKEN
====================== */
$token  = bin2hex(random_bytes(32));
$expiry = date("Y-m-d H:i:s", strtotime("+15 minutes"));

/* ======================
   SAVE TOKEN IN DB
====================== */
$update = $conn->prepare(
    "UPDATE users SET reset_token = ?, reset_expires = ? WHERE email = ?"
);
$update->bind_param("sss", $token, $expires, $email);
$update->execute();

/* ======================
   RESET LINK (FIXED PATH)
====================== */
$link = "http://localhost/jsf%20labs/reset_password.php?token=$token";

/* ======================
   SEND EMAIL
====================== */
$mail = new PHPMailer(true);

try {
    
    $mail->isSMTP();
$mail->Host       = 'smtp.gmail.com';
$mail->SMTPAuth   = true;
$mail->Username   = 'myrealgmail@gmail.com';
$mail->Password   = 'rrxuvrrxdnkzkvod';
$mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
$mail->Port       = 587;


    $mail->setFrom('myrealgmail@gmail.com', 'HGV Labs');
    $mail->addAddress($email);

    $mail->isHTML(true);
    $mail->Subject = 'Reset Your Password';
    $mail->Body = "
        <h2>Password Reset</h2>
        <p>Click the button below to reset your password:</p>
        <p>
            <a href='$link'
               style='padding:10px 15px;
                      background:#000;
                      color:#fff;
                      text-decoration:none;
                      border-radius:5px;'>
               Reset Password
            </a>
        </p>
        <p>This link will expire in <b>15 minutes</b>.</p>
    ";

    $mail->send();

    echo json_encode([
        "success" => true,
        "message" => "Reset link has been sent to your email"
    ]);

} catch (Exception $e) {
    echo json_encode([
        "success" => false,
        "message" => "Mail error: " . $mail->ErrorInfo
    ]);
}
