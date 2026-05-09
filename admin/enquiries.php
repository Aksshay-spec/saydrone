<?php
include './allFunctions.php';
require("../notification.php");
Confirm_Login();
echo ErrorMessage();
echo SuccessMessage();

// Include the header (contains the top navigation bar and opening HTML tags)
include 'header.php';

// Include the sidebar (contains the sidebar navigation)
include 'sidebar.php';

$data = include 'controllers/fetch.php';
$droneEnquiries = $data['droneEnquiries'];
$offset = $data['offset'];
$totalPages = $data['totalPages'];
?>

<div class="content flex-grow-1">
  <div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h4 class="fw-bold text-primary mb-0"><i class="fa-solid fa-paper-plane me-2"></i>Drone Enquiries</h4>
    </div>

    <div class="card shadow-sm border-0">
      <div class="card-body">
        <?php if (!empty($droneEnquiries)) : ?>
          <div class="table-responsive">
            <table class="table table-striped align-middle text-center">
              <thead class="table-dark">
                <tr>
                  <th>#</th>
                  <th>Full Name</th>
                  <th>Email</th>
                  <th>Phone</th>
                  <th>Service Type</th>
                  <th>Message</th>
                  <th>Submitted On</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $serial = $offset + 1;
                foreach ($droneEnquiries as $row) :
                ?>
                  <tr>
                    <td><?php echo $serial++; ?></td>
                    <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <td><?php echo htmlspecialchars($row['phone']); ?></td>
                    <td><span class="badge bg-info text-dark"><?php echo htmlspecialchars($row['service_type']); ?></span></td>
                    <td class="text-start" style="max-width: 300px;"><?php echo nl2br(htmlspecialchars($row['message'])); ?></td>
                    <td><?php echo date("d M Y, h:i A", strtotime($row['created_at'])); ?></td>
                    <td>
                      <a href="controllers/delete.php?id=<?php echo $row['enquiry_id']; ?>&action=delete_enquiry"
                         onclick="return confirm('Are you sure you want to delete this enquiry?');"
                         class="btn btn-sm btn-danger">
                        <i class="bi bi-trash"></i>
                      </a>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>

          <!-- Pagination -->
          <nav aria-label="Page navigation">
            <ul class="pagination justify-content-center mt-4">
              <li class="page-item <?php echo ($currentPage <= 1) ? 'disabled' : ''; ?>">
                <a class="page-link" href="?page=<?php echo $currentPage - 1; ?>" aria-label="Previous">
                  <span aria-hidden="true">&laquo;</span>
                </a>
              </li>
              <?php for ($i = 1; $i <= $totalPages; $i++) : ?>
                <li class="page-item <?php echo ($i == $currentPage) ? 'active' : ''; ?>">
                  <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                </li>
              <?php endfor; ?>
              <li class="page-item <?php echo ($currentPage >= $totalPages) ? 'disabled' : ''; ?>">
                <a class="page-link" href="?page=<?php echo $currentPage + 1; ?>" aria-label="Next">
                  <span aria-hidden="true">&raquo;</span>
                </a>
              </li>
            </ul>
          </nav>

        <?php else : ?>
          <div class="alert alert-info text-center mb-0">
            <i class="fa fa-info-circle me-2"></i>No drone enquiries found yet.
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>
