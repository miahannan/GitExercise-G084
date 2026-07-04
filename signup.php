<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

if (empty($username) || empty($email) || empty($password)) {
    echo "<script>alert('Please fill in all fields!'); window.location.href='signup.php';</script>";
    exit();
}

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$check = $conn->prepare("SELECT * FROM users WHERE email = ?");
$check->bind_param("s", $email);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    echo "<script>alert('Email already registered!'); window.location.href='signup.php';</script>";
    exit();
}

$stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $username, $email, $hashedPassword);

if ($stmt->execute()) {
    echo "<script>alert('Signup successful! Please login.'); window.location.href='login.php';</script>";
} else {
    echo "<script>alert('Error occurred!'); window.location.href='signup.php';</script>";
}
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>Sign Up</title>
</head>
<body>
<header class="header">
    <div class="logo">Sign Up</div>
    <div class="auth-buttons">
        <a href="index.php" class="login-btn">Home</a>
        <a href="login.php" class="login">Login</a>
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
    <form action="signup.php" method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Sign Up</button>
    </form>
    <p class="switch-text">
        Already have an account?
        <a href="login.php">Login.</a>
    </p>
</div>
</body>
</html>
