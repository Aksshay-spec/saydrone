<?php
include './allFunctions.php';
require("../notification.php");
Confirm_Login();
echo ErrorMessage();
echo SuccessMessage();
include 'header.php';
include 'sidebar.php';
require_once '../includes/DB.php';

// Redirect if no ID
if (!isset($_GET['id'])) {
    echo "<script>window.location='addBlog.php';</script>";
    exit;
}

$id = $_GET['id'];

// Fetch the blog
$stmt = $ConnectingDB->prepare("SELECT * FROM blogs WHERE blog_id = ?");
$stmt->execute([$id]);
$blog = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$blog) {
    echo "<script>window.location='addBlog.php';</script>";
    exit;
}

// Fetch services and courses for reference dropdown
$services = $ConnectingDB->query("SELECT id, title FROM services ORDER BY title ASC")->fetchAll(PDO::FETCH_ASSOC);
$courses = $ConnectingDB->query("SELECT course_id, course_name FROM drone_courses ORDER BY course_name ASC")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="content flex-grow-1">
    <div class="container-fluid py-4">
        <!-- ==================== EDIT BLOG ==================== -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Edit Blog</h5>
            </div>
            <div class="card-body">
                <form action="./controllers/update.php" method="POST" enctype="multipart/form-data" id="editBlogForm">
                    <input type="hidden" name="action" value="editBlog" />
                    <input type="hidden" name="id" value="<?= $blog['blog_id']; ?>" />

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Title</label>
                            <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($blog['title']); ?>" required />
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Slug (optional)</label>
                            <input type="text" name="slug" class="form-control" value="<?= htmlspecialchars($blog['slug']); ?>" />
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Category</label>
                            <select name="category" id="category" class="form-select" required>
                                <option value="">Select Category</option>
                                <option value="course" <?= $blog['category'] === 'course' ? 'selected' : ''; ?>>Course</option>
                                <option value="service" <?= $blog['category'] === 'service' ? 'selected' : ''; ?>>Service</option>
                                <option value="blog" <?= $blog['category'] === 'blog' ? 'selected' : ''; ?>>Blog</option>
                                <option value="news-events" <?= $blog['category'] === 'news-events' ? 'selected' : ''; ?>>News & Events</option>
                                <option value="educational" <?= $blog['category'] === 'educational' ? 'selected' : ''; ?>>Educational</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Sub Category (optional)</label>
                            <input type="text" name="sub_category" class="form-control" value="<?= htmlspecialchars($blog['sub_category']); ?>" />
                        </div>

                        <div class="col-md-4" id="refFieldContainer">
                            <label class="form-label">Reference (optional)</label>
                            <select name="blog_ref_id" id="refSelect" class="form-select">
                                <option value="">Select Reference</option>
                                <!-- Options will be populated via JS -->
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="content" id="blog_content" class="form-control" rows="6"><?= htmlspecialchars($blog['content']); ?></textarea>
                    </div>

                        <div class="col-md-4">
                            <label class="form-label">Status</label>
                            <select name="status" id="status" class="form-select" required>
                                <option value="">Select status</option>
                                <option value="published" <?= $blog['status'] === 'published' ? 'selected' : ''; ?>>Publish</option>
                                <option value="unpublished" <?= $blog['status'] === 'unpublished' ? 'selected' : ''; ?>>Unpublish</option>
                            </select>
                        </div>

                    <div class="mb-3">
                        <label class="form-label">Image (optional)</label><br>
                        <?php if ($blog['image']): ?>
                            <img src="../uploads/blogs/<?= htmlspecialchars($blog['image']); ?>" width="80" class="mb-2"><br>
                        <?php endif; ?>
                        <input type="file" name="image" class="form-control" accept="image/*" />
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-primary px-4">Update Blog</button>
                        <a href="addBlog.php" class="btn btn-secondary px-4">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- ==================== CKEditor + Dynamic Reference JS ==================== -->
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
<script>
    let editorInstance;

    const categorySelect = document.getElementById('category');
    const refFieldContainer = document.getElementById('refFieldContainer');
    const refSelect = document.getElementById('refSelect');

    const services = <?= json_encode($services, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_AMP|JSON_HEX_QUOT); ?>;
    const courses = <?= json_encode($courses, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_AMP|JSON_HEX_QUOT); ?>;
    const currentCategory = "<?= $blog['category']; ?>";
    const currentRefId = "<?= $blog['blog_ref_id'] ?? ''; ?>";

    function populateReferences(category) {
        refSelect.innerHTML = '<option value="">Select Reference</option>';

        if (category === 'service') {
            services.forEach(s => {
                const opt = document.createElement('option');
                opt.value = s.id;
                opt.textContent = s.title;
                if (s.id == currentRefId) opt.selected = true;
                refSelect.appendChild(opt);
            });
            refFieldContainer.style.display = 'block';
        } else if (category === 'course') {
            courses.forEach(c => {
                const opt = document.createElement('option');
                opt.value = c.course_id;
                opt.textContent = c.course_name;
                if (c.course_id == currentRefId) opt.selected = true;
                refSelect.appendChild(opt);
            });
            refFieldContainer.style.display = 'block';
        } else {
            refFieldContainer.style.display = 'none';
        }
    }

    // Initial population on page load
    populateReferences(currentCategory);

    // Update on category change
    categorySelect.addEventListener('change', function () {
        populateReferences(this.value);
    });

    // Initialize CKEditor
    ClassicEditor.create(document.querySelector('#blog_content'))
        .then(editor => editorInstance = editor)
        .catch(error => console.error('CKEditor initialization error:', error));

    // Form submit validation
    document.getElementById('editBlogForm').addEventListener('submit', function (e) {
        if (editorInstance) {
            const content = editorInstance.getData().trim();
            if (!content) {
                e.preventDefault();
                alert('Please enter blog content.');
                return false;
            }
            document.querySelector('#blog_content').value = content;
        }
        return true;
    });
</script>

<?php include 'footer.php'; ?>
