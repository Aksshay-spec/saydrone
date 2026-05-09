<?php include 'header.php'; ?>
<?php
require_once('./includes/DB.php');
$data = include './siteControllers/fetch.php';
$galleryImages = $data['galleryImages']; // fetched from gallery_images table
?>

<!-- =========================
     Hero Section
========================== -->
<section id="gallery-hero" class="gallery-hero-section position-relative text-white d-flex align-items-center justify-content-center">
  <div class="container text-center position-relative z-2">
    <h1 class="display-4 fw-bold mb-3 animate__animated animate__fadeInDown">
      Explore Our <span class="highlight">Drone Gallery</span>
    </h1>
    <p class="lead animate__animated animate__fadeInUp mb-4">
      A glimpse into the power and precision of our drone technology in action.
    </p>
    <a href="#gallery-section" class="btn btn-gradient btn-lg animate__animated animate__fadeInUp">View Gallery</a>
  </div>

  <!-- Floating Animated Background Elements -->
  <div class="floating-shape shape-1"></div>
  <div class="floating-shape shape-2"></div>
  <div class="floating-shape shape-3"></div>
  <div class="floating-shape shape-4"></div>
  <div class="hero-overlay"></div>
</section>

<!-- =========================
     Gallery Section
========================== -->
<section id="gallery-section" class="py-5 position-relative">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold">Our Stunning Drone Moments</h2>
      <p class="text-muted">Captured from above — blending innovation with beauty.</p>
    </div>

    <?php if (!empty($galleryImages)): ?>
      <div class="gallery-grid">
        <?php foreach ($galleryImages as $image): ?>
          <div class="gallery-item" data-bs-toggle="modal" data-bs-target="#imageModal"
               data-image="./uploads/gallery/<?php echo htmlspecialchars($image['image']); ?>"
               data-title="<?php echo htmlspecialchars($image['title']); ?>">
            <img src="./uploads/gallery/<?php echo htmlspecialchars($image['image']); ?>" 
                 alt="<?php echo htmlspecialchars($image['title']); ?>" 
                 class="img-fluid rounded-4 shadow-sm">
            <?php if (!empty($image['title'])): ?>
              <div class="gallery-caption"><?php echo htmlspecialchars($image['title']); ?></div>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <p class="text-center text-muted">No images found in the gallery yet.</p>
    <?php endif; ?>
  </div>

  <!-- Floating background shapes -->
  <div class="gallery-bg-shape shape-1"></div>
  <div class="gallery-bg-shape shape-2"></div>
</section>

<!-- =========================
     Image Lightbox Modal
========================== -->
<div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content bg-transparent border-0 shadow-none">
      <button type="button" class="btn-close btn-close-white ms-auto me-2 mt-2" data-bs-dismiss="modal" aria-label="Close"></button>
      <div class="modal-body text-center">
        <img id="modalImage" src="" alt="" class="img-fluid rounded-4 shadow-lg mb-3" style="max-height: 80vh; object-fit: contain;">
        <h5 id="modalTitle" class="text-white mt-2"></h5>
      </div>
    </div>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const imageModal = document.getElementById('imageModal');
    imageModal.addEventListener('show.bs.modal', function (event) {
      const trigger = event.relatedTarget;
      const imageSrc = trigger.getAttribute('data-image');
      const imageTitle = trigger.getAttribute('data-title') || '';

      const modalImage = imageModal.querySelector('#modalImage');
      const modalTitle = imageModal.querySelector('#modalTitle');

      modalImage.src = imageSrc;
      modalTitle.textContent = imageTitle;
    });
  });
</script>

<?php include 'footer.php'; ?>
