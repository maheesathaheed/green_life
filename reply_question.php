<?php
session_start();


$conn = new mysqli("localhost", "root", "", "greenlife");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


if (!isset($_SESSION['role']) || !isset($_SESSION['name'])  || !in_array($_SESSION['role'], ['admin', 'therapist'])) {
    header("Location: client.html");
    exit();
}




$answered_by_role = $_SESSION['role'];
$answered_by_name = $_SESSION['name'];



$question_id = isset($_POST['id']) ? intval($_POST['id']) : 0;
$answer = isset($_POST['reply']) ? $conn->real_escape_string($_POST['reply']) : '';
$created_at = date("Y-m-d H:i:s");
//$created_at = date("F j, Y, g:i a"); 
$answered_by = isset($_POST['namess']) ? intval($_POST['namess']) : 0;


if ($question_id && $answer !== '') {
    
    $stmt = $conn->prepare("INSERT INTO answers (question_id, answered_by, answer, created_at) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $question_id, $answered_by_name, $answer, $created_at);

    if ($stmt->execute()) {
        echo "<script>alert('Reply submitted successfully!');  window.location.replace('reply_question_admin.php');
        </script>";
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
} else {
    echo "<script>alert('Invalid reply data.'); 
    window.location.replace('reply_question_admin.php');
   </script>";
}

$conn->close();
?>
