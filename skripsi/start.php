<?php
session_start();
if (!isset($_SESSION['login'])) {
  header("Location: login.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background: #f8f9fa;
    }

    .sidebar {
      height: 100vh;
      width: 80px;
      position: fixed;
      top: 0;
      left: 0;
      background-color: #111f2b;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-direction: column;
    }

    .sidebar img {
      width: 40px;
      margin-bottom: 20px;
    }

    .main-content {
      margin-left: 80px;
    }

    .navbar {
      background-color: #f8f9fa;
      border-bottom: 1px solid #dee2e6;
    }

    .header-section {
      background-color: #384263;
      color: white;
      padding: 30px;
    }

    .project-card {
      background: white;
      border-radius: 12px;
      box-shadow: 0 4px 16px rgba(0,0,0,0.1);
      overflow: hidden;
      max-width: 300px;
      margin-bottom: 30px;
    }

    .project-card .header {
      background: #0080ff;
      color: white;
      padding: 18px;
      font-size: 1.2rem;
    }

    .project-card .body {
      padding: 20px;
      text-align: center;
    }

    .footer {
      font-size: 0.9rem;
      text-align: right;
      padding: 10px 20px;
      color: #666;
    }

    .btn-primary {
      padding: 6px 18px;
      border-radius: 6px;
    }
  </style>
</head>
<body>
<!-- Main Content -->
<div class="main-content">

  <!-- Top Navbar -->
  <nav class="navbar navbar-expand navbar-light justify-content-between px-4">
    <span><strong>Home</strong></span>
    <a href="logout.php" class="btn btn-outline-secondary btn-sm">Logout</a>
  </nav>

  <!-- Header Section -->
  <div class="header-section px-4">
    <h3>Your Project</h3>
    <small>brand, competitor or hashtag to monitor</small>
  </div>

  <!-- Card Section -->
  <div class="container mt-5">
    <div class="row">
      <div class="col-md-4"> <!-- kembali ke kiri -->
        <div class="project-card">
          <div class="header">
            Project<br><small>ixcents</small>
          </div>
          <div class="logo">
            <img src="" alt="">
          </div>
          <div class="body">
            <a href="index.php" class="btn btn-primary mt-3 mb-2">Jalankan</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

</body>
</html>
