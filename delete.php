<?php
require_once "connection.php";

$id = $_POST['id'];
$sql = "DELETE FROM student WHERE id = $id";
$query = mysqli_query($conn, $sql);
if ($query) {
    header("Location: index.php");
} else {
    echo "Failed";
}
