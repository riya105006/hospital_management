<?php
include 'db.php';

// Check if 'id' is passed
if(isset($_GET['id'])){
    $appointment_id = $conn->real_escape_string($_GET['id']);

    // Delete the appointment
    $sql = "DELETE FROM Appointment WHERE appointment_id = '$appointment_id'";

    if($conn->query($sql)){
        // Success: redirect back to view_appointments.php
        header("Location: view_appointments.php?msg=deleted");
        exit();
    } else {
        // Error: display message
        echo "<p style='color:red; font-weight:bold;'>❌ Error deleting appointment: ".$conn->error."</p>";
        echo "<p><a href='view_appointments.php'>Go Back</a></p>";
    }
} else {
    // No ID provided
    echo "<p style='color:red; font-weight:bold;'>❌ Invalid request.</p>";
    echo "<p><a href='view_appointments.php'>Go Back</a></p>";
}
?>