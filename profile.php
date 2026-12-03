<?php
session_start();
include('db.php');

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$errors = [];
$success = "";

$username = $_SESSION['username'];
$result = mysqli_query($conn, "SELECT * FROM `users` WHERE `username` = '$username'");
$user = mysqli_fetch_assoc($result);

if (!$user) {
    session_destroy();
    header('Location: login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $address = trim($_POST['address']); // Bata Prk bato ambot ano na, bacolod


    if (empty($address)) {
        $errors[] = "Address is required";
    }

    if (empty($errors)) {
        mysqli_query(
            $conn,
            "UPDATE `users` SET `address` = '$address' WHERE `username` = '$username'"
        );

        // $user['address'] = trim($_POST['address']);
        $success = "Address updated successfully";
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>
</head>

<body>
    <h3>Edit Profile</h3>
    <form method="POST">
        <label for="address">Address:</label>
        <input type="text" name="address" value="">
        <br><br>
        <label for="phoneNum">Phone Number:</label>
        <input type="number" name="phoneNum" value="">
        <input type="hidden" name="id" value="<?php echo $user['id']; ?>">
        <br><br>
        <button type="submit">Update</button>
    </form>
    <br><br>
    <?php echo $user['address'] . "<br>"; ?> <a href="dashboard.php">Delete</a>
    <br><br>
    <a href="dashboard.php">Back to Dashboard</a>
    <?php

    if ($success) {
        echo $success;
    }

    foreach ($errors as $error) {
        echo $error . "<br>";
    }

    ?>
</body>

</html>