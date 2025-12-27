<?php
include "db.php";

if (isset($_POST['submit'])) {

    $name   = trim($_POST['name']);
    $email  = trim($_POST['email']);
    $course = trim($_POST['course']);

    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO students (name, email, course) VALUES (?, ?, ?)"
    );

    mysqli_stmt_bind_param($stmt, "sss", $name, $email, $course);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: read.php");
        exit();
    } else {
        echo "Insert failed";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>

    <style>
        #form-box{
       
         border: 1px solid skyblue;
         background: lightskyblue;
         width: 300px;
        height: 300px;
        text-align: center;
        border-radius: 30px;
        margin-left: 585px;
        }

        form{
            margin-top: 45px;

        }

        button{
            background-color: lightgreen;
            border-radius: 10px;
        }

        a{
            margin-left: 600px;
        }

        h2{
            margin-left: 650px;
        }
    </style>
</head>
<body>

<h2>Add New Student</h2>

<div id="form-box">
<form method="POST">
    <label id="name">Full Name</label><br>
    <input type="text" name="name" required><br><br>

    <label>Email</label><br>
    <input type="email" name="email" required><br><br>

    <label>Course</label><br>
    <input type="text" name="course" required><br><br>

    <button type="submit" name="submit">Submit</button>
</form>
</div>
<br>
<a href="read.php">View Students</a>

</body>
</html>

