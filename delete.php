<?php
include('db.php');

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    $sql = "DELETE FROM student WHERE id = $id";

    if (mysqli_query($conn, $sql)) {
        echo "Student deleted successfully!";
        echo "<br><a href='display.php'>View Students</a>";
    } else {
        echo "Error deleting student: " . mysqli_error($conn);
    }
}
?>