<?php
// --- Add Event API (Admin Only) ---
// This file allows an admin to add a new event.

// 1. Include the database connection
include 'db_connect.php';

// 2. Check if the user is logged in AND is an admin
if (!isset($_SESSION['user_id'])) {
    http_response_code(401); // Unauthorized
    echo json_encode(['success' => false, 'message' => 'You must be logged in to perform this action.']);
    exit();
}

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403); // Forbidden
    echo json_encode(['success' => false, 'message' => 'You do not have permission to add events.']);
    exit();
}

// 3. Get the JSON data from the request
$input = json_decode(file_get_contents('php://input'), true);

// 4. Validate the input (basic validation)
if (empty($input['title']) || empty($input['description']) || empty($input['event_date']) || empty($input['location']) || empty($input['capacity'])) {
    http_response_code(400); // Bad Request
    echo json_encode(['success' => false, 'message' => 'All fields (title, description, event_date, location, capacity) are required.']);
    exit();
}

// 5. Sanitize and assign variables
$title = $input['title'];
$description = $input['description'];
$event_date = $input['event_date'];
$location = $input['location'];
$capacity = (int)$input['capacity']; // Ensure capacity is an integer

// 6. Prepare the SQL INSERT statement
$sql = "INSERT INTO events (title, description, event_date, location, capacity, booked) VALUES (?, ?, ?, ?, ?, 0)";

$stmt = $conn->prepare($sql);

if ($stmt) {
    // 7. Bind the parameters
    // s = string, i = integer
    $stmt->bind_param("ssssi", $title, $description, $event_date, $location, $capacity);
    
    // 8. Execute the statement
    if ($stmt->execute()) {
        // 9. Send a success response
        echo json_encode([
            'success' => true,
            'message' => 'Event added successfully.',
            'event_id' => $conn->insert_id // Send back the ID of the new event
        ]);
    } else {
        // SQL execution failed
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Failed to add event: ' . $stmt->error]);
    }
    
    // 10. Close the statement
    $stmt->close();
    
} else {
    // SQL preparation failed
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'SQL statement failed: ' . $conn->error]);
}

// 11. Close the connection
$conn->close();

?>
