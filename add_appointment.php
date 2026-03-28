<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
<title>Book Appointment</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
<a href="index.php">Home</a>
<a href="add_patient.php">Add Patient</a>
<a href="add_doctor.php">Add Doctor</a>
<a href="add_appointment.php">Appointment</a>
<a href="view_appointments.php">View</a>
<a href="search_patient.php">Search</a>
</div>

<div class="container">
<h2>Book Appointment</h2>

<form method="POST">

<label>Select Patient</label>
<select name="patient_id" required>
<option value="">Select Patient</option>
<?php
$res = $conn->query("SELECT * FROM Patient");
while($row = $res->fetch_assoc()){
echo "<option value='{$row['patient_id']}'>{$row['name']}</option>";
}
?>
</select>

<label>Select Doctor</label>
<select name="doctor_id" required>
<option value="">Select Doctor</option>
<?php
$res = $conn->query("SELECT * FROM Doctor");
while($row = $res->fetch_assoc()){
echo "<option value='{$row['doctor_id']}'>{$row['name']}</option>";
}
?>
</select>

<label>Date</label>
<input type="date" name="date" required>

<label>Time</label>
<input type="time" name="time" required>

<button name="submit">Book Appointment</button>

</form>

<?php
if(isset($_POST['submit'])){
    $pid = $_POST['patient_id'];
    $did = $_POST['doctor_id'];
    $date = $_POST['date'];
    $time = $_POST['time'];

    $conn->query("INSERT INTO Appointment(patient_id, doctor_id, appointment_date, appointment_time)
    VALUES('$pid','$did','$date','$time')");

    echo "<p style='color:green;'>Appointment Booked Successfully</p>";
}
?>

</div>
</body>
</html>