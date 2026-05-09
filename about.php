<?php include 'header.php'; ?>

<!-- ================================
     Hero Section
================================ -->
<section id="hero" class="hero-section position-relative py-5 text-center text-md-start">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-md-6">
        <h1 class="display-4 fw-bold hero-heading">
          Pioneering the Sky with <span class="highlight">Drone Innovation</span>
        </h1>
        <p class="lead mt-3">
          At <strong>Say Drone Technology Pvt. Ltd.</strong>, we are transforming how industries adopt aerial intelligence. 
          From precision agriculture to advanced surveillance, our mission is to make drone technology 
          accessible, efficient, and sustainable for everyone.
        </p>
        <a href="./enquiry.php" class="btn btn-primary btn-lg mt-3 me-3">Contact Us</a>
        <a href="./gallery.php" class="btn btn-outline-light btn-lg mt-3">View Our Work</a>
      </div>
        <div class="col-md-6 text-center">
          <div class="ratio ratio-16x9 rounded shadow-lg">
            <iframe
              src="https://www.youtube.com/embed/Q0GCI7OqKtE?autoplay=1&mute=1&loop=1&playlist=Q0GCI7OqKtE&controls=0&modestbranding=1"
              title="Drone Innovation Video"
              frameborder="0"
              allow="autoplay; encrypted-media"
              allowfullscreen>
            </iframe>
          </div>
        </div>

    </div>
  </div>

  <!-- Floating background shapes -->
  <div class="floating-shape shape-1"></div>
  <div class="floating-shape shape-2"></div>
  <div class="floating-shape shape-3"></div>
</section>


<!-- ================================
     About Section
================================ -->
<section id="about" class="py-5 position-relative">
  <div class="about-shape shape-1"></div>
  <div class="about-shape shape-2"></div>

  <svg class="about-lines" width="100%" height="100%" xmlns="http://www.w3.org/2000/svg">
    <line x1="35%" y1="50%" x2="65%" y2="25%" class="line-1"></line>
    <line x1="35%" y1="50%" x2="65%" y2="50%" class="line-2"></line>
    <line x1="35%" y1="50%" x2="65%" y2="75%" class="line-3"></line>
  </svg>

  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-md-6 about-content text-center text-md-start">
        <h2 class="fw-bold mb-4">About Say Drone Tech</h2>
        <p class="lead mb-4">
          We are a technology-driven organization focused on empowering industries through cutting-edge drone solutions.
          With certified pilots, R&D engineers, and training professionals, we’re redefining precision and performance in aerial operations.
        </p>
        <div class="row g-4">
          <div class="col-md-4">
            <div class="about-card shadow-sm h-100">
              <div class="card-body text-center">
                <i class="fa-solid fa-plane-up fa-2x mb-3 text-primary"></i>
                <h5 class="card-title">Expertise</h5>
                <p class="small">Led by DGCA-certified pilots & drone engineers.</p>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="about-card shadow-sm h-100">
              <div class="card-body text-center">
                <i class="fa-solid fa-gears fa-2x mb-3 text-secondary"></i>
                <h5 class="card-title">Technology</h5>
                <p class="small">Built with precision hardware and smart analytics.</p>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="about-card shadow-sm h-100">
              <div class="card-body text-center">
                <i class="fa-solid fa-earth-asia fa-2x mb-3 text-success"></i>
                <h5 class="card-title">Impact</h5>
                <p class="small">Promoting sustainable and scalable aerial solutions.</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-md-6 about-image-wrapper position-relative">
        <img src="assets/images/home-about-2.png" alt="DroneTech Operations" class="img-fluid rounded shadow-lg about-img">
      </div>
    </div>
  </div>
</section>


<!-- ================================
     Our Courses Section (About Page)
================================ -->

<section id="about-courses" class="about-courses-section py-5 position-relative text-center text-md-start">
  <div class="container">
    <div class="row align-items-center g-5 flex-md-row"><!-- reversed so text is right, cards left -->
      
      <div class="col-md-6 about-courses-left text-center">
  <img src="assets/images/about-course.png" 
       alt="About Course" 
       class="img-fluid rounded shadow-lg">
</div>


      <div class="col-md-6 about-courses-right">
        <h2 class="fw-bold mb-3">Advance Your Skills with Our Drone Training Programs</h2>
        <p class="lead">
          Learn from certified professionals through our hands-on training modules covering flight control,
          drone assembly, aerial mapping, and DGCA licensing. Each course is carefully designed to help you
          become a professional drone pilot and unlock career opportunities in the drone industry.
        </p>
        <a href="./enroll.php" class="btn btn-primary btn-lg mt-3">Enroll Today</a>
      </div>

    </div>
  </div>

  <div class="about-floating-shape shape-1"></div>
  <div class="about-floating-shape shape-2"></div>
</section>

<!-- ================================
     Our Services Section
================================ -->
<section id="services" class="py-5 position-relative">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-md-6 text-center text-md-start">
        <h2 class="fw-bold mb-3">Our Drone Services</h2>
        <p class="lead">
          We offer end-to-end drone solutions including aerial mapping, surveillance, precision spraying, 
          and equipment maintenance. Each service is tailored to help businesses and farmers achieve 
          maximum efficiency with minimal manual effort.
        </p>
        <ul class="list-unstyled">
          <li><i class="fa-solid fa-circle-check text-primary me-2"></i> Agricultural Drone Spraying</li>
          <li><i class="fa-solid fa-circle-check text-primary me-2"></i> Land Mapping & Surveying</li>
          <li><i class="fa-solid fa-circle-check text-primary me-2"></i> Aerial Photography & Videography</li>
          <li><i class="fa-solid fa-circle-check text-primary me-2"></i> Drone Repair & Maintenance</li>
        </ul>
        <a href="./service.php" class="btn btn-outline-primary btn-lg mt-3">View All Services</a>
      </div>
      <div class="col-md-6 text-center">
        <img src="assets/images/about-service.png" alt="Drone Services" class="img-fluid rounded shadow-lg">
      </div>
    </div>
  </div>

  <div class="floating-shape shape-1"></div>
  <div class="floating-shape shape-2"></div>
</section>


<!-- ================================
     Our Team Section (Dynamic)
================================ -->
<section id="team" class="py-5 position-relative text-center" style="overflow:hidden;">
  <div class="container">
    <h2 class="fw-bold mb-5 text-uppercase">Meet Our Team</h2>

    <div class="row g-4">
      <?php if (!empty($teamMembers)): ?>
        <?php foreach ($teamMembers as $member): ?>
          <div class="col-md-3 col-sm-6">
            <div class="team-card p-4 rounded shadow-lg h-100">
              <?php
                if (!empty($member['image'])) {
                    // If multiple images, show first
                    $images = explode(',', $member['image']);
                    $imgSrc = 'uploads/team/' . htmlspecialchars($images[0]);
                } else {
                    $imgSrc = 'assets/images/default-team.jpg'; // fallback image
                }
              ?>
              <img src="<?php echo $imgSrc; ?>" alt="<?php echo htmlspecialchars($member['name']); ?>" class="img-fluid rounded-circle mb-3">
              <h5 class="fw-bold"><?php echo htmlspecialchars($member['name']); ?></h5>
              <p class="text-muted small"><?php echo htmlspecialchars($member['designation']); ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="col-12">
          <p class="text-muted">No team members found.</p>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Optional floating shapes -->
  <div class="floating-shape shape-1"></div>
  <div class="floating-shape shape-2"></div>
</section>


<?php include 'footer.php'; ?>
