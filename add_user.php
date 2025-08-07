<?php
include_once('connection.php');

if(isset($_POST['register'])) {
    $name = $_POST['name'];
    $username = $_POST['username'];
    $password = md5($_POST['password']); // Insecure, consider using password_hash() instead

    $sql = "INSERT INTO `tbl_user`(`name`, `username`, `password`) VALUES ('$name','$username','$password')";
    $result = mysqli_query($conn, $sql);

    if($result) {
        echo "<script>alert('User Added Successfully'); window.location='admin.php';</script>";
    } else {
        echo "<script>alert('Failed to add user');</script>";
        die(mysqli_error($conn));
    }
}
?>
