<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
  header('Location: login.php');
  exit;
}
?>
<!DOCTYPE html>
<html lang="sq">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cilësimet - AL-Kos Group</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
body{font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;background:#f5f5f5;margin:0}
.box{max-width:900px;margin:60px auto;background:#fff;padding:30px;border-radius:10px;box-shadow:0 2px 10px rgba(0,0,0,.1)}
a{color:#e1b100;text-decoration:none;font-weight:600}
</style>
</head>
<body>
  <div class="box">
    <h1><i class="fas fa-cog"></i> Cilësimet</h1>
    <p>Kjo faqe është placeholder që të mos shfaqet “Not Found”. Nëse don, ta bëjmë edhe funksionale (ndryshim fjalëkalimi admin, etj.).</p>
    <p><a href="dashboard.php"><i class="fas fa-arrow-left"></i> Kthehu te Dashboard</a></p>
  </div>
</body>
</html>
