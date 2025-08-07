<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="refresh" content="2;url=admin.php">
    <title>Delete User</title>
    <script>
        window.onload = function() {
            alert("User Deleted Successfully!");
            window.location.href = "admin.php";
        };
    </script>
</head>
<body>
<?php
    // Include database connection
    require_once 'connection.php';

    // Get user ID from URL parameter
    $id = $_GET['id'];

    // Query to delete user
    $sql = "DELETE FROM tbl_user WHERE id = '$id'";
    $result = mysqli_query($conn, $sql);

    // Check if deletion was successful
    if ($result) {
        // Redirects after 2 seconds
        echo "";
    } else {
        echo "Error deleting user: " . mysqli_error($conn);
    }
?>
</body>
</html>
