<?php
function Confirm_Login(){
    // Start the session if it hasn't been started yet
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

    if(isset($_SESSION["id"]) || isset($_SESSION["admin_name"])){
        return true;
    }
    else{
        $_SESSION["ErrorMessage"]="Login required";
        header('Location: ./index.php');
        exit;
    }
}

?>