<?php
$conn = new mysqli('localhost', 'root', '', 'faculty_db');
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT short_code, name, designation, status, back_date FROM faculty_status ORDER BY name";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
    if ($row['status'] === 'Available') {
      echo "
        <div class='status-item'>
          <div class='avatar'>{$row['short_code']}</div>
          <div class='status-info'>
            <h3>{$row['name']}</h3>
            <p>{$row['designation']}</p>
          </div>
          <span class='badge available'>Available</span>
        </div>
      ";
    } else {
      echo "
        <div class='status-item'>
          <div class='avatar'>{$row['short_code']}</div>
          <div class='status-info'>
            <h3>{$row['name']}</h3>
            <p>{$row['designation']}</p>
          </div>
          <div class='onleave-info'>
            <span class='badge onleave'>On Leave</span>
            <p class='back'>Back: " . date('M d', strtotime($row['back_date'])) . "</p>
          </div>
        </div>
      ";
    }
  }
} else {
  echo "<p>No faculty status data found.</p>";
}

$conn->close();
?>
