<?php
// --- Get All Events API ---
// This file fetches all events from the 'events' table.

// 1. Include the database connection
// This line brings in all the code from 'db_connect.php'
// (like the $conn variable and all the headers)
include 'db_connect.php';

// 2. Prepare the SQL query
// This is a simple query to select every column (*) from the 'events' table.
$sql = "SELECT event_id, title, description, event_date, location, capacity, booked FROM events";

// 3. Run the query
$result = $conn->query($sql);

// 4. Prepare the response
$response = []; // Create an empty array to hold our data

if ($result) {
    if ($result->num_rows > 0) {
        // 5. Loop through all the results
        $events = []; // Create an empty 'events' array
        while($row = $result->fetch_assoc()) {
            // Add each event (row) from the database into our $events array
            $events[] = $row;
        }
        
        // 6. Send a successful response with the data
        $response['success'] = true;
        $response['message'] = 'Events fetched successfully';
        $response['events'] = $events;
        echo json_encode($response);

    } else {
        // No events found in the database
        $response['success'] = true; // Still a success, just no data
        $response['message'] = 'No events found';
        $response['events'] = []; // Send an empty array
        echo json_encode($response);
    }
} else {
    // The SQL query itself failed
    http_response_code(500); // Internal Server Error
    $response['success'] = false;
    $response['message'] = 'SQL query failed: ' . $conn->error;
    echo json_encode($response);
}

// 7. Close the database connection
$conn->close();

?>

