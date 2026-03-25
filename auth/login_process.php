<?php
session_start();
include('../config/db.php');

// Check if form submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get form data
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = md5($_POST['password']);

    // Query
    $sql = "SELECT * FROM admins WHERE username='$username' AND password='$password'";

    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {

        $row = mysqli_fetch_assoc($result);

        // Set session
        $_SESSION['admin'] = $row['username'];
        $_SESSION['admin_id'] = $row['id'];

        // Redirect
        header("Location: ../dashboard/index.php");
        exit();

    } else {
        header("Location: login.php?error=1");
        exit();
    }

} else {
    header("Location: login.php");
    exit();
}
?>