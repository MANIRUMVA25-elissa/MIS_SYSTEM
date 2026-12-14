<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';
$id=(int)($_GET['id']??0);
if($id>0) {$stmt=$conn->prepare("DELETE FROM students WHERE id=?"); $stmt->bind_param('i',$id); if($stmt->execute()) flash('Record deleted.'); else flash('Could not delete this record.','error');}
header('Location: index.php'); exit;
