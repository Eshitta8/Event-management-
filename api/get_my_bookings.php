<?php
// --- Get My Bookings API ---
// This file fetches all events a logged-in user has booked.

// 1. Include the database connection
// This also starts the session and gives us access to $_SESSION
include 'db_connect.php';

// 2. Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401); // Unauthorized
    echo json_encode(['success' => false, 'message' => 'You must be logged in to see your bookings.']);
    exit();
}

// 3. Get the user_id from the session
$user_id = $_SESSION['user_id'];

// 4. Prepare the SQL query
// This is the core of this file. We are:
// - SELECTing columns from both the 'events' (e) and 'bookings' (b) tables.
// - JOINing them where their event_id matches.
// - FILTERing them WHERE the booking belongs to the logged-in user.
$sql = "SELECT 
            b.booking_id, 
            e.event_id, 
            e.title, 
            e.event_date, 
            e.location, 
            b.booking_date 
        FROM bookings AS b 
        JOIN events AS e ON b.event_id = e.event_id 
        WHERE b.user_id = ?";

$stmt = $conn->prepare($sql);

if ($stmt) {
    // 5. Bind the user_id to the '?' placeholder
    $stmt->bind_param("i", $user_id);
    
    // 6. Execute the query
    $stmt->execute();
    
    // 7. Get the result
    $result = $stmt->get_result();
    
    $bookings = [];
    while($row = $result->fetch_assoc()) {
        $bookings[] = $row;
    }
    
    // 8. Send the response
    echo json_encode([
        'success' => true,
        'message' => 'Bookings fetched successfully',
        'bookings' => $bookings
    ]);
    
    // 9. Close the statement
    $stmt->close();
    
} else {
    // SQL query preparation failed
    http_response_code(500);
    $response['success'] = false;
    $response['message'] = 'SQL statement failed: ' . $conn->error;
    echo json_encode($response);
}

// 10. Close the connection
$conn->close();

?>
