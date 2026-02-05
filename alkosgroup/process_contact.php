<?php
session_start();
require_once __DIR__ . '/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: index.php#contact');
  exit;
}

if (!$conn) {
  header('Location: index.php?contact=error#contact');
  exit;
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');

if ($name === '' || $email === '' || $message === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
  header('Location: index.php?contact=invalid#contact');
  exit;
}

$stmt = mysqli_prepare(
  $conn,
  "INSERT INTO contact_messages (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)"
);
mysqli_stmt_bind_param($stmt, 'sssss', $name, $email, $phone, $subject, $message);

$ok = mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

header('Location: index.php?contact=' . ($ok ? 'success' : 'error') . '#contact');
exit;
?>
