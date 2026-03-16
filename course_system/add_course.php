<?php
include 'db.php';

$user_id = 1; 

$course_id = $_POST['course_id'];

$sql = "INSERT INTO registrations (user_id,course_id)
VALUES ('$user_id','$course_id')";

$conn->query($sql);

header("Location: my_classes.php");
?>