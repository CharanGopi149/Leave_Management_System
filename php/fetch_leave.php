<?php
$conn = new mysqli('localhost', 'root', '', 'faculty_db');
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT employee_name, leave_type, start_date, end_date, duration, status FROM leave_applications ORDER BY submitted_at DESC LIMIT 5";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
    $badgeClass = $row['status'] === 'approved' ? 'approved' : ($row['status'] === 'pending' ? 'pending' : 'rejected');
    echo "
      <div class='leave-item'>
        <div class='leave-info'>
          <h3>{$row['employee_name']}</h3>
          <p>{$row['leave_type']} • " . date('M d', strtotime($row['start_date'])) . "–" . date('d, Y', strtotime($row['end_date'])) . "</p>
        </div>
        <div class='leave-status'>
          <span class='days'>{$row['duration']}</span>
          <span class='badge {$badgeClass}'>{$row['status']}</span>
        </div>
      </div>
    ";
  }
} else {
  echo "<p>No leave requests found.</p>";
}

$conn->close();
?>
