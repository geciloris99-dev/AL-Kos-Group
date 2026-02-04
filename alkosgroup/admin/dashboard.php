<?php
session_start();
require_once '../db_connect.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Get statistics
$total_projects = mysqli_query($conn, "SELECT COUNT(*) as total FROM projects")->fetch_assoc()['total'];
$total_units = mysqli_query($conn, "SELECT COUNT(*) as total FROM residential_units")->fetch_assoc()['total'];
$total_messages = mysqli_query($conn, "SELECT COUNT(*) as total FROM contact_messages")->fetch_assoc()['total'];
$unread_messages = mysqli_query($conn, "SELECT COUNT(*) as total FROM contact_messages WHERE is_read = 0")->fetch_assoc()['total'];

// Get recent messages
$recent_messages = mysqli_query($conn, "SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT 5");
?>

<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - AL-Kos Group</title>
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
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
        }
        
        .stat-card i {
            font-size: 2.5rem;
            margin-bottom: 15px;
            color: #e1b100;
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            color: #1a1a1a;
            margin-bottom: 5px;
        }
        
        .stat-label {
            color: #666;
            font-size: 0.9rem;
        }
        
        .recent-table {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th {
            background: #f8f9fa;
            padding: 15px;
            text-align: left;
            border-bottom: 2px solid #dee2e6;
            color: #1a1a1a;
        }
        
        td {
            padding: 12px 15px;
            border-bottom: 1px solid #dee2e6;
        }
        
        tr:hover {
            background: #f8f9fa;
        }
        
        .btn {
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
            transition: 0.3s;
        }
        
        .btn-primary {
            background: #e1b100;
            color: white;
        }
        
        .btn-primary:hover {
            background: #c99c00;
        }
        
        .btn-success {
            background: #28a745;
            color: white;
        }
        
        .btn-danger {
            background: #dc3545;
            color: white;
        }
        
        .badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .badge-success {
            background: #d4edda;
            color: #155724;
        }
        
        .badge-warning {
            background: #fff3cd;
            color: #856404;
        }
        
        .badge-danger {
            background: #f8d7da;
            color: #721c24;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="logo">
                <h2><i class="fas fa-building"></i> AL-KOS GROUP</h2>
                <p>Admin Panel</p>
            </div>
            
            <div class="nav-links">
                <a href="dashboard.php" class="active">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
                <a href="add_project.php">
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
                    <?php if ($unread_messages > 0): ?>
                    <span class="badge" style="background:#e1b100;color:white;padding:2px 8px;border-radius:10px;float:right;">
                        <?php echo $unread_messages; ?>
                    </span>
                    <?php endif; ?>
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
                <h1>Dashboard</h1>
                <div class="welcome">
                    <p>Mirë se vini, <strong><?php echo $_SESSION['admin_email'] ?? 'Administrator'; ?></strong></p>
                </div>
            </div>
            
            <!-- Statistics -->
            <div class="stats-grid">
                <div class="stat-card">
                    <i class="fas fa-project-diagram"></i>
                    <div class="stat-number"><?php echo $total_projects; ?></div>
                    <div class="stat-label">Total Projekte</div>
                </div>
                
                <div class="stat-card">
                    <i class="fas fa-home"></i>
                    <div class="stat-number"><?php echo $total_units; ?></div>
                    <div class="stat-label">Banesa në Shitje</div>
                </div>
                
                <div class="stat-card">
                    <i class="fas fa-envelope"></i>
                    <div class="stat-number"><?php echo $total_messages; ?></div>
                    <div class="stat-label">Mesazhe Kontakti</div>
                </div>
                
                <div class="stat-card">
                    <i class="fas fa-bell"></i>
                    <div class="stat-number"><?php echo $unread_messages; ?></div>
                    <div class="stat-label">Mesazhe të Palexuar</div>
                </div>
            </div>
            
            <!-- Recent Messages -->
            <div class="recent-table">
                <h3 style="margin-bottom:20px;">Mesazhet e Fundit</h3>
                
                <table>
                    <thead>
                        <tr>
                            <th>Emri</th>
                            <th>Email</th>
                            <th>Subjekti</th>
                            <th>Data</th>
                            <th>Statusi</th>
                            <th>Veprimet</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($msg = mysqli_fetch_assoc($recent_messages)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($msg['name']); ?></td>
                            <td><?php echo htmlspecialchars($msg['email']); ?></td>
                            <td><?php echo htmlspecialchars($msg['subject'] ?? 'Pa subjekt'); ?></td>
                            <td><?php echo date('d/m/Y H:i', strtotime($msg['created_at'])); ?></td>
                            <td>
                                <?php if($msg['is_read']): ?>
                                <span class="badge badge-success">E lexuar</span>
                                <?php else: ?>
                                <span class="badge badge-warning">E palexuar</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="view_message.php?id=<?php echo $msg['id']; ?>" class="btn btn-primary" style="padding:5px 10px;text-decoration:none;">
                                    Shiko
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                
                <?php if(mysqli_num_rows($recent_messages) == 0): ?>
                <p style="text-align:center;padding:20px;color:#666;">Nuk ka mesazhe të reja.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>