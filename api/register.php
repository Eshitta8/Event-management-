<?php
include 'db_connect.php';

$data = json_decode(file_get_contents('php://input'), true);
$username = trim($data['username'] ?? '');
$email = trim($data['email'] ?? '');
$password = $data['password'] ?? '';

if (!$username || !$email || !$password) {
    echo json_encode(['success' => false, 'message' => 'Please fill all fields']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Invalid email']);
    exit;
}

if (strlen($password) < 6) {
    echo json_encode(['success' => false, 'message' => 'Password too short']);
    exit;
}

$check = $conn->prepare("SELECT 1 FROM users WHERE username=? OR email=?");
$check->bind_param("ss", $username, $email);
$check->execute();

if ($check->get_result()->num_rows > 0) {
    echo json_encode(['success' => false, 'message' => 'User already exists']);
    exit;
}

$hash = password_hash($password, PASSWORD_DEFAULT);
$insert = $conn->prepare("INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)");
$insert->bind_param("sss", $username, $email, $hash);

$success = $insert->execute();
echo json_encode([
    'success' => $success,
    'message' => $success ? 'Welcome! Registration complete!' : 'Registration failed'
]);
?>