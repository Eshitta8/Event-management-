<?php
// --- Book Event API ---
// This file allows a logged-in user to book an event.

// 1. Include the database connection
// This also starts the session and gives us access to $_SESSION
include 'db_connect.php';

// 2. Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401); // Unauthorized
    echo json_encode(['success' => false, 'message' => 'You must be logged in to book an event.']);
    exit();
}

// 3. Get the user_id from the session
$user_id = $_SESSION['user_id'];

// 4. Get the JSON data (which contains the event_id)
$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['event_id'])) {
    http_response_code(400); // Bad Request
    echo json_encode(['success' => false, 'message' => 'Event ID is required.']);
    exit();
}

$event_id = $input['event_id'];

// --- Start a Database Transaction ---
// A transaction ensures that ALL our queries succeed, or NONE of them do.
// This prevents booking an event if the 'booked' counter fails to update.
$conn->begin_transaction();

try {
    // 5. Check if event exists and is not full
    // We "LOCK IN SHARE MODE" to prevent other users from booking this
    // event at the exact same time, which could cause overbooking.
    $sql_check_event = "SELECT capacity, booked FROM events WHERE event_id = ? FOR UPDATE";
    $stmt_check = $conn->prepare($sql_check_event);
    $stmt_check->bind_param("i", $event_id);
    $stmt_check->execute();
    $result_event = $stmt_check->get_result();

    if ($result_event->num_rows == 0) {
        throw new Exception('Event not found.');
    }

    $event = $result_event->fetch_assoc();

    if ($event['booked'] >= $event['capacity']) {
        throw new Exception('This event is already full.');
    }
    $stmt_check->close();


    // 6. Check if user has already booked this event
    $sql_check_booking = "SELECT booking_id FROM bookings WHERE user_id = ? AND event_id = ?";
    $stmt_booking = $conn->prepare($sql_check_booking);
    $stmt_booking->bind_param("ii", $user_id, $event_id);
    $stmt_booking->execute();
    $result_booking = $stmt_booking->get_result();

    if ($result_booking->num_rows > 0) {
        throw new Exception('You have already booked this event.');
    }
    $stmt_booking->close();


    // 7. Insert the new booking
    $sql_insert = "INSERT INTO bookings (user_id, event_id, booking_date) VALUES (?, ?, NOW())";
    $stmt_insert = $conn->prepare($sql_insert);
    $stmt_insert->bind_param("ii", $user_id, $event_id);
    $stmt_insert->execute();
    $stmt_insert->close();


    // 8. Update the 'booked' count in the events table
    $sql_update = "UPDATE events SET booked = booked + 1 WHERE event_id = ?";
    $stmt_update = $conn->prepare($sql_update);
    $stmt_update->bind_param("i", $event_id);
    $stmt_update->execute();
    $stmt_update->close();


    // 9. If all queries were successful, commit the transaction
    $conn->commit();
    echo json_encode(['success' => true, 'message' => 'Event booked successfully!']);

} catch (Exception $e) {
    // 10. If any query failed, roll back the transaction
    $conn->rollback();
    http_response_code(400); // Bad Request (or appropriate error)
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

// 11. Close the connection
$conn->close();

?>
