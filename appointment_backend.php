<?php

$host = "localhost";
$dbname = "greenlife";
$username = "root"; 
$password = "";     

$conn = new mysqli($host, $username, $password, $dbname);


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$service = $_POST['service'];
$therapist = $_POST['therapist-card'];
$date = $_POST['date'];
$message = $_POST['message'];


$sql = "INSERT INTO appointments (name, email, phone, service, therapist, appointment_date, message)
        VALUES (?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sssssss", $name, $email, $phone, $service, $therapist, $date, $message);

if ($stmt->execute()) {
    echo "<script>alert('Appointment booked successfully!'); window.location.href='appointment.html';</script>";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
