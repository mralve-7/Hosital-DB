<?php
require 'db.php';
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO Users (Username, Email, Password_Hash) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $email, $password);

    if ($stmt->execute()) {
        $message = "Registration successful! <a href='login.php'>Login here</a>.";
    } else {
        $message = "Error: Username or email already exists.";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html>
<head><title>Register - Hospital System</title></head>
<body style="font-family: Arial; max-width: 400px; margin: 50px auto;">
    <h2>User Registration</h2>
    <p style="color: green;"><?php echo $message; ?></p>
    <form method="POST">
        <label>Username:</label><br>
        <input type="text" name="username" required style="width:100%; margin-bottom:10px;"><br>
        <label>Email:</label><br>
        <input type="email" name="email" required style="width:100%; margin-bottom:10px;"><br>
        <label>Password:</label><br>
        <input type="password" name="password" required style="width:100%; margin-bottom:10px;"><br>
        <button type="submit">Register</button>
    </form>
    <p>Already have an account? <a href="login.php">Login</a></p>
</body>
</html>