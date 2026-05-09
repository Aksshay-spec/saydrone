<?php
include './allFunctions.php';
require("../notification.php");
Confirm_Login();
echo ErrorMessage();
echo SuccessMessage();
include 'header.php';
include 'sidebar.php';

// Fetch data
$data = include 'controllers/fetch.php';
$courses = $data['courses'];
$totalPages = $data['courseTotalPages'];
$currentPage = $data['courseCurrentPage'];
?>

<div class="content flex-grow-1">
  <div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
      <h4 class="fw-bold">Manage Drone Courses</h4>
      <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCourseModal">
        <i class="fa-solid fa-plus-circle"></i> Add Course
      </button>
    </div>

    <!-- Alerts -->
    <?php if (isset($_SESSION['SuccessMessage'])): ?>
      <div class="alert alert-success"><?php echo $_SESSION['SuccessMessage']; unset($_SESSION['SuccessMessage']); ?></div>
    <?php elseif (isset($_SESSION['ErrorMessage'])): ?>
      <div class="alert alert-danger"><?php echo $_SESSION['ErrorMessage']; unset($_SESSION['ErrorMessage']); ?></div>
    <?php endif; ?>

    <!-- Table -->
    <div class="table-responsive">
      <table class="table table-striped align-middle">
        <thead class="table-dark">
          <tr>
            <th>#</th>
            <th>Image</th>
            <th>Course Name</th>
            <th>Duration</th>
            <th>Price (₹)</th>
            <th>Description</th>
            <th>Recommended</th>
            <th>Created</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($courses)): ?>
            <?php foreach ($courses as $index => $row): ?>
              <?php
              $img = $row['course_image'] ? "../uploads/courses/" . $row['course_image'] : "https://via.placeholder.com/80x60";
              ?>
              <tr>
                <td><?php echo $index + 1; ?></td>
                <td><img src="<?php echo $img; ?>" class="rounded" style="width:80px;height:60px;object-fit:cover;"></td>
                <td><?php echo htmlspecialchars($row['course_name']); ?></td>
                <td><?php echo htmlspecialchars($row['course_duration']); ?></td>
                <td><?php echo htmlspecialchars($row['course_price']); ?></td>
                <td><?php echo mb_strimwidth(strip_tags($row['course_description']), 0, 60, "..."); ?></td>
                <td>
                  <?php if (!empty($row['highlighted']) && $row['highlighted'] === 'recommended'): ?>
                    <span class="badge bg-success"><i class="fa-solid fa-star"></i> Recommended</span>
                  <?php else: ?>
                    <span class="badge bg-secondary">Normal</span>
                  <?php endif; ?>
                </td>
                <td><?php echo date("d M Y", strtotime($row['created_at'])); ?></td>
                <td>
                   <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editCourse<?php echo $row['course_id']; ?>">
                    <i class="bi bi-pencil"></i>
                  </button>
                  <a href="controllers/delete.php?id=<?php echo $row['course_id']; ?>&action=delete_course"
                    onclick="return confirm('Are you sure you want to delete this course?');"
                    class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></a>
                </td>
              </tr>

              <!-- Edit Modal -->
              <div class="modal fade" id="editCourse<?php echo $row['course_id']; ?>" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                  <div class="modal-content">
                    <form action="controllers/update.php" method="POST" enctype="multipart/form-data">
                      <div class="modal-header">
                        <h5 class="modal-title">Edit Course</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                      </div>
                      <div class="modal-body">
                        <input type="hidden" name="course_id" value="<?php echo $row['course_id']; ?>">
                        <div class="mb-3">
                          <label>Course Name</label>
                          <input type="text" name="course_name" class="form-control" value="<?php echo htmlspecialchars($row['course_name']); ?>" required>
                        </div>
                        <div class="mb-3">
                          <label>Description</label>
                          <textarea name="course_description" class="form-control" rows="4"><?php echo htmlspecialchars($row['course_description']); ?></textarea>
                        </div>
                        <div class="row">
                          <div class="col-md-6 mb-3">
                            <label>Duration</label>
                            <input type="text" name="course_duration" class="form-control" value="<?php echo htmlspecialchars($row['course_duration']); ?>" required>
                          </div>
                          <div class="col-md-6 mb-3">
                            <label>Price (₹)</label>
                            <input type="number" name="course_price" class="form-control" step="0.01" value="<?php echo htmlspecialchars($row['course_price']); ?>" required>
                          </div>
                        </div>
                        <div class="mb-3">
                          <label>Image</label>
                          <br><img src="<?php echo $img; ?>" width="100" height="70" class="rounded mb-2">
                          <input type="file" name="course_image" class="form-control">
                        </div>
                        <div class="form-check mb-3">
                          <input class="form-check-input" type="checkbox" name="highlighted" value="recommended" id="highlightedEdit<?php echo $row['course_id']; ?>"
                            <?php echo (!empty($row['highlighted']) && $row['highlighted'] === 'recommended') ? 'checked' : ''; ?>>
                          <label class="form-check-label" for="highlightedEdit<?php echo $row['course_id']; ?>">
                            Mark as Recommended Course
                          </label>
                        </div>
                      </div>
                      <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="update_course" class="btn btn-primary">Save Changes</button>
                      </div>
                    </form>
                  </div>
                </div>
              </div>

            <?php endforeach; ?>
          <?php else: ?>
            <tr><td colspan="9" class="text-center text-muted">No courses found.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <nav aria-label="Courses pagination">
      <ul class="pagination justify-content-center">
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
          <li class="page-item <?php echo ($i == $currentPage) ? 'active' : ''; ?>">
            <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
          </li>
        <?php endfor; ?>
      </ul>
    </nav>

  </div>
</div>

<!-- Add Course Modal -->
<div class="modal fade" id="addCourseModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <form action="controllers/insert.php" method="POST" enctype="multipart/form-data">
        <div class="modal-header">
          <h5 class="modal-title">Add New Course</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label>Course Name</label>
            <input type="text" name="course_name" class="form-control" required>
          </div>
          <div class="mb-3">
            <label>Description</label>
            <textarea name="course_description" class="form-control" rows="4"></textarea>
          </div>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label>Duration</label>
              <input type="text" name="course_duration" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
              <label>Price (₹)</label>
              <input type="number" name="course_price" step="0.01" class="form-control" required>
            </div>
          </div>
          <div class="mb-3">
            <label>Image</label>
            <input type="file" name="course_image" class="form-control" required>
          </div>
          <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" name="highlighted" value="recommended" id="highlightedAdd">
            <label class="form-check-label" for="highlightedAdd">
              Mark as Recommended Course
            </label>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" name="add_course" class="btn btn-primary">Add Course</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>

