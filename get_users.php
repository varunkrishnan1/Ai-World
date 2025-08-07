<?php
include_once('connection.php');

// Fetch all users
$sql = "SELECT id, name, username FROM tbl_user";
$result = mysqli_query($conn, $sql);

$userid = [];
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $userid[] = [
            'id' => $row['id'],
            'name' => $row['name'],
            'email' => $row['username']
        ];
    }
}

// Return users as JSON
header('Content-Type: application/json');
echo json_encode(['users' => $userid]);
?>
