<?php
session_start();
require_once '../db_connect.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

$message = '';
$message_type = ''; // success or error

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $category_id = intval($_POST['category_id']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $area = mysqli_real_escape_string($conn, $_POST['area']);
    $year = intval($_POST['year']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    
    // Handle file upload
    $image_name = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $file_type = $_FILES['image']['type'];
        
        if (in_array($file_type, $allowed_types)) {
            $extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $image_name = uniqid('project_') . '.' . $extension;
            $upload_path = '../uploads/' . $image_name;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                // File uploaded successfully
            } else {
                $message = 'Gabim gjatë ngarkimit të fotos!';
                $message_type = 'error';
            }
        } else {
            $message = 'Lloji i file-it nuk lejohet! Lejohen vetëm JPG, PNG, GIF, WEBP.';
            $message_type = 'error';
        }
    }
    
    if (empty($message)) {
        // Insert project into database
        $sql = "INSERT INTO projects (title, description, category_id, image, location, area, year, status) 
                VALUES ('$title', '$description', $category_id, '$image_name', '$location', '$area', $year, '$status')";
        
        if (mysqli_query($conn, $sql)) {
            $message = 'Projekti u shtua me sukses!';
            $message_type = 'success';
            
            // Clear form data
            $_POST = array();
        } else {
            $message = 'Gabim gjatë shtimit të projektit: ' . mysqli_error($conn);
            $message_type = 'error';
        }
    }
}

// Get categories for dropdown
$categories = mysqli_query($conn, "SELECT * FROM categories ORDER BY name");
?>

<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shto Projekt - AL-Kos Group</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
        }
        
        .admin-container {
            display: flex;
            min-height: 100vh;
        }
        
        .sidebar {
            width: 250px;
            background: #1a1a1a;
            color: white;
            position: fixed;
            height: 100%;
            padding-top: 20px;
        }
        
        .logo {
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid #333;
        }
        
        .logo h2 {
            color: #e1b100;
        }
        
        .nav-links {
            padding: 20px 0;
        }
        
        .nav-links a {
            display: block;
            padding: 15px 20px;
            color: #ddd;
            text-decoration: none;
            transition: 0.3s;
            border-left: 4px solid transparent;
        }
        
        .nav-links a:hover,
        .nav-links a.active {
            background: #333;
            border-left-color: #e1b100;
            color: white;
        }
        
        .nav-links i {
            margin-right: 10px;
            width: 20px;
        }
        
        .logout-btn {
            position: absolute;
            bottom: 20px;
            left: 0;
            right: 0;
            text-align: center;
        }
        
        .main-content {
            flex: 1;
            margin-left: 250px;
            padding: 20px;
        }
        
        .header {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        
        .form-container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
        }
        
        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            transition: 0.3s;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #e1b100;
            box-shadow: 0 0 0 2px rgba(225, 177, 0, 0.2);
        }
        
        textarea.form-control {
            min-height: 150px;
            resize: vertical;
        }
        
        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: 0.3s;
            font-size: 1rem;
        }
        
        .btn-primary {
            background: #e1b100;
            color: white;
        }
        
        .btn-primary:hover {
            background: #c99c00;
        }
        
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        
        .btn-secondary:hover {
            background: #5a6268;
        }
        
        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .alert i {
            margin-right: 10px;
        }
        
        .file-upload {
            border: 2px dashed #ddd;
            padding: 40px;
            text-align: center;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
        }
        
        .file-upload:hover {
            border-color: #e1b100;
            background: #f9f9f9;
        }
        
        .file-upload input {
            display: none;
        }
        
        .file-upload-label {
            display: flex;
            flex-direction: column;
            align-items: center;
            color: #666;
        }
        
        .file-upload-label i {
            font-size: 3rem;
            margin-bottom: 15px;
            color: #e1b100;
        }
        
        .preview-image {
            max-width: 300px;
            margin-top: 15px;
            border-radius: 8px;
            display: none;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <!-- Sidebar (same as dashboard) -->
        <div class="sidebar">
            <div class="logo">
                <h2><i class="fas fa-building"></i> AL-KOS GROUP</h2>
                <p>Admin Panel</p>
            </div>
            
            <div class="nav-links">
                <a href="dashboard.php">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
                <a href="add_projekt.php" class="active">
                    <i class="fas fa-plus-circle"></i> Shto Projekt
                </a>
                <a href="manage_projects.php">
                    <i class="fas fa-th-large"></i> Menaxho Projekte
                </a>
                <a href="manage_units.php">
                    <i class="fas fa-home"></i> Menaxho Banesa
                </a>
                <a href="messages.php">
                    <i class="fas fa-envelope"></i> Mesazhet
                </a>
                <a href="settings.php">
                    <i class="fas fa-cog"></i> Cilësimet
                </a>
            </div>
            
            <div class="logout-btn">
                <a href="logout.php" class="btn" style="background:#dc3545;color:white;display:inline-block;padding:10px 20px;text-decoration:none;">
                    <i class="fas fa-sign-out-alt"></i> Dil
                </a>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <h1><i class="fas fa-plus-circle"></i> Shto Projekt të Ri</h1>
                <p>Shtoni projekte të reja në portofolin tuaj</p>
            </div>
            
            <?php if (!empty($message)): ?>
            <div class="alert alert-<?php echo $message_type === 'success' ? 'success' : 'error'; ?>">
                <i class="fas fa-<?php echo $message_type === 'success' ? 'check-circle' : 'exclamation-circle'; ?>"></i>
                <?php echo $message; ?>
            </div>
            <?php endif; ?>
            
            <div class="form-container">
                <form method="POST" action="" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="title">Titulli i Projektit:</label>
                        <input type="text" id="title" name="title" class="form-control" 
                               value="<?php echo $_POST['title'] ?? ''; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Përshkrimi:</label>
                        <textarea id="description" name="description" class="form-control" required><?php echo $_POST['description'] ?? ''; ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="category_id">Kategoria:</label>
                        <select id="category_id" name="category_id" class="form-control" required>
                            <option value="">Zgjidhni kategorinë</option>
                            <?php while($cat = mysqli_fetch_assoc($categories)): ?>
                            <option value="<?php echo $cat['id']; ?>" 
                                <?php echo ($_POST['category_id'] ?? '') == $cat['id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($cat['name']); ?>
                            </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="location">Lokacioni:</label>
                        <input type="text" id="location" name="location" class="form-control" 
                               value="<?php echo $_POST['location'] ?? ''; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="area">Sipërfaqja:</label>
                        <input type="text" id="area" name="area" class="form-control" 
                               value="<?php echo $_POST['area'] ?? ''; ?>" placeholder="120 m²">
                    </div>
                    
                    <div class="form-group">
                        <label for="year">Viti:</label>
                        <input type="number" id="year" name="year" class="form-control" 
                               value="<?php echo $_POST['year'] ?? date('Y'); ?>" min="2000" max="2030">
                    </div>
                    
                    <div class="form-group">
                        <label for="status">Statusi:</label>
                        <select id="status" name="status" class="form-control" required>
                            <option value="completed" <?php echo ($_POST['status'] ?? '') == 'completed' ? 'selected' : ''; ?>>I përfunduar</option>
                            <option value="ongoing" <?php echo ($_POST['status'] ?? '') == 'ongoing' ? 'selected' : ''; ?>>Në progres</option>
                            <option value="planned" <?php echo ($_POST['status'] ?? '') == 'planned' ? 'selected' : ''; ?>>I planifikuar</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Foto Kryesore:</label>
                        <div class="file-upload" onclick="document.getElementById('image').click()">
                            <input type="file" id="image" name="image" accept="image/*" onchange="previewFile()">
                            <label for="image" class="file-upload-label">
                                <i class="fas fa-cloud-upload-alt"></i>
                                <span>Klikoni për të zgjedhur foto</span>
                                <span style="font-size:0.8rem;margin-top:5px;">JPEG, PNG, GIF, WEBP (max 5MB)</span>
                            </label>
                            <img id="preview" class="preview-image" alt="Preview">
                        </div>
                    </div>
                    
                    <div class="form-group" style="display:flex;gap:15px;">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Ruaj Projektin
                        </button>
                        <a href="dashboard.php" class="btn btn-secondary" style="text-decoration:none;">
                            <i class="fas fa-times"></i> Anulo
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script>
        function previewFile() {
            const preview = document.getElementById('preview');
            const file = document.getElementById('image').files[0];
            const reader = new FileReader();
            
            reader.onloadend = function() {
                preview.src = reader.result;
                preview.style.display = 'block';
            }
            
            if (file) {
                reader.readAsDataURL(file);
            } else {
                preview.src = '';
                preview.style.display = 'none';
            }
        }
    </script>
</body>
</html>
