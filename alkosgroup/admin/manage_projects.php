<?php
session_start();
require_once '../db_connect.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

$q = isset($_GET['q']) ? mysqli_real_escape_string($conn, $_GET['q']) : '';
$status_filter = isset($_GET['status']) ? mysqli_real_escape_string($conn, $_GET['status']) : '';
$category_filter = isset($_GET['category']) ? intval($_GET['category']) : 0;

$where = [];
if ($q !== '') {
    $where[] = "(p.title LIKE '%$q%' OR p.location LIKE '%$q%')";
}
if ($status_filter !== '') {
    $where[] = "p.status = '$status_filter'";
}
if ($category_filter > 0) {
    $where[] = "p.category_id = $category_filter";
}
$where_sql = count($where) ? ('WHERE ' . implode(' AND ', $where)) : '';

$projects_rs = mysqli_query(
    $conn,
    "SELECT p.*, c.name AS category_name
     FROM projects p
     LEFT JOIN categories c ON c.id = p.category_id
     $where_sql
     ORDER BY p.created_at DESC"
);
$categories_rs = mysqli_query($conn, "SELECT * FROM categories ORDER BY name");
?>
<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menaxho Projekte - AL-Kos Group</title>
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
        .btn { padding:10px 16px; border:none; border-radius:8px; cursor:pointer; background:#e1b100; color:#fff; }
        .btn.secondary { background:#6c757d; }
        .btn.danger { background:#dc3545; }
        .btn.success { background:#28a745; }
        .main-content { flex:1; margin-left:250px; padding:20px; }
        .header { background:#fff; padding:20px; border-radius:10px; box-shadow:0 2px 10px rgba(0,0,0,.1); margin-bottom:20px; display:flex; align-items:center; justify-content:space-between; }
        .tools { display:flex; gap:10px; flex-wrap:wrap; }
        .card { background:#fff; border-radius:10px; box-shadow:0 2px 10px rgba(0,0,0,.1); padding:20px; }
        .filters { display:flex; gap:10px; margin-bottom:15px; flex-wrap:wrap; }
        .form-control { padding:10px 12px; border:1px solid #ddd; border-radius:8px; }
        table { width:100%; border-collapse:collapse; }
        th, td { padding:12px; border-bottom:1px solid #eee; text-align:left; vertical-align:middle; }
        th { background:#fafafa; font-weight:600; }
        .thumb { width:80px; height:60px; object-fit:cover; border-radius:6px; background:#f0f0f0; }
        .status { padding:4px 10px; border-radius:12px; font-size:.85rem; display:inline-block; }
        .status.completed { background:#e7f5e9; color:#2f8f46; }
        .status.ongoing { background:#fff3cd; color:#856404; }
        .status.planned { background:#e2e3e5; color:#5a6268; }
        .actions { display:flex; gap:8px; }
        .empty { text-align:center; padding:40px; color:#666; }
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
                <a href="add_projekt.php"><i class="fas fa-plus-circle"></i> Shto Projekt</a>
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
                <div>
                    <h1><i class="fas fa-th-large"></i> Menaxho Projektet</h1>
                    <p>Lista e projekteve me veprime Edit/Fshi</p>
                </div>
                <div class="tools">
                    <a class="btn success" href="add_project.php"><i class="fas fa-plus"></i> Shto Projekt</a>
                </div>
            </div>
            <div class="card">
                <form method="GET" class="filters">
                    <input type="text" name="q" class="form-control" placeholder="Kërko titull/locacion" value="<?php echo htmlspecialchars($q); ?>">
                    <select name="category" class="form-control">
                        <option value="0">Të gjitha kategoritë</option>
                        <?php while ($c = mysqli_fetch_assoc($categories_rs)): ?>
                            <option value="<?php echo $c['id']; ?>" <?php echo $category_filter == $c['id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($c['name']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                    <select name="status" class="form-control">
                        <option value="">Të gjitha statuset</option>
                        <option value="completed" <?php echo $status_filter==='completed'?'selected':''; ?>>I përfunduar</option>
                        <option value="ongoing" <?php echo $status_filter==='ongoing'?'selected':''; ?>>Në progres</option>
                        <option value="planned" <?php echo $status_filter==='planned'?'selected':''; ?>>I planifikuar</option>
                    </select>
                    <button type="submit" class="btn"><i class="fas fa-filter"></i> Filtro</button>
                </form>
                <?php if ($projects_rs && mysqli_num_rows($projects_rs) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Foto</th>
                            <th>Titulli</th>
                            <th>Kategoria</th>
                            <th>Lokacioni</th>
                            <th>Viti</th>
                            <th>Statusi</th>
                            <th>Veprime</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($p = mysqli_fetch_assoc($projects_rs)): 
                            $img = (!empty($p['image']) && file_exists('../uploads/'.$p['image'])) ? ('../uploads/'.$p['image']) : '';
                        ?>
                        <tr>
                            <td><?php if ($img): ?><img class="thumb" src="<?php echo $img; ?>" alt=""><?php else: ?><div class="thumb"></div><?php endif; ?></td>
                            <td><?php echo htmlspecialchars($p['title']); ?></td>
                            <td><?php echo htmlspecialchars($p['category_name'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($p['location']); ?></td>
                            <td><?php echo htmlspecialchars($p['year']); ?></td>
                            <td><span class="status <?php echo $p['status']; ?>"><?php echo $p['status']; ?></span></td>
                            <td class="actions">
                                <a class="btn secondary" href="edit_project.php?id=<?php echo $p['id']; ?>"><i class="fas fa-edit"></i> Edito</a>
                                <form method="POST" action="delete_project.php" onsubmit="return confirm('A jeni i sigurt për fshirjen?');" style="display:inline;">
                                    <input type="hidden" name="id" value="<?php echo $p['id']; ?>">
                                    <button type="submit" class="btn danger"><i class="fas fa-trash"></i> Fshi</button>
                                </form>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <?php else: ?>
                    <div class="empty">
                        <i class="fas fa-project-diagram fa-2x" style="color:#ddd;"></i>
                        <h3>Nuk u gjetën projekte</h3>
                        <p>Përdorni butonin Shto Projekt për të krijuar të reja.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
