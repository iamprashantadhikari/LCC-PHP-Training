<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        require_once('connection.php');
        $id = $_GET['id'];
        $sql = "SELECT * FROM student WHERE id = $id";
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_array($result);

?>
    <h2>PHP Form Handling</h2>
    <form action="update.php?id=<?php echo $row['id'] ?>" method="post">
        <label for="first_name">First Name: </label>
        <input type="text" name="first_name" id="first_name" value="<?php echo $row['first_name'] ?>" > <br> <br>

        <label for="last_name">Last Name: </label>
        <input type="text" name="last_name" id="last_name" value="<?php echo $row['last_name'] ?>"> <br> <br>

        <label for="mobile_no">Mobile No.:</label>
        <input type="number" name="mobile_no" id="mobile_no" value="<?php echo $row['mobile_no'] ?>"> <br> <br>

        <label for="dob">Date of Birth: </label>
        <input type="date" name="dob" id="dob" value="<?php echo $row['dob'] ?>"> <br> <br>

        <label for="email">Email: </label>
        <input type="email" name="email" id="email" value="<?php echo $row['email'] ?>"> <br> <br>

        <label for="gender">Gender: </label>
        <input type="radio" name="gender" value="Male" <?php if($row['gender'] == "Male") echo "checked"  ?>> Male
        <input type="radio" name="gender" value="Female" <?php if($row['gender'] == "Female") echo "checked"  ?> > Female   <br> <br>

        <label for="course">Select Course</label>
        <select name="course" id="course">
            <option value="">Select Course:</option>
            <option value="BCA" <?php if($row['course'] == "BCA") echo "selected"  ?>>BCA</option>
            <option value="CSIT" <?php if($row['course'] == "CSIT") echo "selected"  ?>>CSIT</option>
            <option value="BITM"   <?php if($row['course'] == "BITM") echo "selected"  ?>>BITM</option>
        </select>  <br> <br>

        <button type="submit">Modify</button>
    </form>
</body>
</html>
