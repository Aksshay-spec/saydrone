<?php
include 'header.php';

// Load data ONCE and capture the return value
$data = require __DIR__ . '/siteControllers/fetch.php';

/**
 * Normalize $droneCourses regardless of how fetch.php returns data.
 */
$droneCourses = [];
if (is_array($data)) {
  if (isset($data['droneCourses']) && is_array($data['droneCourses'])) {
    $droneCourses = $data['droneCourses'];
  } elseif (array_key_exists(0, $data)) {
    $droneCourses = $data;
  }
}

/**
 * Build highlighted list
 */
$highlightedCourses = array_values(array_filter($droneCourses, function ($c) {
  if (!is_array($c) || !array_key_exists('highlighted', $c)) return false;
  $val = strtolower(trim((string)$c['highlighted']));
  return $val === 'recommended';
}));

if (count($highlightedCourses) > 4) { shuffle($highlightedCourses); }
$highlightedCourses = array_slice($highlightedCourses, 0, 4);
$hasRecommended = count($highlightedCourses) > 0;
?>

<!-- ============================
     Hero section
============================ -->
<section id="hero" class="hero-section">
  <div class="container">
    <div class="row align-items-center">

      <!-- Left Content -->
      <div class="<?php echo $hasRecommended ? 'col-md-6' : 'col-12'; ?> hero-text">
        <h1 class="display-4 fw-bold hero-heading-course">
          Master the Future of Aviation <br>
          with <span class="highlight">Drone Technology</span>
        </h1>
        <p class="lead">
          At <span class="highlight-text-course">Say Drone Technology Pvt. Ltd.</span>, we don’t just teach you to fly drones — we prepare you to build a career in one of the <span class="highlight-text-course">fastest-growing industries</span>.
          Our programs cover everything from <span class="highlight-text-course">basic drone operations</span> to <span class="highlight-text-course">advanced mapping</span>,
          <span class="highlight-text-course">spraying</span>, and <span class="highlight-text-course">aerial surveillance</span>. 
          With <span class="highlight-text-course">DGCA-approved certification</span>, <span class="highlight-text-course">government recognition</span>, and 
          <span class="highlight-text-course">100% placement assistance</span>, our courses ensure you gain both <span class="highlight-text-course">practical skills</span> 
          and <span class="highlight-text-course">industry credibility</span>.
        </p>
        <div class="hero-buttons">
          <!--<a href="#" class="btn btn-primary btn-lg me-3" data-bs-toggle="modal" data-bs-target="#registerModal">Enroll Now</a>-->
          <a href="./enroll.php" class="btn btn-primary btn-lg me-3">Enroll Now</a>
          <a href="./enquiry.php" class="btn btn-outline-light btn-lg">Contact Us</a>
        </div>
      </div>

      <!-- Right: Recommended -->
      <?php if ($hasRecommended): ?>
      <div class="col-md-6 text-center hero-recommended">
        <h4 class="recommended-heading fw-bold mb-4">Recommended Courses <span class="underline"></span></h4>
        <div class="recommended-courses">
          <?php foreach ($highlightedCourses as $course): ?>
            <div class="course-card-mini">
              <img
                loading="lazy"
                src="<?php echo !empty($course['course_image']) ? 'uploads/courses/' . htmlspecialchars($course['course_image']) : 'assets/images/default-drone.jpg'; ?>"
                alt="<?php echo htmlspecialchars($course['course_name'] ?? 'Drone Course'); ?>"
                class="img-fluid rounded">
              <h6 class="fw-bold mt-2"><?php echo htmlspecialchars($course['course_name'] ?? 'Course'); ?></h6>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
      <?php endif; ?>

    </div>
  </div>

  <div class="floating-shape shape-1"></div>
  <div class="floating-shape shape-2"></div>
  <div class="floating-shape shape-3"></div>
</section>


<!-- ============================
     RPC Certification Section
============================ -->
<section id="rpc-course" class="rpc-section py-5">
  <div class="container text-center">
    <h2 class="rpc-heading fw-bold mb-4">DGCA Approved Remote Pilot Certification <span class="underline"></span></h2>
    <p class="rpc-intro mx-auto mb-5">
      <strong>Say Drone Technology Pvt. Ltd.</strong> is Gorakhpur’s <strong>1st DGCA-Approved Small Class RPTO</strong>, 
      authorised by the <strong>Directorate General of Civil Aviation (DGCA), Govt. of India</strong>.  
      Our <span class="highlight-text">Remote Pilot Certification (RPC)</span> course prepares you to become a 
      <strong>DGCA Certified Drone Pilot</strong> with <strong>100% Placement Assistance</strong>.
    </p>

    <div class="row g-4 text-start justify-content-center">
      <div class="col-md-6">
        <h4 class="fw-bold mb-3">Why Choose This Course?</h4>
        <ul class="icon-list">
          <li><i class="fa-solid fa-circle-check"></i> Government Recognised Training Program</li>
          <li><i class="fa-solid fa-circle-check"></i> 5-Day Intensive Learning Experience</li>
          <li><i class="fa-solid fa-circle-check"></i> Hands-on Flight Training with Certified Instructors</li>
          <li><i class="fa-solid fa-circle-check"></i> Strong Industry Placement Support</li>
        </ul>
      </div>
      <div class="col-md-6">
        <h4 class="fw-bold mb-3">Eligibility & Requirements</h4>
        <ul class="icon-list">
          <li><i class="fa-solid fa-id-card"></i> Minimum 10th Pass from a Recognized Board</li>
          <li><i class="fa-solid fa-calendar-days"></i> Age: 18 to 65 Years</li>
          <li><i class="fa-solid fa-file-lines"></i> Aadhaar, Medical Fitness, and Secondary ID</li>
          <li><i class="fa-solid fa-award"></i> Course Duration: <strong>5 Days</strong></li>
        </ul>
      </div>
    </div>
  </div>
</section>


<!-- ============================
     All Courses Section
============================ -->
<section id="all-courses" class="all-courses-section py-5">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold all-courses-heading">Our Courses <span class="underline"></span></h2>
      <p class="text-muted">Explore our wide range of drone training programs designed for beginners to professionals.</p>
    </div>

    <div class="row g-4">
      <?php if (!empty($droneCourses) && is_array($droneCourses)): ?>
        <?php foreach ($droneCourses as $course): ?>
          <div class="col-md-6 col-lg-4 d-flex">
            <div class="course-card shadow-sm d-flex flex-column w-100">
              <div class="card-img-wrapper">
                <?php if (!empty($course['course_image'])): ?>
                  <img src="uploads/courses/<?php echo htmlspecialchars($course['course_image']); ?>" alt="<?php echo htmlspecialchars($course['course_name']); ?>" class="img-fluid rounded-top">
                <?php else: ?>
                  <img src="assets/images/default-drone.jpg" alt="Default Drone" class="img-fluid rounded-top">
                <?php endif; ?>
              </div>
              <div class="card-body d-flex flex-column flex-grow-1 p-2">
                <h5 class="fw-bold"><?php echo htmlspecialchars($course['course_name']); ?></h5>
                <p class="text-muted small flex-grow-1"><?php echo nl2br(htmlspecialchars($course['course_description'])); ?></p>
                <ul class="list-unstyled mb-3 small flex ">
                  <li><strong>Duration:</strong> <?php echo htmlspecialchars($course['course_duration']); ?></li>
                </ul>
            <?php
                // Fetch blog related to this course
                $stmt = $ConnectingDB->prepare("SELECT * FROM blogs WHERE blog_ref_id = ? AND category = 'course' ORDER BY created_at DESC LIMIT 1");
                $stmt->execute([$course['course_id']]);
                $blog = $stmt->fetch(PDO::FETCH_ASSOC);
              ?>
              <!-- <div class="d-flex"> -->
                <a href="./enroll.php" class="btn btn-primary btn-sm mb-3">Enroll Now</a>
                <?php if ($blog): ?>
                  <a href="blog_category.php?id=<?= $blog['blog_id']; ?>" class="btn btn-danger btn-sm">View More</a>
                <?php endif; ?>
                
              <!-- </div> -->
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <p class="text-center text-muted">No courses available yet.</p>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php include 'footer.php'; ?>
