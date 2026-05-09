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
?>


<div class="content flex-grow-1">
  <div class="container-fluid">
    <div class="row">
      <div class="col-lg-12">
        <h1 class="mt-4">Welcome to the Admin Dashboard</h1>
        <p>This is the main content area where you can display stats, manage posts, and perform other admin actions.</p>
      </div>
    </div>
    <div class="row">
      <div class="col-md-4">
        <div class="card mb-4">
          <div class="card-body">
            <h5 class="card-title">Posts</h5>
            <p class="card-text">Manage your posts here.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card mb-4">
          <div class="card-body">
            <h5 class="card-title">Pages</h5>
            <p class="card-text">Manage your pages here.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card mb-4">
          <div class="card-body">
            <h5 class="card-title">Users</h5>
            <p class="card-text">Manage users here.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php
include 'footer.php';
?>