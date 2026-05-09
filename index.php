<!-- index.php -->
<?php include 'header.php'; ?>
<?php
$data = include 'siteControllers/fetch.php';
$news_events_blogs = $data['news_events_blogs'];
$educational_blogs = $data['educational_blogs'];
$recent_faqs = $data['recent_faqs'];

function catLabel($cat) {
  switch ($cat) {
    case 'news-events':
      return 'News & Events';
    case 'educational':
      return 'Educational';
    default:
      return ucfirst($cat);
  }
}
?>

<!-- Hero Section -->
<section id="hero" class="hero-section">
  <div class="container">
    <div class="row align-items-center">
      
      <!-- Left Content -->
      <div class="col-md-6 hero-text">
        <h1 class="display-4 fw-bold">
          Welcome To Our Flight<br>Say Drone<span class="highlight">Technology</span>
        </h1>
        <p class="lead">
          <b>Say Drone Technology Pvt. Ltd.</b> is India’s trusted name in drone-based agriculture, with our 
          <b>USP being Remote Pilot Training</b> on 
          <b>DGCA Certified Drones</b>. 
          Along with training, we also provide advanced 
          <b>Spraying Services</b> for Nano Urea, Nano DAP, pesticides, and other crop medicines, 
          helping farmers achieve higher yields through smart, precise, and sustainable drone spraying solutions.
        </p>

        <div class="hero-buttons">
          <a href="./service.php" class="btn btn-primary btn-lg me-3">Our Services</a>
          <a href="./enquiry.php" class="btn btn-outline-light btn-lg">Contact Us</a>
        </div>
      </div>

      <!-- Right Drone Animation -->
      <div class="col-md-6 text-center hero-drone">
        <div class="drone-wrapper"> 
          <img src="assets/images/drone-body.png" alt="Drone Body" class="drone-img">

    </div>
      </div>

    </div>
  </div>

  <!-- Animated Background Shapes -->
  <div class="floating-shape shape-1"></div>
  <div class="floating-shape shape-2"></div>
  <div class="floating-shape shape-3"></div>
</section>

<!-- Photo Showcase Composite Section -->
<section class="photo-composite-section py-5">
        <!-- Floating background shapes -->
  <div class="photo-shape shape-1"></div>
  <div class="photo-shape shape-2"></div>
  <div class="photo-shape shape-3"></div>
  <div class="photo-shape shape-4"></div>
  <div class="photo-shape shape-5"></div>
  
  
  
<!-- About Section -->
<section id="about" class="py-5 position-relative">
  <!-- Decorative floating shapes -->
  <div class="about-shape shape-1"></div>
  <div class="about-shape shape-2"></div>

  <!-- Animated connection lines -->
  <svg class="about-lines" width="100%" height="100%" xmlns="http://www.w3.org/2000/svg">
    <line x1="35%" y1="50%" x2="65%" y2="25%" class="line-1"></line>
    <line x1="35%" y1="50%" x2="65%" y2="50%" class="line-2"></line>
    <line x1="35%" y1="50%" x2="65%" y2="75%" class="line-3"></line>
  </svg>

  <div class="container">
    <div class="row align-items-center g-5">
        <!-- Content -->
        <div class="col-md-6 about-content text-center text-md-start">
          <h2 class="fw-bold mb-4">About Us</h2>
          <p class="lead mb-4">
            Say Drone Technology Pvt. Ltd. is dedicated to empowering farmers with innovative drone spraying solutions.
            By combining modern technology with agriculture, we aim to improve efficiency, reduce costs, and promote sustainable farming practices.
          </p>
          <div class="row g-4">
            <div class="col-md-4">
              <div class="about-card shadow-sm h-100">
                <div class="card-body text-center">
                  <i class="fa-solid fa-lightbulb fa-2x mb-3 text-warning"></i>
                  <h5 class="card-title">Innovation</h5>
                  <p class="small ">Delivering the latest drone technology for smarter farming.</p>
                </div>
              </div>
            </div>
            <div class="col-md-4">
              <div class="about-card shadow-sm h-100">
                <div class="card-body text-center">
                  <i class="fa-solid fa-people-group fa-2x mb-3 text-info"></i>
                  <h5 class="card-title">Commitment</h5>
                  <p class="small ">Dedicated to supporting farmers in achieving better yields.</p>
                </div>
              </div>
            </div>
            <div class="col-md-4">
              <div class="about-card shadow-sm h-100">
                <div class="card-body text-center">
                  <i class="fa-solid fa-leaf fa-2x mb-3 text-success"></i>
                  <h5 class="card-title">Sustainability</h5>
                  <p class="small ">Promoting eco-friendly farming practices for a better tomorrow.</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      <!-- Image -->
      <div class="col-md-6 about-image-wrapper position-relative">
        <img src="assets/images/about-drone.jpg" alt="About Drone Tech" class="img-fluid rounded shadow-lg about-img">
      </div>

    </div>
  </div>
</section>

  
  <div class="container">
    <div class="row align-items-center">

      <!-- Left Text -->
      <div class="col-md-6">
        <h2 class="composite-title">See Our Drone Work</h2>
        <p class="composite-text">
          Below are snapshots of our drones in action—capturing precision, agility and innovation in the field.
        </p>
      </div>

      <!-- Right Composite Images -->
      <div class="col-md-6">
        <div class="composite-wrapper">
          <div class="img-holder img-main">
            <img src="assets/images/home-about-1.png" alt="Drone Image 1">
          </div>
          <div class="img-holder img-side img-left">
            <img src="assets/images/home-about-2.png" alt="Drone Image 2">
          </div>
          <div class="img-holder img-side img-right">
            <img src="assets/images/home-about-3.png" alt="Drone Image 3">
          </div>
        </div>
      </div>

    </div>
  </div>
</section>


<!-- News & Events Section -->
<section id="news-events" class="py-5 position-relative">

  <h2 class="fw-bold mb-4 text-center">
    Latest News & Events
  </h2>

  <div class="container">
    <div class="row align-items-start g-5">

      <!-- Blog Cards -->
      <div class="col-12 text-center text-md-start">

        <?php if (!empty($news_events_blogs)): ?>

          <div class="row g-3">

            <?php foreach ($news_events_blogs as $blog): ?>

              <?php
                $blogUrl = "single_blog_post.php?id=" . $blog['slug'];
                $badgeClass = 'badge-news';
                $dateStr = !empty($blog['created_at'])
                  ? date('M d, Y', strtotime($blog['created_at']))
                  : '';
              ?>

              <div class="col-12 col-sm-6 col-lg-4">

                <div class="blog-card h-100"
                     onclick="window.location.href='<?= $blogUrl ?>'"
                     role="link"
                     tabindex="0"
                     onkeydown="if(event.key==='Enter') window.location.href='<?= $blogUrl ?>'">

                  <!-- Thumbnail -->
                  <div class="blog-card-img-wrap">

                    <?php if (!empty($blog['image'])): ?>

                      <img
                        src="uploads/blogs/<?= htmlspecialchars($blog['image']) ?>"
                        alt="<?= htmlspecialchars($blog['title']) ?>"
                        loading="lazy"
                      >

                    <?php else: ?>

                      <div class="blog-card-img-placeholder">
                        <i class="fa-solid fa-newspaper"></i>
                      </div>

                    <?php endif; ?>

                  </div>

                  <!-- Blog Body -->
                  <div class="blog-card-body">

                    <div class="blog-card-meta">

                      <span class="blog-cat-badge <?= $badgeClass ?>">
                        <?= htmlspecialchars(catLabel($blog['category'])) ?>
                      </span>

                      <span class="blog-card-date">
                        <i class="fa-regular fa-calendar me-1"></i>
                        <?= $dateStr ?>
                      </span>

                    </div>

                    <h3 class="blog-card-title">
                      <?= htmlspecialchars($blog['title']) ?>
                    </h3>

                    <span class="blog-card-link">
                      Read More
                      <i class="fa-solid fa-arrow-right"></i>
                    </span>

                  </div>

                </div>

              </div>

            <?php endforeach; ?>

          </div>

          <!-- View All Button -->
          <div class="mt-4">
            <a href="all_blog_posts.php?category=news-events"
               class="btn btn-outline-primary px-4 py-2 rounded-pill">

              View All
              <i class="fa-solid fa-arrow-right ms-1"></i>

            </a>
          </div>

        <?php else: ?>

          <p class="text-black text-center">
            No news or events found.
          </p>

        <?php endif; ?>

      </div>

    </div>
  </div>

</section>


<!-- Services Section -->
<section id="services" class="py-5 position-relative">
  <div class="container text-center">
    <h2 class="fw-bold mb-4">Our Services</h2>
    <p class="mb-5">
      Specialized spraying services tailored to modern agriculture needs.
    </p>

    <div class="services-grid">
      <div class="service-card">
        <div class="icon-wrapper">
          <i class="fa-solid fa-flask"></i>
        </div>
        <h3>Nano Urea Spraying</h3>
        <p>Boosts crop nutrition efficiently using advanced Nano Urea technology.</p>
      </div>

      <div class="service-card">
        <div class="icon-wrapper">
          <i class="fa-solid fa-seedling"></i>
        </div>
        <h3>Nano DAP Spraying</h3>
        <p>Ensures better phosphorus delivery for strong crop growth and yield.</p>
      </div>

      <div class="service-card">
        <div class="icon-wrapper">
          <i class="fa-solid fa-bug-slash"></i>
        </div>
        <h3>Pesticide Spraying</h3>
        <p>Protects your crops against harmful pests and ensures healthy harvests.</p>
      </div>

      <div class="service-card">
        <div class="icon-wrapper">
          <i class="fa-solid fa-leaf"></i>
        </div>
        <h3>Crop Medicines</h3>
        <p>Spraying of specialized crop medicines to boost productivity.</p>
      </div>
    </div>
  </div>

  <!-- Decorative floating shapes -->
  <div class="service-shape shape-1"></div>
  <div class="service-shape shape-2"></div>
  <div class="service-shape shape-3"></div>
</section>


<!-- Benefits Section -->
<section id="benefits" class="py-5 position-relative">
  <div class="container">
    <div class="row align-items-center g-5">
      <!-- Image -->
      <div class="col-md-6 benefits-image-wrapper position-relative">
        <img src="assets/images/drone-spray.jpg" alt="Drone Benefits" class="img-fluid rounded shadow-lg">
        <!-- Decorative floating shapes -->
        <div class="benefit-shape shape-1"></div>
        <div class="benefit-shape shape-2"></div>
      </div>

      <!-- Text -->
      <div class="col-md-6 text-white text-center text-md-start">
        <h2 class="fw-bold mb-4">Why Choose Drone Spraying?</h2>
        <ul class="list-unstyled benefits-list">
          <li><i class="fa fa-check-circle me-2"></i> Ensures even coverage across the entire crop field</li>
          <li><i class="fa fa-check-circle me-2"></i> Covers many acres in a short time</li>
          <li><i class="fa fa-check-circle me-2"></i> Improves crop growth and production</li>
          <li><i class="fa fa-check-circle me-2"></i> Reaches difficult-to-access areas like sugarcane & maize fields</li>
        </ul>
      </div>
    </div>
  </div>
</section>

<!-- Educational blog Section -->
<section id="news-events" class="py-5 position-relative">
  <h2 class="fw-bold mb-4 text-center">Our recent Blogs</h2>

  <div class="container">
    <div class="row align-items-start g-5">

      <!-- Blog Cards -->
      <div class="col-12 text-center text-md-start">

        <?php if (!empty($educational_blogs)): ?>

          <div class="row g-3">

            <?php foreach ($educational_blogs as $blog): ?>

              <?php
                $blogUrl = "single_blog_post.php?id=" . $blog['slug'];
                $badgeClass = 'badge-edu';
                $dateStr = !empty($blog['created_at'])
                  ? date('M d, Y', strtotime($blog['created_at']))
                  : '';
              ?>

              <div class="col-12 col-sm-6 col-lg-4">

                <div class="blog-card h-100"
                     onclick="window.location.href='<?= $blogUrl ?>'"
                     role="link"
                     tabindex="0"
                     onkeydown="if(event.key==='Enter') window.location.href='<?= $blogUrl ?>'">

                  <!-- Thumbnail -->
                  <div class="blog-card-img-wrap">

                    <?php if (!empty($blog['image'])): ?>

                      <img
                        src="uploads/blogs/<?= htmlspecialchars($blog['image']) ?>"
                        alt="<?= htmlspecialchars($blog['title']) ?>"
                        loading="lazy"
                      >

                    <?php else: ?>

                      <div class="blog-card-img-placeholder">
                        <i class="fa-solid fa-graduation-cap"></i>
                      </div>

                    <?php endif; ?>

                  </div>

                  <!-- Blog Body -->
                  <div class="blog-card-body">

                    <div class="blog-card-meta">

                      <span class="blog-cat-badge <?= $badgeClass ?>">
                        <?= htmlspecialchars(catLabel($blog['category'])) ?>
                      </span>

                      <span class="blog-card-date">
                        <i class="fa-regular fa-calendar me-1"></i>
                        <?= $dateStr ?>
                      </span>

                    </div>

                    <h3 class="blog-card-title">
                      <?= htmlspecialchars($blog['title']) ?>
                    </h3>

                    <span class="blog-card-link">
                      Read More <i class="fa-solid fa-arrow-right"></i>
                    </span>

                  </div>

                </div>

              </div>

            <?php endforeach; ?>

          </div>

          <!-- View All Button -->
          <div class="mt-4">
            <a href="all_blog_posts.php?category=educational"
               class="btn btn-outline-primary px-4 py-2 rounded-pill">

              View All
              <i class="fa-solid fa-arrow-right ms-1"></i>

            </a>
          </div>

        <?php else: ?>

          <p class="text-black text-center">
            No blogs found.
          </p>

        <?php endif; ?>

      </div>

    </div>
  </div>
</section>


<!-- FAQs Section -->
<section id="faqs" class="py-5 ">
  <h2 class="fw-bold mb-4 text-center">Frequently Asked Questions</h2>
  <div class="container">
    <div class="row align-items-center g-5">

      <!-- Text -->
      <div class=" text-center text-md-start">

        <!-- Bootstrap Accordion -->
        <div class="accordion accordion-flush" id="faqAccordion">
          <?php if (!empty($recent_faqs)): ?>
            <?php foreach ($recent_faqs as $index => $faq): ?>
              <div class="accordion-item bg-transparent border-bottom border-light">
                <h2 class="accordion-header" id="faqHeading<?= $index ?>">
                  <button
                    class="accordion-button <?= $index !== 0 ? 'collapsed' : '' ?> bg-transparent  fw-semibold"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#faqCollapse<?= $index ?>"
                    aria-expanded="<?= $index === 0 ? 'true' : 'false' ?>"
                    aria-controls="faqCollapse<?= $index ?>">
                    <?= htmlspecialchars($faq['question']) ?>
                  </button>
                </h2>
                <div
                  id="faqCollapse<?= $index ?>"
                  class="accordion-collapse collapse <?= $index === 0 ? 'show' : '' ?>"
                  aria-labelledby="faqHeading<?= $index ?>"
                  data-bs-parent="#faqAccordion">
                  <div class="accordion-body ">
                    <?= htmlspecialchars($faq['answer']) ?>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          <?php else: ?>
            <p class="text-black-50">No FAQs available at the moment.</p>
          <?php endif; ?>
        </div>

        <!-- View All Button -->
          <div class="mt-4">
            <a href="allFaqs.php"
               class="btn btn-outline-primary px-4 py-2 rounded-pill">
              View All FAQs <i class="fa fa-arrow-right ms-2"></i>
              
            </a>
          </div>
      </div>
    </div>
  </div>
</section>

<!-- Contact Section -->
<section id="contact" class="py-5 position-relative">
  <!-- Decorative floating shapes -->
  <div class="contact-shape shape-1"></div>
  <div class="contact-shape shape-2"></div>
  <div class="contact-shape shape-3"></div>

  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold contact-title">Get In Touch</h2>
      <p class="contact-subtitle">Contact us for drone spraying services and agricultural solutions.</p>
    </div>

    <div class="row justify-content-center align-items-center g-4">
      <!-- Contact Info Cards -->
      <div class="col-md-4">
        <div class="contact-card shadow-lg">
          <i class="fa fa-phone contact-icon"></i>
          <h5>Call Us</h5>
          <p>+91-99186 86841<br>+91-98891 05960</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="contact-card shadow-lg">
          <i class="fa fa-envelope contact-icon"></i>
          <h5>Email</h5>
          <p>info@saydronetech.com</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="contact-card shadow-lg">
          <i class="fa fa-globe contact-icon"></i>
          <h5>Website</h5>
          <p>www.saydronetech.com</p>
        </div>
      </div>

      <!-- Registered Address -->
      <div class="col-md-6">
        <div class="contact-card shadow-lg">
          <i class="fa fa-map-marker contact-icon"></i>
          <h5>Registered Address</h5>
          <p>In front of Radha Krishna Temple, Khorabar,<br>
          Rampur, Jhangha, Gorakhpur,<br>
          Uttar Pradesh 273202</p>
        </div>
      </div>

      <!-- RPTO Address -->
      <div class="col-md-6">
        <div class="contact-card shadow-lg">
          <i class="fa fa-map-marker contact-icon"></i>
          <h5>RPTO Location</h5>
          <p>Buddha Institute of Technology,<br>
          CL-1, Sector-7, GIDA,<br>
          Gorakhpur, Uttar Pradesh 273209</p>
        </div>
      </div>
    </div>

    <div class="text-center mt-5">
      <a href="mailto:info@saydronetech.com" class="btn btn-gradient btn-lg">Send Email</a>
    </div>
  </div>
</section>


<?php include 'footer.php'; ?>