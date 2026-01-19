<?php
include 'db.php';

$id = $_POST['course_id'];
$course_name = $_POST['course_name'];
$duration = $_POST['duration'];
$teacher_id = $_POST['teacher_id'];

$sql = "UPDATE courses SET 
        course_name='$course_name',
        duration='$duration',
        teacher_id='$teacher_id'
        WHERE course_id=$id";

mysqli_query($connection, $sql);

header("Location: courses.php");
exit();
?>
