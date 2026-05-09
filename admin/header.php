<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Get admin name from session (with fallback)
$adminName = isset($_SESSION['admin_name']) ? ucfirst($_SESSION['admin_name']) : 'Guest';
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <!-- Favicon -->
    <link rel="icon" type="image/png" sizes="32x32" href="./assets/images/umidinfotech-logo.png">
    <link rel="apple-touch-icon" sizes="180x180" href="./assets/images/umidinfotech-logo.png">
  <title>Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  
  <link type="text/css" rel="stylesheet" href="./assets/css/style.css">
  <style>
   
</style>

</head>
<body>
<nav class="navbar navbar-dark bg-dark navbar-expand-lg sticky-top">
  <div class="container-fluid">
    <!-- Sidebar toggle button -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu" aria-expanded="false" aria-label="Toggle sidebar">
      <span class="navbar-toggler-icon"></span>
    </button>
    <!-- Navbar brand -->
    <a class="navbar-brand" href="#">Admin Dashboard</a>

    <!-- User dropdown menu -->
    <div class="dropdown ms-auto">
      <a class="nav-link dropdown-toggle text-white" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
        <span class="fw-bold"><?= htmlspecialchars($adminName) ?></span> <!-- Replace 'Username' dynamically -->
      </a>
      <ul class="dropdown-menu dropdown-menu-end">
        <!-- <li><a class="dropdown-item" href="#">Profile</a></li>
        <li><a class="dropdown-item" href="#">Settings</a></li> -->
        <li><hr class="dropdown-divider"></li>
        <li><a class="dropdown-item" href="./logout.php">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

