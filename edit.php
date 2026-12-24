<?php
include 'db.php';

$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM student WHERE id=$id");
$row = mysqli_fetch_assoc($result);
?>

<h2>Update Student Details</h2>

<form action="update.php" method="POST">

<input type="hidden" name="id" value="<?php echo $row['id']; ?>">

Name:
<input type="text" name="name" value="<?php echo $row['name']; ?>"><br><br>

Email:
<input type="email" name="email" value="<?php echo $row['email']; ?>"><br><br>

Phone:
<input type="text" name="phone" value="<?php echo $row['phone']; ?>"><br><br>

Course:
<input type="text" name="course" value="<?php echo $row['course']; ?>"><br><br>

<input type="submit" value="Update Student">

</form>