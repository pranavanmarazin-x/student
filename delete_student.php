<?php
include 'db.php';

$id = $_GET['id'];

mysqli_query($connection, "DELETE FROM students WHERE student_id=$id");
header("Location: students.php");
exit(); 



?>