<?php
include "db.php";

$id = $_GET['id'];

/* Fetch existing data (SELECT is safe here) */
$stmt = mysqli_prepare($conn, "SELECT * FROM students WHERE id=?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);

/* Update using prepared statement */
if (isset($_POST['update'])) {

    $name   = trim($_POST['name']);
    $email  = trim($_POST['email']);
    $course = trim($_POST['course']);

    $stmt = mysqli_prepare(
        $conn,
        "UPDATE students SET name=?, email=?, course=? WHERE id=?"
    );

    mysqli_stmt_bind_param($stmt, "sssi", $name, $email, $course, $id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: read.php");
        exit();
    } else {
        echo "Update failed";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
</head>
<body>

<h2>Edit Student</h2>

<form method="POST">
    <label>Full Name</label><br>
    <input type="text" name="name" value="<?= $row['name'] ?>" required><br><br>

    <label>Email</label><br>
    <input type="email" name="email" value="<?= $row['email'] ?>" required><br><br>

    <label>Course</label><br>
    <input type="text" name="course" value="<?= $row['course'] ?>" required><br><br>

    <button type="submit" name="update">Update</button>
</form>

<br>
<a href="read.php">Back</a>

</body>
</html>
