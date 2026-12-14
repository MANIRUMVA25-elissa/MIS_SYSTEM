<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';
$pageTitle='Create Course'; $activePage='courses';
$id=(int)($_GET['id']??0);

$error='';
if($_SERVER['REQUEST_METHOD']==='POST') {
 verify_csrf();
 $course_name=trim((string)($_POST['course_name']??''));
$course_code=trim((string)($_POST['course_code']??''));
$description=trim((string)($_POST['description']??''));
$status=trim((string)($_POST['status']??''));
 if($course_name=='' || $course_code=='') $error='Please complete all required fields.';
 else {
  $stmt=$conn->prepare("INSERT INTO courses (course_name,course_code,description,status) VALUES (?,?,?,?)"); $stmt->bind_param('ssss',$course_name,$course_code,$description,$status);
  if($stmt->execute()) { flash('Course saved successfully.'); header('Location: index.php'); exit; }
  $error='Could not save this record. Check that unique codes or numbers are not already in use.';
 }
}
require __DIR__ . '/../includes/header.php';
?>
<div class="form-card"><h3 style="margin-bottom:18px">Create Course</h3>
<?php if($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form method="post"><?= csrf_field() ?><div class="form-grid"><div class="field"><label>Course Name</label><input type="text" name="course_name" value="<?= e($_POST["course_name"] ?? $record["course_name"] ?? "") ?>" required></div>
<div class="field"><label>Course Code</label><input type="text" name="course_code" value="<?= e($_POST["course_code"] ?? $record["course_code"] ?? "") ?>" required></div>
<div class="field"><label>Description</label><input type="text" name="description" value="<?= e($_POST["description"] ?? $record["description"] ?? "") ?>" ></div>
<div class="field"><label>Status (Active/Inactive)</label><input type="text" name="status" value="<?= e($_POST["status"] ?? $record["status"] ?? "") ?>" ></div>
</div>
<div class="form-actions"><button class="btn">Save Record</button><a class="btn btn-light" href="index.php">Cancel</a></div></form></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
