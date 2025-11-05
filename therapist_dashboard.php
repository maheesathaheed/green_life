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

$therapist_name = $_SESSION['name'];


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'], $_POST['reply'])) {
    $question_id = intval($_POST['id']);
    $reply = $conn->real_escape_string($_POST['reply']);
    $answered_by_name = $therapist_name;
    $created_at = date("Y-m-d H:i:s");

    
    $stmt = $conn->prepare("INSERT INTO answers (question_id, answered_by, answer, created_at) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $question_id, $answered_by_name, $reply, $created_at);
    $stmt->execute();
    $stmt->close();

    
    $update_stmt = $conn->prepare("UPDATE questions SET reply = ? WHERE id = ?");
    $update_stmt->bind_param("si", $reply, $question_id);
    $update_stmt->execute();
    $update_stmt->close();

    header("Location: therapist_dashboard.php");
    exit();
}


$sql = "SELECT id, name, email, message, created_at, reply FROM questions ORDER BY created_at DESC";
$questions_result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Therapist Dashboard - GreenLife</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="therapist.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <style>
    
    .therapist-header {
      padding: 20px;
      background: #00796b;
      color: white;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .logout-btn {
      color: white;
      text-decoration: none;
      font-weight: bold;
    }
    .dashboard-cards {
      display: flex;
      gap: 20px;
      padding: 20px;
      flex-wrap: wrap;
    }
    .card {
      background: #e0f2f1;
      border-radius: 8px;
      padding: 20px;
      flex: 1 1 300px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.15);
      text-align: center;
    }
    .card i {
      font-size: 3rem;
      margin-bottom: 10px;
      color: #004d40;
    }
    .card h3 {
      margin-bottom: 15px;
      color: #00796b;
    }
    .card a {
      display: inline-block;
      background: #00796b;
      color: white;
      padding: 10px 20px;
      border-radius: 5px;
      text-decoration: none;
      font-weight: 600;
      transition: background-color 0.3s ease;
    }
    .card a:hover {
      background: #004d40;
    }

    
    .qa-section {
      max-width: 900px;
      margin: 30px auto;
      padding: 0 20px 40px;
    }
    .qa-section h2 {
      color: #00796b;
      margin-bottom: 20px;
      text-align: center;
    }
    .question-box {
      border: 1px solid #ccc;
      padding: 15px;
      margin-bottom: 15px;
      border-radius: 6px;
      background: #e0f2f1;
    }
    .question-box p {
      margin: 8px 0;
    }
    .question-box form textarea {
      width: 100%;
      min-height: 80px;
      padding: 8px;
      margin-top: 10px;
      border-radius: 5px;
      border: 1px solid #aaa;
      resize: vertical;
    }
    .question-box form button {
      background-color: #00796b;
      color: white;
      border: none;
      padding: 10px 20px;
      margin-top: 8px;
      border-radius: 5px;
      cursor: pointer;
    }
    .question-box form button:hover {
      background-color: #004d40;
    }
    .reply {
      background: #c8e6c9;
      border-radius: 6px;
      padding: 10px;
      margin-top: 10px;
      font-style: italic;
    }
    .answered-by {
      font-size: 0.9em;
      color: #004d40;
      margin-top: 5px;
    }
  </style>
</head>
<body>

<header class="therapist-header">
  <h1>Therapist Dashboard</h1>
  <p>Welcome, <?php echo htmlspecialchars($therapist_name); ?></p>
  <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
</header>

<main class="therapist-content">
  <section class="dashboard-cards">
    <div class="card">
      <i class="fas fa-calendar-check"></i>
      <h3>Your Appointments</h3>
      <p><a href="therapist_appointments.php">View Bookings</a></p>
    </div>

    <div class="card">
      <i class="fas fa-question-circle"></i>
      <h3>Q&A</h3>
      <p><a href="#qa-section">View & Answer Questions</a></p>
    </div>
  </section>

  <section id="qa-section" class="qa-section">
    <h2>Client Questions & Replies</h2>

    <?php if ($questions_result->num_rows === 0): ?>
      <p>No questions have been asked yet.</p>
    <?php else: ?>
      <?php while ($q = $questions_result->fetch_assoc()): ?>
        <div class="question-box">
          <p><strong><?php echo htmlspecialchars($q['name']); ?> asked:</strong></p>
          <p><?php echo nl2br(htmlspecialchars($q['message'])); ?></p>
          <p><small><em>Asked on <?php echo date("F j, Y, g:i a", strtotime($q['created_at'])); ?></em></small></p>

          <?php
          
          $answer_sql = "SELECT answered_by, answer, created_at FROM answers WHERE question_id = " . intval($q['id']) . " ORDER BY created_at ASC";
          $answer_result = $conn->query($answer_sql);
          if ($answer_result && $answer_result->num_rows > 0):
          ?>
            <?php while ($answer = $answer_result->fetch_assoc()): ?>
              <div class="reply">
                <p><?php echo nl2br(htmlspecialchars($answer['answer'])); ?></p>
                <p class="answered-by">— Replied by <?php echo htmlspecialchars($answer['answered_by']); ?> on <?php echo date("F j, Y, g:i a", strtotime($answer['created_at'])); ?></p>
              </div>
            <?php endwhile; ?>
          <?php else: ?>
            <p><em>No reply yet.</em></p>
            
            <form method="POST" action="">
              <input type="hidden" name="id" value="<?php echo intval($q['id']); ?>">
              <textarea name="reply" required placeholder="Type your reply here..."></textarea><br>
              <button type="submit">Submit Reply</button>
            </form>
          <?php endif; ?>

        </div>
      <?php endwhile; ?>
    <?php endif; ?>
  </section>

</main>

<footer style="text-align:center; padding:10px; margin-top:20px; border-top:1px solid #ccc;">
  <p>&copy; 2025 GreenLife Wellness Center - Therapist</p>
</footer>

</body>
</html>

<?php
$conn->close();
?>
