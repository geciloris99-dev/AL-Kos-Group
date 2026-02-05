<?php
session_start();
require_once '../db_connect.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
  header('Location: login.php');
  exit;
}

$units = $conn ? mysqli_query($conn, "SELECT * FROM residential_units ORDER BY created_at DESC") : false;
?>
<!DOCTYPE html>
<html lang="sq">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Menaxho Banesa - AL-Kos Group</title>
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
.logout-btn{position:absolute;bottom:20px;left:0;right:0;text-align:center}
.main-content{flex:1;margin-left:250px;padding:20px}
.header{background:#fff;padding:20px;border-radius:10px;box-shadow:0 2px 10px rgba(0,0,0,.1);margin-bottom:20px;display:flex;justify-content:space-between;align-items:center}
.card{background:#fff;padding:25px;border-radius:10px;box-shadow:0 2px 10px rgba(0,0,0,.1)}
table{width:100%;border-collapse:collapse}
th{background:#f8f9fa;padding:15px;text-align:left;border-bottom:2px solid #dee2e6}
td{padding:12px 15px;border-bottom:1px solid #dee2e6}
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
      <a href="manage_units.php" class="active"><i class="fas fa-home"></i> Menaxho Banesa</a>
      <a href="messages.php"><i class="fas fa-envelope"></i> Mesazhet</a>
      <a href="settings.php"><i class="fas fa-cog"></i> Cilësimet</a>
    </div>
    <div class="logout-btn">
      <a href="logout.php" style="background:#dc3545;color:white;display:inline-block;padding:10px 20px;text-decoration:none;border-radius:6px;">
        <i class="fas fa-sign-out-alt"></i> Dil
      </a>
    </div>
  </div>

  <div class="main-content">
    <div class="header">
      <h1>Menaxho Banesa</h1>
      <a href="../index.php" style="text-decoration:none;color:#e1b100;font-weight:600"><i class="fas fa-arrow-left"></i> Kthehu te faqja</a>
    </div>

    <div class="card">
      <?php if (!$conn): ?>
        <p>Gabim në lidhjen me databazën.</p>
      <?php elseif (!$units): ?>
        <p>Nuk ka banesa.</p>
      <?php else: ?>
        <table>
          <thead>
            <tr>
              <th>Titulli</th>
              <th>Çmimi</th>
              <th>Madhësia</th>
              <th>Dhoma</th>
              <th>Lokacioni</th>
              <th>Statusi</th>
              <th>Data</th>
            </tr>
          </thead>
          <tbody>
            <?php while($u = mysqli_fetch_assoc($units)): ?>
              <tr>
                <td><?php echo htmlspecialchars($u['title']); ?></td>
                <td><?php echo $u['price'] !== null ? number_format((float)$u['price'], 2) . ' €' : '-'; ?></td>
                <td><?php echo htmlspecialchars($u['size']); ?></td>
                <td><?php echo htmlspecialchars($u['rooms']); ?></td>
                <td><?php echo htmlspecialchars($u['location']); ?></td>
                <td><?php echo htmlspecialchars($u['status']); ?></td>
                <td><?php echo htmlspecialchars($u['created_at']); ?></td>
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
