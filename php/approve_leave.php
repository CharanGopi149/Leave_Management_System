<?php
session_start();
include "db_connect.php";

// Safety check
if (!isset($_GET['id']) || !isset($_GET['action'])) {
    header("Location: pending_leaves.php");
    exit();
}

$id     = $_GET['id'];
$action = $_GET['action'];

// Validate action
if ($action == "approve") {
    $status = "Approved";

    // 🔹 Added Status Code Update (HOD Recommendation)
    $leave_id = $id;
    mysqli_query($conn, "UPDATE leave_applications 
                          SET status_code = 200 
                          WHERE id = '$leave_id'");

} elseif ($action == "reject") {
    $status = "Rejected";
} else {
    header("Location: pending_leaves.php");
    exit();
}

// Update correct table and correct column (Your existing code unchanged)
mysqli_query($conn,
    "UPDATE leave_applications 
     SET status='$status' 
     WHERE id='$id'");

// Redirect back
header("Location: pending_leaves.php");
exit();
?>
