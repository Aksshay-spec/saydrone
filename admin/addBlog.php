<?php
include './allFunctions.php';
require("../notification.php");
Confirm_Login();
echo ErrorMessage();
echo SuccessMessage();
$data = include 'controllers/fetch.php';
$blogs = $data['blogs'];
$services = $data['services'];
$courses = $data['courses'];
include 'header.php';
include 'sidebar.php';
?>

<div class="content flex-grow-1">
  <div class="container-fluid py-4">

    <!-- ==================== ADD NEW BLOG ==================== -->
    <div class="card shadow-sm mb-4">
      <div class="card-header bg-primary text-white">
        <h5 class="mb-0">Add New Blog</h5>
      </div>

      <div class="card-body">
        <form action="./controllers/insert.php" method="POST" enctype="multipart/form-data" id="blogForm">
          <input type="hidden" name="action" value="addBlog" />

          <div class="row mb-3">
            <div class="col-md-6">
              <label class="form-label">Title</label>
              <input type="text" name="title" class="form-control" placeholder="Enter blog title" required />
            </div>

            <div class="col-md-6">
              <label class="form-label">Slug (optional)</label>
              <input type="text" name="slug" class="form-control" placeholder="e.g. drone-automation-tips" />
            </div>
          </div>

          <div class="row mb-3">
            <div class="col-md-4">
              <label class="form-label">Category</label>
              <select name="category" id="category" class="form-select" required>
                <option value="">Select Category</option>
                <option value="course">Course</option>
                <option value="service">Service</option>
                <option value="blog">Blog</option>
                <option value="news-events">News & Events</option>
                <option value="educational">Educational</option>
              </select>
            </div>

            <div class="col-md-4">
              <label class="form-label">Sub Category (optional)</label>
              <input type="text" name="sub_category" class="form-control" placeholder="Enter sub-category" />
            </div>

            <div class="col-md-4" id="refFieldContainer">
              <label class="form-label">Reference (optional)</label>
              <select name="blog_ref_id" id="refSelect" class="form-select">
                <option value="">Select Reference</option>
              </select>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="content" id="blog_content" class="form-control" rows="6"></textarea>
          </div>

          <div class="mb-3">
            <label class="form-label">Image (optional)</label>
            <input type="file" name="image" class="form-control" accept="image/*" />
          </div>

          <div class="row mb-3">
            <div class="col-md-4">
              <label class="form-label">Status</label>
              <select name="status" id="status" class="form-select" required>
                <option value="">Select Status</option>
                <option value="published">Publish</option>
                <option value="unpublished">Unpublish</option>
              </select>
          </div>

          <div class="text-end">
            <button type="submit" class="btn btn-success">Add Blog</button>
          </div>
        </form>
      </div>
    </div>

    <!-- ==================== BLOG LIST ==================== -->
    <div class="card shadow-sm">
      <div class="card-header bg-secondary text-white">
        <h5 class="mb-0">All Blogs</h5>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-striped align-middle">
            <thead class="table-dark">
              <tr>
                <th>#</th>
                <th>Title</th>
                <th>Category</th>
                <th>Sub Category</th>
                <th>Image</th>
                <th>Created At</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php
              if (!empty($blogs)) {
                $sn = 1;
                foreach ($blogs as $blog) { ?>
                  <tr>
                    <td><?= $sn++; ?></td>
                    <td><?= htmlspecialchars($blog['title']); ?></td>
                    <td><?= htmlspecialchars($blog['category']); ?></td>
                    <td><?= htmlspecialchars($blog['sub_category']); ?></td>
                    <td>
                      <?php if (!empty($blog['image'])): ?>
                        <img src="../uploads/blogs/<?= htmlspecialchars($blog['image']); ?>" alt="" width="60">
                      <?php else: ?>
                        <small>No Image</small>
                      <?php endif; ?>
                    </td>
                    <td><?= date('d M Y', strtotime($blog['created_at'])); ?></td>
                    <td>
                      <a href="editBlog.php?id=<?= $blog['blog_id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                      <form action="./controllers/delete.php" method="POST" class="d-inline">
                        <input type="hidden" name="action" value="deleteBlog">
                        <input type="hidden" name="id" value="<?= $blog['blog_id']; ?>">
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this blog?')">Delete</button>
                      </form>
                    </td>
                  </tr>
              <?php }
              } else {
                echo "<tr><td colspan='7' class='text-center'>No blogs found</td></tr>";
              }
              ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

  </div>
</div>

<!-- ==================== CKEditor + JS Logic ==================== -->
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
<script>
  let editorInstance;
  const categorySelect = document.getElementById('category');
  const refFieldContainer = document.getElementById('refFieldContainer');
  const refSelect = document.getElementById('refSelect');

  const services = <?= json_encode($services, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT); ?>;
  const courses = <?= json_encode($courses, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT); ?>;

  // Populate reference options based on selected category
  categorySelect.addEventListener('change', function () {
    const selected = this.value;
    refSelect.innerHTML = '<option value="">Select Reference</option>';

    if (selected === 'service') {
      services.forEach(service => {
        const opt = document.createElement('option');
        opt.value = service.id;
        opt.textContent = service.title;
        refSelect.appendChild(opt);
      });
      refFieldContainer.style.display = 'block';
    } else if (selected === 'course') {
      courses.forEach(course => {
        const opt = document.createElement('option');
        opt.value = course.course_id;
        opt.textContent = course.course_name;
        refSelect.appendChild(opt);
      });
      refFieldContainer.style.display = 'block';
    } else {
      refFieldContainer.style.display = 'none';
      refSelect.innerHTML = '<option value="">Select Reference</option>';
    }
  });

  // Initialize CKEditor
  ClassicEditor.create(document.querySelector('#blog_content'))
    .then(editor => editorInstance = editor)
    .catch(error => console.error('CKEditor initialization error:', error));

  // Validate CKEditor before submitting form
  document.getElementById('blogForm').addEventListener('submit', function (e) {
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
