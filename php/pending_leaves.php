<?php
session_start();
include "db_connect.php";

// Safety check
if (!isset($_SESSION['department'])) {
    echo "Department not found!";
    exit();
}

$dept = $_SESSION['department'];

// Fetch pending leaves for this department
$result = mysqli_query($conn,
    "SELECT * FROM leave_applications 
     WHERE department='$dept' AND status='Pending'");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pending Leaves</title>
    <link rel="stylesheet" href="My_leaves.css">
</head>
<body>

<h3>Pending Leave Requests</h3>

<table>
<tr>
    <th>Staff ID</th>
    <th>Name</th>
    <th>Leave Type</th>
    <th>From</th>
    <th>To</th>
    <th>Reason</th>
    <th>Action</th>
</tr>

<?php
if(mysqli_num_rows($result) > 0) {

    while($row = mysqli_fetch_assoc($result)) {
?>
<tr>
    <td><?php echo $row['employee_id']; ?></td>
    <td><?php echo $row['employee_name']; ?></td>
    <td><?php echo $row['leave_type']; ?></td>
    <td><?php echo $row['start_date']; ?></td>
    <td><?php echo $row['end_date']; ?></td>
    <td><?php echo $row['reason']; ?></td>
    <td>
        <a href="approve_leave.php?id=<?php echo $row['id']; ?>&action=approve">
            <button class="approve-btn">Approve</button>
        </a>

        <a href="approve_leave.php?id=<?php echo $row['id']; ?>&action=reject">
            <button class="approve-btn" style="background:red;">Reject</button>
        </a>
    </td>
</tr>
<?php
    }

} else {
?>
<tr>
    <td colspan="7">No Pending Leave Requests</td>
</tr>
<?php
}
?>

</table>

</body>
</html>
