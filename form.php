<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>PHP Form Handling</h2>
    <form action="action.php" method="post">
        <label for="first_name">First Name: </label>
        <input type="text" name="first_name" id="first_name"> <br> <br>

        <label for="last_name">Last Name: </label>
        <input type="text" name="last_name" id="last_name"> <br> <br>

        <label for="mobile_no">Mobile No.:</label>
        <input type="number" name="mobile_no" id="mobile_no"> <br> <br>

        <label for="dob">Date of Birth: </label>
        <input type="date" name="dob" id="dob"> <br> <br>

        <label for="email">Email: </label>
        <input type="email" name="email" id="email"> <br> <br>

        <label for="gender">Gender: </label>
        <input type="radio" name="gender" value="Male"> Male
        <input type="radio" name="gender" value="Female"> Female   <br> <br>

        <label for="course">Select Course</label>
        <select name="course" id="course">
            <option value="">Select Course:</option>
            <option value="BCA">BCA</option>
            <option value="CSIT">CSIT</option>
            <option value="BITM">BITM</option>
        </select>  <br> <br>

        <button type="submit">Submit</button>
    </form>
</body>
</html>


<!-- // Methods -->
<!-- 1. GET - Shows data in URL

Data fetching



2. POST - Sending data in a secure way.

Data inserting -->