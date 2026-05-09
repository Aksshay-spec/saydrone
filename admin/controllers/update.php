<?php
require_once "../../includes/DB.php";
session_start();

if (isset($_POST['update_course'])) {
    $id = $_POST['course_id'];
    $name = trim($_POST['course_name']);
    $desc = $_POST['course_description'];
    $duration = $_POST['course_duration'];
    $price = $_POST['course_price'];
    $highlighted = isset($_POST['highlighted']) ? $_POST['highlighted'] : ''; // ✅ recommended or empty

    $sql = "UPDATE drone_courses 
            SET course_name=:name, course_description=:desc, course_duration=:duration, course_price=:price, highlighted=:highlighted 
            WHERE course_id=:id";
    $stmt = $ConnectingDB->prepare($sql);
    $stmt->bindValue(':name', $name);
    $stmt->bindValue(':desc', $desc);
    $stmt->bindValue(':duration', $duration);
    $stmt->bindValue(':price', $price);
    $stmt->bindValue(':highlighted', $highlighted);
    $stmt->bindValue(':id', $id);
    $stmt->execute();

    // Image handling
    if (!empty($_FILES['course_image']['name'])) {
        $imageName = time() . "_" . basename($_FILES['course_image']['name']);
        $target = "../../uploads/courses/" . $imageName;
        move_uploaded_file($_FILES['course_image']['tmp_name'], $target);

        $imgSQL = "UPDATE drone_courses SET course_image=:img WHERE course_id=:id";
        $imgStmt = $ConnectingDB->prepare($imgSQL);
        $imgStmt->bindValue(':img', $imageName);
        $imgStmt->bindValue(':id', $id);
        $imgStmt->execute();
    }

    $_SESSION['SuccessMessage'] = "Course updated successfully!";
    header("Location: ../addCourses.php");
    exit();
}


if (isset($_POST['action']) && $_POST['action'] === 'edit_services') {
    $id = $_POST['id'];
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);

    try {
        // Fetch old image
        $stmt = $ConnectingDB->prepare("SELECT image FROM services WHERE id = :id");
        $stmt->bindValue(':id', $id);
        $stmt->execute();
        $oldImage = $stmt->fetchColumn();

        $newImage = $oldImage;

        // If new image uploaded
        if (!empty($_FILES['image']['name'])) {
            $targetDir = "../../uploads/services/";
            if (!file_exists($targetDir)) {
                mkdir($targetDir, 0777, true);
            }

            $newImage = time() . '_' . basename($_FILES["image"]["name"]);
            $targetFile = $targetDir . $newImage;

            if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
                // Delete old image if exists
                if (!empty($oldImage) && file_exists($targetDir . $oldImage)) {
                    unlink($targetDir . $oldImage);
                }
            } else {
                $_SESSION['error'] = "Image upload failed.";
                header("Location: ../serviceTable.php");
                exit;
            }
        }

        // Update service
        $sql = "UPDATE services SET title = :title, description = :description, image = :image WHERE id = :id";
        $stmt = $ConnectingDB->prepare($sql);
        $stmt->bindValue(':title', $title);
        $stmt->bindValue(':description', $description);
        $stmt->bindValue(':image', $newImage);
        $stmt->bindValue(':id', $id);
        $stmt->execute();

        $_SESSION['SuccessMessage'] = "Service updated successfully!";
    } catch (Exception $e) {
        $_SESSION['ErrorMessage'] = "Error updating service: " . $e->getMessage();
    }

    header("Location: ../serviceTable.php");
    exit;
}

if ($_POST['action'] == 'editBlog') {
  $id = $_POST['id'];
  $title = $_POST['title'];
  $slug = $_POST['slug'] ?? null;
  $category = $_POST['category'];
  $sub_category = $_POST['sub_category'] ?? null;
  $blog_ref_id = !empty($_POST['blog_ref_id']) ? $_POST['blog_ref_id'] : null;
  $content = $_POST['content'];
  $status = $_POST['status'];

  $stmt = $ConnectingDB->prepare("SELECT image FROM blogs WHERE blog_id = ?");
  $stmt->execute([$id]);
  $oldImage = $stmt->fetchColumn();

  $imageName = $oldImage;
  if (!empty($_FILES['image']['name'])) {
    $imageName = time() . '_' . basename($_FILES['image']['name']);
    $target = "../../uploads/blogs/" . $imageName;
    move_uploaded_file($_FILES['image']['tmp_name'], $target);
  }

  $sql = "UPDATE blogs SET blog_ref_id=:blog_ref_id, title=:title, slug=:slug, category=:category, 
          sub_category=:sub_category, content=:content, image=:image, status=:status WHERE blog_id=:id";
  $stmt = $ConnectingDB->prepare($sql);
  $stmt->execute([
    ':blog_ref_id' => $blog_ref_id,
    ':title' => $title,
    ':slug' => $slug,
    ':category' => $category,
    ':sub_category' => $sub_category,
    ':content' => $content,
    ':image' => $imageName,
    ':status' => $status,
    ':id' => $id
  ]);

  $_SESSION["SuccessMessage"] = "Blog updated successfully!";
  header("Location: ../addBlog.php");
  exit;
}


if (isset($_POST['action']) && $_POST['action'] == 'editGallery') {
    $id = $_POST['id'];
    $title = trim($_POST['title']);
    $targetDir = "../../uploads/gallery/";

    try {
        // Fetch old image
        $stmt = $ConnectingDB->prepare("SELECT image FROM gallery_images WHERE id = :id");
        $stmt->bindValue(':id', $id);
        $stmt->execute();
        $oldImage = $stmt->fetchColumn();

        if (!empty($_FILES['image']['name'])) {
            $imageName = time() . "_" . basename($_FILES['image']['name']);
            $target = $targetDir . $imageName;
            move_uploaded_file($_FILES['image']['tmp_name'], $target);

            // Delete old image
            if (file_exists($targetDir . $oldImage)) {
                unlink($targetDir . $oldImage);
            }
        } else {
            $imageName = $oldImage;
        }

        $sql = "UPDATE gallery_images SET title = :title, image = :image WHERE id = :id";
        $stmt = $ConnectingDB->prepare($sql);
        $stmt->bindValue(':title', $title);
        $stmt->bindValue(':image', $imageName);
        $stmt->bindValue(':id', $id);
        $stmt->execute();

        $_SESSION["SuccessMessage"] = "Gallery image updated successfully!";
    } catch (PDOException $e) {
        $_SESSION["ErrorMessage"] = "Error updating image: " . $e->getMessage();
    }

    header("Location: ../addGalleryImages.php");
    exit;
}

if (isset($_POST['action']) && $_POST['action'] == 'editTeam') {

    $id = $_POST['team_id'];
    $name = $_POST['name'];
    $designation = $_POST['designation'];
    $description = $_POST['description'];

    // Fetch existing images
    $stmt = $ConnectingDB->prepare("SELECT image FROM team_members WHERE id = :id");
    $stmt->bindValue(':id', $id);
    $stmt->execute();
    $existing = $stmt->fetch(PDO::FETCH_ASSOC);
    $existingImages = $existing['image'] ?? '';

    // Handle new images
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

        $imagePath = implode(',', $uploadedImages);
    } else {
        $imagePath = $existingImages;
    }

    try {
        $stmt = $ConnectingDB->prepare("UPDATE team_members SET name = :name, designation = :designation, description = :description, image = :image WHERE id = :id");
        $stmt->bindValue(':name', $name);
        $stmt->bindValue(':designation', $designation);
        $stmt->bindValue(':description', $description);
        $stmt->bindValue(':image', $imagePath);
        $stmt->bindValue(':id', $id);
        $stmt->execute();

        $_SESSION['SuccessMessage'] = "Team member updated successfully.";
        header("Location: ../addTeam.php");
        exit;
    } catch (PDOException $e) {
        $_SESSION['ErrorMessage'] = "Error updating team member: " . $e->getMessage();
        header("Location: ../addTeam.php");
        exit;
    }
}

if (isset($_POST['action']) && $_POST['action'] === 'editFaqs') {

    $faq_id        = intval($_POST['faq_id'] ?? 0);
    $question      = trim($_POST['question'] ?? '');
    $answer        = trim($_POST['answer'] ?? '');
    $status        = trim($_POST['status'] ?? 'active');
    $display_order = intval($_POST['display_order'] ?? 0);
    $display_on_homepage = $_POST['display_on_homepage'] ?? 'no'; // always 'yes' or 'no'

    if ($faq_id <= 0 || empty($question) || empty($answer)) {
        $_SESSION['ErrorMessage'] = "Invalid data. Question and Answer are required.";
        header("Location: ../addFaqs.php");
        exit();
    }

    $allowed_status = ['active', 'inactive'];
    if (!in_array($status, $allowed_status)) {
        $status = 'active';
    }

    try {
        $stmt = $ConnectingDB->prepare(
            "UPDATE faqs SET question = :question, answer = :answer, status = :status, display_order = :display_order, display_on_homepage=:display_on_homepage WHERE id = :faq_id"
        );
        $stmt->bindValue(':question',      $question);
        $stmt->bindValue(':answer',        $answer);
        $stmt->bindValue(':status',        $status);
        $stmt->bindValue(':display_order', $display_order, PDO::PARAM_INT);
        $stmt->bindValue(':display_on_homepage',  $display_on_homepage);
        $stmt->bindValue(':faq_id',        $faq_id,        PDO::PARAM_INT);
        $stmt->execute();

        $_SESSION['SuccessMessage'] = "FAQ updated successfully.";
        header("Location: ../addFaqs.php");
        exit();
    } catch (PDOException $e) {
        $_SESSION['ErrorMessage'] = "Error updating FAQ: " . $e->getMessage();
        header("Location: ../addFaqs.php");
        exit();
    }
}