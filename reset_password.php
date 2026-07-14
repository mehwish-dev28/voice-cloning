<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

$conn = new mysqli("localhost", "root", "@Meshi2003", "jsf_labs");
if ($conn->connect_error) {
    die("Database error");
}

$token = $_GET['token'] ?? '';
$message = '';
$showForm = false;

/* ======================
   VERIFY TOKEN
====================== */
if ($token) {
    $stmt = $conn->prepare(
        "SELECT id, reset_expires FROM users WHERE reset_token = ?"
    );
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        if (strtotime($user['reset_expires']) > time()) {
            $showForm = true;
        } else {
            $message = "Reset link has expired.";
        }
    } else {
        $message = "Invalid reset link.";
    }
}

/* ======================
   UPDATE PASSWORD
====================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['token'];
    $password = $_POST['password'];

    if (strlen($password) < 6) {
        $message = "Password must be at least 6 characters.";
        $showForm = true;
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $update = $conn->prepare(
            "UPDATE users 
             SET password = ?, reset_token = NULL, reset_expires = NULL 
             WHERE reset_token = ?"
        );
        $update->bind_param("ss", $hash, $token);
        $update->execute();

        if ($update->affected_rows === 1) {
            $message = "Password reset successfully. You can now login.";
        } else {
            $message = "Reset failed. Try again.";
        }

        $showForm = false;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Reset Password | HGV Labs</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="login.css">
</head>

<body>

<div class="login-card">
    <div class="text-center mb-4">
        <h2 class="logo">HGV <small>LABS</small></h2>
        <p class="welcome-text">Create new password</p>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-info">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <?php if ($showForm): ?>
        <form method="POST">
            <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">

            <div class="mb-3">
                <input type="password"
                       name="password"
                       class="form-control form-control-lg"
                       placeholder="New password"
                       required>
            </div>

            <div class="d-grid mb-3">
                <button class="btn btn-login btn-lg">
                    Reset Password
                </button>
            </div>
        </form>
    <?php endif; ?>

    <div class="text-center register-text">
        <a href="login.html">Back to login</a>
    </div>
</div>

</body>
</html>
