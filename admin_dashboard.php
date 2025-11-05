<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: client.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard - GreenLife</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="admin.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<header class="admin-header">
  <h1>Admin Dashboard</h1>
  <p>Welcome, <?php echo isset($_SESSION['username']) ? $_SESSION['username'] : $_SESSION['name']; ?></p>

  <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
</header>

<main class="admin-content">
  <section class="dashboard-cards">

    <div class="card">
      <i class="fas fa-user-plus"></i>
      <h3>Register Therapist</h3>
      <p><a href="registertherapist.php">Add Therapist</a></p>
    </div>

    <div class="card">
      <i class="fas fa-users"></i>
      <h3>View Users</h3>
      <p><a href="view_users.php">Manage Users</a></p>
    </div>

    <div class="card">
      <i class="fas fa-calendar-check"></i>
      <h3>Appointments</h3>
      <p><a href="view_appointments.php">View Bookings</a></p>
    </div>

    <div class="card">
      <i class="fas fa-question-circle"></i>
      <h3>Q&A</h3>
      <p><a href="reply_question_admin.php">Answer Questions</a></p>
    </div>

  </section>
</main>

<footer>
  <p>&copy; 2025 GreenLife Wellness Center - Admin</p>
</footer>

</body>
</html>
