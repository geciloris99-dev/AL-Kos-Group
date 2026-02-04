<?php
session_start();
require_once '../db_connect.php';

$message = '';
$type = '';

$email_target = 'admin';
$password_target = '123';
$hash = password_hash($password_target, PASSWORD_BCRYPT);
$email_admin = mysqli_real_escape_string($conn, $email_target);
$hash_safe = mysqli_real_escape_string($conn, $hash);

$update_email = mysqli_query($conn, "UPDATE admin_users SET email='$email_admin' WHERE email IN ('admin@alkosgroup.com','admin')");
$update_pass = mysqli_query($conn, "UPDATE admin_users SET password='$hash_safe' WHERE email='$email_admin'");

if ($update_pass && mysqli_affected_rows($conn) > 0) {
    $message = 'Kredencialet u përditësuan: email=admin, fjalëkalimi=123.';
    $type = 'success';
} else {
    $exists_rs = mysqli_query($conn, "SELECT id FROM admin_users WHERE email='$email_admin' LIMIT 1");
    if ($exists_rs && mysqli_num_rows($exists_rs) === 1) {
        $fix = mysqli_query($conn, "UPDATE admin_users SET password='$hash_safe' WHERE email='$email_admin'");
        if ($fix) {
            $message = 'Kredencialet u përditësuan: email=admin, fjalëkalimi=123.';
            $type = 'success';
        } else {
            $message = 'Gabim gjatë përditësimit të fjalëkalimit.';
            $type = 'error';
        }
    } else {
        $insert = mysqli_query($conn, "INSERT INTO admin_users (email, password) VALUES ('$email_admin', '$hash_safe')");
        if ($insert) {
            $message = 'Admin u krijua: email=admin, fjalëkalimi=123.';
            $type = 'success';
        } else {
            $message = 'Gabim gjatë krijimit të adminit.';
            $type = 'error';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vendos Fjalëkalimin e Adminit</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; }
        .container { max-width: 420px; margin: 60px auto; background: white; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); overflow: hidden; }
        .header { background: linear-gradient(135deg, #0d1b2a, #1b263b); color: white; padding: 24px; text-align: center; }
        .header h2 { letter-spacing: 1px; }
        .content { padding: 24px; }
        .form-group { margin-bottom: 16px; }
        label { display: block; margin-bottom: 8px; color: #333; font-weight: 600; }
        input[type="password"] { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; font-size: 16px; }
        .btn { width: 100%; padding: 12px; border: none; border-radius: 8px; background: #e1b100; color: #111; font-weight: 700; cursor: pointer; transition: background .2s; }
        .btn:hover { background: #caa100; }
        .msg { margin-bottom: 16px; padding: 12px; border-radius: 8px; font-size: 14px; }
        .msg.success { background: #e8f7e9; color: #1e7e34; border: 1px solid #c3e6cb; }
        .msg.error { background: #fdecea; color: #a71d2a; border: 1px solid #f5c6cb; }
        .hint { font-size: 12px; color: #666; margin-top: 6px; }
        .back { margin-top: 16px; text-align: center; }
        .back a { color: #1b263b; text-decoration: none; font-weight: 600; }
    </style>
    </head>
<body>
    <div class="container">
        <div class="header">
            <h2>Kredencialet e Adminit</h2>
            <p>Email: admin &nbsp;•&nbsp; Fjalëkalimi: 123</p>
        </div>
        <div class="content">
            <div class="msg <?php echo $type; ?>"><?php echo $message; ?></div>
            <div class="back">
                <a href="login.php"><i class="fas fa-arrow-left"></i> Kthehu te Hyrja</a>
            </div>
        </div>
    </div>
</body>
</html>
