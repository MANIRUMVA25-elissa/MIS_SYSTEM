<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';
if (!in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1','::1'], true)) { http_response_code(403); exit('Access denied.'); }
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
 verify_csrf(); $pass=(string)($_POST['password']??''); $confirm=(string)($_POST['confirm_password']??'');
 if(strlen($pass)<8) $message='Password must contain at least 8 characters.';
 elseif($pass!==$confirm) $message='Passwords do not match.';
 else { $hash=password_hash($pass,PASSWORD_DEFAULT); $stmt=$conn->prepare("UPDATE users SET password=? WHERE id=1 AND role='admin'"); $stmt->bind_param('s',$hash); $stmt->execute(); $message=$stmt->affected_rows===1?'Password updated. Delete auth/reset_admin.php now.':'No admin row with ID 1 was updated.'; }
}
?>
<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Reset Administrator Password</title><link rel="stylesheet" href="../assets/css/style.css"></head><body style="min-height:100vh;display:grid;place-items:center;padding:20px"><div class="form-card"><h2>Reset Administrator Password</h2><?php if($message): ?><div class="alert success"><?= e($message) ?></div><?php endif; ?><form method="post"><?= csrf_field() ?><div class="field" style="margin:15px 0"><label>New password</label><input type="password" name="password" minlength="8" required></div><div class="field" style="margin:15px 0"><label>Confirm password</label><input type="password" name="confirm_password" minlength="8" required></div><button class="btn">Update Password</button></form></div></body></html>
