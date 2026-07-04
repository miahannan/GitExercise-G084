<?php
include "db.php";

$q = $_GET['q'] ?? '';

$stmt = $conn->prepare("
    SELECT p.*, u.username 
    FROM posts p 
    JOIN users u ON p.user_id = u.id 
    WHERE p.content LIKE ?
    ORDER BY p.id DESC
");

$search = "%$q%";
$stmt->bind_param("s", $search);
$stmt->execute();

$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    ?>
    <div class="post-card">
        <div class="username">@<?php echo htmlspecialchars($row['username']); ?></div>
        <div class="question"><?php echo htmlspecialchars($row['content']); ?></div>
    </div>
    <?php
}
?>