<?php
// session_start();
require('../includes/DB.php');
require("../notification.php");

if (isset($_GET['logout']) && $_GET['logout'] === 'success') {
    $_SESSION['SuccessMessage'] = 'You have successfully logged out!';
}



if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve the inputs
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Check if email and password are provided
    if (empty($email) || empty($password)) {
        $_SESSION['ErrorMessage']='Please fill in all fields!';
    } else {
        // Prepare and execute the query to fetch user details
        $stmt = $ConnectingDB->prepare("SELECT * FROM admin WHERE email = :email");
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            // Verify the password
            // if (password_verify($password, $user['password'])) {
            if ($password == $user['password']) {
                // Check role and handle session
                $role = $user['role']; // e.g., Admin or Employee
                $admin_id = $user['id'];
                $admin_name = $user['username'];

                // Clear previous session data (if any)
                session_unset();
                session_destroy();

                // Start a new session
                // Start the session if it hasn't been started yet
                if (session_status() === PHP_SESSION_NONE) {
                    session_start();
                }
                $_SESSION['id'] = $admin_id;
                $_SESSION['admin_name'] = $admin_name;
                $_SESSION['role'] = $role;

                // Redirect based on role
                if ($role === 'master') {
                    $_SESSION['SuccessMessage'] = 'Welcome Admin!';
                    header("Location: adminDashboard.php");
                    exit;
                }
            } else {
                $_SESSION['ErrorMessage']='Invalid Credentials!';
            }
        } else {
            $_SESSION['ErrorMessage']='User Not Found!';
            header("Location: index.php");
                    exit;
        }
    }
}


?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <?php
                    echo ErrorMessage();
                    echo SuccessMessage();
                ?>
                <h2 class="text-center">Admin Login</h2>
                <form method="POST" action="index.php">
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Login</button>
                </form>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
