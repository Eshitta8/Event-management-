<?php
// --- Logout API ---
// This file logs the user out by destroying their session.

// 1. Include the database connection
// This is essential to start the session (session_start())
include 'db_connect.php';

// 2. Unset all session variables
$_SESSION = [];

// 3. Destroy the session
// This removes the session data from the server
session_destroy();

// 4. Send a success response
// We don't need to close $conn here, as db_connect.php doesn't
// need to stay open just for a session destroy.
// But we *do* need the headers from db_connect.php.
echo json_encode(['success' => true, 'message' => 'Logged out successfully.']);

?>
