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
    $sql = "SELECT * FROM student";
    $query = mysqli_query($conn, $sql);
    $sn = 1;
    ?>
    <h3>Displaying Data</h3>
    <div>
        <button> <a href="form.php">Add New Data</a> </button>
    </div>
    <table border="1" cellspacting="0" width="100%">
        <tr>
            <th>S.N</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Email</th>
            <th>Mobile No</th>
            <th>Date of Birth</th>
            <th>Gender</th>
            <th>Course</th>
            <th>Action</th>
        </tr>

        <?php
        if (mysqli_num_rows($query) > 0) {
            while ($row = mysqli_fetch_array($query)) {
        ?>
                <tr>
                    <td><?php echo $sn++; ?></td>
                    <td><?php echo $row['first_name'] ?></td>
                    <td><?php echo $row['last_name'] ?></td>
                    <td><?php echo $row['email'] ?></td>
                    <td><?php echo $row['mobile_no'] ?></td>
                    <td><?php echo $row['dob'] ?></td>
                    <td><?php echo $row['gender'] ?></td>
                    <td><?php echo $row['course'] ?></td>
                    <td>
                        <button> <a href="edit.php?id=<?php echo $row['id']?>">Modify</a> </button>
                        <form action="delete.php" method="post" onsubmit="return confirm('Are you sure?')">
                            <input type="hidden" name="id" value="<?php echo $row['id'] ?>">
                            <input type="submit" value="Delete">
                        </form>
                    </td>
                </tr>
        <?php
            }
        }
        ?>
    </table>
</body>

</html>