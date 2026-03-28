<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Patient</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    <h1>🏥 Hospital System</h1>
    <a href="index.php">Home</a>
    <a href="add_patient.php">Add Patient</a>
    <a href="add_doctor.php">Add Doctor</a>
    <a href="add_appointment.php">Appointment</a>
    <a href="view_appointments.php">View</a>
    <a href="search_patient.php">Search</a>
</div>

<div class="container">
    <h2>Add Patient</h2>

    <?php
    if(isset($_POST['submit'])){
        $name = $conn->real_escape_string($_POST['name']);
        $age = $conn->real_escape_string($_POST['age']);
        $gender = $conn->real_escape_string($_POST['gender']);
        $phone = $conn->real_escape_string($_POST['phone']);
        $address = $conn->real_escape_string($_POST['address']);

        $sql = "INSERT INTO Patient(name, age, gender, phone, address) 
                VALUES('$name', '$age', '$gender', '$phone', '$address')";

        if($conn->query($sql)){
            echo "<p class='success'>✔ Patient added successfully!</p>";
        } else {
            echo "<p class='error'>❌ Error: ".$conn->error."</p>";
        }
    }
    ?>

    <form method="POST">

        <label>Name</label>
        <input type="text" name="name" placeholder="Enter full name" required>

        <label>Age</label>
        <input type="number" name="age" placeholder="Enter age" required>

        <label>Gender</label>
        <select name="gender" required>
            <option value="">Select Gender</option>
            <option>Male</option>
            <option>Female</option>
            <option>Other</option>
        </select>

        <label>Phone</label>
        <input type="text" name="phone" placeholder="Enter phone number">

        <label>Address</label>
        <input type="text" name="address" placeholder="Enter address">

        <button name="submit">Add Patient</button>

    </form>
</div>

</body>
</html>