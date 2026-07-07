document.getElementById("postForm")?.addEventListener("submit", function (e) {
    e.preventDefault();

    let content = document.getElementById("content").value;

    fetch("post.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "content=" + encodeURIComponent(content)
    })
    .then(res => res.text())
    .then(data => {
        console.log(data);

        if (data === "success") {
            location.reload();
        } else {
            alert("Post failed: " + data);
        }
    });
});

function sendComment(post_id, input) {
    let text = input.value;

    if (!text.trim()) return;

    fetch("comment.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "post_id=" + post_id + "&comment=" + encodeURIComponent(text)
    })
    .then(() => {
        input.value = "";
        location.reload();
    });
}

function sendComment(post_id, input) {
    let text = input.value;

    if (!text.trim()) return;

    fetch("comment.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "post_id=" + post_id + "&comment=" + encodeURIComponent(text)
    })
    .then(() => {
        input.value = "";
        location.reload();
    });
}

function likePost(postId) {
    fetch("love.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "post_id=" + postId
    })
    .then(response => response.text())
    .then(data => {
        if (data === "login") {
            alert("Please login first");
            return;
        }

        let countSpan = document.getElementById("count-" + postId);
        if (countSpan) {
            countSpan.innerText = data;
        }
    });
}

function searchPosts() {
    let q = document.getElementById("searchInput").value;

    fetch("search.php?q=" + encodeURIComponent(q))
    .then(res => res.text())
    .then(data => {
        document.getElementById("postContainer").innerHTML = data;
    });
}``