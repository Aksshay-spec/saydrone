<?php include 'header.php'; ?>

<!-- ===============================
       Drone Enquiry Section
================================ -->
<section id="enquiry" class="enquiry-section position-relative py-5">
  
  <!-- Floating Background Animations -->
  <div class="enquiry-bg bubble-1"></div>
  <div class="enquiry-bg bubble-2"></div>
  <div class="enquiry-bg bubble-3"></div>
  <div class="enquiry-bg glow-orbit"></div>

  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold enquiry-title">Drone Enquiry</h2>
      <p class="enquiry-subtitle">
        Have questions about drone spraying, training, or purchasing a drone?  
        Fill out the enquiry form and our team will get in touch with you shortly.
      </p>
    </div>

    <div class="row justify-content-center align-items-center g-5">
      
      <!-- Left Side Content -->
      <div class="col-md-5 text-center text-md-start enquiry-info">
        <h3 class="fw-bold mb-3">Why Choose Say DroneTech?</h3>
        <p class="mb-4">
          We’re transforming Indian agriculture through smart drone innovations.
          Our experts are ready to help you with customized drone solutions—whether
          you need field spraying, drone operator training, or new drone purchases.
        </p>

        <ul class="list-unstyled">
          <li><i class="fa-solid fa-circle-check me-2 text-success"></i> Certified Drone Operators</li>
          <li><i class="fa-solid fa-circle-check me-2 text-success"></i> Government-Approved Courses</li>
          <li><i class="fa-solid fa-circle-check me-2 text-success"></i> Nationwide Support</li>
        </ul>

        <div class="mt-4">
          <img src="assets/images/drone-body.png" class="img-fluid drone-side-img" alt="Drone Enquiry Drone">
        </div>
      </div>

      <!-- Enquiry Form -->
      <div class="col-md-7">
        <div class="card enquiry-card shadow-lg border-0">
          <div class="card-body p-4">
            <form method="POST" action="./siteControllers/insert.php">
                <input type="hidden" name="action" value="website_enquiry">
              <div class="row g-3">
                <div class="col-md-6">
                  <label for="full_name" class="form-label">Full Name</label>
                  <input type="text" class="form-control" name="full_name" id="full_name" required>
                </div>

                <div class="col-md-6">
                  <label for="email" class="form-label">Email</label>
                  <input type="email" class="form-control" name="email" id="email" required>
                </div>

                <div class="col-md-6">
                  <label for="phone" class="form-label">Phone Number</label>
                  <input type="text" class="form-control" name="phone" id="phone" required>
                </div>

                <div class="col-md-6">
                  <label for="service_type" class="form-label">Service Type</label>
                  <select name="service_type" id="service_type" class="form-select" required>
                    <option value="">-- Select Service --</option>
                    <option value="Drone Spraying">Drone Spraying</option>
                    <option value="Drone Purchase">Drone Purchase</option>
                    <option value="Drone Maintenance">Drone Maintenance</option>
                    <option value="Drone Training">Drone Training</option>
                  </select>
                </div>

                <div class="col-12">
                  <label for="message" class="form-label">Message</label>
                  <textarea name="message" id="message" class="form-control" rows="4" placeholder="Tell us more about your requirement..."></textarea>
                </div>
              </div>

              <div class="text-center mt-4">
                <button type="submit" class="btn btn-gradient btn-lg px-5">Submit Enquiry</button>
              </div>
            </form>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<?php include 'footer.php'; ?>
