<?php
session_start();

$servername = "localhost";  
$username = "root";         
$password = ""; 
$dbname = "faculty_db";     

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $employee_name = $_POST['employee_name'];
    $employee_id = $_POST['employee_id'];
    $leave_type = $_POST['leave_type'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $duration =$_POST['duration'];
    $reason = $_POST['reason'];

    
    $_SESSION['employee_id']=$employee_id;

    $sql = "INSERT INTO leave_applications(employee_name, employee_id, leave_type, start_date, end_date, duration,reason)
            VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssss", $employee_name, $employee_id, $leave_type, $start_date, $end_date, $duration,$reason);

    if ($stmt->execute()) {
        echo "<script>alert('Leave Application Submitted'); window.location.href='My_leaves.php';</script>";
    } else {
        echo "<h3 style='color:red; text-align:center;'>Error submitting form: " . $conn->error . "</h3>";
    }

    $stmt->close();
    $conn->close();
}
?>
