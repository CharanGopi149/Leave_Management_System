<?php
session_start();
include "db_connect.php";

/* Security check – only HOD can access */
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'HOD') {
    header("Location: login.php");
    exit();
}

/* ✅ SAFE department fetch (prevents warning) */
$dept = $_SESSION['department'] ?? '';

if ($dept == '') {
    die("Department not found in session. Please login again.");
}

/* ✅ CORRECT TABLE: employees (NOT staff) */
$sql = "SELECT employee_id, employee_name, email, department, role 
        FROM employees 
        WHERE department = '$dept' AND role = 'Staff'";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Department Staff List</title>

    <!-- ✅ YOUR CSS (UNCHANGED) -->
    <style>
        body {
            font-family: "Poppins", Arial, sans-serif;
            background-color: #f5f7fa;
            margin: 0;
            padding: 20px;
            color: #333;
        }

        h3 {
            text-align: center;
            color: #2a5298;
            font-size: 24px;
            margin-bottom: 20px;
        }

        table {
            width: 90%;
            margin: 0 auto;
            border-collapse: collapse;
            box-shadow: 0 0 12px rgba(0, 0, 0, 0.1);
            background-color: white;
            border-radius: 8px;
            overflow: hidden;
        }

        th, td {
            padding: 12px 15px;
            text-align: center;
        }

        th {
            background-color: #2a5298;
            color: white;
            text-transform: uppercase;
            font-size: 14px;
            letter-spacing: 0.5px;
        }

        td {
            border-bottom: 1px solid #ddd;
            font-size: 14px;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: #eef2ff;
            transition: background 0.3s ease;
        }

        p {
            text-align: center;
            font-size: 18px;
            color: #666;
        }

        button {
            display: block;
            margin: 30px auto;
            padding: 10px 20px;
            background-color: #2a5298;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        button:hover {
            background-color: #1e3c72;
        }

        a {
            text-decoration: none;
        }
    </style>
</head>
<body>

<h3>Staff List – <?php echo htmlspecialchars($dept); ?> Department</h3>

<?php if (mysqli_num_rows($result) > 0) { ?>

<table>
    <tr>
        <th>Staff ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Department</th>
        <th>Role</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?php echo $row['employee_id']; ?></td>
        <td><?php echo $row['employee_name']; ?></td>
        <td><?php echo $row['email']; ?></td>
        <td><?php echo $row['department']; ?></td>
        <td><?php echo $row['role']; ?></td>
    </tr>
    <?php } ?>

</table>

<?php } else { ?>
    <p>No staff found for this department.</p>
<?php } ?>

<a href="hod_dashboard.php">
    <button>Back to Dashboard</button>
</a>

</body>
</html>
