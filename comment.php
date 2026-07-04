<?php
session_start();
include "db.php";

if (!isset($_SESSION["user_id"])) {
    die("login");
}

if (isset($_POST["post_id"]) && isset($_POST["comment"])) {
    $post_id = intval($_POST["post_id"]);
    $comment = trim($_POST["comment"]);
    $user_id = $_SESSION["user_id"];

    if ($comment !== "") {
        $stmt = $conn->prepare("
            SELECT username FROM users WHERE id = ?
        ");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $res = $stmt->get_result();
        $user = $res->fetch_assoc();

        $stmt = $conn->prepare("
            INSERT INTO comments (post_id, user_id, comment)
            VALUES (?, ?, ?)
        ");
        $stmt->bind_param("iis", $post_id, $user_id, $comment);
        $stmt->execute();

        echo json_encode([
            "username" => $user["username"],
            "comment" => htmlspecialchars($comment)
        ]);
    }
}
?>