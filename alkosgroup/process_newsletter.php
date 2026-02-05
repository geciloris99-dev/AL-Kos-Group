<?php
require_once __DIR__ . '/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: index.php');
  exit;
}

$email = trim($_POST['email'] ?? '');
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || !$conn) {
  header('Location: index.php?newsletter=invalid#contact');
  exit;
}

$stmt = mysqli_prepare($conn, "INSERT IGNORE INTO newsletter_subscribers (email) VALUES (?)");
mysqli_stmt_bind_param($stmt, 's', $email);
$ok = mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

header('Location: index.php?newsletter=' . ($ok ? 'success' : 'error') . '#contact');
exit;
?>
