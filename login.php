<?php
session_start();
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["username"] = $user["username"];
            header("Location: index.php");
            exit();
        } else {
            echo "<script>alert('Wrong password!'); window.location.href='login.php';</script>";
        }
    } else {
        echo "<script>alert('User not found!'); window.location.href='login.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>Login</title>
</head>
<body>
<header class="header">
    <div class="logo">Login</div>
    <div class="auth-buttons">
        <a href="index.php" class="login-btn">Home</a>
        <a href="signup.php" class="signup-btn">Sign Up</a>
    </div>
</header>

<section class="hero">
    <h1>Learn English Through Practice & Community</h1>
    <p class="intro">
        Fix Your Grammar! is a learning platform where students can ask questions,
        practise grammar exercises, join discussions, and improve English skills through interactive learning.
    </p>
    <h2 class="tagline">Improve • Learn • Apply</h2>
</section>

<div class="form-box">
    <form action="login.php" method="POST">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>``
    </form>
    <p class="switch-text">
    <strong>Admin access:</strong>
    <a href="admin_login.php">Login here</a>
    </p>
    <p class="switch-text">
        Don't have an account?
        <a href="signup.php">Sign Up.</a>
    </p>
</div>
</body>
</html>
