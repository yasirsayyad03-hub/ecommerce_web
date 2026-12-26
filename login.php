<?php
require 'config.php';
if (!empty($_SESSION['admin_id'])) {
    header('Location:index.php');
    exit;
}
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $s = db()->prepare('SELECT * FROM admins WHERE email=?');
    $s->execute([trim($_POST['email'] ?? '')]);
    $a = $s->fetch();
    if ($a && password_verify($_POST['password'] ?? '', $a['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = $a['id'];
        $_SESSION['admin_name'] = $a['name'];
        header('Location:index.php');
        exit;
    }
    $err = 'Invalid email or password.';
}
?><!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Admin login</title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body class="auth">
    <main class="authbox">
        <h1>MediCare Admin</h1>
        <p>Sign in to manage hospital operations.</p><?php if (isset($_GET['created'])): ?>
            <p class="success">Admin created. Sign in below.</p><?php endif; ?><?php if ($err): ?>
            <p class="error"><?= e($err) ?></p><?php endif; ?>
        <form method="post"><input type="hidden" name="csrf" value="<?= e(csrf()) ?>"><label>Email</label><input
                type="email" name="email" required><label>Password</label><input type="password" name="password"
                required><button>Sign in</button></form>
        <p><a href="setup.php">Initial setup</a></p>
    </main>
</body>

</html>