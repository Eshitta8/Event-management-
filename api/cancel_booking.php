<?php
// --- Cancel Booking API ---
// This file allows a logged-in user to cancel their booking.

// 1. Include the database connection
include 'db_connect.php';

// 2. Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401); // Unauthorized
    echo json_encode(['success' => false, 'message' => 'You must be logged in to cancel a booking.']);
    exit();
}

// 3. Get the user_id from the session
$user_id = $_SESSION['user_id'];

// 4. Get the JSON data (which contains the booking_id)
$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['booking_id'])) {
    http_response_code(400); // Bad Request
    echo json_encode(['success' => false, 'message' => 'Booking ID is required.']);
    exit();
}

$booking_id = $input['booking_id'];

// --- Start a Database Transaction ---
// Ensures we either delete the booking AND update the count, or do nothing.
$conn->begin_transaction();

try {
    // 5. Find the booking and verify it belongs to this user
    // We also get the event_id so we know which event to update.
    // We lock the row for update to prevent other actions on it.
    $sql_check = "SELECT event_id FROM bookings WHERE booking_id = ? AND user_id = ? FOR UPDATE";
    $stmt_check = $conn->prepare($sql_check);
    $stmt_check->bind_param("ii", $booking_id, $user_id);
    $stmt_check->execute();
    $result = $stmt_check->get_result();

    if ($result->num_rows == 0) {
        // Booking not found, or it doesn't belong to this user
        throw new Exception('Booking not found or you do not have permission to cancel it.');
    }

    // Get the event_id from the booking
    $booking = $result->fetch_assoc();
    $event_id = $booking['event_id'];
    $stmt_check->close();


    // 6. Delete the booking
    $sql_delete = "DELETE FROM bookings WHERE booking_id = ?";
    $stmt_delete = $conn->prepare($sql_delete);
    $stmt_delete->bind_param("i", $booking_id);
    $stmt_delete->execute();
    $stmt_delete->close();


    // 7. Update the 'booked' count in the events table
    // We also lock the event row to be safe.
    $sql_update = "UPDATE events SET booked = booked - 1 WHERE event_id = ? AND booked > 0";
    $stmt_update = $conn->prepare($sql_update);
    $stmt_update->bind_param("i", $event_id);
    $stmt_update->execute();
    $stmt_update->close();


    // 8. If all queries were successful, commit the transaction
    $conn->commit();
    echo json_encode(['success' => true, 'message' => 'Booking cancelled successfully.']);

} catch (Exception $e) {
    // 9. If any query failed, roll back the transaction
    $conn->rollback();
    http_response_code(400); // Bad Request (or appropriate error)
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

// 10. Close the connection
$conn->close();

?>
