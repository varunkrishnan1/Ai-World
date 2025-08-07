<?php
include_once('connection.php');

if(isset($_POST['feedback']))
{
    $name = $_POST['name'];
    $username = $_POST['username'];
    $message = $_POST['message'];

    $sql = "INSERT INTO `tbl_feedback`(`name`, `username`, `message`) VALUES ('$name','$username','$message')";
    $result = mysqli_query($conn, $sql);
    if ($result) {
        echo "<script>
                alert('Feedback Sent Successfully');
                window.location.href='index.php';
              </script>";
    } else {
        die(mysqli_error($conn));
    }
}
?>
