<?php
session_start();
require_once '../db_connect.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: manage_projects.php');
    exit;
}

$id = isset($_POST['id']) ? intval($_POST['id']) : 0;
if ($id <= 0) {
    header('Location: manage_projects.php');
    exit;
}

$proj_rs = mysqli_query($conn, "SELECT * FROM projects WHERE id = $id LIMIT 1");
if (!$proj_rs || mysqli_num_rows($proj_rs) === 0) {
    header('Location: manage_projects.php');
    exit;
}
$project = mysqli_fetch_assoc($proj_rs);

$images_rs = mysqli_query($conn, "SELECT image_path FROM project_images WHERE project_id = $id");
if ($images_rs) {
    while ($img = mysqli_fetch_assoc($images_rs)) {
        $path = '../uploads/' . $img['image_path'];
        if (!empty($img['image_path']) && file_exists($path)) {
            @unlink($path);
        }
    }
}

if (!empty($project['image']) && file_exists('../uploads/' . $project['image'])) {
    @unlink('../uploads/' . $project['image']);
}

mysqli_query($conn, "DELETE FROM projects WHERE id = $id");

header('Location: manage_projects.php');
exit;
