<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: client.html");
    exit();
}

$conn = new mysqli("localhost", "root", "", "greenlife");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

 $admin_name = $_SESSION['name'];
 
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Answer Questions - GreenLife</title>
  <link rel="stylesheet" href="admin.css">
</head>
<body>

<header class="admin-header">
  <h1>Answer Client Questions</h1>
  <a href="admin_dashboard.php" class="logout-btn">Back to Dashboard</a>
</header>

<main class="admin-content">
<section>
<?php
$sql = "SELECT id, name, email, subject, message, created_at FROM questions ORDER BY created_at DESC";
$result = $conn->query($sql);

if ($result->num_rows === 0) {
    echo "<p>No questions found.</p>";
} else {
    while ($row = $result->fetch_assoc()) {
        echo "<div style='border:1px solid #ccc; padding:10px; margin:15px 0;'>";
        echo "<strong>Name:</strong> " . htmlspecialchars($row['name']) . " | ";
        echo "<strong>Email:</strong> " . htmlspecialchars($row['email']) . "<br>";
        echo "<strong>Subject:</strong> " . htmlspecialchars($row['subject']) . "<br>";
        echo "<strong>Question:</strong><br>" . nl2br(htmlspecialchars($row['message'])) . "<br><br>";

        
        $qid = $row['id'];
        $asql = "SELECT * FROM answers WHERE question_id = ?";
        $astmt = $conn->prepare($asql);
        $astmt->bind_param("i", $qid);
        $astmt->execute();
        $aresult = $astmt->get_result();

        if ($aresult->num_rows > 0) {
            echo "<strong>Replies:</strong><ul>";
            while ($ans = $aresult->fetch_assoc()) {
                echo "<li><em>" . htmlspecialchars($ans['answered_by']) . "</em>: " . htmlspecialchars($ans['answer']) . " <small>(" . $ans['created_at'] . ")</small></li>";
            }
            echo "</ul>";
        } else {
            echo "<em>No replies yet.</em><br>";
        }

        
        echo "<form action='reply_question.php' method='POST'>";
        echo "<input type='hidden' name='id' value='" . $qid . "'>";
        echo "<textarea name='reply' required placeholder='Type your reply here...' style='width:100%; height:80px;'></textarea><br>";
        echo "<input type='hidden' name='namess' value= '".$admin_name."' >";

        echo "<button type='submit'>Submit Reply</button>";
        echo "</form>";

        echo "</div>";
    }
}
$conn->close();
?>
</section>
</main>

</body>
</html>
