<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    try {
        $stmt = $conn->prepare("INSERT INTO users (email, password) VALUES (:email, :password)");
        $stmt->execute(['email' => $email, 'password' => $password]);
        echo "<script>alert('Signup successful! Please login.'); window.location.href = 'index.html';</script>";
    } catch (PDOException $e) {
        echo "<script>alert('Error: Email already exists.'); window.location.href = 'signup.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sign Up -BITMASTER</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>
    <div id="loginContainer" class="login-container">
        <div class="login-box">
            <h2>Sign Up</h2>
            <form id="signupForm" class="login-form" action="signup.php" method="POST">
                <div class="input-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="input-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <button type="submit" class="login-btn">Sign Up</button>
            </form>
            <p class="signup-text">Already have an account? <a href="index.html">Login Here</a></p>
        </div>
    </div>
</body>
</html>

<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
