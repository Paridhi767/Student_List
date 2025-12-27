<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "school_db";

$conn = mysqli_connect($servername,$username,$password,$database);

if (!$conn){
die("connection error:" . mysqli_connect_error());
}
echo "Database connected successfully.";

?>