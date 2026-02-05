<?php
// Returns project details as JSON for the frontend modal
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/db_connect.php';

if (!$conn) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'DB connection failed']);
    exit;
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Invalid id']);
    exit;
}

// Fetch project
$stmt = mysqli_prepare(
    $conn,
    "SELECT p.*, c.name AS kategoria
     FROM projects p
     LEFT JOIN categories c ON p.category_id = c.id
     WHERE p.id = ?");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$project = $res ? mysqli_fetch_assoc($res) : null;
mysqli_stmt_close($stmt);

if (!$project) {
    http_response_code(404);
    echo json_encode(['ok' => false, 'error' => 'Project not found']);
    exit;
}

// Fetch gallery images (optional)
$images = [];
$stmt2 = mysqli_prepare($conn, "SELECT image_path, is_main FROM project_images WHERE project_id = ? ORDER BY is_main DESC, id ASC");
mysqli_stmt_bind_param($stmt2, 'i', $id);
mysqli_stmt_execute($stmt2);
$res2 = mysqli_stmt_get_result($stmt2);
if ($res2) {
    while ($row = mysqli_fetch_assoc($res2)) {
        $images[] = $row;
    }
}
mysqli_stmt_close($stmt2);

// Determine main image
$mainImage = '';
if (!empty($project['image']) && file_exists(__DIR__ . '/uploads/' . $project['image'])) {
    $mainImage = 'uploads/' . $project['image'];
} else {
    foreach ($images as $img) {
        if (!empty($img['is_main'])) {
            $candidate = $img['image_path'];
            if (file_exists(__DIR__ . '/uploads/' . $candidate)) {
                $mainImage = 'uploads/' . $candidate;
            } else {
                $mainImage = $candidate;
            }
            break;
        }
    }
}

echo json_encode([
    'ok' => true,
    'project' => [
        'id' => (int)$project['id'],
        'title' => $project['title'],
        'description' => $project['description'],
        'category' => $project['kategoria'] ?: 'other',
        'location' => $project['location'],
        'area' => $project['area'],
        'year' => $project['year'],
        'status' => $project['status'],
        'mainImage' => $mainImage,
        'images' => $images,
    ]
], JSON_UNESCAPED_UNICODE);
