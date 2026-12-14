<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';
$pageTitle='Create Classe'; $activePage='classes';
$id=(int)($_GET['id']??0);

$error='';
if($_SERVER['REQUEST_METHOD']==='POST') {
 verify_csrf();
 $class_name=trim((string)($_POST['class_name']??''));
$description=trim((string)($_POST['description']??''));
 if($class_name=='') $error='Please complete all required fields.';
 else {
  $stmt=$conn->prepare("INSERT INTO classes (class_name,description) VALUES (?,?)"); $stmt->bind_param('ss',$class_name,$description);
  if($stmt->execute()) { flash('Classe saved successfully.'); header('Location: index.php'); exit; }
  $error='Could not save this record. Check that unique codes or numbers are not already in use.';
 }
}
require __DIR__ . '/../includes/header.php';
?>
<div class="form-card"><h3 style="margin-bottom:18px">Create Classe</h3>
<?php if($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form method="post"><?= csrf_field() ?><div class="form-grid"><div class="field"><label>Class Name</label><input type="text" name="class_name" value="<?= e($_POST["class_name"] ?? $record["class_name"] ?? "") ?>" required></div>
<div class="field"><label>Description</label><input type="text" name="description" value="<?= e($_POST["description"] ?? $record["description"] ?? "") ?>" ></div>
</div>
<div class="form-actions"><button class="btn">Save Record</button><a class="btn btn-light" href="index.php">Cancel</a></div></form></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
