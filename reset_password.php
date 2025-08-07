<?php
session_start();
include_once('connection.php');

// Ensure the user is logged in
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}

$message = '';

// Check if form has been submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $new_password = $_POST['password'];

    // Hash the new password
    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

    // Update the password in the database for the logged-in user
    $stmt = $conn->prepare("UPDATE tbl_user SET password = ? WHERE username = ?");
    $stmt->bind_param("ss", $hashed_password, $_SESSION['username']);

    // Execute the statement and check for success
    if ($stmt->execute()) {
        $message = "Password updated successfully.";
    } else {
        $message = "Error updating password. Please try again.";
    }

    $stmt->close();
    $conn->close();
}
?>

<!doctype html>
<html lang="en">

<head>
  <title>Reset Password</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-iYQeCzEYFbKjA/T2uDLTpkwGzCiq6soy8tYaI1GyVh/UjpbCx/TYkiZhlZB6+fzT" crossorigin="anonymous">
</head>

<body>
  <div class="container mt-5">
    <h3>Reset Password</h3>
    <?php if ($message): ?>
      <div class="alert alert-info"><?= $message ?></div>
    <?php endif; ?>
    <form method="POST" action="">
      <div class="form-group">
        <label for="password">New Password</label>
        <input type="password" class="form-control" id="password" name="password" required>
      </div>
      <button type="submit" class="btn btn-primary mt-3">Update Password</button>
    </form>
    <a href="welcome.php" class="btn btn-secondary mt-3">Back to Welcome</a>
  </div>
</body>

</html>
