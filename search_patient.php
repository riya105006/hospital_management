<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Search Patient</title>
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
<a href="view_logs.php">Logs</a>
</div>

<div class="container">
<h2>Search Patient</h2>

<form method="GET">
<input type="text" name="search" placeholder="Enter patient name" required>
<button type="submit">Search</button>
</form>

<hr>

<?php
if(isset($_GET['search'])){
    $search = $_GET['search'];

    $sql = "SELECT * FROM Patient WHERE name LIKE '%$search%'";
    $result = $conn->query($sql);

    if($result->num_rows > 0){
        echo "<table border='1' width='100%' cellpadding='10'>";
        echo "<tr>
                <th>Name</th>
                <th>Age</th>
                <th>Gender</th>
                <th>Phone</th>
                <th>Address</th>
              </tr>";

        while($row = $result->fetch_assoc()){
            echo "<tr>
                    <td>{$row['name']}</td>
                    <td>{$row['age']}</td>
                    <td>{$row['gender']}</td>
                    <td>{$row['phone']}</td>
                    <td>{$row['address']}</td>
                  </tr>";
        }

        echo "</table>";
    } else {
        echo "<p style='color:red;'>❌ No patient found</p>";
    }
}
?>

</div>

</body>
</html>