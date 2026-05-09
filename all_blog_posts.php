<!-- all_blog_posts.php -->
<?php
include 'header.php';
require './includes/DB.php';

// Fetch only news-events and educational blogs
try {
    $stmt = $ConnectingDB->prepare(
        "SELECT * FROM blogs WHERE category IN ('news-events', 'educational') ORDER BY blog_id DESC"
    );
    $stmt->execute();
    $blogs = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $blogs = [];
}

// Pagination & filter setup
$perPage   = 9; // 3 cards per row × 3 rows
$validCats = ['all', 'news-events', 'educational'];
$activeCat = isset($_GET['category']) && in_array($_GET['category'], $validCats)
             ? $_GET['category'] : 'all';

// Filter by selected category
$filtered = ($activeCat === 'all')
    ? $blogs
    : array_values(array_filter($blogs, fn($b) => $b['category'] === $activeCat));

$totalBlogs  = count($filtered);
$totalPages  = max(1, (int) ceil($totalBlogs / $perPage));
$currentPage = isset($_GET['page']) ? max(1, min((int)$_GET['page'], $totalPages)) : 1;
$offset      = ($currentPage - 1) * $perPage;
$pageBlogs   = array_slice($filtered, $offset, $perPage);

// Counts for sidebar badges
$countAll  = count($blogs);
$countNews = count(array_filter($blogs, fn($b) => $b['category'] === 'news-events'));
$countEdu  = count(array_filter($blogs, fn($b) => $b['category'] === 'educational'));

// Helper: human-readable category label
function catLabel(string $cat): string {
    return match($cat) {
        'news-events' => 'News & Events',
        'educational' => 'Educational',
        default       => 'All',
    };
}
?>

<!-- ── Blog Hero ──────────────────────────────────────────────────────── -->
<section class="blog-hero-section d-flex align-items-center justify-content-center text-center">
  <div class="container">
    <h1 class="blog-hero-title">All Blogs</h1>
    <p class="blog-hero-subtitle">Explore insights, news &amp; learning resources from Say Drone Tech</p>
  </div>
  <div class="floating-shape shape-1"></div>
  <div class="floating-shape shape-2"></div>
  <div class="floating-shape shape-3"></div>
</section>

<!-- ── Blogs Layout ───────────────────────────────────────────────────── -->
<section class="blogs-layout">
  <div class="container">
    <div class="row g-4">

      <!-- ── Sidebar (sticky) ──────────────────────────────────────── -->
      <div class="col-lg-3 col-md-4">
        <div class="sidebar-col">
          <div class="sidebar-card">
            <p class="sidebar-title">
              <i class="fa-solid fa-layer-group me-2"></i>Categories
            </p>
            <ul class="cat-list">
              <?php
              $cats = [
                'all'         => ['label' => 'All Blogs',    'icon' => 'fa-border-all',    'count' => $countAll],
                'news-events' => ['label' => 'News & Events','icon' => 'fa-newspaper',      'count' => $countNews],
                'educational' => ['label' => 'Educational',  'icon' => 'fa-graduation-cap','count' => $countEdu],
              ];
              foreach ($cats as $key => $info):
                $isActive = ($activeCat === $key);
                $href     = '?category=' . urlencode($key) . '&page=1';
              ?>
              <li>
                <a href="<?= htmlspecialchars($href) ?>"
                   class="cat-btn <?= $isActive ? 'active' : '' ?>">
                  <span>
                    <i class="fa-solid <?= $info['icon'] ?> me-2"></i>
                    <?= htmlspecialchars($info['label']) ?>
                  </span>
                  <span class="cat-count"><?= $info['count'] ?></span>
                </a>
              </li>
              <?php endforeach; ?>
            </ul>
          </div>
        </div>
      </div>

      <!-- ── Blog Grid ─────────────────────────────────────────────── -->
      <div class="col-lg-9 col-md-8">

        <!-- Results summary -->
        <?php
          $showFrom = $totalBlogs > 0 ? $offset + 1 : 0;
          $showTo   = min($offset + $perPage, $totalBlogs);
        ?>
        <p class="results-info">
          Showing <strong><?= $showFrom ?>&#8211;<?= $showTo ?></strong>
          of <strong><?= $totalBlogs ?></strong>
          <?= $activeCat === 'all'
                ? 'blogs'
                : htmlspecialchars(catLabel($activeCat)) . ' blogs' ?>
        </p>

        <!-- Cards -->
        <div class="blog-grid">
          <?php if (empty($pageBlogs)): ?>
            <div class="empty-state">
              <i class="fa-regular fa-file-lines d-block"></i>
              <p>No blogs found in this category.</p>
            </div>

          <?php else: foreach ($pageBlogs as $blog):
            $badgeClass = ($blog['category'] === 'news-events') ? 'badge-news' : 'badge-edu';
            $dateStr    = date('M j, Y', strtotime($blog['created_at']));
            $blogUrl    = 'single_blog_post.php?id=' . $blog['slug'];
            // $blogUrl    = 'single_blog_post.php?id=' . (int)$blog['blog_id'];
          ?>
          <div class="blog-card"
               onclick="window.location.href='<?= $blogUrl ?>'"
               role="link"
               tabindex="0"
               onkeydown="if(event.key==='Enter') window.location.href='<?= $blogUrl ?>'">

            <!-- Thumbnail -->
            <div class="blog-card-img-wrap">
              <?php if (!empty($blog['image'])): ?>
                <img src="uploads/blogs/<?= htmlspecialchars($blog['image']) ?>"
                     alt="<?= htmlspecialchars($blog['title']) ?>"
                     loading="lazy">
              <?php else: ?>
                <div class="blog-card-img-placeholder">
                  <i class="fa-solid <?= ($blog['category'] === 'news-events') ? 'fa-newspaper' : 'fa-graduation-cap' ?>"></i>
                </div>
              <?php endif; ?>
            </div>

            <!-- Body -->
            <div class="blog-card-body">
              <div class="blog-card-meta">
                <span class="blog-cat-badge <?= $badgeClass ?>">
                  <?= htmlspecialchars(catLabel($blog['category'])) ?>
                </span>
                <span class="blog-card-date">
                  <i class="fa-regular fa-calendar me-1"></i><?= $dateStr ?>
                </span>
              </div>
              <h3 class="blog-card-title"><?= htmlspecialchars($blog['title']) ?></h3>
              <span class="blog-card-link">
                Read More <i class="fa-solid fa-arrow-right"></i>
              </span>
            </div>

          </div>
          <?php endforeach; endif; ?>
        </div><!-- /.blog-grid -->

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
        <div class="pagination-wrap">

          <a href="?category=<?= urlencode($activeCat) ?>&page=<?= $currentPage - 1 ?>"
             class="pg-btn <?= $currentPage <= 1 ? 'disabled' : '' ?>"
             aria-label="Previous page">
            <i class="fa-solid fa-chevron-left"></i>
          </a>

          <?php
            // Smart page list: always show first, last, and ±1 of current
            $pages = [];
            for ($i = 1; $i <= $totalPages; $i++) {
              if ($i === 1 || $i === $totalPages || abs($i - $currentPage) <= 1) {
                $pages[] = $i;
              }
            }
            $pages = array_unique($pages);
            sort($pages);
            $prev = null;
            foreach ($pages as $pg):
              if ($prev !== null && $pg - $prev > 1): ?>
                <span class="pg-btn disabled" aria-hidden="true">&#8230;</span>
              <?php endif; ?>
              <a href="?category=<?= urlencode($activeCat) ?>&page=<?= $pg ?>"
                 class="pg-btn <?= $pg === $currentPage ? 'active' : '' ?>"
                 aria-label="Page <?= $pg ?>"
                 <?= $pg === $currentPage ? 'aria-current="page"' : '' ?>>
                <?= $pg ?>
              </a>
          <?php $prev = $pg; endforeach; ?>

          <a href="?category=<?= urlencode($activeCat) ?>&page=<?= $currentPage + 1 ?>"
             class="pg-btn <?= $currentPage >= $totalPages ? 'disabled' : '' ?>"
             aria-label="Next page">
            <i class="fa-solid fa-chevron-right"></i>
          </a>

        </div><!-- /.pagination-wrap -->
        <?php endif; ?>

      </div><!-- /.col blog grid -->
    </div><!-- /.row -->
  </div><!-- /.container -->
</section>

<?php include 'footer.php'; ?>