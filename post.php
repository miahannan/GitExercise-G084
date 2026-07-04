<?php
session_start();
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["content"]) && isset($_SESSION["user_id"])) {
    $content = trim($_POST["content"]);
    $user_id = $_SESSION["user_id"];

    if (!empty($content)) {
        $stmt = $conn->prepare("INSERT INTO posts (content, user_id) VALUES (?, ?)");
        $stmt->bind_param("si", $content, $user_id);
        $stmt->execute();
    }

    echo "success";
}
?>