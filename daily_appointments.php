<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Today's Appointments</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Navbar -->
<div class="navbar">
    <h1>🏥 Hospital System</h1>
    <a href="index.php">Home</a>
    <a href="view_appointments.php">All Appointments</a>
    <a href="daily_appointments.php">Today</a>
</div>

<!-- Container -->
<div class="container">
    <h2>Today's Appointments</h2>

    <table>
        <tr>
            <th>Patient Name</th>
            <th>Doctor Name</th>
            <th>Date</th>
            <th>Time</th>
        </tr>

        <?php
        // Fetch today's appointments from the VIEW
        $sql = "SELECT * FROM DailyAppointments";
        $result = $conn->query($sql);

        if($result && $result->num_rows > 0){
            while($row = $result->fetch_assoc()){
                echo "<tr>
                        <td>{$row['patient_name']}</td>
                        <td>{$row['doctor_name']}</td>
                        <td>{$row['appointment_date']}</td>
                        <td>{$row['appointment_time']}</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='4' class='error'>❌ No appointments for today</td></tr>";
        }
        ?>
    </table>
</div>

</body>
</html>