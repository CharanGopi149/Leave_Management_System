<?php
session_start();
include "db_connect.php";

/* ================= GET LOGGED-IN USER NAME SAFELY ================= */

$employee_name = "";

if (isset($_SESSION['employee_id'])) {

    $emp_id = $_SESSION['employee_id'];

    // Fetch employee name from database
    $stmt = $conn->prepare(
        "SELECT employee_name FROM employees WHERE employee_id = ?"
    );
    $stmt->bind_param("s", $emp_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    $employee_name = $row['employee_name'] ?? "";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Leave Management System</title>
  <link rel="stylesheet" href="index.css" />
  <link rel="stylesheet" href="footer.css" />
</head>
<body>

<!-- Sidebar -->
<aside class="sidebar" id="sidebar">
  <div class="sidebar-header">
    <h2>LeaveMgr</h2>
  </div>

  <ul class="menu">
    <li class="active"><a href="#"><span>🏠</span> Dashboard</a></li>
    <li><a href="New_Leave.php"><span>📝</span> New Leave</a></li>
    <li><a href="My_leaves.php"><span>📅</span> My Leaves</a></li>
    <li><a href="fetch_staff.php"><span>👥</span> Staff Directory</a></li>
    <li><a href="settings.php"><span>⚙️</span> Settings</a></li>

    <?php if (isset($_SESSION['employee_id'])): ?>
      <li><a href="logout.php"><span>🚪</span> Logout</a></li>
    <?php else: ?>
      <li><a href="login.php"><span>🚪</span> Login</a></li>
    <?php endif; ?>
  </ul>
</aside>

<!-- Content Area -->
<div class="content-area" id="content">

<header>
  <div class="header-container">
    <div class="logo">
      <h2 style="margin: 0;">Leave Manager</h2>
      <sub>University Leave Management</sub>
    </div>

    <form method="GET" action="search_faculty.php">
      <div class="search-box">
        <input
          type="search"
          placeholder="Search faculty"
          name="search"
          required
        />
      </div>
    </form>

    <div class="notification">
      <a href="notifications.php">
        <span>&#128276;</span>
      </a>
    </div>

    <div class="settings">
      <a href="settings.php"><span>&#9881;</span></a>
    </div>

    <!-- Dynamic Login/Profile Section -->
    <div class="login">
      <?php if ($employee_name != ""): ?>
        <div class="user-info">
          <strong><?php echo htmlspecialchars($employee_name); ?></strong>
        </div>
      <?php else: ?>
        <a href="login.php">
          <button class="login-btn">Login</button>
        </a>
      <?php endif; ?>
    </div>

  </div>
</header>

<main class="main">
  <button id="toggleSidebarBtn" class="toggle-btn">☰ Dashboard</button>

  <?php if ($employee_name != ""): ?>
    <h3>Welcome back, <?php echo htmlspecialchars($employee_name); ?></h3>
  <?php else: ?>
    <h3>Welcome to the Leave Management System</h3>
  <?php endif; ?>

  <p>Here's your overview</p>

  <div class="leave-button">
    <a href="New_Leave.php"><button>New Leave</button></a>
  </div>

  <div class="leaves-container">
    <div><p>Annual leaves</p><pre>30</pre></div>
    <div><p>Sick leaves</p><pre>10</pre></div>
    <div><p>Personal leaves</p><pre>10</pre></div>
    <div><p>Other leaves</p><pre>10</pre></div>
  </div>

  <div class="dashboard-section">
    <div class="card recent-leaves">
      <h2>Recent Leave Requests</h2>
      <p class="subtitle">Latest leave requests from your department</p>
      <div id="leave-container">
        <div class="loading">Loading recent leaves...</div>
      </div>
    </div>

    <div class="card department-status">
      <h2>Department Status</h2>
      <p class="subtitle">Current availability of faculty members</p>
      <div id="status-container">
        <div class="loading">Loading department status...</div>
      </div>
    </div>
  </div>

</main>
</div>

<script>
function fetchLeaveData() {
  fetch('fetch_leave.php')
    .then(res => res.text())
    .then(html => {
      document.getElementById('leave-container').innerHTML = html;
    });
}

function fetchStatusData() {
  fetch('fetch_status.php')
    .then(res => res.text())
    .then(html => {
      document.getElementById('status-container').innerHTML = html;
    });
}

fetchLeaveData();
fetchStatusData();
setInterval(() => {
  fetchLeaveData();
  fetchStatusData();
}, 15000);
</script>

</body>
</html>
