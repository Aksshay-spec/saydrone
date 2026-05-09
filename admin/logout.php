<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION["role"])) {
    $role = $_SESSION["role"];

    session_unset();
    session_destroy(); // Destroy only current role session

    ini_set('session.save_path', __DIR__ . "/sessions/$role"); // Set the session path before restarting
    session_name($role . "_session");
    session_start();
}

// Redirect to login page
header("Location: index.php");
exit();
?>