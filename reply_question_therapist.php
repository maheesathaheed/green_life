<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'therapist') {
    header("Location: client.html");
    exit();
}

$conn = new mysqli("localhost", "root", "", "greenlife");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['id'], $_POST['reply'])) {
        $question_id = intval($_POST['id']);
        $reply = $conn->real_escape_string($_POST['reply']);
        $answered_by_name = $_SESSION['name'];
        $created_at = date("Y-m-d H:i:s");

        // Insert into answers table
        $stmt = $conn->prepare("INSERT INTO answers (question_id, answered_by, answer, created_at) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isss", $question_id, $answered_by_name, $reply, $created_at);
        $stmt->execute();
        $stmt->close();

        // Update questions table to mark it as replied (optional)
        $update_stmt = $conn->prepare("UPDATE questions SET reply = ? WHERE id = ?");
        $update_stmt->bind_param("si", $reply, $question_id);
        $update_stmt->execute();
        $update_stmt->close();

        // Redirect back to therapist dashboard (or wherever you want)
        header("Location: therapist_dashboard.php");
        exit();
    } else {
        echo "Invalid form submission.";
    }
} else {
    echo "Invalid request method.";
}

$conn->close();
?>
