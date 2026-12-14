<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';
$pageTitle='Edit Teacher'; $activePage='teachers';
$id=(int)($_GET['id']??0);
$id=(int)($_GET['id']??0); $record=[];
if($id<1) { http_response_code(400); exit('Invalid record ID.'); }
$stmt=$conn->prepare("SELECT * FROM teachers WHERE id=?"); $stmt->bind_param('i',$id); $stmt->execute(); $record=$stmt->get_result()->fetch_assoc();
if(!$record) { http_response_code(404); exit('Record not found.'); }

$error='';
if($_SERVER['REQUEST_METHOD']==='POST') {
 verify_csrf();
 $employee_number=trim((string)($_POST['employee_number']??''));
$full_name=trim((string)($_POST['full_name']??''));
$email=trim((string)($_POST['email']??''));
$phone=trim((string)($_POST['phone']??''));
$gender=trim((string)($_POST['gender']??''));
$qualification=trim((string)($_POST['qualification']??''));
$status=trim((string)($_POST['status']??''));
 if($employee_number=='' || $full_name=='') $error='Please complete all required fields.';
 else {
  $stmt=$conn->prepare("UPDATE teachers SET employee_number=?,full_name=?,email=?,phone=?,gender=?,qualification=?,status=? WHERE id=?"); $stmt->bind_param('sssssssi',$employee_number,$full_name,$email,$phone,$gender,$qualification,$status,$id);
  if($stmt->execute()) { flash('Teacher saved successfully.'); header('Location: index.php'); exit; }
  $error='Could not save this record. Check that unique codes or numbers are not already in use.';
 }
}
require __DIR__ . '/../includes/header.php';
?>
<div class="form-card"><h3 style="margin-bottom:18px">Edit Teacher</h3>
<?php if($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form method="post"><?= csrf_field() ?><div class="form-grid"><div class="field"><label>Employee Number</label><input type="text" name="employee_number" value="<?= e($_POST["employee_number"] ?? $record["employee_number"] ?? "") ?>" required></div>
<div class="field"><label>Full Name</label><input type="text" name="full_name" value="<?= e($_POST["full_name"] ?? $record["full_name"] ?? "") ?>" required></div>
<div class="field"><label>Email</label><input type="email" name="email" value="<?= e($_POST["email"] ?? $record["email"] ?? "") ?>" ></div>
<div class="field"><label>Phone</label><input type="text" name="phone" value="<?= e($_POST["phone"] ?? $record["phone"] ?? "") ?>" ></div>
<div class="field"><label>Gender</label><input type="text" name="gender" value="<?= e($_POST["gender"] ?? $record["gender"] ?? "") ?>" ></div>
<div class="field"><label>Qualification</label><input type="text" name="qualification" value="<?= e($_POST["qualification"] ?? $record["qualification"] ?? "") ?>" ></div>
<div class="field"><label>Status (Active/Inactive)</label><input type="text" name="status" value="<?= e($_POST["status"] ?? $record["status"] ?? "") ?>" ></div>
</div>
<div class="form-actions"><button class="btn">Save Record</button><a class="btn btn-light" href="index.php">Cancel</a></div></form></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
