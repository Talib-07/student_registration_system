<?php
include 'db.php';

$name = $_POST['name'];
$email = $_POST['email'];
$course = $_POST['course'];

$query = "INSERT INTO students (name, email, course) 
          VALUES ('$name', '$email', '$course')";

if (mysqli_query($conn, $query)) {
    echo "success";
} else {
    echo mysqli_error($conn);
}
?>