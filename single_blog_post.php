<!-- single_blog_post.php -->
<?php
include 'header.php';
require './includes/DB.php';

// Get slug from query parameter
$slug = isset($_GET['id']) ? trim($_GET['id']) : '';

// Initialize variables
$title = "Blog Not Found";
$image = "assets/images/sample-blog.jpg";
$content = "<p>Sorry, the requested blog could not be found.</p>";

// Fetch blog details if slug is valid
if ($slug !== '') {
  $stmt = $ConnectingDB->prepare("SELECT * FROM blogs WHERE slug = :slug LIMIT 1");
  $stmt->bindValue(':slug', $slug, PDO::PARAM_STR);
  $stmt->execute();
  $blog = $stmt->fetch(PDO::FETCH_ASSOC);

  if ($blog) {
    $title = htmlspecialchars($blog['title']);
    $image = !empty($blog['image']) ? './uploads/blogs/' . htmlspecialchars($blog['image']) : 'assets/images/sample-blog.jpg';
    // Don't escape content since it was added via CKEditor and contains HTML
    $content = $blog['content'];
  }
}
?>

<!-- ===============================
   Blog Hero Section
================================ -->
<section class="blog-hero-section d-flex align-items-center justify-content-center text-center">
  <div class="container">
    <h1 class="blog-hero-title"><?= $title; ?></h1>
  </div>
  <!-- floating shapes for design -->
  <div class="floating-shape shape-1"></div>
  <div class="floating-shape shape-2"></div>
  <div class="floating-shape shape-3"></div>
</section>

<!-- ===============================
   Blog Image Section
================================ -->
<section class="blog-image-section py-5">
  <div class="container text-center">
    <img src="<?= $image; ?>" alt="<?= htmlspecialchars($title); ?>" class="img-fluid rounded shadow-sm">
  </div>
</section>

<!-- ===============================
   Blog Description Section
================================ -->
<section class="blog-description-section py-5">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <!-- Blog content from CKEditor (rendered as HTML) -->
        <div class="blog-description">
          <?= $content; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include 'footer.php'; ?>