<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';
$count = (int)$conn->query("SELECT COUNT(*) total FROM users")->fetch_assoc()['total'];
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $count === 0) {
    verify_csrf();
    $name = post_value('full_name'); $email = post_value('email');
    $pass = (string)($_POST['password'] ?? '');
    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pass) < 8) {
        $error = 'Enter a name, valid email, and password of at least 8 characters.';
    } else {
        $hash = password_hash($pass, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users(full_name,email,password,role,status) VALUES(?, ?, ?, 'admin','active')");
        $stmt->bind_param('sss', $name, $email, $hash);
        if ($stmt->execute()) { header('Location: login.php'); exit; }
        $error = 'Could not create account. The email may already exist.';
    }
}
?>
<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Admin Setup</title><link rel="stylesheet" href="../assets/css/style.css"></head><body style="min-height:100vh;display:grid;place-items:center;padding:20px"><div class="form-card">
<h2>Initial Administrator Setup</h2><p style="color:#7b8798;margin:8px 0 20px">Create the first administrator account.</p>
<?php if($count>0): ?><div class="alert success">An account already exists. Admin setup is closed.</div><a class="btn" href="login.php">Go to Login</a>
<?php else: ?><?php if($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form method="post"><?= csrf_field() ?><div class="field" style="margin:13px 0"><label>Full name</label><input name="full_name" required></div><div class="field" style="margin:13px 0"><label>Email</label><input type="email" name="email" required></div><div class="field" style="margin:13px 0"><label>Password (minimum 8 characters)</label><input type="password" name="password" minlength="8" required></div><button class="btn">Create Administrator</button></form><?php endif; ?>
</div></body></html>
