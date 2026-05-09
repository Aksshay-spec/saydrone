<?php
session_start();
require '../includes/DB.php'; // Adjust path if needed

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'register_training') {

    // Collect input
    $pilot_types = isset($_POST['pilot_type']) ? $_POST['pilot_type'] : [];
    $selected_courses = isset($_POST['selected_courses']) ? $_POST['selected_courses'] : [];
    $full_name = isset($_POST['full_name']) ? trim($_POST['full_name']) : '';
    $mobile_number = isset($_POST['mobile_number']) ? trim($_POST['mobile_number']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $enroll_date = isset($_POST['enroll_date']) ? $_POST['enroll_date'] : '';
    $specialization = isset($_POST['specialization']) ? trim($_POST['specialization']) : '';

    // Convert arrays to CSV
    $pilot_type_csv = is_array($pilot_types) ? implode(',', $pilot_types) : $pilot_types;
    $courses_csv = is_array($selected_courses) ? implode(',', $selected_courses) : $selected_courses;

    try {
        $sql = "INSERT INTO drone_training_registrations 
                (pilot_type, selected_courses, full_name, mobile_number, email, enroll_date, specialization) 
                VALUES 
                (:pilot_type, :selected_courses, :full_name, :mobile_number, :email, :enroll_date, :specialization)";

        $stmt = $ConnectingDB->prepare($sql);

        // Bind parameters
        $stmt->bindParam(':pilot_type', $pilot_type_csv, PDO::PARAM_STR);
        $stmt->bindParam(':selected_courses', $courses_csv, PDO::PARAM_STR);
        $stmt->bindParam(':full_name', $full_name, PDO::PARAM_STR);
        $stmt->bindParam(':mobile_number', $mobile_number, PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->bindParam(':enroll_date', $enroll_date, PDO::PARAM_STR);
        $stmt->bindParam(':specialization', $specialization, PDO::PARAM_STR);

        if ($stmt->execute()) {
            $_SESSION['SuccessMessage'] = "Registration successful!";
        } else {
            $_SESSION['ErrorMessage'] = "Registration failed. Please try again.";
        }

    } catch (PDOException $e) {
        $_SESSION['ErrorMessage'] = "Database error: " . $e->getMessage();
    }

    // Redirect back to the form page
    header("Location: ../index.php"); // Adjust path
    exit();
}



if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST["action"]) && $_POST["action"]==='website_enquiry') {
  try {
    $sql = "INSERT INTO drone_enquiries (full_name, email, phone, service_type, message)
            VALUES (:full_name, :email, :phone, :service_type, :message)";
    $stmt = $ConnectingDB->prepare($sql);
    $stmt->execute([
      ':full_name' => $_POST['full_name'],
      ':email' => $_POST['email'],
      ':phone' => $_POST['phone'],
      ':service_type' => $_POST['service_type'],
      ':message' => $_POST['message']
    ]);
    $_SESSION['SuccessMessage'] = "Your enquiry has been submitted successfully!";
  } catch (Exception $e) {
    $_SESSION['ErrorMessage'] = "Failed to submit enquiry. Please try again.";
  }
  header("Location: ../enquiry.php");
  exit;
}