<?php
include './allFunctions.php';
require("../notification.php");
Confirm_Login();
echo ErrorMessage();
echo SuccessMessage();


include './header.php';
include './sidebar.php';

// Fetch data
$data = include 'controllers/fetch.php';
$services = $data['services'];

?>

<div class="content flex-grow-1">
  <div class="container-fluid">

    <!-- =============================== -->
    <!-- Services Table -->
    <!-- =============================== -->
    <div class="card shadow-sm">
      <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">🛠 Manage Services</h5>
        <button class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#addServiceModal">+ Add Service</button>
      </div>

      <div class="card-body table-responsive">
        <?php if (!empty($services)): ?>
          <table class="table table-hover align-middle">
            <thead class="table-dark">
              <tr>
                <th>#</th>
                <th>Title</th>
                <th>Description</th>
                <th>Image</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($services as $index => $service): ?>
                <tr>
                  <td><?= $index + 1 ?></td>
                  <td><?= htmlspecialchars($service['title']) ?></td>
                  <td><?= nl2br(htmlspecialchars(substr($service['description'], 0, 80))) ?><?= strlen($service['description']) > 80 ? '...' : '' ?></td>
                  <td>
                    <?php if (!empty($service['image'])): ?>
                      <img src="../uploads/services/<?= htmlspecialchars($service['image']) ?>" width="70" class="rounded">
                    <?php else: ?>
                      <span class="text-muted">No Image</span>
                    <?php endif; ?>
                  </td>
                  <td>
                    <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editServiceModal<?= $service['id'] ?>">Edit</button>
                    <a href="./controllers/delete.php?id=<?= $service['id'] ?>&action=delete_service" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this service?')">Delete</a>
                  </td>
                </tr>

                <!-- =============================== -->
                <!-- Edit Modal -->
                <!-- =============================== -->
                <div class="modal fade" id="editServiceModal<?= $service['id'] ?>" tabindex="-1" aria-hidden="true">
                  <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content">
                      <form method="POST" action="./controllers/update.php" enctype="multipart/form-data">
                        <input type="hidden" name="action" value="edit_services" />
                        <input type="hidden" name="id" value="<?= $service['id'] ?>">
                        <div class="modal-header bg-warning">
                          <h5 class="modal-title text-dark">✏ Edit Service</h5>
                          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                          <div class="mb-3">
                            <label class="form-label">Title</label>
                            <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($service['title']) ?>" required>
                          </div>
                          <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="4" required><?= htmlspecialchars($service['description']) ?></textarea>
                          </div>
                          <div class="mb-3">
                            <label class="form-label">Image</label><br>
                            <?php if ($service['image']): ?>
                              <img src="../uploads/services/<?= htmlspecialchars($service['image']) ?>" width="100" class="mb-2 rounded"><br>
                            <?php endif; ?>
                            <input type="file" name="image" class="form-control">
                          </div>
                        </div>
                        <div class="modal-footer">
                          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                          <button type="submit" class="btn btn-warning">Update</button>
                        </div>
                      </form>
                    </div>
                  </div>
                </div>
              <?php endforeach; ?>
            </tbody>
          </table>
        <?php else: ?>
          <div class="alert alert-info">No services found.</div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<!-- =============================== -->
<!-- Add Modal -->
<!-- =============================== -->
<div class="modal fade" id="addServiceModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <form method="POST" action="./controllers/insert.php" enctype="multipart/form-data">
        <input type="hidden" name="action" value="add_services" />
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title">➕ Add Service</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" placeholder="Enter service title" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="4" placeholder="Enter service description" required></textarea>
          </div>
          <div class="mb-3">
            <label class="form-label">Image</label>
            <input type="file" name="image" class="form-control">
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Save</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php include './footer.php'; ?>
