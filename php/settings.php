<?php
// settings.php
// Single-file settings page + update handler
// Requires: db_connect.php that creates $conn (mysqli)
// Make sure session_start() runs before any output.

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require_once 'db_connect.php'; // <-- provide your mysqli connection here

// Simple auth check
if (!isset($_SESSION['employee_id'])) {
    // Not logged in; redirect to login
    header("Location: login.php");
    exit();
}

$employee_id = $_SESSION['employee_id'];
$msg = '';
$msg_type = 'info';

// Generate CSRF token for the form if missing
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// If POST: handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $csrf = $_POST['csrf_token'] ?? '';
    if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], (string)$csrf)) {
        $msg = "Invalid CSRF token.";
        $msg_type = 'error';
    } else {

        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');

        // Validation
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $msg = "Invalid email address.";
            $msg_type = 'error';
        } elseif (!preg_match('/^[0-9]{10}$/', $phone)) {
            $msg = "Phone number must be 10 digits.";
            $msg_type = 'error';
        } else {

            $stmt = $conn->prepare(
                "UPDATE employees SET email = ?, phone = ? WHERE employee_id = ?"
            );

            if ($stmt === false) {
                $msg = "Server error (prepare failed).";
                $msg_type = 'error';
            } else {
                $stmt->bind_param("sss", $email, $phone, $employee_id);

                if ($stmt->execute()) {
                    $msg = "Email and phone updated successfully.";
                    $msg_type = 'success';
                } else {
                    $msg = "Database error while updating.";
                    $msg_type = 'error';
                }
                $stmt->close();
            }
        }
    }

    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}


// Fetch current user data for the form (always read fresh)
$stmt = $conn->prepare(
    "SELECT employee_id, email, phone FROM employees WHERE employee_id = ?"
);
$stmt->bind_param("s", $employee_id);
$stmt->execute();
$stmt->bind_result($db_employee_id, $db_email, $db_phone);
$stmt->fetch();
$stmt->close();


// HTML output (settings form)
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Settings</title>
<link rel="stylesheet" href="settings.css">
</head>
<body>

<div class="settings-container">
    <div class="settings-card">

        <h2>Account Settings</h2>

        <?php if ($msg): ?>
            <div class="msg <?= htmlentities($msg_type) ?>">
                <?= htmlentities($msg) ?>
            </div>
        <?php endif; ?>

        <form method="post" autocomplete="off" novalidate>
            <input type="hidden" name="csrf_token" value="<?= htmlentities($_SESSION['csrf_token']) ?>">

            <label>Employee ID (cannot change)
                <input type="text" name="employee_id" value="<?= htmlentities($db_employee_id) ?>" readonly>
            </label>

            <label>Full name
                <input type="text" name="employee_name" value="<?= htmlentities($db_employee_name ?? '') ?>" required>
            </label>

            <hr>

            <label>Email
                <input type="email" name="email" value="<?= htmlentities($db_email ?? '') ?>" required>
            </label>

            <label>Phone Number
                <input type="text" name="phone" value="<?= htmlentities($db_phone ?? '') ?>" required>
            </label>


            <h4>Change password (leave blank to keep current)</h4>

            <label>New password
                <input type="password" name="new_password" placeholder="New password">
            </label>

            <label>Confirm new password
                <input type="password" name="confirm_password" placeholder="Confirm new password">
            </label>

            <button type="submit">Update</button>
        </form>

    </div>
</div>

</body>
</html>
