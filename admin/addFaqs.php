<!-- admin/addFaqs.php -->
<?php
include './allFunctions.php';
require("../notification.php");
Confirm_Login();
echo ErrorMessage();
echo SuccessMessage();
include 'header.php';
include 'sidebar.php';

$data = include 'controllers/fetch.php';
$faqs = $data['faqs'];
?>

<div class="content flex-grow-1">
  <div class="container-fluid py-4">

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h4 class="mb-0">Manage FAQs</h4>
      <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addFaqModal">
        <i class="bi bi-plus-circle me-1"></i> Add FAQs
      </button>
    </div>

    <!-- FAQs Table -->
    <div class="card shadow-sm">
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark">
              <tr>
                <th>#</th>
                <th>Question</th>
                <th>Answer</th>
                <th>Status</th>
                <th>Display Order</th>
                <th>Homepage</th>
                <th>Created At</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!empty($faqs)) : ?>
                <?php $serial = 1; foreach ($faqs as $faq) : ?>
                  <tr>
                    <td><?php echo $serial++; ?></td>
                    <td><?php echo htmlspecialchars($faq['question']); ?></td>
                    <td><?php echo htmlspecialchars($faq['answer']); ?></td>
                    <td>
                      <?php if ($faq['status'] === 'active') : ?>
                        <span class="badge bg-success">Active</span>
                      <?php else : ?>
                        <span class="badge bg-secondary">Inactive</span>
                      <?php endif; ?>
                    </td>
                    <td><?php echo htmlspecialchars($faq['display_order']); ?></td>
                    <td>
                      <?php if ($faq['display_on_homepage'] === 'yes') : ?>
                        <span class="badge bg-info text-dark"><i class="bi bi-house-check-fill me-1"></i>Yes</span>
                      <?php else : ?>
                        <span class="badge bg-light text-muted border"><i class="bi bi-house-x me-1"></i>No</span>
                      <?php endif; ?>
                    </td>
                    <td><?php echo htmlspecialchars($faq['created_at']); ?></td>
                    <td>
                      <!-- Edit Button -->
                      <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editFaqModal<?php echo $faq['id']; ?>">
                        <i class="bi bi-pencil-square"></i> Edit
                      </button>

                      <!-- Delete Button -->
                      <form action="controllers/delete.php" method="POST" class="d-inline">
                        <input type="hidden" name="action" value="deleteFaq">
                        <input type="hidden" name="faq_id" value="<?php echo $faq['id']; ?>">
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this FAQ?')">
                          <i class="bi bi-trash"></i> Delete
                        </button>
                      </form>
                    </td>
                  </tr>

                  <!-- Edit Modal for each FAQ -->
                  <div class="modal fade" id="editFaqModal<?php echo $faq['id']; ?>" tabindex="-1" aria-labelledby="editFaqModalLabel<?php echo $faq['id']; ?>" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                      <div class="modal-content">
                        <div class="modal-header bg-warning">
                          <h5 class="modal-title" id="editFaqModalLabel<?php echo $faq['id']; ?>">Edit FAQ</h5>
                          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="controllers/update.php" method="POST" enctype="multipart/form-data">
                          <input type="hidden" name="action" value="editFaqs">
                          <input type="hidden" name="faq_id" value="<?php echo $faq['id']; ?>">
                          <div class="modal-body">
                            <div class="mb-3">
                              <label class="form-label fw-semibold">Question <span class="text-danger">*</span></label>
                              <textarea name="question" class="form-control" rows="3" required><?php echo htmlspecialchars($faq['question']); ?></textarea>
                            </div>
                            <div class="mb-3">
                              <label class="form-label fw-semibold">Answer <span class="text-danger">*</span></label>
                              <textarea name="answer" class="form-control" rows="4" required><?php echo htmlspecialchars($faq['answer']); ?></textarea>
                            </div>
                            <div class="mb-3">
                              <label class="form-label fw-semibold">Status</label>
                              <select name="status" class="form-select">
                                <option value="active" <?php echo ($faq['status'] === 'active') ? 'selected' : ''; ?>>Active</option>
                                <option value="inactive" <?php echo ($faq['status'] === 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                              </select>
                            </div>
                            <div class="mb-3">
                              <label class="form-label fw-semibold">Display Order</label>
                              <input type="number" name="display_order" class="form-control" value="<?php echo htmlspecialchars($faq['display_order']); ?>" min="0">
                            </div>

                            <!-- Display on Homepage Toggle -->
                            <div class="mb-3">
                              <label class="form-label fw-semibold d-block">Display on Homepage</label>
                              <div class="d-flex align-items-center gap-3">
                                <div class="faq-toggle-wrapper">
                                  <input
                                    type="checkbox"
                                    class="faq-toggle-input"
                                    id="homepageToggleEdit<?php echo $faq['id']; ?>"
                                    name="display_on_homepage_toggle"
                                    <?php echo ($faq['display_on_homepage'] === 'yes') ? 'checked' : ''; ?>
                                  >

                                  <label class="faq-toggle-label" for="homepageToggleEdit<?php echo $faq['id']; ?>">
                                    <span class="faq-toggle-knob"></span>
                                  </label>

                                  <input
                                    type="hidden"
                                    name="display_on_homepage"
                                    id="homepageHiddenEdit<?php echo $faq['id']; ?>"
                                    value="<?php echo ($faq['display_on_homepage'] === 'yes') ? 'yes' : 'no'; ?>"
                                  >

                                </div>
                                <span class="faq-toggle-text" id="homepageTextEdit<?php echo $faq['id']; ?>">
                                  <?php echo ($faq['display_on_homepage'] === 'yes') ? 'Shown on Homepage' : 'Hidden from Homepage'; ?>
                                </span>
                              </div>
                              <div class="form-text">Enable to show this FAQ on the public homepage.</div>
                            </div>

                          </div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-warning">Update FAQ</button>
                          </div>
                        </form>
                      </div>
                    </div>
                  </div>
                  <!-- End Edit Modal -->

                <?php endforeach; ?>
              <?php else : ?>
                <tr>
                  <td colspan="8" class="text-center text-muted py-4">No FAQs found. Click "Add FAQs" to create one.</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

  </div>
</div>

<!-- Add FAQ Modal -->
<div class="modal fade" id="addFaqModal" tabindex="-1" aria-labelledby="addFaqModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="addFaqModalLabel">Add New FAQ</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="controllers/insert.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="action" value="addFaqs">
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label fw-semibold">Question <span class="text-danger">*</span></label>
            <textarea name="question" class="form-control" rows="3" placeholder="Enter the FAQ question..." required></textarea>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Answer <span class="text-danger">*</span></label>
            <textarea name="answer" class="form-control" rows="4" placeholder="Enter the FAQ answer..." required></textarea>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Status</label>
            <select name="status" class="form-select">
              <option value="active">Active</option>
              <option value="inactive">Inactive</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Display Order</label>
            <input type="number" name="display_order" class="form-control" value="0" min="0" placeholder="0">
            <div class="form-text">Lower numbers appear first.</div>
          </div>

          <!-- Display on Homepage Toggle -->
          <div class="mb-3">
            <label class="form-label fw-semibold d-block">Display on Homepage</label>
            <div class="d-flex align-items-center gap-3">
              <div class="faq-toggle-wrapper">

                <input
                  type="checkbox"
                  class="faq-toggle-input"
                  id="homepageToggleAdd"
                  name="display_on_homepage_toggle"
                >

                <label class="faq-toggle-label" for="homepageToggleAdd">
                  <span class="faq-toggle-knob"></span>
                </label>

                <input
                  type="hidden"
                  name="display_on_homepage"
                  id="homepageHiddenAdd"
                  value="no"
                >

              </div>
              <span class="faq-toggle-text" id="homepageTextAdd">Hidden from Homepage</span>
            </div>
            <div class="form-text">Enable to show this FAQ on the public homepage.</div>
          </div>

        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Add FAQ</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Toggle CSS -->
<style>
  .faq-toggle-wrapper {
    position: relative;
    display: inline-block;
    width: 52px;
    height: 28px;
    flex-shrink: 0;
  }

  .faq-toggle-input {
    opacity: 0;
    width: 0;
    height: 0;
    position: absolute;
  }

  .faq-toggle-label {
    display: block;
    width: 100%;
    height: 100%;
    background-color: #ced4da;
    border-radius: 34px;
    cursor: pointer;
    transition: background-color 0.3s ease;
    position: relative;
  }

  .faq-toggle-input:checked + .faq-toggle-label {
    background-color: #0d6efd;
  }

  .faq-toggle-knob {
    position: absolute;
    top: 3px;
    left: 3px;
    width: 22px;
    height: 22px;
    background-color: #fff;
    border-radius: 50%;
    transition: transform 0.3s ease;
    box-shadow: 0 1px 4px rgba(0,0,0,0.2);
    display: block;
  }

  .faq-toggle-input:checked + .faq-toggle-label .faq-toggle-knob {
    transform: translateX(24px);
  }

  .faq-toggle-text {
    font-size: 0.875rem;
    color: #6c757d;
    transition: color 0.3s;
    font-weight: 500;
  }

  .faq-toggle-text.active-text {
    color: #0d6efd;
  }
</style>

<!-- Toggle JS -->
<!-- Toggle JS -->
<script>
  document.addEventListener('DOMContentLoaded', function () {

    /**
     * Binds toggle behaviour to a checkbox + hidden input + text label set.
     * Only binds once — no re-binding on modal open.
     */
    function bindFaqToggle(checkboxId, hiddenId, textId) {
      const checkbox = document.getElementById(checkboxId);
      const hidden   = document.getElementById(hiddenId);
      const text     = document.getElementById(textId);

      if (!checkbox || !hidden || !text) return;

      // Update hidden input and label text whenever toggle changes
      checkbox.addEventListener('change', function () {
        if (this.checked) {
          hidden.value     = 'yes';
          text.textContent = 'Shown on Homepage';
          text.classList.add('active-text');
        } else {
          hidden.value     = 'no';
          text.textContent = 'Hidden from Homepage';
          text.classList.remove('active-text');
        }
      });

      // Set correct text color on page load based on PHP-rendered checked state
      if (checkbox.checked) {
        text.classList.add('active-text');
      }
    }

    // ── Add modal toggle ──────────────────────────────────────────────────────
    bindFaqToggle('homepageToggleAdd', 'homepageHiddenAdd', 'homepageTextAdd');

    // ── Edit modal toggles — bind once for every FAQ row on page load ─────────
    document.querySelectorAll('.faq-toggle-input[id^="homepageToggleEdit"]').forEach(function (checkbox) {
      var faqId = checkbox.id.replace('homepageToggleEdit', '');
      bindFaqToggle(
        'homepageToggleEdit' + faqId,
        'homepageHiddenEdit' + faqId,
        'homepageTextEdit'   + faqId
      );
    });

  });
</script>

<?php include 'footer.php'; ?>