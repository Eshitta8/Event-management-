<?php
session_start(); // Starts the session to remember logged-in users
// --- Database Connection ---
// This file connects to your MySQL database.
// All other API files will include this file.

// --- CORS Headers ---
// These headers are ESSENTIAL for allowing your index.html file
// (running on file:// or http://localhost) to fetch data from this API.
// Without them, the browser will block the request due to security rules.
header("Access-Control-Allow-Origin: *"); // Allows all origins
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS"); // Allows common methods
header("Access-Control-Allow-Headers: Content-Type, Authorization"); // Allows common headers

// Handle OPTIONS request (pre-flight request for CORS)
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

// --- Connection Details ---
// These are the default details for XAMPP
$servername = "127.0.0.1"; // or "localhost"
$username = "root";       // default XAMPP username
$password = "root"; // <-- I have added your password here
$dbname = "event_system_db"; // The database you created

// --- Create connection ---
$conn = new mysqli($servername, $username, $password, $dbname);

// --- Check connection ---
if ($conn->connect_error) {
    // If connection fails, stop and send a JSON error message
    header('Content-Type: application/json');
    http_response_code(500); // Internal Server Error
    echo json_encode([
        'success' => false,
        'message' => 'Database connection failed: ' . $conn->connect_error
    ]);
    die(); // Stop script execution
}

// --- Set character set ---
// This ensures that text (like event titles) is handled correctly
$conn->set_charset("utf8");

// --- Set Content-Type for all API responses ---
// We tell the browser that all our responses will be in JSON format.
header('Content-Type: application/json');

// --- No output from this file ---
// This file is just for including. It doesn't output anything itself.
// The "echo" commands will only happen in other files.

?>

