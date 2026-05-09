<!-- /siteControllers/fetch.php -->
<?php
require_once __DIR__ . '/../includes/DB.php';


try {
    $stmt = $ConnectingDB->query("SELECT * FROM drone_courses");
    $droneCourses = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
    $stmt = $ConnectingDB->query("SELECT * FROM services");
    $droneServices = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
    $stmt = $ConnectingDB->query("SELECT * FROM gallery_images ORDER BY id DESC");
    $galleryImages = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $stmt = $ConnectingDB->query("SELECT * FROM team_members ORDER BY id DESC");
    $teamMembers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $stmt = $ConnectingDB->query("SELECT * FROM blogs ORDER BY blog_id DESC");
    $allblogs = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // ✅ Fetch only blogs from allowed categories
    $stmt = $ConnectingDB->prepare(
        "SELECT * FROM blogs
         WHERE category IN ('news-events', 'educational')
         ORDER BY blog_id DESC"
    );
    $stmt->execute();
    $blogs = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
    
    // ✅ Fetch only recent 3 news-events blogs
    $stmt = $ConnectingDB->prepare(
        "SELECT * FROM blogs
        WHERE category = 'news-events' AND status='published'
        ORDER BY blog_id DESC
        LIMIT 3"
    );
    $stmt->execute();
    $news_events_blogs = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // ✅ Fetch only recent 3 blogs
    $stmt = $ConnectingDB->prepare(
        "SELECT * FROM blogs
        WHERE category = 'educational' AND status='published'
        ORDER BY blog_id DESC
        LIMIT 3"
    );
    $stmt->execute();
    $educational_blogs = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // ✅ Fetch only recent 5 faqs
    $stmt = $ConnectingDB->prepare(
        "SELECT * FROM faqs WHERE display_on_homepage='yes'
        LIMIT 5"
    );
    $stmt->execute();
    $recent_faqs = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $stmt = $ConnectingDB->prepare(
        "SELECT * FROM faqs"
    );
    $stmt->execute();
    $all_faqs = $stmt->fetchAll(PDO::FETCH_ASSOC);

     // ✅ Return array format as per your structure
    return [
        'droneCourses' => $droneCourses,
        'droneServices' => $droneServices,
        'galleryImages' => $galleryImages,
        'teamMembers' => $teamMembers,
        'allblogs' => $allblogs,
        'blogs' => $blogs,
        'news_events_blogs' => $news_events_blogs,
        'educational_blogs' => $educational_blogs,
        'recent_faqs' => $recent_faqs,
        'all_faqs' => $all_faqs,
    ];
} catch (PDOException $e) {
    return [
        'droneCourses' => [],
        'droneServices' => [],
        'galleryImages' => [],
        'teamMembers' => [],
        'allblogs' => [],
        'blogs' => [],
        'news_events_blogs' => [],
        'educational_blogs' => [],
        'recent_faqs' => [],
        'all_faqs' => [],
        'error' => $e->getMessage(),
    ];
}