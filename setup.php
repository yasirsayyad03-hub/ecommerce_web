<?php
require 'config.php';
$n = (int) db()->query('SELECT COUNT(*) FROM admins')->fetchColumn();
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$n) {
    check_csrf();
    $name = trim($_POST['name'] ?? '');
    $email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
    $pass = $_POST['password'] ?? '';
    if (!$name || !$email || strlen($pass) < 8)
        $err = 'Use a valid name/email and a password of at least 12 characters.';
    else {
        $s = db()->prepare('INSERT INTO admins(name,email,password_hash) VALUES(?,?,?)');
        $s->execute([$name, $email, password_hash($pass, PASSWORD_DEFAULT)]);
        header('Location: login.php?created=1');
        exit;
    }
}
?><!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Setup</title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body class="auth">
    <main class="authbox">
        <h1>Hospital setup</h1><?php if ($n): ?>
            <p>Admin already exists. Delete setup.php from the server.</p><a
                href="login.php">Login</a><?php else: ?><?php if ($err): ?>
                <p class="error"><?= e($err) ?></p><?php endif; ?>
            <form method="post"><input type="hidden" name="csrf" value="<?= e(csrf()) ?>"><label>Name</label><input
                    name="name" required><label>Email</label><input name="email" type="email" required><label>Password (12+
                    characters)</label><input name="password" type="password" minlength="12" required><button>Create
                    admin</button></form><?php endif; ?>
    </main>
</body>

</html>