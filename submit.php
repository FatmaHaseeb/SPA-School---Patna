<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "school");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form data
$name = $_POST['name'];
$day = $_POST['day'];
$month = $_POST['month'];
$year = $_POST['year'];
$dob = $day . "-" . $month . "-" . $year;

$student_class = $_POST['student_class'];
$phone = $_POST['phone'];
$address = $_POST['address'];
$message = $_POST['message'];

// Insert into database
$sql = "INSERT INTO enquiry (name, dob, student_class, phone, address, message)
        VALUES ('$name', '$dob', '$student_class', '$phone', '$address', '$message')";

if ($conn->query($sql) === TRUE) {
    echo "<h2 style='color:green;text-align:center;'>Form Submitted Successfully!</h2>";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>
