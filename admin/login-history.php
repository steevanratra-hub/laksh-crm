<?php
require_once '../config/config.php'; require_once '../config/auth.php'; include '../includes/header.php';
$status=validEnum($_GET['status'] ?? '',['Success','Failed','Locked'],''); $user=cleanInput($_GET['user'] ?? '',150); $from=cleanInput($_GET['from'] ?? '',10); $to=cleanInput($_GET['to'] ?? '',10);
$where=[]; $types=''; $params=[];
if($status!==''){ $where[]='status=?'; $types.='s'; $params[]=$status; }
if($user!==''){ $where[]='user_name LIKE ?'; $types.='s'; $params[]='%'.$user.'%'; }
if(preg_match('/^\d{4}-\d{2}-\d{2}$/',$from)){ $where[]='login_time>=?'; $types.='s'; $params[]=$from.' 00:00:00'; }
if(preg_match('/^\d{4}-\d{2}-\d{2}$/',$to)){ $where[]='login_time<=?'; $types.='s'; $params[]=$to.' 23:59:59'; }
$stmt=$conn->prepare('SELECT * FROM login_history'.($where?' WHERE '.implode(' AND ',$where):'').' ORDER BY id DESC LIMIT 500'); if($params) $stmt->bind_param($types,...$params); $stmt->execute(); $history=$stmt->get_result();
?>
<div class="wrapper"><?php include '../includes/sidebar.php'; ?><div class="main"><?php include '../includes/topbar.php'; ?><div class="content"><div class="page-header"><div><h2>Login History</h2><p>Successful, failed and locked sign-in attempts</p></div></div>
<form class="filter-bar" method="GET"><input name="user" value="<?= e($user) ?>" placeholder="User name"><select name="status"><option value="">All Statuses</option><?php foreach(['Success','Failed','Locked'] as $item){ ?><option <?= $status===$item?'selected':'' ?>><?= $item ?></option><?php } ?></select><input type="date" name="from" value="<?= e($from) ?>"><input type="date" name="to" value="<?= e($to) ?>"><button class="btn btn-primary">Filter</button></form>
<div class="table-card"><div class="table-responsive"><table><thead><tr><th>User</th><th>Login Time</th><th>Logout Time</th><th>IP</th><th>Device</th><th>Browser</th><th>Status</th></tr></thead><tbody><?php while($row=$history->fetch_assoc()){ ?><tr><td><strong><?= e($row['user_name']) ?></strong><br><small><?= e($row['user_type']) ?></small></td><td><?= e($row['login_time']) ?></td><td><?= e($row['logout_time'] ?: '—') ?></td><td><?= e($row['ip_address']) ?></td><td><?= e($row['device']) ?></td><td style="max-width:240px;white-space:normal;"><?= e($row['browser']) ?></td><td><span class="status <?= strtolower(e($row['status'])) ?>"><?= e($row['status']) ?></span></td></tr><?php } ?></tbody></table></div></div></div></div></div>
<?php include '../includes/footer.php'; ?>
