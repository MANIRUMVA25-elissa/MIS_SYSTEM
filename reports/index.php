<?php
require_once __DIR__.'/../images/'
require_once __DIR__.'/../includes/auth_check.php';
require_once __DIR__.'/../config/database.php';
require_once __DIR__.'/../includes/functions.php';
$pageTitle='Reports';$activePage='reports';
$counts=[];foreach(['students','teachers','courses','classes'] as $t){$res=$conn->query("SELECT COUNT(*) total FROM `$t`");$counts[$t]=(int)$res->fetch_assoc()['total'];}
$att=$conn->query("SELECT status,COUNT(*) total FROM attendance GROUP BY status");
require __DIR__.'/../includes/header.php';
?>
<section class="welcome"><div><h1>Institution Reports</h1><p>Overview of records currently stored in the system.</p></div><span class="date-chip"><?= date('d F Y') ?></span></section>
<div class="stats"><?php foreach($counts as $k=>$v): ?><div class="stat"><div class="stat-head"><?= e(ucfirst($k)) ?></div><div class="stat-number"><?= $v ?></div><div class="stat-note">Total records</div></div><?php endforeach; ?></div>
<div class="panel"><div class="panel-head"><h3>Attendance Summary</h3><span>All recorded dates</span></div><div class="table-wrap"><table><thead><tr><th>Status</th><th>Total records</th></tr></thead><tbody><?php if($att && $att->num_rows):while($a=$att->fetch_assoc()): ?><tr><td><?= e($a['status']) ?></td><td><?= (int)$a['total'] ?></td></tr><?php endwhile;else: ?><tr><td colspan="2" class="empty">No attendance data yet.</td></tr><?php endif; ?></tbody></table></div></div>
<?php require __DIR__.'/../includes/footer.php'; ?>
