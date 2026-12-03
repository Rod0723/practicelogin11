<?php
    session_start();
    include('db.php');

    $errors = [];

    if ($_SERVER['REQUEST_METHOD'] == 'POST'){
        if (isset($_POST['submit'])) {
            $username = $_POST['username'];
            $securityAnswer = $_POST['questionInput'];
            $securityQuestion = $_POST['question'];

            if (empty($username)) {
            $errors[] = "Username is required";
            } else if (strlen($username) < 8) {
                $errors[] = "Username must be 8 characters or more";
            }

            $result = mysqli_query($conn, "SELECT * FROM `users` WHERE `username` = '$username'");
            $user = mysqli_fetch_assoc($result);

            if ($user) {
                if (password_verify($securityAnswer, $user['answer'])) {
                    $_SESSION['username'] = $user['username'];
                }
                else{
                    echo "Wrong Information";
                }
            } else {
                $errors[] = "Username not found";
            }
        }
        if (isset($_POST['reset'])) {  
            $newPassword = $_POST['new_password'];
            $confirmPassword = $_POST['confirm_password'];

            $passwordHash = password_hash($confirmPassword, PASSWORD_BCRYPT);
            $username = $_SESSION['username'];
            if ($newPassword != $confirmPassword){
                $errors[] = "Password must match";
            }

            if (empty($errors)) {
                mysqli_query (
                    $conn, "UPDATE `users` SET `password`='$passwordHash' WHERE `username` = '$username'"
                );
            }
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
        <label for="question">Security Question: </label>
        <select name="question">
            <option value="pets">What is my pet's name</option>
            <option value="mothersFavFood">What is my mother's favorite food</option>
            <option value="favoriteSport">What is my favorite sport</option>
        </select> <br><br>
        <label for="questionInput">Answer: </label>
        <input type="text" name="questionInput" value="<?php echo (isset($_POST['questionInput'])) ? $_POST['questionInput'] : ""; ?>">
        <br><br> 
        <button name="submit">Submit</button>
    </form>
    <br><br>

    <?php
        if (isset($_POST['submit'])) {
    ?>
        <form method='POST' >
            <label for="new_password">New Password:</label>
            <input type="password" name="new_password">
            <br><br>
            <label for="confirm_password">Confirm Password:</label>
            <input type="password" name="confirm_password">
            <br><br>
            <button name="reset">Reset</button>
            <br>
        </form>
    <?php
        }

        foreach ($errors as $error) {
            echo $error . "<br>";
        }
    ?>

    <a href="login.php">Log in</a>

</body>

</html>