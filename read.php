<?php
include "db.php";

$sql = "SELECT * FROM students";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student List</title>

    <style>
        h2{
            /*margin-left: 700px;*/
        }

        #table{
            /*margin-left: 330px;*/
            background-color: lightskyblue;
            width: 900px;
        }

        .action-col {
           width: 120px;    
           text-align: center;
        }

        #add{
            /*margin-left: 330px;*/
        }

    </style>
</head>
<body>

<h2>All Students</h2>

<table border="1" cellpadding="20" id="table">
    <tr>
        <th>id</th>
        <th>name</th>
        <th>email</th>
        <th>course</th>
        <th class="action-col">action</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['name'] ?></td>
            <td><?= $row['email'] ?></td>
            <td><?= $row['course'] ?></td>
            <td class="action-col">
                <a href="update.php?id=<?= $row['id'] ?>">Edit</a> |
                <a href="delete.php?id=<?= $row['id'] ?>"
                   onclick="return confirm('Are you sure?')">Delete</a>
            </td>
        </tr>
    <?php } ?>

</table>

<br>
<a href="create.php" id="add">Add New Student</a>

</body>
</html>
