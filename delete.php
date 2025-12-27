<?php
include "db.php";

$id = $_GET['id'];

$stmt = mysqli_prepare($conn, "DELETE FROM students WHERE id=?");
mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    header("Location: read.php");
    exit();
} else {
    echo "Delete failed";
}
?>


