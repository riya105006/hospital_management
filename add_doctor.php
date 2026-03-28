<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
<title>Add Doctor</title>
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
<h2>Add Doctor</h2>

<form method="POST">

<label>Name</label>
<input type="text" name="name" required>

<label>Specialization</label>
<input type="text" name="specialization" required>

<button name="submit">Add Doctor</button>

</form>

<?php
if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $spec = $_POST['specialization'];

    $conn->query("INSERT INTO Doctor(name, specialization)
    VALUES('$name','$spec')");

    echo "<p style='color:green;'>Doctor Added Successfully</p>";
}
?>

</div>
</body>
</html>