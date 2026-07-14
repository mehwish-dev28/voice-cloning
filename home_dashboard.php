<?php
session_start();
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit;
}

$conn = new mysqli("localhost", "root", "@Meshi2003", "jsf_labs");
if ($conn->connect_error) {
  die("DB error");
}
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HGV Labs | Realistic Voice Cloning & Text to Speech</title>
    <!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="home_dashboard.css">
 <link rel="icon" href="favicon.png" type="image/x-icon">

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>


   <!-- MOBILE SIDEBAR TOGGLE -->
<button class="sidebar-toggle d-lg-none" onclick="toggleMobileNav()">
  <i class="bi bi-list"></i>
</button>


<!-- SIDEBAR -->
 
<aside id="sideNav" class="side-nav">

  <div class="side-logo">
    <span class="logo-main">HGV</span><span class="logo-sub">LABS</span>
  </div>
  <!-- <div class="side-logo">
  <img src="front_end/nav bar logo.png" alt="HGV Labs Logo" class="side-logo-img">
</div> -->
        <!-- <img src="front_end/nav bar logo.png" alt="Logo" height="60" width="100" class="d-inline-block align-text-top"> -->

  <ul class="side-menu">
    <!-- <li class="side-item active" data-route="home" onclick="navigate(this)">
      <i class="bi bi-house"></i><span>Home</span>
    </li> -->
    <li class="side-item active" data-route="home" onclick="navigate(this)">
  <a href="home_dashboard.php" class="nav-link">
    <i class="bi bi-house-fill"></i>
    <span>Home</span>
  </a>
</li>


<li class="side-item">
  <a href="tts/tts.html" class="nav-link">
    <i class="bi bi-volume-up"></i>
    <span>Text to Speech</span>
  </a>
</li>

<li class="side-item">
  <a href="voice_library/index.php" class="nav-link">
    <i class="bi bi-mic-fill"></i>
    <span>Voice Cloning</span>
  </a>
</li>

<li class="side-item">
  <a href="history/index.php" class="nav-link">
    <i class="bi bi-clock-history"></i>
    <span>History</span>
  </a>
</li>

<li class="side-item">
  <a href="settings/settings.html" class="nav-link">
    <i class="bi bi-gear-fill"></i>
    <span>Settings</span>
  </a>
</li>


  </ul>

  <div class="side-logout">
    <button onclick="logoutUser()">
      <i class="bi bi-box-arrow-right"></i> Logout
    </button>
  </div>

</aside>

<main class="dashboard">

  <!-- HEADER -->
  <section class="dash-header">
    <h1>
      Welcome back,
      <span id="userName"></span>
    </h1>

    <div class="user-meta">
      <span class="plan-pill" id="userPlan"></span>
      <span class="user-email" id="userEmail">abc@gmail.com</span>
    </div>

    <p class="dash-subtitle">
      Monitor credits, analyze usage, and generate studio-grade AI voices.
    </p>
  </section>

  <!-- STATS -->
  <section class="dash-stats">
  <div class="stat glass red">
    <p>Used Characters</p>
    <h2 id="usedChars">0</h2>
    <span>Consumed</span>
  </div>

  <div class="stat glass green">
    <p>Remaining</p>
    <h2 id="remainingCredits">0</h2>
    <span>Available</span>
  </div>

  <div class="stat glass purple">
    <p>Voice Cloning</p>
    <h2 id="voiceStatus">Enabled</h2>
    <span>Ready to use</span>
  </div>

  <div class="stat glass gold">
  <p>Plan</p>
  <h2 id="planName">—</h2>
  <span id="planExpiry">Loading...</span>
</div>

</section>


  <!-- USAGE -->
  <section class="dash-usage">
    <div class="usage-card glass">
      <!-- <h4>Upgrade Plan</h4>

      <div class="progress-circle">
        <span id="usagePercent">100%</span> -->
        <h4>Upgrade Plan</h4>
        <!-- <a href="front end/pricing.html" >

      <div class="progress-circle">
        <span id="usagePercent">Click here</span>

        </a> -->
        <a href="front_end/pricing.html" class="upgrade-link">
  <div class="progress-circle">
    <span id="usagePercent">Click here</span>
  </div>
</a>

      </div>
      
    </div>
    

    <div class="usage-card glass">
      <h4>Weekly Usage</h4>
      <div class="week-labels">
        <span>Mon</span><span>Tue</span><span>Wed</span>
        <span>Thu</span><span>Fri</span><span>Sat</span><span>Sun</span>
      </div>
    </div>
  </section>

  <!-- QUICK ACTIONS -->
  <section class="dash-actions">
    <h3>Quick Actions</h3>

    <div class="action-grid">
      <div class="action glass">
        <h4>Generate Voice</h4>
        <p>Turn text into ultra-realistic speech</p>
      </div>

      <div class="action glass">
        <h4>Clone Voice</h4>
        <p>Train your own AI voice model</p>
      </div>

      <div class="action glass">
        <h4>My Voices</h4>
        <p>Manage your voice library</p>
      </div>
    </div>
  </section>

</main>








<script>

const routes = {
  home: `<h1>Home</h1><p>Welcome to JSF Labs dashboard.</p>`,
  tts: `<h1>Text to Speech</h1><p>Convert text into natural voices.</p>`,
  clone: `<h1>Voice Cloning</h1><p>Create AI voices from samples.</p>`,
  podcast: `<h1>Podcast Studio</h1><p>Record and edit podcasts.</p>`,
  history: `<h1>History</h1><p>View your generation history.</p>`,
  credits: `<h1>Credits</h1><p>Manage your usage credits.</p>`,
  settings: `<h1>Settings</h1><p>Application preferences.</p>`
};


function navigate(el) {
  document.querySelectorAll('.side-item').forEach(i => i.classList.remove('active'));
  el.classList.add('active');

  const route = el.dataset.route;
  const content = document.getElementById('appContent');
  content.style.opacity = 0;
  setTimeout(() => {
    content.innerHTML = routes[route];
    content.style.opacity = 1;
  }, 200);
}

function toggleCollapse() {
  document.getElementById('sideNav').classList.toggle('collapsed');
}
</script>
<script>
function logoutUser() {
  fetch("api/logout.php")
    .then(() => window.location.href = "index.html");
}
</script>

<script>
function toggleMobileNav() {
  document.getElementById("sideNav").classList.toggle("show");
}
</script>



<script>
console.log("Dashboard JS running");

fetch("/JSF_LABS/api/dashboard.php", {
  credentials: "same-origin"
})
.then(res => {
  if (!res.ok) throw new Error("Unauthorized");
  return res.json();
})
.then(data => {
  console.log("Dashboard data:", data);

  // USER
  document.getElementById("userName").textContent = data.user.name;
  document.getElementById("userEmail").textContent = data.user.email;
  document.getElementById("userPlan").textContent = data.user.plan;
  document.getElementById("planName").textContent = data.user.plan;

  // USAGE
  document.getElementById("usedChars").textContent =
    data.usage.used_characters.toLocaleString();

  document.getElementById("remainingCredits").textContent =
    data.usage.remaining_credits.toLocaleString();

  document.getElementById("voiceStatus").textContent =
    data.usage.voice_cloning ? "Enabled" : "Disabled";

  // PLAN EXPIRY
  const expiryEl = document.getElementById("planExpiry");

  if (expiryEl) {
    const days = data.user.days_left;
    expiryEl.textContent =
      days !== null
        ? (days > 0 ? `Expires in ${days} days` : "Plan expired")
        : "No expiry";
  } else {
    console.error("planExpiry element not found");
  }
})
.catch(err => {
  console.error("Dashboard error:", err);
  window.location.href = "login.html";
});
</script>

<script>
  const expiry = data.user.expiry_days;

const planEl = document.getElementById("planName");
const expiryText = planEl.nextElementSibling; // "Expires in ..."

if (expiry === null) {
  expiryText.textContent = "No expiry";
} else if (expiry === 0) {
  expiryText.textContent = "Plan expired";
} else {
  expiryText.textContent = `Expires in ${expiry} days`;
}
</script>
<script>
document.addEventListener("click", function (e) {
  const sideNav = document.getElementById("sideNav");
  const toggleBtn = document.querySelector(".sidebar-toggle");

  if (
    window.innerWidth < 992 &&
    sideNav.classList.contains("show") &&
    !sideNav.contains(e.target) &&
    !toggleBtn.contains(e.target)
  ) {
    sideNav.classList.remove("show");
  }
});
</script>







    <!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>




