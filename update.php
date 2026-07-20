<?php
require_once('connection.php');

$id = $_GET['id'];
if(!isset($id)) {
    echo "Invalid Request";
    exit;
}

$first_name = $_POST['first_name'];
$last_name = $_POST['last_name'];
$dob = $_POST['dob'];
$gender = $_POST['gender'];
$mobile_no = $_POST['mobile_no'];
$email = $_POST['email'];
$course = $_POST['course'];


if(empty($first_name) || empty($last_name) || empty($dob) || empty($gender) || empty($mobile_no) || empty($email) || empty($course)) {
    echo "All fields are required";
    exit;
}


$sql = "UPDATE student SET first_name = '$first_name', last_name = '$last_name', dob = '$dob', gender = '$gender', mobile_no = '$mobile_no', email = '$email', course = '$course' WHERE id = $id";

$query = mysqli_query($conn, $sql);
if($query) {
    header("Location: index.php");
} else {
    echo "Faild to Update Data!";
}


?>