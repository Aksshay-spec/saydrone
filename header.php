<!-- header.php -->
<?php 
require("./notification.php");
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Drone Training Institute in Gorakhpur |Drone Institute Near Me</title>
    <meta name="description" content="“Drone Training Institute in Gorakhpur offering professional drone pilot training, certification and practical flying experience. Best Drone Training Institute near me for drone careers.">
    <meta name="keywords" content="Say Drone Technology Private Limited,DGCA approved drone training institute,RPTO near me,DGCA drone course fees,RPTO in GORAKHPUR, UTTAR PRADESH,Say Drone Technology Private Limited,DGCA approved RPTO in Gorakhpur,Drone pilot course cost in India,How to join DGCA RPTO,Say Drone Technology Private Limited: 8.Remote Pilot Certificate (RPC),Practical drone flight training,Airspace & Digital Sky training,Safety & compliance education,Say Drone Technology Private Limited,What is a DGCA Approved RPTO,RPTO course fees in India">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="https://saydronetech.com/">

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Font Awesome (only for menu/close icons) -->

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">


  <!-- Custom CSS -->
  <link rel="stylesheet" href="./assets/css/styles.css">

  <!-- Theme setup (apply early to prevent flash) -->
  <script>
    if (localStorage.getItem("luxmi_theme") === "dark") {
      document.documentElement.classList.add("dark-theme");
    }
  </script>
</head>
<body id="page-body">

  <!-- Header -->
  <header id="topHeader" class="top-header shadow-sm">
    <div class="container-fluid px-4">
      <div class="d-flex align-items-center justify-content-between py-2">

        <!-- Brand -->
        <a href="index.php" class="d-flex align-items-center gap-2 text-decoration-none">
          <div class="brand-logo">
            <img src="assets/images/logo.png" alt="Say DroneTech - Drone Training & Services Logo">
          </div>
          <div class="d-flex flex-column lh-1">
            <span class="brand-name">Say DroneTech</span>
            <span class="brand-tagline">Drone Training & Services</span>
          </div>
        </a>

        <!-- Nav links (desktop only) -->
        <nav class="d-none d-md-flex align-items-center gap-3">
        <a href="./about.php" class="nav-link">About Us</a>
        <a href="./service.php" class="nav-link">Drone Services</a>
        <a href="./course.php" class="nav-link">Drone Training</a>
        <a href="./gallery.php" class="nav-link">Gallery</a>
          <a href="./all_blog_posts.php" class="nav-link">Blog</a>
        </nav>

        <!-- Right section -->
        <div class="d-flex align-items-center gap-3">

          <a href="./enroll.php" class="btn btn-primary btn-sm d-none d-md-block" >
            Enroll Now
          </a>

          <!-- Theme Switch -->
          <div class="d-flex align-items-center gap-2">
            <span class="text-sm">Light</span>
            <label class="theme-toggle">
              <input type="checkbox" id="themeSwitch">
              <span class="slider"></span>
            </label>
            <span class="text-sm">Dark</span>
          </div>

          <!-- Mobile menu button -->
          <button class="btn btn-outline-secondary btn-sm d-md-none"
                  data-bs-toggle="offcanvas" data-bs-target="#mobileMenu">
            <i class="fa fa-bars"></i>
          </button>
        </div>
      </div>
    </div>

    <!-- Mobile Offcanvas -->
    <div class="offcanvas offcanvas-start" tabindex="-1" id="mobileMenu">
      <!-- Offcanvas Header -->
      <div class="offcanvas-header border-bottom">
        <a href="index.php" class="d-flex align-items-center gap-2 text-decoration-none">
          <div class="brand-logo" style="width:40px;height:40px;">
            <img src="assets/images/logo.png" alt="Say DroneTech Logo" style="max-width:100%;max-height:100%;">
          </div>
          <span class="fw-bold">Say DroneTech</span>
        </a>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
      </div>
    
      <!-- Offcanvas Body -->
      <div class="offcanvas-body d-flex flex-column">
    
        <!-- Navigation Links -->
        <nav class="nav flex-column gap-2 mb-4">
            <a href="./about.php" class="nav-link">About Us</a>            
            <a href="./service.php" class="nav-link">Drone Services</a>
            <a href="./course.php" class="nav-link">Drone Training</a>
            <a href="./gallery.php" class="nav-link">Drone Gallery</a>
            <a href="./enquiry.php" class="nav-link">Contact Us</a>
        </nav>
    
        <!-- Enroll Button pinned to bottom -->
        <div class="mt-auto">
          <a href="#" class="btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#registerModal">
            Enroll Now
          </a>
        </div>
    
      </div><!-- /.offcanvas-body -->
    </div><!-- /.offcanvas -->

  </header>
  
  <!-- Spacer -->
  <div class="header-spacer"></div>

  <?php  
    echo ErrorMessage();
    echo SuccessMessage();
  ?>

  <!-- Register Modal (unchanged) -->
  <!-- keep your modal code here -->

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Dark/Light Mode Script -->
  <script>
    const toggleButton = document.getElementById("themeSwitch");

    if (localStorage.getItem("luxmi_theme") === "dark") {
      toggleButton.checked = true;
    }

    toggleButton.addEventListener("change", () => {
      if (toggleButton.checked) {
        document.documentElement.classList.add("dark-theme");
        localStorage.setItem("luxmi_theme", "dark");
      } else {
        document.documentElement.classList.remove("dark-theme");
        localStorage.setItem("luxmi_theme", "light");
      }
    });
  </script>
</body>
</html>
