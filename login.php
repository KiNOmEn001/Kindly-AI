
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<?php
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Fetch user from database
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = :email");
    $stmt->execute(['email' => $email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        // Login successful
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['email'] = $user['email'];
        header('Location: ai.php');
        exit();
    } else {
        // Login failed
        echo "<script>alert('Invalid email or password'); window.location.href = 'lindex.html';</script>";
    }
}
?>