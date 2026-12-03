<?php
session_start();
include('db.php');

$errors = [];

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];


    if (empty($username)) {
        $errors[] = "Username is required";
    }


    $result = mysqli_query($conn, "SELECT * FROM `users` WHERE `username` = '$username'");
    $user = mysqli_fetch_assoc($result);
    $_SESSION['is_admin'] = $user['is_admin'];
    if (empty($errors)) {
        if ($user) {
            if ($user['disable'] == 1) {
                $errors[] = "Account is disabled";
            } elseif (password_verify($password, $user['password'])) {
                $_SESSION['username'] = $user['username'];
                header("Location: dashboard.php");
                exit();
            } else {
                echo "Invalid Credentials";
            }
        } 
    }

exit();
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form method="POST">
        <label for="username">Username:</label>
        <input type="text" name="username" value="<?php echo (isset($_POST['username'])) ? $_POST['username'] : ""; ?>">
        <br><br>
        <label for="password">Password:</label>
        <input type="password" name="password">
        <br><br>
        <button type="submit">Login</button>
    </form>
    <br><br>
    <a href="register.php">Register</a> | <a href="forgot_password.php">Forget Password</a>
        <br><br>
    <?php
        foreach ($errors as $error) {
            echo $error . "<br>";
        }
    ?>
</body>

</html>