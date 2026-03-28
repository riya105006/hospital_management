<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>View Appointments</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Navbar -->
<div class="navbar">
    <h1>🏥 Hospital System</h1>
    <a href="index.php">Home</a>
    <a href="add_patient.php">Add Patient</a>
    <a href="add_doctor.php">Add Doctor</a>
    <a href="add_appointment.php">Appointment</a>
    <a href="view_appointments.php">View</a>
    <a href="search_patient.php">Search</a>
</div>

<!-- Container -->
<div class="container">
    <h2>All Appointments</h2>

    <?php
    // Show success message after deletion
    if(isset($_GET['msg']) && $_GET['msg'] == 'deleted'){
        echo "<p class='success'>✔ Appointment deleted successfully!</p>";
    }
    ?>

    <table>
        <tr>
            <th>Patient Name</th>
            <th>Doctor Name</th>
            <th>Date</th>
            <th>Time</th>
            <th>Action</th>
        </tr>

        <?php
        $sql = "SELECT a.appointment_id, 
                       p.name AS patient_name, 
                       d.name AS doctor_name, 
                       a.appointment_date, 
                       a.appointment_time
                FROM Appointment a
                JOIN Patient p ON a.patient_id = p.patient_id
                JOIN Doctor d ON a.doctor_id = d.doctor_id
                ORDER BY a.appointment_date, a.appointment_time";

        $result = $conn->query($sql);

        if($result->num_rows > 0){
            while($row = $result->fetch_assoc()){
                echo "<tr>
                    <td>{$row['patient_name']}</td>
                    <td>{$row['doctor_name']}</td>
                    <td>{$row['appointment_date']}</td>
                    <td>{$row['appointment_time']}</td>
                    <td>
                        <a class='delete-btn' href='delete_appointment.php?id={$row['appointment_id']}' onclick=\"return confirm('Are you sure you want to delete this appointment?');\">Delete</a>
                    </td>
                </tr>";
            }
        } else {
            echo "<tr><td colspan='5' class='error'>❌ No appointments found</td></tr>";
        }
        ?>
    </table>
</div>

</body>
</html>