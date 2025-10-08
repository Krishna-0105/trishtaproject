<?php
include 'db_connect.php';

$name = mysqli_real_escape_string($conn, $_POST['name']);
$age = mysqli_real_escape_string($conn, $_POST['age']);
$dob = mysqli_real_escape_string($conn, $_POST['dob']);
$education = mysqli_real_escape_string($conn, $_POST['education']);
$profession = mysqli_real_escape_string($conn, $_POST['profession']);
$reason = mysqli_real_escape_string($conn, $_POST['reason']);

$sql = "INSERT INTO enrollments (name, age, dob, education, profession, reason) 
        VALUES ('$name', '$age', '$dob', '$education', '$profession', '$reason')";

if ($conn->query($sql) === TRUE) {
    echo "Enrollment submitted successfully!";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
