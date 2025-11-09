<?php
// --- Login API (Upgraded for Hashed Passwords) ---

include 'db_connect.php'; // Gives us $conn and session_start()

// 1. Get the JSON data sent from the JavaScript
$data = json_decode(file_get_contents('php://input'), true);

$username = $data['username'] ?? '';
$password = $data['password'] ?? '';

// 2. Validate input
if (empty($username) || empty($password)) {
    http_response_code(400); // Bad Request
    echo json_encode(['success' => false, 'message' => 'Username and password are required.']);
    exit;
}

// 3. Prepare and execute the query to find the user
// We select the hash to verify it
$sql = "SELECT user_id, username, password_hash, role FROM users WHERE username = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'SQL prepare failed: ' . $conn->error]);
    exit;
}

$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

// 4. Check if user exists
if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();
    
    // 5. UPGRADE: Verify the hashed password
    // This securely compares the user's input password with the hash in the database
    if (password_verify($password, $user['password_hash'])) {
        
        // 6. Password is correct! Create the session.
        session_regenerate_id(true); // Protect against session fixation
        
        // 7. Store user info in the session
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        
        // 8. Send user data back to the frontend (except the hash)
        $user_data_for_frontend = [
            'user_id' => $user['user_id'],
            'username' => $user['username'],
            'role' => $user['role']
        ];
        
        echo json_encode(['success' => true, 'message' => 'Login successful', 'user' => $user_data_for_frontend]);
        
    } else {
        // 9. Invalid password
        http_response_code(401); // Unauthorized
        echo json_encode(['success' => false, 'message' => 'Invalid username or password.']);
    }
    
} else {
    // 10. User not found
    http_response_code(401); // Unauthorized
    echo json_encode(['success' => false, 'message' => 'Invalid username or password.']);
}

$stmt->close();
$conn->close();
?>

