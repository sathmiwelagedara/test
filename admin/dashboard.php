<?php
require_once 'includes/auth_check.php';
require_once 'includes/db.php';
require_once 'includes/init_db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>RoseFlora Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/admin.css" rel="stylesheet">
  <style>
      body {
          background-color: #f8f9fa;
      }
      .sidebar {
          background-color: #fff;
          height: 100vh;
          position: fixed;
          left: 0;
          top: 0;
          width: 220px;
          border-right: 1px solid #dee2e6;
      }
      .main-content {
          margin-left: 220px;
          padding: 20px;
      }
      .nav-link {
          color: #198754;
          margin-bottom: 5px;
      }
      .nav-link:hover {
          background-color: #198754;
          color: white;
          border-radius: 5px;
      }
  </style>
</head>
<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-success">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">🌸 RoseFlora Admin</a>
      <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
    </div>
  </nav>

  <!-- Sidebar -->
  <div class="sidebar p-3">
    <h5 class="text-success mb-3">Menu</h5>
    <ul class="nav flex-column">
      <li class="nav-item"><a href="dashboard.php" class="nav-link">Dashboard</a></li>
      <li class="nav-item"><a href="bouquets.php" class="nav-link">Bouquets</a></li>
      <li class="nav-item"><a href="categories.php" class="nav-link">Categories</a></li>
    </ul>
  </div>

  <!-- Main Content -->
  <div class="main-content">
    <div class="container-fluid">
      <h2 class="text-success">Welcome, Admin 🌸</h2>
      <p class="text-muted">Use the sidebar to manage bouquets and categories.</p>
      <div class="row g-4 mt-3">
        <div class="col-md-4">
          <div class="card text-center shadow-sm border-0">
            <div class="card-body">
              <h4 class="text-success">12</h4>
              <p>Bouquets Available</p>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card text-center shadow-sm border-0">
            <div class="card-body">
              <h4 class="text-success">5</h4>
              <p>Categories</p>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card text-center shadow-sm border-0">
            <div class="card-body">
              <h4 class="text-success">24</h4>
              <p>Orders Today</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
