<!DOCTYPE html>
<html>
<head>
    <title>Hospital Management System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;600&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: #f4f7fb;
        }

        /* Navbar */
        .navbar {
            background: #0d6efd;
            padding: 15px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar h1 {
            color: white;
            font-size: 22px;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
            font-weight: 500;
            transition: 0.3s;
        }

        .navbar a:hover {
            text-decoration: underline;
        }

        /* Hero Section */
        .hero {
            text-align: center;
            padding: 80px 20px;
            background: linear-gradient(135deg, #0d6efd, #4dabf7);
            color: white;
        }

        .hero h2 {
            font-size: 40px;
            margin-bottom: 10px;
        }

        .hero p {
            font-size: 18px;
            opacity: 0.9;
        }

        /* Cards Section */
        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            padding: 40px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            text-align: center;
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card h3 {
            margin-bottom: 10px;
            color: #0d6efd;
        }

        .card p {
            font-size: 14px;
            color: #555;
        }

        .card a {
            display: inline-block;
            margin-top: 10px;
            text-decoration: none;
            color: white;
            background: #0d6efd;
            padding: 8px 15px;
            border-radius: 8px;
        }

        .card a:hover {
            background: #084298;
        }

        /* Footer */
        .footer {
            text-align: center;
            padding: 15px;
            background: #0d6efd;
            color: white;
            margin-top: 20px;
        }
    </style>
</head>

<body>

<!-- Navbar -->
<div class="navbar">
    <h1>🏥 Hospital System</h1>
    <div>
        <a href="index.php">Home</a>
        <a href="add_patient.php">Add Patient</a>
        <a href="add_doctor.php">Add Doctor</a>
        <a href="add_appointment.php">Appointment</a>
        <a href="view_appointments.php">View</a>
        <a href="search_patient.php">Search</a>
        <a href="daily_appointments.php">Today</a>
    </div>
</div>

<!-- Hero Section -->
<div class="hero">
    <h2>Hospital Management System</h2>
    <p>Manage patients, doctors & appointments efficiently</p>
</div>

<!-- Cards -->
<div class="cards">

    <div class="card">
        <h3>Add Patient</h3>
        <p>Register new patients into the system</p>
        <a href="add_patient.php">Open</a>
    </div>

    <div class="card">
        <h3>Add Doctor</h3>
        <p>Add doctors with specialization</p>
        <a href="add_doctor.php">Open</a>
    </div>

    <div class="card">
        <h3>Appointments</h3>
        <p>Book and manage appointments</p>
        <a href="add_appointment.php">Open</a>
    </div>

    <div class="card">
        <h3>View Appointments</h3>
        <p>Check all scheduled appointments</p>
        <a href="view_appointments.php">Open</a>
    </div>

    <div class="card">
        <h3>Search Patient</h3>
        <p>Find patient details instantly</p>
        <a href="search_patient.php">Open</a>
    </div>

    <div class="card">
        <h3>System Logs</h3>
        <p>Track system activities</p>
        <a href="view_logs.php">Open</a>
    </div>

</div>

<!-- Footer -->
<div class="footer">
    © 2026 Hospital Management System 
</div>

</body>
</html>