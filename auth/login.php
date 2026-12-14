<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';
if (!empty($_SESSION['user_id'])) { header('Location: ../dashboard/index.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = trim($_POST['email'] ?? '');
    $password = (string)($_POST['password'] ?? '');
    $stmt = $conn->prepare("SELECT id, full_name, email, password, role, status FROM users WHERE email=? LIMIT 1");
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    if ($user && password_verify($password, $user['password']) && strtolower($user['status']) === 'active') {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$user['id'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];
        header('Location: ../dashboard/index.php'); exit;
    }
    $error = 'Invalid email or password, or this account is inactive.';
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Login | MIS_SYSTEM PRO</title><link rel="stylesheet" href="../assets/css/style.css"><style>
body{min-height:100vh;display:grid;place-items:center;padding:20px}.login-card{width:min(420px,100%);background:#fff;border:1px solid var(--line);border-radius:16px;padding:32px;box-shadow:0 15px 45px #1b355015}.login-brand{display:flex;align-items:center;gap:12px;margin-bottom:28px}.login-card h1{font-size:23px;margin-bottom:7px}.login-card p{color:var(--muted);font-size:12px;margin-bottom:22px}.login-card .field{margin:15px 0}.login-card .btn{width:100%;padding:13px}
</style></head><body><div class="login-card">
<div class="login-brand"><span class="brand-logo">M</span><b>MIS_SYSTEM PRO</b></div>
<h1>Welcome back</h1><p>Sign in to continue to your management workspace.</p>
<?php if($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form method="post"><?= csrf_field() ?>
<div class="field"><label>Email address</label><input type="email" name="email" required autocomplete="username"></div>
<div class="field"><label>Password</label><input type="password" name="password" required autocomplete="current-password"></div>
<button class="btn" type="submit">Sign In</button>
</form></div></body></html>
