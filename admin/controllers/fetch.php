<?php
require_once __DIR__ . '/../../includes/DB.php';


try {
    // $stmt = $ConnectingDB->query("SELECT * FROM drone_enquiries ORDER BY enquiry_id DESC");
    // $droneEnquiries = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Pagination setup
$recordsPerPage = 10;
$currentPage = isset($_GET['page']) && is_numeric($_GET['page']) ? (int) $_GET['page'] : 1;
$offset = ($currentPage - 1) * $recordsPerPage;

// Fetch enquiries
$totalStmt = $ConnectingDB->query("SELECT COUNT(*) FROM drone_enquiries");
$totalRecords = $totalStmt->fetchColumn();
$totalPages = ceil($totalRecords / $recordsPerPage);

$stmt = $ConnectingDB->prepare("SELECT * FROM drone_enquiries ORDER BY enquiry_id DESC LIMIT :offset, :limit");
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->bindValue(':limit', $recordsPerPage, PDO::PARAM_INT);
$stmt->execute();
$droneEnquiries = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $courseRecordsPerPage = 10;
    $courseCurrentPage = isset($_GET['page']) && is_numeric($_GET['page']) ? (int) $_GET['page'] : 1;
    $courseOffset = ($courseCurrentPage - 1) * $courseRecordsPerPage;

    $totalStmt = $ConnectingDB->query("SELECT COUNT(*) FROM drone_courses");
    $totalRecords = $totalStmt->fetchColumn();
    $courseTotalPages = ceil($totalRecords / $courseRecordsPerPage);

    $stmt = $ConnectingDB->prepare("SELECT * FROM drone_courses ORDER BY course_id DESC LIMIT :offset, :limit");
    $stmt->bindValue(':offset', $courseOffset, PDO::PARAM_INT);
    $stmt->bindValue(':limit', $courseRecordsPerPage, PDO::PARAM_INT);
    $stmt->execute();
    $courses = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $stmt = $ConnectingDB->query("SELECT * FROM services ORDER BY id DESC");
    $services = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    
    $stmt = $ConnectingDB->query("SELECT * FROM blogs ORDER BY created_at DESC");
    $blogs = $stmt->fetchAll(PDO::FETCH_ASSOC);


    $stmt = $ConnectingDB->query("SELECT * FROM gallery_images ORDER BY id DESC");
    $galleryImages = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $stmt = $ConnectingDB->query("SELECT * FROM team_members ORDER BY id DESC");
    $teamMembers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $stmt = $ConnectingDB->query("SELECT * FROM faqs ORDER BY id DESC");
    $faqs = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
 // ✅ Return array format as per your structure
    return [
        'droneEnquiries' => $droneEnquiries,
        'offset' => $offset,
        'totalPages' => $totalPages,
        'courses' => $courses,
        'courseTotalPages' => $courseTotalPages,
        'courseCurrentPage' => $courseCurrentPage,
        'services' => $services,
        'blogs' => $blogs,
        'galleryImages' => $galleryImages,
        'teamMembers' => $teamMembers,
        'faqs' => $faqs,
    ];
} catch (PDOException $e) {
    return [
        'droneEnquiries' => [],
        'offset' => [],
        'totalPages' => [],
        'services' => [],
        'blogs' => [],
        'galleryImages' => [],
        'teamMembers' => [],
        'faqs' => [],
        'error' => $e->getMessage(),
    ];
}


