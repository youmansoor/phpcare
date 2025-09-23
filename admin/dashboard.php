<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}
?>

<!-- <h2>Welcome, <?php echo $_SESSION['username'] ?> (Admin)</h2>

<ul>
    <li><a href="manage_doctors.php">Manage Doctors</a></li>
    <li><a href="manage_patients.php">Manage Patients</a></li>
    <li><a href="manage_users.php">Manage Users</a></li>
    <li><a href="manage_cities.php">Manage Cities</a></li>
    <li><a href="manage_content.php">Manage Website Content</a></li>
    <li><a href="../logout.php">Logout</a></li>
</ul> -->

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Admin Dashboard - CARE Medical Services</title>
  <style>
    /* Reset */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f4f7fa;
      display: flex;
      min-height: 100vh;
      color: #333;
    }
    /* Sidebar */
    .sidebar {
      width: 250px;
      background-color: #2c3e50;
      color: #ecf0f1;
      display: flex;
      flex-direction: column;
      padding: 20px;
    }
    .sidebar h2 {
      font-size: 1.5rem;
      margin-bottom: 30px;
      text-align: center;
      letter-spacing: 2px;
    }
    .sidebar a {
      color: #ecf0f1;
      text-decoration: none;
      padding: 12px 15px;
      margin-bottom: 8px;
      border-radius: 4px;
      display: block;
      transition: background-color 0.3s;
    }
    .sidebar a:hover {
      background-color: #34495e;
    }
    /* Main content */
    .main-content {
      flex: 1;
      padding: 30px;
    }
    .header {
      font-size: 2rem;
      margin-bottom: 20px;
      font-weight: 600;
      color: #34495e;
    }
    .stats {
      display: flex;
      gap: 20px;
      margin-bottom: 40px;
    }
    .stat-card {
      background: white;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
      flex: 1;
      text-align: center;
    }
    .stat-card h3 {
      font-size: 1.2rem;
      margin-bottom: 10px;
      color: #2980b9;
    }
    .stat-card p {
      font-size: 2rem;
      font-weight: bold;
      color: #2c3e50;
    }
    /* Responsive */
    @media (max-width: 768px) {
      body {
        flex-direction: column;
      }
      .sidebar {
        width: 100%;
        flex-direction: row;
        overflow-x: auto;
      }
      .sidebar a {
        flex: 1;
        text-align: center;
        margin-bottom: 0;
      }
      .stats {
        flex-direction: column;
      }
    }
  </style>
</head>
<body>

  <nav class="sidebar">
    <h2>CARE Admin</h2>
    <a href="Administrator.html">Dashboard Overview</a>
    <a href="manage_cities.php">Manage Cities</a>
    <a href="manage_patients.php">Manage Doctors</a>
    <a href="manage_patients.php">Manage Patients</a>
    <a href="manage_users.php">Manage Users</a>
    <a href="manage_content.php">Medical Info</a>
    <a href="#">Appointments</a>
    <a href="#">Logout</a>
  </nav>

  <main class="main-content">
    <header class="header">Dashboard Overview</header>

    <section class="stats">
      <div class="stat-card">
        <h3>Total Cities</h3>
        <p>15</p>
      </div>
      <div class="stat-card">
        <h3>Total Doctors</h3>
        <p>100</p>
      </div>
      <div class="stat-card">
        <h3>Total Patients</h3>
        <p>250</p>
      </div>
      <div class="stat-card">
        <h3>Appointments Today</h3>
        <p>20</p>
      </div>
    </section>

    <section>
      <h3>Latest Medical News</h3>
      <p>New vaccine developed for disease XYZ, clinical trials show promising results.</p>
    </section>
  </main>

</body>
</html>