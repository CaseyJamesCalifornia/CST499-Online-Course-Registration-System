<?php
include 'db.php';

$id = $_GET['id'];

$sql = "DELETE FROM registrations WHERE id='$id'";

$conn->query($sql);

header("Location: my_classes.php");
?>