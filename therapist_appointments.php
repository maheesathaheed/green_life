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


$sql = "SELECT id, name, email, appointment_date, service FROM appointments WHERE therapist LIKE ?";
$stmt = $conn->prepare($sql);

$search_name = "%" . $therapist_name . "%"; 
$stmt->bind_param("s", $search_name);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Appointments - GreenLife</title>
    <link rel="stylesheet" href="therapist.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
        }
        h1 {
            color: #00796b;
            text-align: center;
            margin-bottom: 20px;
        }
        table {
            width: 90%;
            margin: auto;
            border-collapse: collapse;
            background: #f1f8f6;
        }
        th, td {
            padding: 12px;
            border: 1px solid #ccc;
            text-align: center;
        }
        th {
            background-color: #00796b;
            color: white;
        }
    </style>
</head>
<body>

<h1>Appointments for <?php echo htmlspecialchars($therapist_name); ?></h1>

<?php
if ($result->num_rows > 0) {
    echo "<table>";
    echo "<tr><th>ID</th><th>Client Name</th><th>Email</th><th>Date</th><th>Service</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['id']}</td>
                <td>" . htmlspecialchars($row['name']) . "</td>
                <td>" . htmlspecialchars($row['email']) . "</td>
                <td>" . htmlspecialchars($row['appointment_date']) . "</td>
                <td>" . htmlspecialchars($row['service']) . "</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "<p style='text-align:center;'>No appointments found for you.</p>";
}

$stmt->close();
$conn->close();
?>

</body>
</html>
