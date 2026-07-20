<?php

$server = "localhost";
$user = "root";
$password = "";
$dbname = "first_db";

$conn = mysqli_connect($server, $user, $password, $dbname);

if(!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

?>