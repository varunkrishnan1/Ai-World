<?php
// Include the connection.php file to establish a connection to the database
require_once 'connection.php';

// Query to select all feedbacks from the tbl_feedback table
$query = "SELECT * FROM tbl_feedback";

// Execute the query
$result = mysqli_query($conn, $query);

// Check if the query was successful
if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}

// Fetch the feedbacks from the result set
$feedbacks = array();
while ($row = mysqli_fetch_assoc($result)) {
    $feedbacks[] = $row;
}

// Close the database connection
mysqli_close($conn);

// Display the feedbacks
foreach ($feedbacks as $feedback) {
    echo "Feedback ID: " . $feedback['id'] . "<br>";
    echo "User ID: " . $feedback['username'] . "<br>";
    echo "Feedback: " . $feedback['message'] . "<br>";
}
?>