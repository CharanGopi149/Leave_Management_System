<?php
session_start();
include "db_connect.php";

$employee_id = $_POST['employee_id'];
$password    = $_POST['password'];
$role        = $_POST['role'];

$sql = "SELECT * FROM employees 
        WHERE employee_id='$employee_id' 
        AND password='$password' 
        AND role='$role'";

$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 1) {

    $row = mysqli_fetch_assoc($result);

    $_SESSION['employee_id']   = $row['employee_id'];
    $_SESSION['employee_name'] = $row['name'];
    $_SESSION['role']          = $row['role'];

    /* ✅ REQUIRED FOR HOD DASHBOARD */
    $_SESSION['department']    = $row['department'];

    /* ROLE BASED REDIRECTION */
    if ($role == "Staff") {
        header("Location: index.php");
    } 
    elseif ($role == "HOD") {
        header("Location: hod_dashboard.php");
    } 
    elseif ($role == "Admin") {
        header("Location: admin_dashboard.php");
    }

} else {
    echo "<script>
            alert('Invalid Login Details');
            window.location='login.php';
          </script>";
}
?>
