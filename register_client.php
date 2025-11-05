<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
   
    $conn = new mysqli("localhost", "root", "", "greenlife");

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

   
    $name     = $_POST["name"];
    $email    = $_POST["email"];
    $username = $_POST["username"];
    $password = $_POST["password"];
    $confirm  = $_POST["confirm_password"];
    $phone    = $_POST["phone"];
    $role     = "client"; 

    
    if ($password !== $confirm) {
        echo "<script>alert('Passwords do not match.'); window.history.back();</script>";
        exit();
    }

    
    $check_email = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check_email->bind_param("s", $email);
    $check_email->execute();
    $check_email->store_result();

    if ($check_email->num_rows > 0) {
        echo "<script>alert('Email already registered! Please use a different email.'); window.history.back();</script>";
        $check_email->close();
        $conn->close();
        exit();
    }
    $check_email->close();

    
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

   
    $stmt = $conn->prepare("INSERT INTO users (name, email, username, password, phone, role) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $name, $email, $username, $hashed_password, $phone, $role);

    if ($stmt->execute()) {
        echo "<script>alert('Client registered successfully!'); window.location.href='client.html';</script>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register - GreenLife Wellness Center</title>
  <link rel="stylesheet" href="register_clients.css">
  <script>
    function validateClientForm() {
      const pw = document.getElementById('password').value;
      const confirm = document.getElementById('confirm_password').value;
      if (pw !== confirm) {
        alert("Passwords do not match!");
        return false;
      }
      return true;
    }
  </script>
</head>
<body>

  <section class="header">
    <nav>
      <a href="index.html"><img src="images/LOGO2.png"></a>
  </nav>
  </section>

<div class="form-container">
  <h2>Create Client Account</h2>
  <form method="POST" action="register_client.php" onsubmit="return validateClientForm();">
    <input type="text" name="name" placeholder="Full Name" required>
    <input type="email" name="email" placeholder="Email Address" required>
    <input type="text" name="username" placeholder="Username" required>
    <input type="password" name="password" id="password" placeholder="Password" required>
    <input type="password" name="confirm_password" id="confirm_password" placeholder="Confirm Password" required>
    <input type="tel" name="phone" placeholder="Phone Number" required>
    <button type="submit">Register</button>
  </form>
</div>

</body>
</html>
