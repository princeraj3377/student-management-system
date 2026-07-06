<?php

$conn = mysqli_connect("localhost", "root", "", "student_db");
if(!$conn) {
    die("Database connection failed: " );
}
$jsonData = file_get_contents('php://input');
$data = json_decode($jsonData, true);

// Process the data (e.g., insert into database)
// Example:
$name = $data['name'];
$email = $data['email'];
$phone = $data['phone'];


$sql = "INSERT INTO students (name, email, phone) VALUES ('$name', '$email', '$phone')";
if(mysqli_query($conn, $sql)) {
    echo "Data inserted successfully";
} else {
    echo "Error inserting data: ";
}


?>