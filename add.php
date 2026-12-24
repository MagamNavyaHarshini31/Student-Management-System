<?php
$conn = mysqli_connect("localhost", "root", "", "student");

if (!$conn) {
    die("Connection failed");
}

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $course = $_POST['course'];

    $sql = "INSERT INTO student (name, email, phone, course)
    VALUES ('$name', '$email', '$phone', '$course')";

    mysqli_query($conn, $sql);

    echo "Student added successfully!";
}
?>

<h2>Add Student Details</h2>

<form method="POST">
    Name: <input type="text" name="name" required><br><br>
    Email: <input type="email" name="email" required><br><br>
    Phone: <input type="text" name="phone" required><br><br>
    Course: <input type="text" name="course" required><br><br>

    <input type="submit" name="submit" value="Add Student">
</form>