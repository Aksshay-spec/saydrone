<?php
require_once "../../includes/DB.php"; // adjust path if needed
session_start();

if (isset($_GET['action']) && $_GET['action'] === 'delete_enquiry') {
    if(isset($_GET["id"])){
        $enquiry_id = $_GET['id'];
    }
    else{
        $_SESSION['ErrorMessage'] = "id is not set.";
    }

    try {
        // Prepare the delete query
        $sql = "DELETE FROM drone_enquiries WHERE enquiry_id = :enquiry_id";
        $stmt = $ConnectingDB->prepare($sql);
        $stmt->bindValue(':enquiry_id', $enquiry_id, PDO::PARAM_INT);
        
        if ($stmt->execute()) {
            $_SESSION['SuccessMessage'] = "Enquiry deleted successfully.";
        } else {
            $_SESSION['ErrorMessage'] = "Failed to delete the enquiry. Please try again.";
        }
    } catch (PDOException $e) {
        $_SESSION['ErrorMessage'] = "Error: " . $e->getMessage();
    }

    // Redirect back to enquiries page
    header("Location: ../enquiries.php");
    exit();
}

if (isset($_GET['action']) && $_GET['action'] === 'delete_course' && isset($_GET['id'])) {
    $id = $_GET['id'];

    try {
        // Get image to delete
        $stmt = $ConnectingDB->prepare("SELECT course_image FROM drone_courses WHERE course_id=:id");
        $stmt->bindValue(':id', $id);
        $stmt->execute();
        $image = $stmt->fetchColumn();
        if ($image && file_exists("../../uploads/courses/" . $image)) {
            unlink("../../uploads/courses/" . $image);
        }

        // Delete record
        $stmt = $ConnectingDB->prepare("DELETE FROM drone_courses WHERE course_id=:id");
        $stmt->bindValue(':id', $id);
        $stmt->execute();

        $_SESSION['SuccessMessage'] = "Course deleted successfully!";
    } catch (PDOException $e) {
        $_SESSION['ErrorMessage'] = "Error: " . $e->getMessage();
    }

    header("Location: ../addCourses.php");
    exit();
}

if (isset($_GET['action']) && $_GET['action'] === 'delete_service' && isset($_GET['id'])) {
    $id = $_GET['id'];

    try {
        // Fetch image before deleting
        $stmt = $ConnectingDB->prepare("SELECT image FROM services WHERE id = :id");
        $stmt->bindValue(':id', $id);
        $stmt->execute();
        $image = $stmt->fetchColumn();

        // Delete service
        $stmt = $ConnectingDB->prepare("DELETE FROM services WHERE id = :id");
        $stmt->bindValue(':id', $id);
        $stmt->execute();

        // Remove image file if exists
        $targetDir = "../../uploads/services/";
        if (!empty($image) && file_exists($targetDir . $image)) {
            unlink($targetDir . $image);
        }

        $_SESSION['success'] = "Service deleted successfully!";
    } catch (Exception $e) {
        $_SESSION['error'] = "Error deleting service: " . $e->getMessage();
    }

    header("Location: ../serviceTable.php");
    exit;
}

if ($_POST['action'] == 'deleteBlog') {
  $id = $_POST['id'];

  $stmt = $ConnectingDB->prepare("SELECT image FROM blogs WHERE blog_id = ?");
  $stmt->execute([$id]);
  $image = $stmt->fetchColumn();
  if ($image && file_exists("../../uploads/blogs/" . $image)) {
    unlink("../../uploads/blogs/" . $image);
  }

  $stmt = $ConnectingDB->prepare("DELETE FROM blogs WHERE blog_id = ?");
  $stmt->execute([$id]);

  $_SESSION["SuccessMessage"] = "Blog deleted successfully!";
  header("Location: ../addBlog.php");
  exit;
}



if (isset($_POST['action']) && $_POST['action'] == 'deleteGallery') {
    $id = $_POST['id'];
    $targetDir = "../../uploads/gallery/";

    try {
        $stmt = $ConnectingDB->prepare("SELECT image FROM gallery_images WHERE id = :id");
        $stmt->bindValue(':id', $id);
        $stmt->execute();
        $image = $stmt->fetchColumn();

        // Delete record
        $stmt = $ConnectingDB->prepare("DELETE FROM gallery_images WHERE id = :id");
        $stmt->bindValue(':id', $id);
        $stmt->execute();

        // Delete file
        if (file_exists($targetDir . $image)) {
            unlink($targetDir . $image);
        }

        $_SESSION["SuccessMessage"] = "Gallery image deleted successfully!";
    } catch (PDOException $e) {
        $_SESSION["ErrorMessage"] = "Error deleting image: " . $e->getMessage();
    }

    header("Location: ../addGalleryImages.php");
    exit;
}

if (isset($_POST['action']) && $_POST['action'] == 'deleteTeam') {
    $id = $_POST['team_id'];

    try {
        // Optional: delete images from folder
        $stmt = $ConnectingDB->prepare("SELECT image FROM team_members WHERE id = :id");
        $stmt->bindValue(':id', $id);
        $stmt->execute();
        $team = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!empty($team['image'])) {
            $images = explode(',', $team['image']);
            foreach ($images as $img) {
                $file = "../../uploads/team/" . $img;
                if (file_exists($file)) unlink($file);
            }
        }

        $stmt = $ConnectingDB->prepare("DELETE FROM team_members WHERE id = :id");
        $stmt->bindValue(':id', $id);
        $stmt->execute();

        $_SESSION['SuccessMessage'] = "Team member deleted successfully.";
        header("Location: ../addTeam.php");
        exit;
    } catch (PDOException $e) {
        $_SESSION['ErrorMessage'] = "Error deleting team member: " . $e->getMessage();
        header("Location: ../addTeam.php");
        exit;
    }
}

if (isset($_POST['action']) && $_POST['action'] === 'deleteFaq') {

    $faq_id = intval($_POST['faq_id'] ?? 0);

    if ($faq_id <= 0) {
        $_SESSION['ErrorMessage'] = "Invalid FAQ ID.";
        header("Location: ../addFaqs.php");
        exit();
    }

    try {
        $stmt = $ConnectingDB->prepare("DELETE FROM faqs WHERE id = :faq_id");
        $stmt->bindValue(':faq_id', $faq_id, PDO::PARAM_INT);
        $stmt->execute();

        $_SESSION['SuccessMessage'] = "FAQ deleted successfully.";
        header("Location: ../addFaqs.php");
        exit();
    } catch (PDOException $e) {
        $_SESSION['ErrorMessage'] = "Error deleting FAQ: " . $e->getMessage();
        header("Location: ../addFaqs.php");
        exit();
    }
}