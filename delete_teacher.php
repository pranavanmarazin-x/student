<?php
include 'db.php';

$id = $_GET['id'];

mysqli_query($connection, "DELETE FROM teachers WHERE teacher_id=$id");

header("Location: teachers.php");
exit();
?>
