<?php
require_once __DIR__.'/../includes/auth_check.php'; require_once __DIR__.'/../config/database.php'; require_once __DIR__.'/../includes/functions.php';
$pageTitle='Attendance'; $activePage='attendance'; $date=$_GET['date']??date('Y-m-d');
$stmt=$conn->prepare("SELECT a.id,a.attendance_date,a.status,a.remarks,s.registration_number,s.full_name FROM attendance a JOIN students s ON s.id=a.student_id WHERE a.attendance_date=? ORDER BY s.full_name");
$stmt->bind_param('s',$date); $stmt->execute(); $rows=$stmt->get_result();
require __DIR__.'/../includes/header.php';
?>
<div class="toolbar"><form class="search" method="get"><input type="date" name="date" value="<?= e($date) ?>"><button class="btn btn-light">View Date</button></form><a class="btn" href="create.php">＋ Record Attendance</a></div>
<div class="panel"><div class="panel-head"><h3>Attendance Register</h3><span><?= $rows->num_rows ?> records</span></div><div class="table-wrap"><table><thead><tr><th>Student</th><th>Registration</th><th>Date</th><th>Status</th><th>Remarks</th><th>Action</th></tr></thead><tbody>
<?php if($rows->num_rows): while($r=$rows->fetch_assoc()): ?><tr><td><?= e($r['full_name']) ?></td><td><?= e($r['registration_number']) ?></td><td><?= e($r['attendance_date']) ?></td><td><span class="badge <?= e($r['status']) ?>"><?= e($r['status']) ?></span></td><td><?= e($r['remarks']) ?></td><td><a class="btn btn-light btn-small" href="edit.php?id=<?= (int)$r['id'] ?>">Edit</a></td></tr><?php endwhile; else: ?><tr><td colspan="6" class="empty">No attendance records for this date.</td></tr><?php endif; ?>
</tbody></table></div></div><?php require __DIR__.'/../includes/footer.php'; ?>
