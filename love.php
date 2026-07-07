<?php
session_start();
include "db.php";

if (!isset($_SESSION["user_id"])) {
    echo "login";
    exit();
}

$post_id = intval($_POST["post_id"]);
$user_id = $_SESSION["user_id"];
$check = $conn->prepare("SELECT id FROM loves WHERE post_id=? AND user_id=?");
$check->bind_param("ii", $post_id, $user_id);
$check->execute();
$result = $check->get_result();

if ($result->num_rows == 0) {
    $stmt = $conn->prepare("INSERT INTO loves (post_id, user_id) VALUES (?, ?)");
    $stmt->bind_param("ii", $post_id, $user_id);
    $stmt->execute();
}

$count = $conn->query("SELECT COUNT(*) AS total FROM loves WHERE post_id=$post_id");
$row = $count->fetch_assoc();

echo $row["total"];
?>