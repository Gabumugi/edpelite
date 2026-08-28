<?php
// 1. CONNECT TO DATABASE
require "include/header1.php"; 

// Ensure database connection is available
if (!isset($pdo) || !($pdo instanceof PDO)) {
    require "include/db_connect.php";
}

// 2. INITIALIZE VARIABLES
$pageHeader = "Showing: All Courses";
$courses = [];

// 3. BUILD THE QUERY DYNAMICALLY
// Start with a base query
$sql = "SELECT * FROM course WHERE 1=1";
$params = [];

// --- PRIORITY 1: SEARCH BY KEYWORD (q=gender) ---
// We check this FIRST so search always works, even if other parameters exist.
if (isset($_GET['q']) && trim($_GET['q']) !== '') {
    $searchQ = trim($_GET['q']);
    $sql .= " AND course_name LIKE :q";
    $params[':q'] = "%" . $searchQ . "%";
    $pageHeader = "Search Results for: \"" . htmlspecialchars($searchQ) . "\"";
}

// --- PRIORITY 2: FILTER BY EXACT ID (id=69) ---
elseif (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];
    $sql .= " AND course_id = :id";
    $params[':id'] = $id;
    $pageHeader = "Course Details";
}

// --- PRIORITY 3: FILTER BY CATEGORY CODE (c=ds) ---
elseif (isset($_GET['c']) && trim($_GET['c']) !== '') {
    $catCode = $_GET['c'];
    $searchTerm = "";

    // The Translator: Convert code to keyword
    switch ($catCode) {
        case 'ds': $searchTerm = 'Data'; break;         
        case 'hr': $searchTerm = 'Human'; break;        
        case 'pm': $searchTerm = 'Project'; break;      
        case 'dm': $searchTerm = 'Marketing'; break;    
        case 'cs': $searchTerm = 'Security'; break;     
        case 'scm': $searchTerm = 'Supply'; break;      
        case 'fm': $searchTerm = 'Financial'; break;    
        case 'lm': $searchTerm = 'Leadership'; break;   
        case 'cloud': $searchTerm = 'Cloud'; break;     
        case 'se': $searchTerm = 'Software'; break; 
        case 'ss': $searchTerm = 'Social'; break;       
    }

    if (!empty($searchTerm)) {
        $sql .= " AND course_name LIKE :cat";
        $params[':cat'] = "%" . $searchTerm . "%";
        $pageHeader = "Category: " . $searchTerm . " Courses";
    }
}

// 4. EXECUTE THE QUERY
try {
    if (isset($pdo) && ($pdo instanceof PDO)) {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $courses = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } else {
        // Fallback error if connection missing
        echo "<p style='color:red; text-align:center;'>DB Connection Error: Database could not be initialized.</p>";
    }
} catch (PDOException $e) {
    echo "<p style='color:red; text-align:center;'>Database Error: " . $e->getMessage() . "</p>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageHeader); ?> | Adept Training Center</title>
    
    <!-- CSS Links -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <link rel="stylesheet" href="/css/header.css">
    <link rel="stylesheet" href="/css/footer.css">
    <link rel="stylesheet" href="css/new-theme.css">
    
    <style>
        /* Specific Styles for Catalog Page */
        .catalog-container { max-width: 1200px; margin: 40px auto; padding: 0 20px; min-height: 60vh; }
        .page-header { text-align: center; margin-bottom: 40px; }
        .page-header h2 { font-size: 2rem; color: #333; margin-bottom: 10px; }
        .courses-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 30px; }
        .course-card { background: #fff; border-radius: 10px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.05); display: flex; flex-direction: column; border: 1px solid #eee; transition: transform 0.3s ease; }
        .course-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        .course-img-placeholder { width: 100%; height: 200px; background: linear-gradient(135deg, #00aeff, #0077b5); display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem; }
        .course-info { padding: 20px; display: flex; flex-direction: column; flex-grow: 1; }
        .course-info h3 { font-size: 1.2rem; margin-bottom: 10px; color: #222; }
        .btn-secondary { margin-top: auto; align-self: flex-start; color: #00aeff; font-weight: 600; text-decoration: none; }
        .no-results { text-align: center; grid-column: 1 / -1; padding: 50px; font-size: 1.2rem; color: #666; }
    </style>
</head>
<body>

    <main class="catalog-container">
        <!-- Page Title & Internal Search -->
        <div class="page-header">
            <h2><?= htmlspecialchars($pageHeader); ?></h2>
            <p>Explore our professional training programs</p>
            
            <form action="catalog.php" method="GET" style="max-width: 500px; margin: 20px auto; display:flex;">
                <!-- We ensure the input name is 'q' so it works with our PHP logic -->
                <input type="text" name="q" placeholder="Search another course..." value="<?= isset($_GET['q']) ? htmlspecialchars($_GET['q']) : '' ?>" style="flex:1; padding:10px; border:1px solid #ddd; border-radius: 5px 0 0 5px;">
                <button type="submit" style="padding:10px 20px; background:#00aeff; color:white; border:none; border-radius: 0 5px 5px 0; cursor:pointer;">Search</button>
            </form>
        </div>

        <!-- Course Grid -->
        <div class="courses-grid">
            <?php if (count($courses) > 0): ?>
                <?php foreach ($courses as $course): ?>
                    <div class="course-card">
                        <!-- Image Handling -->
                        <?php if (!empty($course['image'])): ?>
                            <img src="<?= htmlspecialchars($course['image']); ?>" alt="<?= htmlspecialchars($course['course_name']); ?>" style="width:100%; height:200px; object-fit:cover;">
                        <?php else: ?>
                            <div class="course-img-placeholder"><i class="fas fa-graduation-cap"></i></div>
                        <?php endif; ?>

                        <div class="course-info">
                            <h3><?= htmlspecialchars($course['course_name']); ?></h3>
                            <p>Master <?= htmlspecialchars($course['course_name']); ?> with our comprehensive curriculum.</p>
                            <a href="catalog.php?id=<?= $course['course_id']; ?>" class="btn-secondary">View Details <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-results">
                    <i class="fas fa-search" style="font-size: 3rem; margin-bottom: 20px; color:#ddd;"></i>
                    <p>No courses found for "<strong><?= isset($_GET['q']) ? htmlspecialchars($_GET['q']) : '' ?></strong>".</p>
                    <a href="catalog.php" style="color:#00aeff; font-weight:bold;">View All Courses</a>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- Footer -->
    <footer class="main-footer">
        <div class="container" style="text-align:center; padding: 20px;">
            <p>Copyright &copy; <?php echo date("Y"); ?> Adept Training Center. All rights reserved.</p>
        </div>
    </footer>

</body>
</html>