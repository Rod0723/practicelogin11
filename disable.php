<?php
    session_start();
    include('db.php');

    if (isset($_SESSION['username'])) {
        $username = $_SESSION['username'];
        mysqli_query($conn, "UPDATE `users` SET `disable`='1' WHERE `username`='$username'");
    }

    header("Location: login.php");
    exit();
?>