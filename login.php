<?php
require 'db.php';
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT User_ID, Password_Hash FROM Users WHERE Username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        if (password_verify($password, $row['Password_Hash'])) {
            $_SESSION['user_id'] = $row['User_ID'];
            $_SESSION['username'] = $username;
            header("Location: dashboard.php");
            exit();
        }
    }
    $error = "Invalid username or password.";
    $stmt->close();
}
?>
<!DOCTYPE html>
<html>
<head><title>Login - Hospital System</title></head>
<body style="font-family: Arial; max-width: 400px; margin: 50px auto;">
    <h2>Staff / Admin Login</h2>
    <p style="color: red;"><?php echo $error; ?></p>
    <form method="POST">
        <label>Username:</label><br>
        <input type="text" name="username" required style="width:100%; margin-bottom:10px;"><br>
        <label>Password:</label><br>
        <input type="password" name="password" required style="width:100%; margin-bottom:10px;"><br>
        <button type="submit">Login</button>
    </form>
    <p>New user? <a href="register.php">Create an account</a></p>
</body>
</html>