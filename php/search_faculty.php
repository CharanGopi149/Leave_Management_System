
<?php
include "db_connect.php";

if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);

    $query = "SELECT employee_name, email, phone, designation
              FROM employees
              WHERE employee_name LIKE '%$search%'
                 OR email LIKE '%$search%'
                 OR designation LIKE '%$search%'";

    $result = mysqli_query($conn, $query);

    echo "<div class='search-results'>";

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<div class='faculty-card'>";
            echo "<p><strong>Name:</strong> {$row['employee_name']}</p>";
            echo "<p><strong>Email:</strong> {$row['email']}</p>";
            echo "<p><strong>Phone:</strong> {$row['phone']}</p>";
            echo "<p><strong>Designation:</strong> {$row['designation']}</p>";
            echo "</div>";
        }
    } else {
        echo "<p class='no-results'>No faculty found.</p>";
    }

    echo "</div>";
}
?>
<html>
<head><style>
/* Search Results Container */
.search-results {
    margin: 30px auto;
    max-width: 800px;
}

/* Faculty Card */
.faculty-card {
    background: #ffffff;
    border: 1px solid #e0e0e0;
    border-left: 5px solid #4a6cf7;
    padding: 18px 22px;
    margin-bottom: 15px;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.faculty-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
}

/* Text Styling */
.faculty-card p {
    margin: 6px 0;
    font-size: 15px;
    color: #333;
}

.faculty-card strong {
    color: #111;
    min-width: 110px;
    display: inline-block;
}

/* No Results Message */
.no-results {
    text-align: center;
    margin-top: 40px;
    color: #777;
    font-size: 16px;
}

/* Highlight search keyword (optional) */
.highlight {
    background-color: #fff3cd;
    padding: 2px 4px;
    border-radius: 3px;
}
</style>

</head>
</html>
