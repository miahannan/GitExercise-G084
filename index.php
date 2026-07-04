<?php
session_start();
include "db.php";

function getYouTubeId($text) {
    if (preg_match('/(youtu\.be\/|v=)([a-zA-Z0-9_-]{11})/', $text, $match)) {
        return $match[2];
    }
    return null;
}

function getYouTubeStartTime($text) {
    if (preg_match('/(\d+):(\d{1,2})/', $text, $match)) {
        return ((int)$match[1] * 60) + (int)$match[2];
    }

    if (preg_match('/[?&]t=(\d+)/', $text, $match)) {
        return (int)$match[1];
    }

    return 0;
}

function renderComment($text) {
    $safe = htmlspecialchars($text);

    $safe = preg_replace(
        '/(https?:\/\/[^\s]+)/',
        '<a href="$1" target="_blank">$1</a>',
        $safe
    );

    $videoId = getYouTubeId($text);
    $start = getYouTubeStartTime($text);

    if ($videoId) {
        $embed = "https://www.youtube.com/embed/$videoId?start=$start";

        return "
            <div>
                <div style='margin-bottom:6px'>$safe</div>

                <iframe width='300' height='170'
                    src='$embed'
                    frameborder='0'
                    allowfullscreen>
                </iframe>
            </div>
        ";
    }

    return "<div>$safe</div>";
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Fix Your Grammar!</title>
<link rel="stylesheet" href="style.css">
<script src="script.js" defer></script>
</head>
<body>

<header class="header">
    <div class="logo">Fix Your Grammar!</div>
    <div class="auth-buttons">
      <?php if (isset($_SESSION["user_id"])): ?>
          <a href="logout.php" class="login">Logout</a>
      <?php else: ?>
          <a href="signup.php" class="login-btn">Signup</a>
          <a href="login.php" class="login">Login</a>
      <?php endif; ?>
    </div>
</header>

<section class="hero">
    <h1>Learn English Through Practice & Community</h1>
    <p class="intro">Fix Your Grammar! is a platform where students practice grammar and ask questions.</p>
    <h2 class="tagline">Improve • Learn • Apply</h2>
</section>

<div class="layout">

    <div class="side">
        <div class="search-box">
            <h3>Search</h3>
            <input type="text" id="searchInput" placeholder="Search posts...">
            <button onclick="searchPosts()">Search</button>
        </div>
    </div>

    <div class="feed">

        <div class="create-post">
            <?php if (isset($_SESSION["user_id"])): ?>
                <form id="postForm">
                    <textarea id="content" name="content" placeholder="Ask a grammar question..." required></textarea>
                    <button type="submit">Post</button>
                </form>
            <?php else: ?>
                <p>
                    <a href="signup.php">Signup</a> or <a href="login.php">Login</a> to post.
                </p>
            <?php endif; ?>
        </div>

        <div class="post-container" id="postContainer">

            <?php
            $result = $conn->query("
                SELECT p.*, u.username,
                (SELECT COUNT(*) FROM loves WHERE post_id = p.id) AS love_count
                FROM posts p
                JOIN users u ON p.user_id = u.id
                ORDER BY p.id DESC
            ");

            if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
            ?>
                    <div class="post-card">

                        <div class="username">
                            @<?php echo htmlspecialchars($row['username']); ?>
                        </div>

                        <div class="question">
                            <?php echo htmlspecialchars($row['content']); ?>
                        </div>

                        <button type="button"
                            onclick="likePost(<?php echo $row['id']; ?>)"
                            class="love-btn">
                            ❤️ Love (
                            <span id="count-<?php echo $row['id']; ?>">
                                <?php echo $row['love_count']; ?>
                            </span>)
                        </button>

                        <div class="comment-box">

                            <?php
                            $post_id = $row['id'];
                            $comments = $conn->query("
                                SELECT c.*, u.username
                                FROM comments c
                                JOIN users u ON c.user_id = u.id
                                WHERE c.post_id=$post_id
                                ORDER BY c.id ASC
                            ");

                            if ($comments && $comments->num_rows > 0) {
                                while ($c = $comments->fetch_assoc()) {
                                    echo "<div class='comment'>
                                            <b>@".htmlspecialchars($c['username']).":</b>
                                            ".renderComment($c['comment'])."
                                          </div>";
                                }
                            }
                            ?>

                            <?php if (isset($_SESSION["user_id"])): ?>
                                <form onsubmit="event.preventDefault(); sendComment(<?php echo $row['id']; ?>, this.comment)">
                                    <input type="text" name="comment" placeholder="Write a comment..." required>
                                    <button type="submit">Reply</button>
                                </form>
                            <?php else: ?>
                                <p>
                                    <a href="signup.php">Signup</a> or <a href="login.php">Login</a> to comment.
                                </p>
                            <?php endif; ?>

                        </div>
                    </div>
            <?php
                }
            } else {
                echo "<p>No posts yet.</p>";
            }
            ?>

        </div>
    </div>
</div>

</body>
</html>