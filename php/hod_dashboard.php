<?php
session_start();
include "db_connect.php";

/* ================= SECURITY CHECK ================= */

if (
    !isset($_SESSION['employee_id']) ||
    !isset($_SESSION['role']) ||
    $_SESSION['role'] !== 'HOD'
) {
    header("Location: login.php");
    exit();
}

/* ================= SESSION VALUES ================= */

$hod_id = $_SESSION['employee_id'];
$dept   = $_SESSION['department'] ?? "";

/* ================= SAFETY CHECK ================= */

if (empty($dept)) {
    echo "Department not found in session!";
    exit();
}

/* ================= FETCH HOD NAME ================= */

$stmtName = $conn->prepare(
    "SELECT employee_name FROM employees WHERE employee_id = ?"
);
$stmtName->bind_param("s", $hod_id);
$stmtName->execute();
$resultName = $stmtName->get_result();
$rowName = $resultName->fetch_assoc();

$hod_name = $rowName['employee_name'] ?? "HOD";

/* ================= FUNCTION TO GET COUNT ================= */

function getCount($conn, $dept, $status = null) {

    if ($status !== null) {
        $stmt = $conn->prepare(
            "SELECT COUNT(*) AS c 
             FROM leave_applications 
             WHERE department=? AND status=?"
        );
        $stmt->bind_param("ss", $dept, $status);
    } else {
        $stmt = $conn->prepare(
            "SELECT COUNT(*) AS c 
             FROM employees 
             WHERE department=?"
        );
        $stmt->bind_param("s", $dept);
    }

    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    return $row['c'] ?? 0;
}

/* ================= FETCH COUNTS ================= */

$pending  = getCount($conn, $dept, "Pending");
$approved = getCount($conn, $dept, "Approved");
$rejected = getCount($conn, $dept, "Rejected");
$staff    = getCount($conn, $dept);

?>

<!DOCTYPE html>
<html>
<head>
    <title>HOD Dashboard</title>
    <link rel="stylesheet" href="index.css">
    <link rel="stylesheet" href="footer.css">
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="sidebar-header">
        <h2>HOD Panel</h2>
    </div>
    <ul class="menu">
        <li class="active"><a href="hod_dashboard.php">Dashboard</a></li>
        <li><a href="pending_leaves.php">Pending Leaves</a></li>
        <li><a href="fetch_staff.php">Staff List</a></li>
        <li><a href="notifications.php">Notifications</a></li>
        <li><a href="settings.php">Settings</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</div>

<!-- CONTENT AREA -->
<div class="content-area">

<header>
    <div class="header-container">
        <div class="logo">
            <h2>
                Welcome, <?php echo htmlspecialchars($hod_name); ?> (HOD)
            </h2>
        </div>
    </div>
</header>

<div class="main">

    <!-- DASHBOARD COUNTS -->
    <div class="leaves-container">

        <div>
            <p>Pending Leaves</p>
            <pre><?php echo $pending; ?></pre>
        </div>

        <div>
            <p>Approved Leaves</p>
            <pre><?php echo $approved; ?></pre>
        </div>

        <div>
            <p>Rejected Leaves</p>
            <pre><?php echo $rejected; ?></pre>
        </div>

        <div>
            <p>Total Staff</p>
            <pre><?php echo $staff; ?></pre>
        </div>

    </div>

    <!-- 🔥 WORKFLOW IMAGE SECTION -->
    <div class="workflow-card">
        <h2>Leave Approval Workflow</h2>
        <img src="images/workflow.png" 
             alt="Leave Management Workflow" 
             style="width:90%; max-width:900px; border-radius:12px; box-shadow:0 4px 20px rgba(0,0,0,0.1);">
    </div>

</div>

<!-- ================= FOOTER ================= -->
<footer class="footer">
    <div class="footer-container">
        
        <div class="footer-col">
            <h3 class="footer-logo">HOD Panel</h3>
            <p>Faculty Leave Management System</p>
            <p>Department Dashboard</p>
        </div>

        <div class="footer-col">
            <h4>Quick Links</h4>
            <a href="hod_dashboard.php">Dashboard</a>
            <a href="pending_leaves.php">Pending Leaves</a>
            <a href="fetch_staff.php">Staff List</a>
            <a href="settings.php">Settings</a>
        </div>

        <div class="footer-col">
            <h4>Support</h4>
            <a href="#">Help Center</a>
            <a href="#">Contact Admin</a>
            <a href="#">Report Issue</a>
        </div>

        <div class="footer-col">
            <h4>Contact</h4>
            <p>Email: cg515887@gmail.com</p>
            <p>Phone: +91 8790965843</p>
        </div>

    </div>

    <hr class="footer-line">

    <div class="footer-bottom">
        <p>© 2026 Faculty Leave Management System | All Rights Reserved</p>
        <div class="footer-links">
            <a href="#">Privacy Policy</a>
            <a href="#">Terms</a>
        </div>
    </div>
</footer>

</div> <!-- END content-area -->

</body>
</html>
