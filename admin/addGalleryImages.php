<?php
include './allFunctions.php';
require("../notification.php");
Confirm_Login();
echo ErrorMessage();
echo SuccessMessage();

// Include header and sidebar
include 'header.php';
include 'sidebar.php';

// Fetch data
$data = include 'controllers/fetch.php';
$galleryImages = $data['galleryImages'];
?>

<div class="content flex-grow-1">
  <div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
      <h4 class="mb-0">Gallery Images</h4>
      <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addGalleryModal">
        <i class="bi bi-plus-circle"></i> Add Gallery Images
      </button>
    </div>

    <!-- Gallery Table -->
    <div class="card shadow-sm">
      <div class="card-body table-responsive">
        <table class="table table-bordered align-middle">
          <thead class="table-light">
            <tr>
              <th>#</th>
              <th>Title</th>
              <th>Image</th>
              <th>Created At</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($galleryImages)): ?>
              <?php foreach ($galleryImages as $index => $gallery): ?>
                <tr>
                  <td><?= $index + 1 ?></td>
                  <td><?= htmlspecialchars($gallery['title']) ?></td>
                  <td>
                    <img src="../uploads/gallery/<?= htmlspecialchars($gallery['image']) ?>" alt="" width="80" class="rounded">
                  </td>
                  <td><?= htmlspecialchars($gallery['created_at']) ?></td>
                  <td>
                    <button class="btn btn-sm btn-warning" data-bs-toggle="modal" 
                            data-bs-target="#editGalleryModal<?= $gallery['id'] ?>">Edit</button>
                    <form action="controllers/delete.php" method="POST" class="d-inline">
                      <input type="hidden" name="action" value="deleteGallery">
                      <input type="hidden" name="id" value="<?= $gallery['id'] ?>">
                      <button type="submit" class="btn btn-sm btn-danger"
                        onclick="return confirm('Are you sure to delete this image?');">Delete</button>
                    </form>
                  </td>
                </tr>

                <!-- Edit Modal -->
                <div class="modal fade" id="editGalleryModal<?= $gallery['id'] ?>" tabindex="-1" aria-hidden="true">
                  <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title">Edit Gallery Image</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                      </div>
                      <form action="controllers/update.php" method="POST" enctype="multipart/form-data">
                        <div class="modal-body">
                          <input type="hidden" name="action" value="editGallery">
                          <input type="hidden" name="id" value="<?= $gallery['id'] ?>">

                          <div class="mb-3">
                            <label class="form-label">Title</label>
                            <input type="text" name="title" value="<?= htmlspecialchars($gallery['title']) ?>" class="form-control" required>
                          </div>

                          <div class="mb-3">
                            <label class="form-label">Current Image</label><br>
                            <img src="../uploads/gallery/<?= htmlspecialchars($gallery['image']) ?>" width="100" class="rounded mb-2">
                            <input type="file" name="image" class="form-control">
                          </div>
                        </div>

                        <div class="modal-footer">
                          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                          <button type="submit" class="btn btn-primary">Update</button>
                        </div>
                      </form>
                    </div>
                  </div>
                </div>

              <?php endforeach; ?>
            <?php else: ?>
              <tr><td colspan="5" class="text-center text-muted">No images found.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

  </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addGalleryModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Add Gallery Images</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form action="controllers/insert.php" method="POST" enctype="multipart/form-data">
        <div class="modal-body">
          <input type="hidden" name="action" value="addGallery">

          <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Select Images</label>
            <input type="file" name="images[]" class="form-control" multiple required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-success">Add Images</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>
