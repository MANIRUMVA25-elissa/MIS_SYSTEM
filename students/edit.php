<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';
$pageTitle='Edit Student'; $activePage='students';
$id=(int)($_GET['id']??0);
$id=(int)($_GET['id']??0); $record=[];
if($id<1) { http_response_code(400); exit('Invalid record ID.'); }
$stmt=$conn->prepare("SELECT * FROM students WHERE id=?"); $stmt->bind_param('i',$id); $stmt->execute(); $record=$stmt->get_result()->fetch_assoc();
if(!$record) { http_response_code(404); exit('Record not found.'); }

$error='';
if($_SERVER['REQUEST_METHOD']==='POST') {
 verify_csrf();
 $registration_number=trim((string)($_POST['registration_number']??''));
$full_name=trim((string)($_POST['full_name']??''));
$email=trim((string)($_POST['email']??''));
$gender=trim((string)($_POST['gender']??''));
$phone=trim((string)($_POST['phone']??''));
$course=trim((string)($_POST['course']??''));
 if($registration_number=='' || $full_name=='' || $gender=='') $error='Please complete all required fields.';
 else {
  $stmt=$conn->prepare("UPDATE students SET registration_number=?,full_name=?,email=?,gender=?,phone=?,course=? WHERE id=?"); $stmt->bind_param('ssssssi',$registration_number,$full_name,$email,$gender,$phone,$course,$id);
  if($stmt->execute()) { flash('Student saved successfully.'); header('Location: index.php'); exit; }
  $error='Could not save this record. Check that unique codes or numbers are not already in use.';
 }
}
require __DIR__ . '/../includes/header.php';
?>
<div class="form-card"><h3 style="margin-bottom:18px">Edit Student</h3>
<?php if($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form method="post"><?= csrf_field() ?><div class="form-grid"><div class="field"><label>Registration Number</label><input type="text" name="registration_number" value="<?= e($_POST["registration_number"] ?? $record["registration_number"] ?? "") ?>" required></div>
<div class="field"><label>Full Name</label><input type="text" name="full_name" value="<?= e($_POST["full_name"] ?? $record["full_name"] ?? "") ?>" required></div>
<div class="field"><label>Email</label><input type="email" name="email" value="<?= e($_POST["email"] ?? $record["email"] ?? "") ?>" ></div>
<div class="field"><label>Gender (Male/Female)</label><input type="text" name="gender" value="<?= e($_POST["gender"] ?? $record["gender"] ?? "") ?>" required></div>
<div class="field"><label>Phone</label><input type="text" name="phone" value="<?= e($_POST["phone"] ?? $record["phone"] ?? "") ?>" ></div>
<div class="field"><label>Course</label><input type="text" name="course" value="<?= e($_POST["course"] ?? $record["course"] ?? "") ?>" ></div>
</div>
<div class="form-actions"><button class="btn">Save Record</button><a class="btn btn-light" href="index.php">Cancel</a></div></form></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
