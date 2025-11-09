<?php
// --- Delete Event API (Admin Only) ---
// This file allows an admin to delete an existing event.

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
    echo json_encode(['success' => false, 'message' => 'You do not have permission to delete events.']);
    exit();
}

// 3. Get the JSON data from the request
$input = json_decode(file_get_contents('php://input'), true);

// 4. Validate the input
if (empty($input['event_id'])) {
    http_response_code(400); // Bad Request
    echo json_encode(['success' => false, 'message' => 'Event ID is required.']);
    exit();
}

// 5. Sanitize and assign variables
$event_id = (int)$input['event_id'];

// 6. Prepare the SQL DELETE statement
$sql = "DELETE FROM events WHERE event_id = ?";
$stmt = $conn->prepare($sql);

if ($stmt) {
    // 7. Bind the parameter
    $stmt->bind_param("i", $event_id);
    
    // 8. Execute the statement
    if ($stmt->execute()) {
        // 9. Check if any row was actually deleted
        if ($stmt->affected_rows > 0) {
            echo json_encode(['success' => true, 'message' => 'Event deleted successfully.']);
        } else {
            // No row was deleted (e.g., event_id not found)
            echo json_encode(['success' => false, 'message' => 'Event not found.']);
        }
    } else {
        // SQL execution failed
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Failed to delete event: ' . $stmt->error]);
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
