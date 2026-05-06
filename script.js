const postBtn = document.getElementById("postBtn");
const feed = document.getElementById("feed");

const quickBtn = document.getElementById("quickBtn");
const quickFeed = document.getElementById("quickFeed");

const searchInput = document.getElementById("searchInput");

const username = "User123";

let posts = JSON.parse(localStorage.getItem("posts")) || [];

function savePosts() {
    localStorage.setItem("posts", JSON.stringify(posts));
}


function renderPosts() {
    feed.innerHTML = "";

    posts.forEach((postData, index) => {
        const post = document.createElement("div");
        post.className = "post-card";

        post.innerHTML = `
            <h3>@${postData.user}</h3>
            <p>${postData.text}</p>
            ${postData.image ? `<img src="${postData.image}" class="post-img">` : ""}

            <button class="like">❤️ ${postData.likes}</button>

            <input class="commentInput" placeholder="Write a comment...">
            <div class="comments"></div>
        `;

        /* =========================
           LIKE SYSTEM
        ========================= */

        const likeBtn = post.querySelector(".like");

        likeBtn.onclick = () => {
            posts[index].likes++;
            savePosts();
            renderPosts();
        };

        /* =========================
           COMMENT SYSTEM
        ========================= */

        const commentInput = post.querySelector(".commentInput");
        const commentsBox = post.querySelector(".comments");

        // load existing comments
        postData.comments.forEach(c => {
            const p = document.createElement("p");
            p.textContent = c;
            commentsBox.appendChild(p);
        });

        commentInput.addEventListener("keypress", (e) => {
            if (e.key === "Enter" && commentInput.value.trim()) {

                const comment = `@${username}: ${commentInput.value}`;

                posts[index].comments.push(comment);
                savePosts();
                renderPosts();
            }
        });

        feed.appendChild(post);
    });
}

/* =========================
   CREATE POST
========================= */

postBtn.onclick = () => {

    const text = document.getElementById("postInput").value;
    const file = document.getElementById("imageInput").files[0];

    if (!text && !file) return;

    const reader = new FileReader();

    reader.onload = (e) => {

        const newPost = {
            user: username,
            text: text,
            image: file ? e.target.result : "",
            likes: 0,
            comments: []
        };

        posts.unshift(newPost);
        savePosts();
        renderPosts();
    };

    if (file) {
        reader.readAsDataURL(file);
    } else {
        reader.onload({ target: { result: "" } });
    }

    document.getElementById("postInput").value = "";
    document.getElementById("imageInput").value = "";
};

/* =========================
   SEARCH FUNCTION
========================= */

searchInput.addEventListener("input", () => {

    const value = searchInput.value.toLowerCase();
    const postElements = document.querySelectorAll(".post-card");

    postElements.forEach(post => {
        post.style.display = post.innerText.toLowerCase().includes(value)
            ? "block"
            : "none";
    });
});


quickBtn.onclick = () => {

    const text = document.getElementById("quickInput").value;
    if (!text.trim()) return;

    const post = document.createElement("div");
    post.className = "post-card";
    post.innerHTML = `<p>@${username}: ${text}</p>`;

    quickFeed.prepend(post);

    document.getElementById("quickInput").value = "";
};


renderPosts();