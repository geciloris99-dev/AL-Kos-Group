<?php
session_start();
require_once '../db_connect.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
  header('Location: login.php');
  exit;
}

if ($conn && isset($_GET['mark_read'])) {
  $id = intval($_GET['mark_read']);
  if ($id > 0) {
    $stmt = mysqli_prepare($conn, "UPDATE contact_messages SET is_read = 1 WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
  }
  header('Location: messages.php');
  exit;
}

if ($conn && isset($_GET['delete'])) {
  $id = intval($_GET['delete']);
  if ($id > 0) {
    $stmt = mysqli_prepare($conn, "DELETE FROM contact_messages WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
  }
  header('Location: messages.php');
  exit;
}

$messages_rs = $conn ? mysqli_query($conn, "SELECT * FROM contact_messages ORDER BY created_at DESC") : false;
$unread = $conn ? mysqli_query($conn, "SELECT COUNT(*) AS total FROM contact_messages WHERE is_read = 0")->fetch_assoc()['total'] : 0;
?>
<!DOCTYPE html>
<html lang="sq">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Mesazhet - AL-Kos Group</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;background:#f5f5f5}
.admin-container{display:flex;min-height:100vh}
.sidebar{width:250px;background:#1a1a1a;color:#fff;position:fixed;height:100%;padding-top:20px}
.logo{padding:20px;text-align:center;border-bottom:1px solid #333}
.logo h2{color:#e1b100}
.nav-links{padding:20px 0}
.nav-links a{display:block;padding:15px 20px;color:#ddd;text-decoration:none;transition:.3s;border-left:4px solid transparent}
.nav-links a:hover,.nav-links a.active{background:#333;border-left-color:#e1b100;color:#fff}
.nav-links i{margin-right:10px;width:20px}
.main-content{flex:1;margin-left:250px;padding:20px}
.header{background:#fff;padding:20px;border-radius:10px;box-shadow:0 2px 10px rgba(0,0,0,.1);margin-bottom:20px;display:flex;justify-content:space-between;align-items:center}
.card{background:#fff;padding:25px;border-radius:10px;box-shadow:0 2px 10px rgba(0,0,0,.1)}
table{width:100%;border-collapse:collapse}
th{background:#f8f9fa;padding:15px;text-align:left;border-bottom:2px solid #dee2e6}
td{padding:12px 15px;border-bottom:1px solid #dee2e6;vertical-align:top}
.badge{padding:4px 10px;border-radius:20px;font-size:.8rem;font-weight:600}
.badge-unread{background:#fff3cd;color:#856404}
.badge-read{background:#d4edda;color:#155724}
.action a{display:inline-block;margin-right:8px;text-decoration:none;padding:6px 10px;border-radius:6px;font-weight:600}
.btn-read{background:#e1b100;color:#fff}
.btn-del{background:#dc3545;color:#fff}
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
      <a href="manage_projects.php"><i class="fas fa-th-large"></i> Menaxho Projekte</a>
      <a href="manage_units.php"><i class="fas fa-home"></i> Menaxho Banesa</a>
      <a href="messages.php" class="active"><i class="fas fa-envelope"></i> Mesazhet
        <?php if ($unread > 0): ?>
          <span class="badge badge-unread" style="float:right;"><?php echo $unread; ?></span>
        <?php endif; ?>
      </a>
      <a href="settings.php"><i class="fas fa-cog"></i> Cilësimet</a>
    </div>
  </div>

  <div class="main-content">
    <div class="header">
      <h1>Mesazhet</h1>
      <a href="../index.php#contact" style="text-decoration:none;color:#e1b100;font-weight:600"><i class="fas fa-arrow-left"></i> Kthehu te faqja</a>
    </div>

    <div class="card">
      <?php if (!$conn): ?>
        <p>Gabim në lidhjen me databazën.</p>
      <?php elseif (!$messages_rs || mysqli_num_rows($messages_rs) === 0): ?>
        <p>Nuk ka mesazhe të reja.</p>
      <?php else: ?>
        <table>
          <thead>
            <tr>
              <th>Emri</th>
              <th>Email</th>
              <th>Subjekti</th>
              <th>Mesazhi</th>
              <th>Data</th>
              <th>Statusi</th>
              <th>Veprimet</th>
            </tr>
          </thead>
          <tbody>
            <?php while($m = mysqli_fetch_assoc($messages_rs)): ?>
              <tr>
                <td><?php echo htmlspecialchars($m['name']); ?></td>
                <td><?php echo htmlspecialchars($m['email']); ?></td>
                <td><?php echo htmlspecialchars($m['subject']); ?></td>
                <td><?php echo nl2br(htmlspecialchars($m['message'])); ?></td>
                <td><?php echo htmlspecialchars($m['created_at']); ?></td>
                <td>
                  <?php if ((int)$m['is_read'] === 0): ?>
                    <span class="badge badge-unread">E pa lexuar</span>
                  <?php else: ?>
                    <span class="badge badge-read">E lexuar</span>
                  <?php endif; ?>
                </td>
                <td class="action">
                  <?php if ((int)$m['is_read'] === 0): ?>
                    <a class="btn-read" href="messages.php?mark_read=<?php echo (int)$m['id']; ?>"><i class="fas fa-check"></i> Marko</a>
                  <?php endif; ?>
                  <a class="btn-del" href="messages.php?delete=<?php echo (int)$m['id']; ?>" onclick="return confirm('A je i sigurt?');"><i class="fas fa-trash"></i> Fshi</a>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      <?php endif; ?>
    </div>
  </div>
</div>
</body>
</html>
