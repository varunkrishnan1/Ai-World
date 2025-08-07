<?php
session_start();
include_once('connection.php');

if(isset($_POST['reset'])) {
    $username = $_POST['username'];
    $password = md5($_POST['password']); // Using MD5 hashing
    $confirm_password = md5($_POST['confirm_password']); // Hash confirm password too for comparison

    // Check if passwords match before updating
    if($password !== $confirm_password) {
        echo "<script>
                alert('Passwords do not match!');
                window.location.href='forgot.php';
              </script>";
        exit();
    }

    // Check if username exists in tbl_user
    $check_query = "SELECT * FROM tbl_user WHERE username = ?";
    $check_stmt = $conn->prepare($check_query);
    $check_stmt->bind_param("s", $username);
    $check_stmt->execute();
    $result = $check_stmt->get_result();

    if($result->num_rows > 0) {
        // Update with MD5 hashed password
        $update_query = "UPDATE tbl_user SET password = ? WHERE username = ?";
        $update_stmt = $conn->prepare($update_query);
        $update_stmt->bind_param("ss", $password, $username);
        
        if($update_stmt->execute()) {
            echo "<script>
                    alert('Password updated successfully!');
                    window.location.href='index1.php';
                  </script>";
        } else {
            echo "<script>
                    alert('Error updating password!');
                    window.location.href='forgot.php';
                  </script>";
        }
    } else {
        echo "<script>
                alert('Email address not found!');
                window.location.href='forgot.php';
              </script>";
    }
}
?> 