<?php
include './allFunctions.php';
require("../notification.php");
Confirm_Login();
echo ErrorMessage();
echo SuccessMessage();

include 'header.php';
include 'sidebar.php';

$data = include 'controllers/fetch.php';
$teamMembers = $data['teamMembers'];
?>

<div class="content flex-grow-1">
  <div class="container-fluid">

    <!-- Add Team Button -->
    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addTeamModal">Add Team</button>

    <!-- Team Table -->
    <div class="table-responsive">
      <table class="table table-bordered table-striped">
        <thead class="table-dark">
          <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Designation</th>
            <th>Description</th>
            <th>Images</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($teamMembers as $member): ?>
            <tr>
              <td><?php echo $member['id']; ?></td>
              <td><?php echo htmlspecialchars($member['name']); ?></td>
              <td><?php echo htmlspecialchars($member['designation']); ?></td>
              <td><?php echo htmlspecialchars($member['description']); ?></td>
              <td>
                <?php
                  if (!empty($member['image'])) {
                      $imgs = explode(',', $member['image']);
                      foreach ($imgs as $img) {
                          echo '<img src="../uploads/team/' . htmlspecialchars($img) . '" width="50" class="me-1 mb-1">';
                      }
                  }
                ?>
              </td>
              <td>
                <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editTeamModal<?php echo $member['id']; ?>">Edit</button>
                <form action="controllers/delete.php" method="POST" class="d-inline">
                  <input type="hidden" name="action" value="deleteTeam">
                  <input type="hidden" name="team_id" value="<?php echo $member['id']; ?>">
                  <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                </form>
              </td>
            </tr>

            <!-- Edit Modal -->
            <div class="modal fade" id="editTeamModal<?php echo $member['id']; ?>" tabindex="-1">
              <div class="modal-dialog modal-lg">
                <div class="modal-content">
                  <form action="controllers/update.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="editTeam">
                    <input type="hidden" name="team_id" value="<?php echo $member['id']; ?>">
                    <div class="modal-header">
                      <h5 class="modal-title">Edit Team Member</h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                      <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($member['name']); ?>" required>
                      </div>
                      <div class="mb-3">
                        <label class="form-label">Designation</label>
                        <input type="text" name="designation" class="form-control" value="<?php echo htmlspecialchars($member['designation']); ?>" required>
                      </div>
                      <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control"><?php echo htmlspecialchars($member['description']); ?></textarea>
                      </div>
                      <div class="mb-3">
                        <label class="form-label">Images (can add multiple)</label>
                        <input type="file" name="image[]" class="form-control" multiple>
                        <small>Existing: <?php echo htmlspecialchars($member['image']); ?></small>
                      </div>
                    </div>
                    <div class="modal-footer">
                      <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                      <button type="submit" class="btn btn-primary">Update</button>
                    </div>
                  </form>
                </div>
              </div>
            </div>

          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

  </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addTeamModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form action="controllers/insert.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="action" value="addTeam">
        <div class="modal-header">
          <h5 class="modal-title">Add Team Member</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Designation</label>
            <input type="text" name="designation" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control"></textarea>
          </div>
          <div class="mb-3">
            <label class="form-label">Images (can add multiple)</label>
            <input type="file" name="image[]" class="form-control" multiple>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Add Team</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>
