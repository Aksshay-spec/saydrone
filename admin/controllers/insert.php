<?php
require_once "../../includes/DB.php";
session_start();

if (isset($_POST['add_course'])) {
    $name = trim($_POST['course_name']);
    $desc = $_POST['course_description'];
    $duration = $_POST['course_duration'];
    $price = $_POST['course_price'];
    $highlighted = isset($_POST['highlighted']) ? $_POST['highlighted'] : ''; // ✅ recommended or empty
    $imageName = "";

    if (!empty($_FILES['course_image']['name'])) {
        $imageName = time() . "_" . basename($_FILES['course_image']['name']);
        $target = "../../uploads/courses/" . $imageName;
        move_uploaded_file($_FILES['course_image']['tmp_name'], $target);
    }

    $sql = "INSERT INTO drone_courses 
            (course_name, course_description, course_image, course_duration, course_price, highlighted) 
            VALUES (:name, :desc, :image, :duration, :price, :highlighted)";
    $stmt = $ConnectingDB->prepare($sql);
    $stmt->bindValue(':name', $name);
    $stmt->bindValue(':desc', $desc);
    $stmt->bindValue(':image', $imageName);
    $stmt->bindValue(':duration', $duration);
    $stmt->bindValue(':price', $price);
    $stmt->bindValue(':highlighted', $highlighted);

    if ($stmt->execute()) {
        $_SESSION['SuccessMessage'] = "Course added successfully!";
    } else {
        $_SESSION['ErrorMessage'] = "Failed to add course.";
    }
    header("Location: ../addCourses.php");
    exit();
}

if (isset($_POST['action']) && $_POST['action'] === 'add_services') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);

    // Handle image upload
    $imageName = null;
    if (!empty($_FILES['image']['name'])) {
        $targetDir = "../../uploads/services/";
        if (!file_exists($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        $imageName = time() . '_' . basename($_FILES["image"]["name"]);
        $targetFile = $targetDir . $imageName;

        if (!move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
            $_SESSION['error'] = "Failed to upload image.";
            header("Location: ../serviceTable.php");
            exit;
        }
    }

    try {
        $sql = "INSERT INTO services (title, description, image) VALUES (:title, :description, :image)";
        $stmt = $ConnectingDB->prepare($sql);
        $stmt->bindValue(':title', $title);
        $stmt->bindValue(':description', $description);
        $stmt->bindValue(':image', $imageName);
        $stmt->execute();

        $_SESSION['success'] = "Service added successfully!";
    } catch (Exception $e) {
        $_SESSION['error'] = "Error adding service: " . $e->getMessage();
    }

    header("Location: ../serviceTable.php");
    exit;
}

if (isset($_POST['action']) && $_POST['action'] == 'addBlog') {
  $title = $_POST['title'];
  $slug = $_POST['slug'] ?? null;
  $category = $_POST['category'];
  $sub_category = $_POST['sub_category'] ?? null;
  $blog_ref_id = !empty($_POST['blog_ref_id']) ? $_POST['blog_ref_id'] : null;
  $content = $_POST['content'];
  $status = $_POST['status'];

  $imageName = null;
  if (!empty($_FILES['image']['name'])) {
    $imageName = time() . '_' . basename($_FILES['image']['name']);
    $target = "../../uploads/blogs/" . $imageName;
    move_uploaded_file($_FILES['image']['tmp_name'], $target);
  }

  $sql = "INSERT INTO blogs (blog_ref_id, title, slug, category, sub_category, content, image, status) 
          VALUES (:blog_ref_id, :title, :slug, :category, :sub_category, :content, :image, :status)";
  $stmt = $ConnectingDB->prepare($sql);
  $stmt->execute([
    ':blog_ref_id' => $blog_ref_id,
    ':title' => $title,
    ':slug' => $slug,
    ':category' => $category,
    ':sub_category' => $sub_category,
    ':content' => $content,
    ':image' => $imageName,
    ':status' => $status
  ]);

  $_SESSION["SuccessMessage"] = "Blog added successfully!";
  header("Location: ../addBlog.php");
  exit;
}


if (isset($_POST['action']) && $_POST['action'] == 'addGallery') {
    $title = trim($_POST['title']);
    $targetDir = "../../uploads/gallery/";

    if (!file_exists($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    if (!empty($_FILES['images']['name'][0])) {
        try {
            foreach ($_FILES['images']['name'] as $key => $imageName) {
                $tmpName = $_FILES['images']['tmp_name'][$key];
                $uniqueName = time() . "_" . basename($imageName);
                $target = $targetDir . $uniqueName;

                if (move_uploaded_file($tmpName, $target)) {
                    $sql = "INSERT INTO gallery_images (title, image) VALUES (:title, :image)";
                    $stmt = $ConnectingDB->prepare($sql);
                    $stmt->bindValue(':title', $title);
                    $stmt->bindValue(':image', $uniqueName);
                    $stmt->execute();
                }
            }

            $_SESSION["SuccessMessage"] = "Gallery images added successfully!";
        } catch (PDOException $e) {
            $_SESSION["ErrorMessage"] = "Database error: " . $e->getMessage();
        }
    } else {
        $_SESSION["ErrorMessage"] = "Please select at least one image.";
    }

    header("Location: ../addGalleryImages.php");
    exit;
}

if (isset($_POST['action']) && $_POST['action'] == 'addTeam') {

    $name = $_POST['name'];
    $designation = $_POST['designation'];
    $description = $_POST['description'];

    if (!empty($_FILES['image']['name'][0])) {

        $images = $_FILES['image'];
        $uploadedImages = [];

        foreach ($images['name'] as $key => $imageName) {
            $tmpName = $images['tmp_name'][$key];
            $target = "../../uploads/team/" . $imageName;

            if (move_uploaded_file($tmpName, $target)) {
                $uploadedImages[] = $imageName;
            }
        }

        $imagePath = implode(',', $uploadedImages); // store multiple images as comma-separated
    } else {
        $imagePath = NULL;
    }

    try {
        $stmt = $ConnectingDB->prepare("INSERT INTO team_members (name, designation, description, image) VALUES (:name, :designation, :description, :image)");
        $stmt->bindValue(':name', $name);
        $stmt->bindValue(':designation', $designation);
        $stmt->bindValue(':description', $description);
        $stmt->bindValue(':image', $imagePath);
        $stmt->execute();

        $_SESSION['SuccessMessage'] = "Team member added successfully.";
        header("Location: ../addTeam.php");
        exit;
    } catch (PDOException $e) {
        $_SESSION['ErrorMessage'] = "Error adding team member: " . $e->getMessage();
        header("Location: ../addTeam.php");
        exit;
    }
}

if (isset($_POST['action']) && $_POST['action'] === 'addFaqs') {

    $question      = trim($_POST['question'] ?? '');
    $answer        = trim($_POST['answer'] ?? '');
    $status        = trim($_POST['status'] ?? 'active');
    $display_order = intval($_POST['display_order'] ?? 0);
    $display_on_homepage = $_POST['display_on_homepage'] ?? 'no'; // always 'yes' or 'no'

    if (empty($question) || empty($answer)) {
        $_SESSION['ErrorMessage'] = "Question and Answer are required.";
        header("Location: ../addFaqs.php");
        exit();
    }

    $allowed_status = ['active', 'inactive'];
    if (!in_array($status, $allowed_status)) {
        $status = 'active';
    }

    try {
        $stmt = $ConnectingDB->prepare(
            "INSERT INTO faqs (question, answer, status, display_order, display_on_homepage) VALUES (:question, :answer, :status, :display_order, :display_on_homepage)"
        );
        $stmt->bindValue(':question',      $question);
        $stmt->bindValue(':answer',        $answer);
        $stmt->bindValue(':status',        $status);
        $stmt->bindValue(':display_order', $display_order, PDO::PARAM_INT);
        $stmt->bindValue(':display_on_homepage', $display_on_homepage);
        $stmt->execute();

        $_SESSION['SuccessMessage'] = "FAQ added successfully.";
        header("Location: ../addFaqs.php");
        exit();
    } catch (PDOException $e) {
        $_SESSION['ErrorMessage'] = "Error adding FAQ: " . $e->getMessage();
        header("Location: ../addFaqs.php");
        exit();
    }
}