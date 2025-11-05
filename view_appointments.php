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


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $delete_id = intval($_POST['delete_id']);
    $del_stmt = $conn->prepare("DELETE FROM appointments WHERE id = ?");
    $del_stmt->bind_param("i", $delete_id);
    $del_stmt->execute();
    $del_stmt->close();

    
    echo "<script>alert('Appointment deleted successfully.'); window.location.href='view_appointments.php';</script>";
    exit();
}


$sql = "SELECT id, name, email, appointment_date, service, therapist FROM appointments ORDER BY appointment_date DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>View Appointments - GreenLife Admin</title>
    <link rel="stylesheet" href="admin.css" />
    <style>
        
        .delete-btn {
            background-color: #d9534f;
            color: white;
            border: none;
            padding: 6px 10px;
            cursor: pointer;
            border-radius: 4px;
        }
        .delete-btn:hover {
            background-color: #c9302c;
        }
    </style>
</head>
<body>

<header class="admin-header">
    <h1>Appointments - View Bookings</h1>
    <a href="admin_dashboard.php" class="logout-btn">Back to Dashboard</a>
</header>

<main class="admin-content">
    <?php
    if ($result->num_rows === 0) {
        echo "<p>No appointments found.</p>";
    } else {
        echo "<table border='1' cellpadding='8' cellspacing='0' style='width:100%; border-collapse:collapse;'>";
        echo "<thead>";
        echo "<tr>";
        echo "<th>ID</th>";
        echo "<th>Client Name</th>";
        echo "<th>Email</th>";
        echo "<th>Appointment Date</th>";
        echo "<th>Service</th>";
        echo "<th>Therapist</th>";
        echo "<th>Action</th>";
        echo "</tr>";
        echo "</thead>";
        echo "<tbody>";
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['id']) . "</td>";
            echo "<td>" . htmlspecialchars($row['name']) . "</td>";
            echo "<td>" . htmlspecialchars($row['email']) . "</td>";
            echo "<td>" . htmlspecialchars($row['appointment_date']) . "</td>";
            echo "<td>" . htmlspecialchars($row['service']) . "</td>";
            echo "<td>" . htmlspecialchars($row['therapist']) . "</td>";
            echo "<td>";
            echo "<form method='POST' style='margin:0;' onsubmit=\"return confirm('Are you sure you want to delete this appointment?');\">";
            echo "<input type='hidden' name='delete_id' value='" . $row['id'] . "'>";
            echo "<button type='submit' class='delete-btn'>Delete</button>";
            echo "</form>";
            echo "</td>";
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
