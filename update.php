<?php
include 'db.php';

$id = $_POST['id'];
$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$course = $_POST['course'];

$sql = "UPDATE student SET
name='$name',
email='$email',
phone='$phone',
course='$course'
WHERE id=$id";

mysqli_query($conn, $sql);

echo "Student updated successfully!";

echo "<br><a href='display.php'>View Students</a>";
?>
