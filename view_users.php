<?php
session_start();

include('dbconnect.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: client.html");
    exit();
}

$sql = "
SELECT * from users
";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>View Users - Client Report</title>
  <link rel="stylesheet" href="admin.css" />
</head>
<body>

<header class="admin-header">
  <h1>Client Report</h1>
  <a href="admin_dashboard.php" class="logout-btn">Back to Dashboard</a>
</header>

<main class="admin-content">
  <?php
  if ($result->num_rows === 0) {
      echo "<p>No clients found.</p>";
  } else {
      echo "<table border='1' cellpadding='8' cellspacing='0' style='width:100%; border-collapse:collapse;'>";
      echo "<thead>";
      echo "<tr>";
      echo "<th>ID</th>";
      echo "<th>Name</th>";
      echo "<th>Email</th>";
      echo "<th>Contact Number</th>";
      echo "<th>Role  </th>";
      echo "</tr>";
      echo "</thead>";
      echo "<tbody>";
      while ($row = $result->fetch_assoc()) {
          echo "<tr>";
          echo "<td>" . htmlspecialchars($row['id']) . "</td>";
          echo "<td>" . htmlspecialchars($row['name']) . "</td>";
          echo "<td>" . $row['email'] . "</td>";
          echo "<td>" .     $row['phone'] . "</td>";
          echo "<td>" . htmlspecialchars($row['role']) . "</td>";

          echo "</tr>";
      }
      echo "</tbody>";
      echo "</table>";
  }
  $conn->close();
  ?>
</main>

</body>
</html>
