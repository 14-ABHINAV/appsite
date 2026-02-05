<?php
session_start();

// 1. Correct Path: Goes up one level to find the root config folder
require_once dirname(__DIR__) . '/config/db.php'; 

// 2. Categories matching your database screenshot (Fintech, Healthcare, etc.)
$cats = [
    ['Fintech', 'Fintech'],
    ['Healthcare', 'Healthcare'],
    ['Automotive', 'Automotive'],
    ['PropTech', 'PropTech'],
    ['Supply Chain', 'Supply Chain'],
    ['Web3', 'Web3']
];

// Initialize message variables
$msg = null;
$error = null;

// 3. Handle Form Submission
if (isset($_POST['publish_project'])) {
    
    // Check if $pdo exists from the required db.php
    if (!isset($pdo)) {
        $error = "Database connection failed. Make sure the code in root config/db.php is not commented out.";
    } else {
        // Collect and sanitize data
        $title       = htmlspecialchars($_POST['title']);
        $category    = $_POST['category'] ?? ''; // Fixes the "Undefined array key" warning
        $description = htmlspecialchars($_POST['description']);
        $tech_stack  = htmlspecialchars($_POST['tech']);

        $upload_dir = "../uploads/";
        if (!is_dir($upload_dir)) { 
            mkdir($upload_dir, 0777, true); 
        }

        // Handle Image Upload
        if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] === 0) {
            $file_name = time() . '_' . basename($_FILES['thumbnail']['name']);
            $target_file = $upload_dir . $file_name;
            $db_image_path = "uploads/" . $file_name;

            if (move_uploaded_file($_FILES['thumbnail']['tmp_name'], $target_file)) {
                try {
                    // SQL matches your phpMyAdmin columns exactly (project_title, project_category, etc.)
                    $sql = "INSERT INTO portfolio_projects (project_title, project_category, project_image, project_desc, tech_stack, project_link) 
                            VALUES (?, ?, ?, ?, ?, ?)";
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute([$title, $category, $db_image_path, $description, $tech_stack, '#']);
                    
                    $msg = "Project successfully published!";
                } catch (PDOException $e) {
                    $error = "Database Error: " . $e->getMessage();
                }
            } else {
                $error = "File Error: Failed to save the image to the uploads folder.";
            }
        } else {
            $error = "Upload Error: Please select a valid project image.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Launch Project | Appspine Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
        .form-input-custom { width: 100%; padding: 1rem 1.5rem; background-color: white; border: 1px solid #e2e8f0; border-radius: 1rem; outline: none; transition: all 0.2s ease-in-out; }
        .form-input-custom:focus { border-color: #2563eb; box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1); }
    </style>
</head>
<body class="bg-slate-50 text-slate-900">
    <div class="max-w-4xl mx-auto py-12 px-6">
        <div class="mb-8">
            <h1 class="text-3xl font-bold">Launch New Project</h1>
            <p class="text-slate-500">Fill in the details to showcase your work.</p>
        </div>

        <?php if($msg): ?>
            <div class="mb-6 p-4 bg-emerald-100 text-emerald-700 rounded-xl border border-emerald-200">
                <i class="fa-solid fa-circle-check mr-2"></i> <?php echo $msg; ?>
            </div>
        <?php endif; ?>

        <?php if($error): ?>
            <div class="mb-6 p-4 bg-red-100 text-red-700 rounded-xl border border-red-200">
                <i class="fa-solid fa-circle-exclamation mr-2"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST" enctype="multipart/form-data" class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label class="font-semibold ml-1">Project Title</label>
                    <input type="text" name="title" required class="form-input-custom" placeholder="e.g. E-Commerce Dashboard">
                </div>
                <div class="space-y-2">
                    <label class="font-semibold ml-1">Main Category</label>
                    <select name="category" class="form-input-custom" required>
                        <option value="" disabled selected>Select Category</option>
                        <?php foreach($cats as $c): ?>
                            <option value="<?php echo htmlspecialchars($c[0]); ?>"><?php echo htmlspecialchars($c[1]); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="space-y-2">
                <label class="font-semibold ml-1">Project Thumbnail</label>
                <input type="file" name="thumbnail" required class="form-input-custom">
            </div>
            <div class="space-y-2">
                <label class="font-semibold ml-1">Technology Stack</label>
                <input type="text" name="tech" class="form-input-custom" placeholder="PHP, MySQL, Tailwind CSS">
            </div>
            <div class="space-y-2">
                <label class="font-semibold ml-1">Description</label>
                <textarea name="description" rows="5" required class="form-input-custom" placeholder="Tell the story of this project..."></textarea>
            </div>
            <button type="submit" name="publish_project" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-2xl transition-all shadow-lg">
                <i class="fa-solid fa-rocket mr-2"></i> Publish Project
            </button>
        </form>
    </div>
</body>
</html>