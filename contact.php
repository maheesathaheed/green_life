<?php

$conn = new mysqli("localhost", "root", "", "greenlife");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_question'])) {
    $name    = $_POST['name'];
    $email   = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];
    $asked_by_role = 'client';
    $created_at = date("Y-m-d H:i:s");

    $stmt = $conn->prepare("INSERT INTO questions (name, email, subject, message, asked_by_role, created_at) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $name, $email, $subject, $message, $asked_by_role, $created_at);
    $stmt->execute();
    $stmt->close();

    $msg = "Your question has been submitted!";
}


$search_email = $_POST['search_email'] ?? null;
$replies = [];

if ($search_email) {
    $stmt = $conn->prepare("
        SELECT q.subject, q.message, a.answer, a.answered_by, a.created_at 
        FROM questions q 
        LEFT JOIN answers a ON q.id = a.question_id 
        WHERE q.email = ?
        ORDER BY q.created_at DESC
    ");
    $stmt->bind_param("s", $search_email);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $replies[] = $row;
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Us - GreenLife Wellness Center</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="contact.css">
</head>
<body>

<section class="header">
    <nav>
        <a href="index.html"><img src="images/LOGO2.png" alt="GreenLife Logo"></a>
        <div class="nav-links">
            <ul>
                <li><a href="index.html">Home <i class="fas fa-home"></i></a></li>
                <li><a href="servicespage.html">Services <i class="fas fa-spa"></i></a></li>
                <li><a class="active" id="active" href="contact.php">Contact Us <i class="fas fa-comment-dots"></i></a></li>
                <li><a href="client.html">Login <i class="fas fa-user-circle"></i></a></li>
                <li> <a href="appointment.html"> Booking Appointment <i class="fas fa-calendar-alt"></i> </a> </li>
                <li><a href="About.html">About <i class="fas fa-seedling"></i></a></li>
            </ul>
        </div>
            <div class="text-box">
      <h1>GreenLife Wellness Center</h1>
      <p>Reach out to GreenLife Wellness - where healing begins with a conversation.</p>
    </div>
    </nav>
</section>

<main class="contact-container">
    <h1>Contact Us</h1>
    <p>We'd love to hear from you. Fill out the form and we’ll get in touch shortly.</p>

    <?php if (!empty($msg)) echo "<p class='success'>$msg</p>"; ?>

    
    <form method="POST" action="contact.php">
        <label>Name</label>
        <input type="text" name="name" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Subject</label>
        <input type="text" name="subject" required>

        <label>Message</label>
        <textarea name="message" required></textarea>

        <button type="submit" name="submit_question">Send Message</button>
    </form>

    <hr>

  
    <h2>See Your Replies</h2>
    <form method="POST" action="contact.php">
        <label>Enter your email to view replies:</label>
        <input type="email" name="search_email" required>
        <button type="submit">View Replies</button>
    </form>

    <?php if (!empty($replies)): ?>
        <div class="replies-container">
            <?php foreach ($replies as $r): ?>
                <div class="reply-box">
                    <p><strong>Subject:</strong> <?= htmlspecialchars($r['subject']) ?></p>
                    <p><strong>Your Message:</strong> <?= nl2br(htmlspecialchars($r['message'])) ?></p>
                    <p><strong>Reply:</strong> <?= $r['answer'] ? nl2br(htmlspecialchars($r['answer'])) : '<em>Pending...</em>' ?></p>
                    <?php if ($r['answer']): ?>
                        <p><strong>Answered By:</strong> <?= htmlspecialchars($r['answered_by']) ?> on <?= date('F j, Y, g:i a', strtotime($r['created_at'])) ?></p>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>

<footer>
    <p>&copy; 2025 GreenLife Wellness Center. All rights reserved.</p>
</footer>
</body>
</html>
