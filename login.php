<?php
session_start();


$conn = new mysqli("localhost", "root", "", "greenlife");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


$email = trim($_POST['email']);
$password = $_POST['password'];


$sql = "SELECT id, name, role, password FROM users WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();


if ($row = $result->fetch_assoc()) {
    if (password_verify($password, $row['password'])) {
        
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['name']    = $row['name'];
        $_SESSION['role']    = $row['role'];

        
        if ($row['role'] === 'admin') {
            header("Location: admin_dashboard.php");
        } elseif ($row['role'] === 'therapist') {
            header("Location: therapist_dashboard.php");
        } else {
            header("Location: index.html");
        }
        exit();
    } else {
        echo "<script>alert('Incorrect password'); history.back();</script>";
    }
} else {
    echo "<script>alert('User not found'); history.back();</script>";
}

$stmt->close();
$conn->close();
?>
