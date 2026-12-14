<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
$pageTitle='Teachers'; $activePage='teachers';
$q=trim($_GET['q']??'');
$sql="SELECT id,employee_number,full_name,email,phone,status FROM teachers";
if($q!=='') {$sql.=" WHERE full_name LIKE ?"; $stmt=$conn->prepare($sql." ORDER BY id DESC"); $like="%".$q."%"; $stmt->bind_param('s',$like); $stmt->execute(); $rows=$stmt->get_result();}
else {$rows=$conn->query($sql." ORDER BY id DESC");}
require __DIR__ . '/../includes/header.php';
?>
<div class="toolbar"><form class="search" method="get"><input name="q" value="<?= e($q) ?>" placeholder="Search teachers..."><button class="btn btn-light">Search</button></form><a class="btn" href="create.php">＋ Add Teacher</a></div>
<div class="panel"><div class="panel-head"><h3>All Teachers</h3><span><?= $rows ? $rows->num_rows : 0 ?> records</span></div><div class="table-wrap"><table><thead><tr><th>Id</th><th>Employee Number</th><th>Full Name</th><th>Email</th><th>Phone</th><th>Status</th><th>Actions</th></tr></thead><tbody>
<?php if($rows && $rows->num_rows): while($r=$rows->fetch_assoc()): ?><tr><td><?= e($r["id"]) ?></td><td><?= e($r["employee_number"]) ?></td><td><?= e($r["full_name"]) ?></td><td><?= e($r["email"]) ?></td><td><?= e($r["phone"]) ?></td><td><?= e($r["status"]) ?></td><td><a class="btn btn-light btn-small" href="edit.php?id=<?= (int)$r['id'] ?>">Edit</a> <a class="btn btn-danger btn-small" onclick="return confirm('Delete this record?')" href="delete.php?id=<?= (int)$r['id'] ?>">Delete</a></td></tr><?php endwhile; else: ?><tr><td class="empty" colspan="7">No records found.</td></tr><?php endif; ?>
</tbody></table></div></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
