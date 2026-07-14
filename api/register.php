

<?php
$conn = new mysqli("localhost","root","@Meshi2003","jsf_labs");

if($conn->connect_error){
    echo json_encode(["error"=>"Database error"]);
    exit;
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if(!$name || !$email || !$password){
    echo json_encode(["error"=>"All fields required"]);
    exit;
}

/* Check duplicate email */
$check = $conn->prepare("SELECT id FROM users WHERE email=?");
$check->bind_param("s",$email);
$check->execute();
$check->store_result();

if($check->num_rows > 0){
    echo json_encode(["error"=>"Email already registered"]);
    exit;
}

/* Hash password */
$hash = password_hash($password, PASSWORD_DEFAULT);

/* Default plan: Free (30 days) */
$plan = "Free";
$planExpiry = date("Y-m-d", strtotime("+30 days"));

$stmt = $conn->prepare(
  "INSERT INTO users (name,email,password,plan,plan_expiry)
   VALUES (?,?,?,?,?)"
);

$stmt->bind_param("sssss",$name,$email,$hash,$plan,$planExpiry);

if($stmt->execute()){
    echo json_encode(["success"=>true]);
}else{
    echo json_encode(["error"=>"Registration failed"]);
}
