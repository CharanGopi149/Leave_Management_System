<?php
session_start();

// Retrieve employee ID from session
$empID = $_SESSION['employee_id'];

// Create a database connection
$conn = mysqli_connect('localhost', 'root', '', 'faculty_db');

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// SQL query to get leave applications of the logged-in employee
$sql = "SELECT * FROM leave_applications WHERE employee_id = '$empID'";
$result = mysqli_query($conn, $sql);

// Check if any records found
if (mysqli_num_rows($result) > 0) {
    echo "<h3>Leave Applications for Employee ID: $empID</h3>";
    echo "<table border='1' cellpadding='8' cellspacing='0'>
            <tr>
                <th>Employee Name</th>
                <th>Leave Type</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th>Duration</th>
                <th>Reason</th>
            </tr>";

    // Fetch and display records
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
                <td>{$row['employee_name']}</td>
                <td>{$row['leave_type']}</td>
                <td>{$row['start_date']}</td>
                <td>{$row['end_date']}</td>
                <td>{$row['duration']}</td>
                <td>{$row['reason']}</td>
              </tr>";
    }

    echo "</table>";
} else {
    echo "<p>No leave applications found for Employee ID: $empID</p>";
}

// Close connection
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My leaves</title>
    <link rel="stylesheet" href="My_leaves.css">
</head>
<body>
    <a href="index.php"><button>Home</button></a>
</body>
</html>