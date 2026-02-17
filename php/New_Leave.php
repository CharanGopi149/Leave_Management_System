<?php
session_start();

// DATABASE CONNECTION
$conn = new mysqli("localhost","root","","faculty_db");

// Check if user is logged in
if (!isset($_SESSION['employee_id'])) {
    header("Location: login.php");
    exit();
}

// SESSION VALUES
$employee_id = $_SESSION['employee_id'];

/* ✅ SAFELY FETCH employee_name + department IF NOT IN SESSION */
if (!isset($_SESSION['employee_name']) || !isset($_SESSION['department'])) {

    $fetch_sql = "SELECT employee_name, department 
                  FROM employees 
                  WHERE employee_id = '$employee_id'";

    $fetch_result = $conn->query($fetch_sql);

    if ($fetch_result && $fetch_result->num_rows > 0) {
        $row = $fetch_result->fetch_assoc();
        $_SESSION['employee_name'] = $row['employee_name'];
        $_SESSION['department']    = $row['department'];
    } else {
        die("User record not found. Please contact admin.");
    }
}

$employee_name = $_SESSION['employee_name'];
$department    = $_SESSION['department'];

// FORM SUBMIT
if(isset($_POST['submit_leave'])){

$leave_type = $_POST['leave_type'];
$start_date = $_POST['start_date'];
$end_date   = $_POST['end_date'];
$duration   = $_POST['duration'];
$reason     = $_POST['reason'];

$attachment_path = "";

// FILE UPLOAD
if(isset($_FILES['leave_file']) && $_FILES['leave_file']['error']==0){

$allowed=['jpg','jpeg','png','pdf'];

$file_name=$_FILES['leave_file']['name'];
$file_tmp=$_FILES['leave_file']['tmp_name'];

$file_ext=strtolower(pathinfo($file_name,PATHINFO_EXTENSION));

if(in_array($file_ext,$allowed)){

$new_name=time()."_".$file_name;
$upload_path="uploads/".$new_name;

move_uploaded_file($file_tmp,$upload_path);

$attachment_path=$upload_path;
}
}

// INSERT INTO DATABASE (NOTHING REMOVED)
$sql="INSERT INTO leave_applications
(employee_name, employee_id, department, leave_type, start_date, end_date, duration, reason, attachment, status)
VALUES
('$employee_name', '$employee_id', '$department', '$leave_type', '$start_date', '$end_date', '$duration', '$reason', '$attachment_path', 'Pending')";

$conn->query($sql);

echo "<script>alert('Leave Applied Successfully!');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Leave Application Form</title>

<style>
body{
font-family:'Poppins',sans-serif;
background:#f5f7fa;
margin:0;
display:flex;
flex-direction:column;
align-items:center;
}

header{
width:100%;
background:#fff;
text-align:center;
padding:20px;
font-size:28px;
font-weight:600;
box-shadow:0 4px 8px rgba(0,0,0,0.1);
}

form{
background:white;
padding:40px;
border-radius:12px;
width:90%;
max-width:700px;
margin-top:30px;
box-shadow:0 4px 12px rgba(0,0,0,0.1);
}

label{
display:block;
margin-top:15px;
font-weight:bold;
}

input,select,textarea{
width:100%;
padding:12px;
margin-top:8px;
border-radius:8px;
border:1px solid #ccc;
}

button{
width:100%;
padding:14px;
margin-top:30px;
background:#007bff;
color:white;
border:none;
border-radius:8px;
font-size:18px;
cursor:pointer;
}

button:hover{
background:#0056b3;
}
</style>

</head>

<body>

<header>Leave Application Form</header>

<form method="POST" enctype="multipart/form-data">

<!-- SESSION BASED USER -->
<input type="hidden" name="employee_id" value="<?php echo $employee_id; ?>">
<input type="hidden" name="employee_name" value="<?php echo $employee_name; ?>">

<label>Employee Name:</label>
<input type="text" value="<?php echo $employee_name; ?>" readonly>

<label>Employee ID:</label>
<input type="text" value="<?php echo $employee_id; ?>" readonly>

<label>Leave Type:</label>
<select name="leave_type" required>
<option value="">-- Select Leave Type --</option>
<option>Casual Leave</option>
<option>Sick Leave</option>
<option>Earned Leave</option>
<option>Maternity Leave</option>
<option>Paternity Leave</option>
<option>Study Leave</option>
<option>Compensatory Leave</option>
<option>Bereavement Leave</option>
</select>

<label>Start Date:</label>
<input type="date" name="start_date" id="start_date" required>

<label>End Date:</label>
<input type="date" name="end_date" id="end_date" required>

<label>Duration (Auto Calculated):</label>
<input type="text" name="duration" id="duration" readonly>

<label>Reason:</label>
<textarea name="reason" rows="5" required></textarea>

<label>Attach Document (Medical proof optional):</label>
<input type="file" name="leave_file" accept=".pdf,.jpg,.jpeg,.png">

<button type="submit" name="submit_leave">Submit Application</button>

</form>

<script>
// AUTO CALCULATE DURATION + DATE VALIDATION
const start=document.getElementById("start_date");
const end=document.getElementById("end_date");
const duration=document.getElementById("duration");

function calcDays(){
if(start.value && end.value){
let s=new Date(start.value);
let e=new Date(end.value);
if(e<s){
alert("End date cannot be before start date!");
end.value="";
duration.value="";
return;
}
let diff=(e-s)/(1000*60*60*24)+1;
duration.value=diff+" days";
}
}

start.addEventListener("change",calcDays);
end.addEventListener("change",calcDays);
</script>

</body>
</html>
