<?php
require_once('connection.php');


$first_name = $_POST['first_name'];
$last_name = $_POST['last_name'];
$dob = $_POST['dob'];
$gender = $_POST['gender'];
$mobile_no = $_POST['mobile_no'];
$email = $_POST['email'];
$course = $_POST['course'];

// print_r($_POST);

if(empty($first_name) || empty($last_name) || empty($dob) || empty($gender) || empty($mobile_no) || empty($email) || empty($course)) {
    echo "All fields are required";
    exit;
}


$sql = "INSERT INTO student(first_name, last_name, dob, gender, mobile_no, email, course)
 VALUES('$first_name', '$last_name', '$dob', '$gender', '$mobile_no', '$email', '$course')";

$query = mysqli_query($conn, $sql);
if($query) {
    header("Location: index.php");
    echo "Data Inserted Successfully";
} else {
    echo "Faild to Insert Data!";
}



// echo "First Name: " . $first_name . "<br>";
// echo "Last Name: " . $last_name . "<br>";
// echo "Date of Birth: " . $dob . "<br>";
// echo "Gender: " . $gender . "<br>";
// echo "Mobile No: " . $mobile_no . "<br>";
// echo "Email: " . $email . "<br>";
// echo "Course: " . $course . "<br>";
?>