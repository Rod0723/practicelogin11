<?php

include('db.php');

$errors = [];

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];
    $regAsAdmin = isset($_POST['check']);
    $securityQuestion = $_POST['question'];
    $securityAnswer = $_POST['questionInput'];

    if (empty($username)) {
        $errors[] = "Username is required";
    } else if (strlen($username) < 8) {
        $errors[] = "Username must be 8 characters or more";
    }

    $usernamePattern = '/^(?=.*[\S])(?=.*[\s]).+$/';

    if (preg_match($usernamePattern, $username)) {
        $errors[] = "Username must not have white space";
    }

    // " ynzon salas "
    $result = mysqli_query($conn, "SELECT username FROM users WHERE username = '$username'");

    if (mysqli_fetch_assoc($result)) {
        $errors[] = "Username already exist";
    }

    if ($password != $confirmPassword) {
        $errors[] = "Password did not match";
    }
    if (empty($password) || empty($confirmPassword)) {
        $errors[] = "Please provide a passsword";
    }
    $pattern = '/^(?=.*[A-Z])(?=.*[a-z])(?=.*[\W_]).+$/';

    if (!preg_match($pattern, $password)) {
        $errors[] = "password must contain lower, upper case and special characters";
    }

    if (strlen($password) < 8) {
        $errors[] = "password must be 8 or more characters long";
    }

    $passwordHash = password_hash($password, PASSWORD_BCRYPT);
    $answerHash = password_hash($securityAnswer, PASSWORD_BCRYPT);
    if (empty($errors)) {
        if ($regAsAdmin) {
            mysqli_query(
                $conn, "INSERT INTO `users` (`username`, `password`, `question`, `answer`, `is_admin`) VALUES ('$username', '$passwordHash', '$securityQuestion', '$answerHash', 1)"
            );
        } else {
            mysqli_query(
                $conn, "INSERT INTO `users` (`username`, `password`, `question`, `answer`, `is_admin`) VALUES ('$username', '$passwordHash', '$securityQuestion', '$answerHash', 0)"
            );
        }
        echo "Registered Successfully";
    }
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
        <label for="confirm_password">Confirm Password:</label>
        <input type="password" name="confirm_password">
        <br><br>
        <label for="question">Security Question: </label>
        <select name="question">
            <option value="pets">What is my pet's name</option>
            <option value="mothersFavFood">What is my mother's favorite food</option>
            <option value="favoriteSport">What is my favorite sport</option>
        </select> <br><br>
        <label for="questionInput">Answer: </label>
        <input type="text" name="questionInput" value="<?php echo (isset($_POST['questionInput'])) ? $_POST['questionInput'] : ""; ?>">
        <br><br> 
        <input type="checkbox" name="check">
        <label for="checkBox">Register as admin</label>
        <br><br>
        <button type="submit">Register</button>
    </form>
    <br><br>
    <a href="login.php">Login</a>
    <?php

    foreach ($errors as $error) {
        echo $error . "<br>";
    }

    ?>
</body>

</html>