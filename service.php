<?php
include 'header.php';

// Load data ONCE and capture the return value
$data = require __DIR__ . '/siteControllers/fetch.php';

/**
 * Normalize $droneServices regardless of how fetch.php returns data.
 */
$droneServices = [];
if (is_array($data)) {
  if (isset($data['droneServices']) && is_array($data['droneServices'])) {
    $droneServices = $data['droneServices'];
  } elseif (array_key_exists(0, $data)) {
    $droneServices = $data;
  }
}
?>

<!-- ============================
     Hero section
============================ -->
<section id="service-hero" class="hero-section">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-12 hero-text text-center">
        <h1 class="display-4 fw-bold hero-heading-course">
          Empowering Agriculture with <span class="highlight">Drone Technology</span>
        </h1>
        <p class="lead service-hero-p">
          At <span class="highlight-text-course text-center">Say Drone Technology Pvt. Ltd.</span>, we are redefining farming with <span class="highlight-text-course">modern drone spraying services</span>. From <span class="highlight-text-course">nano fertilizers</span> to <span class="highlight-text-course">crop protection</span>, we make agriculture smarter, faster, and sustainable.
        </p>
        <div class="hero-buttons">
          <a href="#our-services" class="btn btn-primary btn-lg me-3">Explore Services</a>
          <a href="./enquiry.php" class="btn btn-outline-light btn-lg">Contact Us</a>
        </div>
      </div>
    </div>
  </div>

  <div class="floating-shape shape-1"></div>
  <div class="floating-shape shape-2"></div>
  <div class="floating-shape shape-3"></div>
</section>

<!-- ============================
     About Services Section
============================ -->
<section id="about-service" class="py-5">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-md-6">
        <div class="about-img-wrapper shadow-lg rounded overflow-hidden">
          <img src="./assets/images/dorneee.jpg" alt="Drone Agriculture" class="img-fluid w-100">
        </div>
      </div>
      <div class="col-md-6 text-center text-md-start">
        <h2 class="our-service fw-bold mb-4">About Our Drone Services <span class="underline"></span></h2>
        <p class="lead mb-3">
          Say Drone Technology Pvt. Ltd. delivers <span class="highlight-text-course">advanced drone spraying solutions</span> engineered for precision, efficiency, and sustainability.
        </p>
        <p class="text-muted mb-4">
          We specialize in spraying <strong>fertilizers</strong>, <strong>pesticides</strong>, and <strong>nano solutions</strong> to improve soil health and crop yield. With drone technology, farmers cover more land in less time while reducing chemical waste and health risks.
        </p>
        <ul class="icon-list">
          <li><i class="fa-solid fa-circle-check"></i> Eco-friendly nano spraying solutions</li>
          <li><i class="fa-solid fa-circle-check"></i> Precision agriculture with minimal resources</li>
          <li><i class="fa-solid fa-circle-check"></i> Improved crop yield and quality</li>
          <li><i class="fa-solid fa-circle-check"></i> Cost-effective and time-saving technology</li>
        </ul>
      </div>
    </div>
  </div>
</section>

<!-- ============================
     All Services Section
============================ -->
<section id="our-services" class="all-courses-section py-5">
  <div class="container text-center">
    <h2 class="fw-bold all-courses-heading">Our Specialized Services <span class="underline"></span></h2>
    <p class="mb-5 text-muted">
      Explore our range of drone-based agricultural services designed to make farming smarter and more efficient.
    </p>
    <?php
require_once('./includes/DB.php');
        // Fetch all blogs related to services
        $stmt = $ConnectingDB->prepare("SELECT * FROM blogs WHERE category = 'service'");
        $stmt->execute();
        $serviceBlogs = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Index blogs by service id
        $serviceBlogsById = [];
        foreach ($serviceBlogs as $b) {
            $serviceBlogsById[$b['blog_ref_id']] = $b; // assume one blog per service for simplicity
        }
        ?>
        
        <div class="row g-4 justify-content-center">
          <?php if (!empty($droneServices)): ?>
            <?php foreach ($droneServices as $service): ?>
              <div class="col-md-4 col-lg-3">
                <div class="service-card-page shadow-lg rounded-4 h-100 p-4 text-center">
                  <div class="service-image mb-3">
                    <?php if (!empty($service['image'])): ?>
                      <img src="uploads/services/<?php echo htmlspecialchars($service['image']); ?>"
                          alt="<?php echo htmlspecialchars($service['title']); ?>"
                          class="img-fluid rounded">
                    <?php else: ?>
                      <img src="assets/images/default-service.jpg" class="img-fluid rounded" alt="Service">
                    <?php endif; ?>
                  </div>
                  <h4 class="fw-bold mb-2"><?php echo htmlspecialchars($service['title']); ?></h4>
                  <p class="text-muted small"><?php echo nl2br(htmlspecialchars($service['description'])); ?></p>
        
                  <?php if (isset($serviceBlogsById[$service['id']])): ?>
                    <a href="blog_category.php?id=<?= $serviceBlogsById[$service['id']]['blog_id']; ?>" class="btn btn-primary btn-sm mt-2">View More</a>
                  <?php endif; ?>
                </div>
              </div>
            <?php endforeach; ?>
          <?php else: ?>
            <p class="text-muted">No services available at the moment. Please check back later.</p>
          <?php endif; ?>
        </div>
  </div>
</section>

<?php include 'footer.php'; ?>
