<?php
include "db.php";
$id = $_GET['id'];
mysqli_query($connection,"DELETE FROM enroll WHERE enroll_id=$id");
header("Location: enroll.php");
?>
