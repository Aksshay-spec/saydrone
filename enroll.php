<?php include 'header.php'; ?>

<!-- ===============================
       Enroll for Drone Training
  ================================ -->
<section class="py-5" style="background: var(--bg-color); color: var(--text-color); min-height: 100vh;">
  <div class="container">
    <div class="text-center mb-4">
      <h2 class="fw-bold">Register for Drone Training</h2>
      <p class="">Fill out the form below to enroll in your preferred drone training program.</p>
    </div>

    <div class="card shadow-lg border-0">
      <div class="card-body p-4">
        <form method="POST" action="./siteControllers/insert.php">
          <input type="hidden" name="action" value="register_training">

          <!-- Pilot Type -->
          <div class="mb-3">
            <label class="form-label fw-semibold">What type of pilot do you want to become?</label><br>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" id="hobbyPilot" name="pilot_type[]" value="Hobby Drone Pilot">
              <label class="form-check-label" for="hobbyPilot">Hobby Drone Pilot</label>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" id="commercialPilot" name="pilot_type[]" value="Commercial Drone Pilot">
              <label class="form-check-label" for="commercialPilot">Commercial Drone Pilot</label>
            </div>
          </div>

          <!-- Courses -->
          <div class="mb-3">
            <label class="form-label fw-semibold">Which course do you want to take?</label><br>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" id="smallDrone" name="selected_courses[]" value="Small Drone Pilot">
              <label class="form-check-label" for="smallDrone">Small Drone Pilot</label>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" id="mediumDrone" name="selected_courses[]" value="Medium Drone Pilot">
              <label class="form-check-label" for="mediumDrone">Medium Drone Pilot</label>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" id="droneInstructor" name="selected_courses[]" value="Drone Instructor">
              <label class="form-check-label" for="droneInstructor">Drone Instructor</label>
            </div>
          </div>

          <!-- Full Name -->
          <div class="mb-3">
            <label class="form-label fw-semibold">Your Name</label>
            <input type="text" class="form-control" name="full_name" placeholder="Enter your name" required>
          </div>

          <!-- Mobile -->
          <div class="mb-3">
            <label class="form-label fw-semibold">Mobile Number</label>
            <div class="input-group">
              <span class="input-group-text">+91</span>
              <input type="tel" class="form-control" name="mobile_number" placeholder="9876543210" required>
            </div>
          </div>

          <!-- Email -->
          <div class="mb-3">
            <label class="form-label fw-semibold">Email</label>
            <input type="email" class="form-control" name="email" placeholder="you@example.com" required>
          </div>

          <!-- Enrollment Date -->
          <div class="mb-3">
            <label class="form-label fw-semibold">When do you want to Enroll</label>
            <input type="date" class="form-control" name="enroll_date" required>
          </div>

          <!-- Specialization Dropdown -->
          <div class="mb-4">
            <label class="form-label fw-semibold">Course Specialization</label>
            <select class="form-select" name="specialization" required>
              <option selected disabled>Select specialization</option>
              <option>Small Class Drone Pilot Training</option>
              <option>Agriculture Drone Training</option>
              <option>Drone Mapping & Surveying</option>
              <option>Drone Repair and Maintenance</option>
              <option>Aerial Videography & Cinematography</option>
              <option>First Person View (FPV) Drone Training</option>
              <option>Drone Aero Modeling</option>
              <option>Drone R & D</option>
              <option>Surveillance Using Drone</option>
              <option>(Flying Exp. 20hrs.)</option>
            </select>
          </div>

          <!-- Buttons -->
          <div class="d-flex justify-content-end">
            <a href="index.php" class="btn btn-secondary me-2">Back</a>
            <button type="submit" class="btn btn-primary">Submit</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</section>

<?php include 'footer.php'; ?>
