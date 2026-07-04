<?php
session_start();
include "db.php";

if (!isset($_SESSION["user_id"])) {
    die("login");
}

if (isset($_POST["post_id"])) {
    $post_id = intval($_POST["post_id"]);
    $user_id = $_SESSION["user_id"];

    $check = $conn->prepare("SELECT id FROM loves WHERE post_id=? AND user_id=?");
    $check->bind_param("ii", $post_id, $user_id);
    $check->execute();
    $res = $check->get_result();

    if ($res->num_rows > 0) {
        $stmt = $conn->prepare("DELETE FROM loves WHERE post_id=? AND user_id=?");
        $stmt->bind_param("ii", $post_id, $user_id);
        $stmt->execute();
    } else {
        $stmt = $conn->prepare("INSERT INTO loves (post_id, user_id) VALUES (?, ?)");
        $stmt->bind_param("ii", $post_id, $user_id);
        $stmt->execute();
    }

    $count = $conn->prepare("SELECT COUNT(*) as total FROM loves WHERE post_id=?");
    $count->bind_param("i", $post_id);
    $count->execute();
    $result = $count->get_result()->fetch_assoc();

    echo $result["total"];
}
?>