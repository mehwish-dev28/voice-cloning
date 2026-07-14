
 <?php
session_start();

$conn = new mysqli("localhost", "root", "@Meshi2003", "jsf_labs");
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["error" => "Database connection failed"]);
    exit;
}

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if (!$email || !$password) {
    http_response_code(400);
    echo json_encode(["error" => "Email and password required"]);
    exit;
}

$stmt = $conn->prepare("SELECT id, password FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if ($user && password_verify($password, $user['password'])) {

    // 🔐 IMPORTANT: regenerate session (fixes instant logout bug)
    session_regenerate_id(true);

    // ✅ store user id
    $_SESSION['user_id'] = $user['id'];

    // (optional but recommended)
    $_SESSION['login_time'] = time();
    $_SESSION['user_agent'] = $_SERVER['HTTP_USER_AGENT'];

    echo json_encode([
        "success" => true
    ]);
    exit;
}

// ❌ invalid login
http_response_code(401);
echo json_encode(["error" => "Invalid credentials"]);
exit;
