

// Reports data
let reports = [
  { id: 1, type: "Speaking", reason: "Inappropriate behavior", reporter: "alice_learner", date: "Apr 20" },
  { id: 2, type: "Post", reason: "Spam", reporter: "diana_pro", date: "Apr 20" }
];


// Delete post
function deletePost(postId) {
  posts = posts.filter(post => post.id !== postId);
  renderPosts();
}

// Render reports
function renderReports() {
  const reportsList = document.querySelector("#reportsList");
  reportsList.innerHTML = "";
  reports.forEach(report => {
    const div = document.createElement("div");
    div.className = "report-card";
    div.innerHTML = `
      <p><strong>Type:</strong> ${report.type} | <strong>Reason:</strong> ${report.reason} | 
      <strong>Reporter:</strong> ${report.reporter} | <strong>Date:</strong> ${report.date}</p>
      <button onclick="reviewReport(${report.id})">Review</button>
    `;
    reportsList.appendChild(div);
  });
}

// Review report
function reviewReport(reportId) {
  alert("Report " + reportId + " reviewed!");
}

// Sidebar toggle
function toggleSidebar() {
  document.querySelector(".sidebar").classList.toggle("active");
}

document.addEventListener("DOMContentLoaded", () => {
  renderPosts();
  renderReports();
  const toggleBtn = document.querySelector("#sidebarToggle");
  if (toggleBtn) toggleBtn.addEventListener("click", toggleSidebar);
});


// Grab all sidebar links
const sidebarLinks = document.querySelectorAll(".sidebar a");

// Add click event to each link
sidebarLinks.forEach(link => {
  link.addEventListener("click", function(e) {
    e.preventDefault(); // stop page jump

    // Hide all sections
    document.querySelectorAll(".main-content section").forEach(sec => {
      sec.classList.remove("active");
    });

    // Show the clicked section
    const target = this.getAttribute("href"); // e.g. "#posts"
    document.querySelector(target).classList.add("active");
  });
});

function viewProfile(username, email, status, violations, joined) {
  document.getElementById("profile-username").textContent = username;
  document.getElementById("profile-email").textContent = email;
  document.getElementById("profile-status").textContent = status;
  document.getElementById("profile-violations").textContent = violations;
  document.getElementById("profile-joined").textContent = joined;

  document.getElementById("profileModal").style.display = "block";
}

function closeModal() {
  document.getElementById("profileModal").style.display = "none";
}

// Initialize Lucide Icons
lucide.createIcons();

// Sidebar Elements
const sidebar = document.getElementById('sidebar');
const toggleBtn = document.getElementById('toggleSidebar');
const closeBtn = document.getElementById('closeSidebar');
const overlay = document.getElementById('sidebarOverlay');

// Toggle Functions
function openSidebar() {
  sidebar.classList.remove('-translate-x-full');
  overlay.classList.remove('hidden');
}

function closeSidebar() {
  sidebar.classList.add('-translate-x-full');
  overlay.classList.add('hidden');
}

// Listeners
toggleBtn.addEventListener('click', openSidebar);
closeBtn.addEventListener('click', closeSidebar);
overlay.addEventListener('click', closeSidebar);

// Handle moderation functions from reference
window.suspendUser = (userId) => {
  if (confirm(`Are you sure you want to suspend user ${userId}?`)) {
    console.log(`User ${userId} suspended.`);
    alert(`User ${userId} has been suspended.`);
  }
};

window.deletePost = (postId) => {
  if (confirm(`Do you want to delete post #${postId}?`)) {
    console.log(`Post ${postId} deleted.`);
    alert(`Post #${postId} deleted.`);
  }
};

// Auto-close sidebar on mobile when a link is clicked
const navLinks = document.querySelectorAll('nav a');
navLinks.forEach(link => {
  link.addEventListener('click', () => {
    if (window.innerWidth < 1024) closeSidebar();
  });
});


// Hide all sections except the one clicked
document.querySelectorAll(".sidebar-menu a").forEach(link => {
  link.addEventListener("click", function(e) {
    e.preventDefault(); // stop default jump

    // remove active highlight
    document.querySelectorAll(".sidebar-menu a").forEach(l => l.classList.remove("active"));
    this.classList.add("active");

    // hide all sections
    document.querySelectorAll("main section").forEach(sec => sec.style.display = "none");

    // show the clicked section
    const targetId = this.getAttribute("href").substring(1);
    document.getElementById(targetId).style.display = "block";
  });
});

// By default, show only overview
document.querySelectorAll("main section").forEach(sec => sec.style.display = "none");
document.getElementById("overview").style.display = "block";


// Filter posts by search + status
function filterPosts() {
  const status = document.getElementById("statusFilter").value;
  const search = document.getElementById("searchInput").value.toLowerCase();
  const rows = document.querySelectorAll("#postsBody tr");

  rows.forEach(row => {
    const title = row.cells[0].textContent.toLowerCase();
    const author = row.cells[1].textContent.toLowerCase();
    const statusText = row.cells[2].textContent.toLowerCase();

    const matchesSearch = title.includes(search) || author.includes(search);
    const matchesStatus = (status === "all") || (statusText === status);

    row.style.display = (matchesSearch && matchesStatus) ? "" : "none";
  });
   updatePostCount();
}

//  Reset filters
function resetPosts() {
  document.getElementById("searchInput").value = "";
  document.getElementById("statusFilter").value = "all";
  filterPosts();
}

//  Flag a post
function flagPost(button) {
  const row = button.closest("tr");
  row.cells[2].textContent = "Flagged"; // STATUS column
  row.cells[3].textContent = "Inappropriate content"; // FLAG REASON column
  updatePostCount();
}
//  Delete a post (mark as Deleted, not remove)
function deletePost(button) {
  const row = button.closest("tr");
  row.cells[2].textContent = "Deleted"; // STATUS column
  row.cells[3].textContent = "—";       // clear flag reason
  updatePostCount();
}
function undeletePost(button) {
  const row = button.closest("tr");
  row.cells[2].textContent = "Active"; // STATUS column
  row.cells[3].textContent = "—";      // clear flag reason
  updatePostCount();
}

//  Update visible post count
function updatePostCount() {
  const rows = document.querySelectorAll("#postsBody tr");
  let visibleCount = 0;
  rows.forEach(row => {
    if (row.style.display !== "none") visibleCount++;
  });
  document.getElementById("postCount").textContent = visibleCount + " post(s)";
}

function resolveReport(button) {
  if (confirm('Mark this report as resolved?')) {
    const row = button.closest('tr');
    row.querySelector('.status').textContent = 'Resolved';
    row.querySelector('.status').className = 'status resolved';
  }
}


function resolveReport(reportId) {
  const modal = document.getElementById('resolveModal');
  modal.style.display = 'block';

  document.getElementById('confirmResolve').onclick = function() {
    modal.style.display = 'none';
    alert(`Report ${reportId} marked as resolved!`);
  };

  document.getElementById('cancelResolve').onclick = function() {
    modal.style.display = 'none';
  };
}
