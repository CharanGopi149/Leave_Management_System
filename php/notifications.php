<?php
session_start();
$empID = $_SESSION['employee_id'];

// Create a database connection
$conn = mysqli_connect('localhost', 'root', '', 'faculty_db');

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// SQL query to get leave applications of the logged-in employee
$sql = "SELECT * FROM leave_applications WHERE start_date = CURRENT_DATE()";
$result = mysqli_query($conn, $sql);

// Check if any records found
if (mysqli_num_rows($result) > 0) {

    echo "<h3>Leave Applications from whole Department</h3>";

    echo "<table border='1' cellpadding='8' cellspacing='0'>
        <tr>
            <th>Employee Name</th>
            <th>Leave Type</th>
            <th>Start Date</th>
            <th>End Date</th>
            <th>Duration</th>
            <th>Reason</th>
            <th>Status</th>
            <th>Action</th>
        </tr>";

    while ($row = mysqli_fetch_assoc($result)) {

        echo "<tr>
                <td>{$row['employee_name']}</td>
                <td>{$row['leave_type']}</td>
                <td>{$row['start_date']}</td>
                <td>{$row['end_date']}</td>
                <td>{$row['duration']}</td>
                <td>{$row['reason']}</td>
                <td>";

        // Status with color
        if ($row['status'] == 'Approved') {
            echo "<span style='color: green; font-weight: bold;'>Approved</span>";
        } else {
            echo "<span style='color: orange; font-weight: bold;'>Pending</span>";
        }

        echo "</td><td>";

        // Show Approve button ONLY if status is Pending
        if ($row['status'] !== 'Approved') {
            echo "
                <form action='approve_leave.php' method='POST'>
                    <input type='hidden' name='leave_id' value='{$row['id']}'>
                    <button type='submit' class='approve-btn'>Approve</button>
                </form>";
        } else {
            echo "<span style='color: green; font-weight: bold;'>Approved</span>";
        }

        echo "</td></tr>";
    }

    echo "</table>";

} else {
    echo "<p>No leave applications found.</p>";
}

// Close connection
mysqli_close($conn);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Notifications</title>
    <link rel="stylesheet" href="My_leaves.css">
</head>
<body>
    <a href="index.php"><button>Home</button></a>
</body>
</html>