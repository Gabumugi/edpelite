<?php
// 1. Include the configuration file
// Assuming register.php is in the project root (adept0075)
require_once 'config.php';

// 2. Retrieve and sanitize parameters from the URL
// It's crucial to sanitize any input coming from the user/URL
$course_id = isset($_GET['course_id']) ? html_escape($_GET['course_id']) : 'N/A';
$registration_date = isset($_GET['date']) ? html_escape($_GET['date']) : 'N/A';
$registration_type = isset($_GET['type']) ? html_escape(ucfirst($_GET['type'])) : 'N/A'; // ucfirst to capitalize 'Online' or 'Physical'

// --- Mock Course Data (In a real application, fetch this from a database based on $course_id) ---
$course_title = "Advanced Project Management."; // Placeholder
$course_fee = "1500.00 USD"; // Placeholder

// Example: Basic lookup for course title and fee based on ID (very simplified)

$courses_data = [

    'XYZ' => ['title' => 'Advanced Project Management', 'online_fee' => '$1,200 USD', 'physical_fee' => '$1,500 USD'],

    'ABC' => ['title' => 'Data Analysis Fundamentals', 'online_fee' => '$900 USD', 'physical_fee' => '$1,100 USD'],

    'DEF' => ['title' => 'Digital Marketing Bootcamp', 'online_fee' => '$1,000 USD', 'physical_fee' => '$1,300 USD'],

    // Add more course IDs and their data
];

if (array_key_exists($course_id, $courses_data)) {
    $course_title = $courses_data[$course_id]['title'];
    if (strtolower($registration_type) === 'online' && isset($courses_data[$course_id]['online_fee'])) {
        $course_fee = $courses_data[$course_id]['online_fee'];
    } elseif (strtolower($registration_type) === 'physical' && isset($courses_data[$course_id]['physical_fee'])) {
        $course_fee = $courses_data[$course_id]['physical_fee'];
    } else {
        $course_fee = "Fee not specified for this type.";
    }
} else {
    $course_title = "Unknown Course";
    // Optionally, you could redirect or show an error if course_id is invalid
    // For this example, we'll just show "Unknown Course"
}
// --- End Mock Course Data ---


// 3. Handle Form Submission (Very Basic Example - NO ACTUAL PROCESSING)

$form_message = '';
$form_success = false;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Sanitize and validate input here in a real application
    
    $full_name = isset($_POST['full_name']) ? html_escape(trim($_POST['full_name'])) : '';
    
    $email = isset($_POST['email']) ? html_escape(trim($_POST['email'])) : '';
    
    $phone = isset($_POST['phone']) ? html_escape(trim($_POST['phone'])) : '';

    // Basic validation example
    if (empty($full_name) || empty($email)) {
        $form_message = "Error: Full name and email are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $form_message = "Error: Invalid email format.";
    } else {
        // In a real app:
        // 1. Save data to database
        // 2. Send confirmation email
        // 3. Redirect to a success page or integrate payment
       

        $form_message = "Thank you, " . $full_name . "! Your registration request for " . $registration_type . " training has been received (this is a demo). We will contact you shortly.";
       
        $form_success = true;
       
        // To prevent re-submission on refresh, you'd typically redirect after success
       
        header("Location: registration_success.php");
       
        exit;
    }
}


// 4. Include the header
require INCLUDE_PATH . '/header1.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register for: <?php echo html_escape($course_title); ?> - <?php echo html_escape(SITE_NAME); ?></title>
    <link rel="stylesheet" href="<?php echo asset_url('css/style.css'); ?>">
    <link rel="stylesheet" href="<?php echo asset_url('css/registration-style.css'); ?>"> <!-- Specific CSS for this page -->
    <!-- Font Awesome (if not in header1.php) -->
    <script src="https://kit.fontawesome.com/27ae433552.js" crossorigin="anonymous"></script>
    <style>
        /* Embedded styles for quick demo - move to registration-style.css */
        .registration-page { padding: 40px 0; }
        .registration-form-container {
            background-color: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            max-width: 700px;
            margin: 0 auto;
        }
        .registration-form-container h1 {
            text-align: center;
            color: var(--primary-color, #0056b3);
            margin-bottom: 15px;
            font-size: 2em;
        }
        .registration-form-container h2 {
            text-align: center;
            color: #333;
            font-size: 1.3em;
            margin-bottom: 25px;
            font-weight: normal;
        }
        .course-summary {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 25px;
            border: 1px solid #e9ecef;
        }
        .course-summary p { margin: 5px 0; font-size: 0.95em; }
        .course-summary strong { color: #0056b3; }

        .form-group { margin-bottom: 20px; }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #495057;
        }
        .form-group input[type="text"],
        .form-group input[type="email"],
        .form-group input[type="tel"] {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ced4da;
            border-radius: 4px;
            font-size: 1em;
            box-sizing: border-box;
        }
        .form-group input:focus {
            border-color: var(--primary-color, #0056b3);
            box-shadow: 0 0 0 0.2rem rgba(0, 86, 179, 0.25);
            outline: none;
        }

        .btn-submit-registration {
            background-color: #28a745;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 5px;
            font-size: 1.1em;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.2s ease;
            width: 100%;
        }
        .btn-submit-registration:hover { background-color: #218838; }

        .form-message {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
            text-align: center;
        }
        .form-message.success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .form-message.error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }

        @media (max-width: 767px) {
            .registration-form-container h1 { font-size: 1.8em; }
            .registration-form-container h2 { font-size: 1.1em; }
            .registration-form-container { padding: 20px; }
        }
    </style>
</head>
<body>

    <main class="registration-page">
        <div class="container">
            <div class="registration-form-container">
                <h1>Course Registration</h1>
                <h2><?php echo html_escape($course_title); ?></h2>

                <div class="course-summary">
                    <p><strong>Selected Date:</strong> <?php echo $registration_date; ?></p>
                    <p><strong>Registration Type:</strong> <?php echo $registration_type; ?></p>
                    <p><strong>Applicable Fee:</strong> <?php echo html_escape($course_fee); ?></p>
                </div>

                <?php if (!empty($form_message)): ?>
                    <div class="form-message <?php echo $form_success ? 'success' : 'error'; ?>">
                        <?php echo $form_message; ?>
                    </div>
                <?php endif; ?>

                <?php if (!$form_success): // Only show form if not successfully submitted ?>
                <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]) . "?" . http_build_query($_GET); ?>" method="POST">
                    <!-- Hidden fields to pass along course info if needed on POST -->
                    <input type="hidden" name="course_id" value="<?php echo $course_id; ?>">
                    <input type="hidden" name="registration_date" value="<?php echo $registration_date; ?>">
                    <input type="hidden" name="registration_type" value="<?php echo $registration_type; ?>">

                    <div class="form-group">
                        <label for="full_name">Full Name:</label>
                        <input type="text" id="full_name" name="full_name" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address:</label>
                        <input type="email" id="email" name="email" required>
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone Number (Optional):</label>
                        <input type="tel" id="phone" name="phone">
                    </div>

                    <!-- Add more fields as needed: company, address, payment info selection, etc. -->

                    <div class="form-group">
                        <button type="submit" class="btn-submit-registration">Submit Registration</button>
                    </div>
                </form>
                <?php endif; ?>

            </div>
        </div>
    </main>

    <?php
    // 5. Include the footer
    require INCLUDE_PATH . '/footer.php';
    ?>
</body>
</html>