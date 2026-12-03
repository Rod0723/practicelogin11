<?php

$username = "root";
$hostname = "localhost";
$dbpassword = "";
$dbname = "login_db";

$conn = mysqli_connect($hostname, $username, $dbpassword, $dbname);

if (!$conn) {
    exit('Database connection failed.');
}

?>