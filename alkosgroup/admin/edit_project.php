<?php
session_start();
require_once '../db_connect.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    header('Location: manage_projects.php');
    exit;
}

$message = '';
$message_type = '';

$project_rs = mysqli_query($conn, "SELECT * FROM projects WHERE id = $id LIMIT 1");
if (!$project_rs || mysqli_num_rows($project_rs) === 0) {
    header('Location: manage_projects.php');
    exit;
}
$project = mysqli_fetch_assoc($project_rs);
$categories = mysqli_query($conn, "SELECT * FROM categories ORDER BY name");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $category_id = intval($_POST['category_id']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $area = mysqli_real_escape_string($conn, $_POST['area']);
    $year = intval($_POST['year']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    $image_name = $project['image'];
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $file_type = $_FILES['image']['type'];
        if (in_array($file_type, $allowed_types)) {
            $extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $new_image_name = uniqid('project_') . '.' . $extension;
            $upload_path = '../uploads/' . $new_image_name;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                if (!empty($image_name) && file_exists('../uploads/' . $image_name)) {
                    @unlink('../uploads/' . $image_name);
                }
                $image_name = $new_image_name;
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
        $sql = "UPDATE projects SET
                    title = '$title',
                    description = '$description',
                    category_id = $category_id,
                    image = '$image_name',
                    location = '$location',
                    area = '$area',
                    year = $year,
                    status = '$status'
                WHERE id = $id";
        if (mysqli_query($conn, $sql)) {
            $message = 'Projekti u përditësua me sukses!';
            $message_type = 'success';
            $project_rs = mysqli_query($conn, "SELECT * FROM projects WHERE id = $id LIMIT 1");
            $project = mysqli_fetch_assoc($project_rs);
        } else {
            $message = 'Gabim gjatë përditësimit të projektit: ' . mysqli_error($conn);
            $message_type = 'error';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edito Projekt - AL-Kos Group</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background:#f5f5f5; }
        .admin-container { display:flex; min-height:100vh; }
        .sidebar { width:250px; background:#1a1a1a; color:#fff; position:fixed; height:100%; padding-top:20px; }
        .logo { padding:20px; text-align:center; border-bottom:1px solid #333; }
        .logo h2 { color:#e1b100; }
        .nav-links { padding:20px 0; }
        .nav-links a { display:block; padding:15px 20px; color:#ddd; text-decoration:none; transition:.3s; border-left:4px solid transparent; }
        .nav-links a:hover, .nav-links a.active { background:#333; border-left-color:#e1b100; color:#fff; }
        .nav-links i { margin-right:10px; width:20px; }
        .logout-btn { position:absolute; bottom:20px; left:0; right:0; text-align:center; }
        .btn { padding:12px 25px; border:none; border-radius:8px; cursor:pointer; background:#e1b100; color:#fff; }
        .btn.secondary { background:#6c757d; }
        .btn.danger { background:#dc3545; }
        .main-content { flex:1; margin-left:250px; padding:20px; }
        .header { background:#fff; padding:20px; border-radius:10px; box-shadow:0 2px 10px rgba(0,0,0,.1); margin-bottom:20px; }
        .form-container { background:#fff; padding:30px; border-radius:10px; box-shadow:0 2px 10px rgba(0,0,0,.1); }
        .form-group { margin-bottom:20px; }
        .form-group label { display:block; margin-bottom:8px; font-weight:600; color:#333; }
        .form-control { width:100%; padding:12px 15px; border:1px solid #ddd; border-radius:8px; font-size:1rem; }
        .form-control:focus { outline:none; border-color:#e1b100; box-shadow:0 0 0 2px rgba(225,177,0,.2); }
        textarea.form-control { min-height:150px; resize:vertical; }
        .file-upload { border:2px dashed #ddd; border-radius:10px; padding:20px; text-align:center; cursor:pointer; }
        .preview-image { max-width:300px; margin-top:15px; border-radius:8px; }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="sidebar">
            <div class="logo">
                <h2><i class="fas fa-building"></i> AL-KOS GROUP</h2>
                <p>Admin Panel</p>
            </div>
            <div class="nav-links">
                <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                <a href="add_project.php"><i class="fas fa-plus-circle"></i> Shto Projekt</a>
                <a href="manage_projects.php" class="active"><i class="fas fa-th-large"></i> Menaxho Projekte</a>
                <a href="manage_units.php"><i class="fas fa-home"></i> Menaxho Banesa</a>
                <a href="messages.php"><i class="fas fa-envelope"></i> Mesazhet</a>
                <a href="settings.php"><i class="fas fa-cog"></i> Cilësimet</a>
            </div>
            <div class="logout-btn">
                <a href="logout.php" class="btn danger" style="text-decoration:none;"><i class="fas fa-sign-out-alt"></i> Dil</a>
            </div>
        </div>
        <div class="main-content">
            <div class="header">
                <h1><i class="fas fa-edit"></i> Edito Projektin</h1>
                <p>Përditësoni të dhënat e projektit</p>
            </div>
            <?php if (!empty($message)): ?>
                <div class="alert alert-<?php echo $message_type === 'success' ? 'success' : 'error'; ?>" style="margin-bottom:15px;">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>
            <div class="form-container">
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="title">Titulli i Projektit:</label>
                        <input type="text" id="title" name="title" class="form-control" value="<?php echo htmlspecialchars($project['title']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="description">Përshkrimi:</label>
                        <textarea id="description" name="description" class="form-control" required><?php echo htmlspecialchars($project['description']); ?></textarea>
                    </div>
                    <div class="form-group">
                        <label for="category_id">Kategoria:</label>
                        <select id="category_id" name="category_id" class="form-control" required>
                            <?php while ($c = mysqli_fetch_assoc($categories)): ?>
                                <option value="<?php echo $c['id']; ?>" <?php echo ($project['category_id'] == $c['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($c['name']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="location">Lokacioni:</label>
                        <input type="text" id="location" name="location" class="form-control" value="<?php echo htmlspecialchars($project['location']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="area">Sipërfaqja:</label>
                        <input type="text" id="area" name="area" class="form-control" value="<?php echo htmlspecialchars($project['area']); ?>" placeholder="120 m²">
                    </div>
                    <div class="form-group">
                        <label for="year">Viti:</label>
                        <input type="number" id="year" name="year" class="form-control" value="<?php echo htmlspecialchars($project['year']); ?>" min="2000" max="2035">
                    </div>
                    <div class="form-group">
                        <label for="status">Statusi:</label>
                        <select id="status" name="status" class="form-control" required>
                            <option value="completed" <?php echo ($project['status']==='completed')?'selected':''; ?>>I përfunduar</option>
                            <option value="ongoing" <?php echo ($project['status']==='ongoing')?'selected':''; ?>>Në progres</option>
                            <option value="planned" <?php echo ($project['status']==='planned')?'selected':''; ?>>I planifikuar</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Foto Kryesore:</label>
                        <?php if (!empty($project['image']) && file_exists('../uploads/'.$project['image'])): ?>
                            <img class="preview-image" src="../uploads/<?php echo $project['image']; ?>" alt="Preview">
                        <?php endif; ?>
                        <div class="file-upload" onclick="document.getElementById('image').click()">
                            <input type="file" id="image" name="image" accept="image/*" style="display:none;">
                            <div>
                                <i class="fas fa-cloud-upload-alt" style="font-size:2rem;color:#e1b100;"></i>
                                <p>Ngarkoni foto të re (opsionale)</p>
                            </div>
                        </div>
                    </div>
                    <div class="form-group" style="display:flex; gap:10px;">
                        <button type="submit" class="btn"><i class="fas fa-save"></i> Ruaj Ndryshimet</button>
                        <a href="manage_projects.php" class="btn secondary" style="text-decoration:none;"><i class="fas fa-arrow-left"></i> Kthehu</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
