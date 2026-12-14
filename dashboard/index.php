<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/database.php';
$pageTitle='Dashboard'; $activePage='dashboard';
function total_rows(mysqli $db, string $table): int {
    $allowed=['students','teachers','courses','classes'];
    if(!in_array($table,$allowed,true)) return 0;
    $r=$db->query("SELECT COUNT(*) total FROM `$table`");
    return $r ? (int)$r->fetch_assoc()['total'] : 0;
}
$students=total_rows($conn,'students'); $teachers=total_rows($conn,'teachers');
$courses=total_rows($conn,'courses'); $classes=total_rows($conn,'classes');
$present=(int)$conn->query("SELECT COUNT(*) total FROM attendance WHERE attendance_date=CURDATE() AND status='Present'")->fetch_assoc()['total'];
$absent=(int)$conn->query("SELECT COUNT(*) total FROM attendance WHERE attendance_date=CURDATE() AND status='Absent'")->fetch_assoc()['total'];
$recent=$conn->query("SELECT registration_number,full_name,course,created_at FROM students ORDER BY id DESC LIMIT 6");
require __DIR__ . '/../includes/header.php';
?>
<section class="welcome"><div><h1>Welcome, <?= e($_SESSION['full_name']??'Administrator') ?>!</h1><p>Here is your institution's management overview.</p></div><span class="date-chip"><?= date('l, d F Y') ?></span></section>
<section class="stats">
<?php foreach([['Students',$students,'♙',''],['Teachers',$teachers,'♧','green'],['Courses',$courses,'▤','orange'],['Classes',$classes,'▣','purple']] as $s): ?>
<div class="stat"><div class="stat-head"><span><?= e($s[0]) ?></span><span class="stat-icon <?= e($s[3]) ?>"><?= e($s[2]) ?></span></div><div class="stat-number"><?= $s[1] ?></div><div class="stat-note">Total registered</div></div>
<?php endforeach; ?>
</section>
<section class="grid-two"><div class="panel"><div class="panel-head"><h3>Recently Registered Students</h3><a href="../students/index.php">View all</a></div><div class="table-wrap"><table><thead><tr><th>Reg. number</th><th>Student</th><th>Course</th></tr></thead><tbody>
<?php if($recent && $recent->num_rows): while($row=$recent->fetch_assoc()): ?><tr><td><?= e($row['registration_number']) ?></td><td><b><?= e($row['full_name']) ?></b></td><td><?= e($row['course']) ?></td></tr><?php endwhile; else: ?><tr><td colspan="3" class="empty">No student records yet.</td></tr><?php endif; ?>
</tbody></table></div></div>
<div class="panel"><div class="panel-head"><h3>Today's Attendance</h3><span><?= date('d M Y') ?></span></div><div style="padding:20px"><p style="padding:12px 0">Present <b style="float:right;color:#159765"><?= $present ?></b></p><hr style="border:0;border-top:1px solid #eee"><p style="padding:12px 0">Absent <b style="float:right;color:#d94b58"><?= $absent ?></b></p></div></div></section>
<div class="panel"><div class="panel-head"><h3>Quick Actions</h3><span>Shortcuts</span></div><div class="quick-grid"><?php foreach([['Add Student','../students/create.php'],['Add Teacher','../teachers/create.php'],['Add Course','../courses/create.php'],['Take Attendance','../attendance/create.php']] as $q): ?><a class="quick-link" href="<?= e($q[1]) ?>">＋ <?= e($q[0]) ?></a><?php endforeach; ?></div></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
