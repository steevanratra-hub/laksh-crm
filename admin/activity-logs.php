<?php
require_once '../config/config.php'; require_once '../config/auth.php'; include '../includes/header.php';
$action=cleanInput($_GET['action'] ?? '',100); $module=cleanInput($_GET['module'] ?? '',100); $from=cleanInput($_GET['from'] ?? '',10); $to=cleanInput($_GET['to'] ?? '',10);
$where=[]; $types=''; $params=[];
if($action!==''){ $where[]='action=?'; $types.='s'; $params[]=$action; }
if($module!==''){ $where[]='module=?'; $types.='s'; $params[]=$module; }
if(preg_match('/^\d{4}-\d{2}-\d{2}$/',$from)){ $where[]='created_at>=?'; $types.='s'; $params[]=$from.' 00:00:00'; }
if(preg_match('/^\d{4}-\d{2}-\d{2}$/',$to)){ $where[]='created_at<=?'; $types.='s'; $params[]=$to.' 23:59:59'; }
$sql='SELECT * FROM activity_logs'.($where?' WHERE '.implode(' AND ',$where):'').' ORDER BY id DESC LIMIT 500';
$stmt=$conn->prepare($sql); if($params) $stmt->bind_param($types,...$params); $stmt->execute(); $logs=$stmt->get_result()->fetch_all(MYSQLI_ASSOC); $stmt->close();
$actions=$conn->prepare('SELECT DISTINCT action FROM activity_logs ORDER BY action'); $actions->execute(); $actionRows=$actions->get_result()->fetch_all(MYSQLI_ASSOC); $actions->close();
$modules=$conn->prepare('SELECT DISTINCT module FROM activity_logs ORDER BY module'); $modules->execute(); $moduleRows=$modules->get_result()->fetch_all(MYSQLI_ASSOC); $modules->close();
?>
<div class="wrapper"><?php include '../includes/sidebar.php'; ?><div class="main"><?php include '../includes/topbar.php'; ?><div class="content"><div class="page-header"><div><h2>Activity Logs</h2><p>Security and operational audit trail</p></div></div>
<form class="filter-bar" method="GET"><select name="action"><option value="">All Actions</option><?php foreach($actionRows as $row){ ?><option <?= $action===$row['action']?'selected':'' ?>><?= e($row['action']) ?></option><?php } ?></select><select name="module"><option value="">All Modules</option><?php foreach($moduleRows as $row){ ?><option <?= $module===$row['module']?'selected':'' ?>><?= e($row['module']) ?></option><?php } ?></select><input type="date" name="from" value="<?= e($from) ?>"><input type="date" name="to" value="<?= e($to) ?>"><button class="btn btn-primary">Filter</button></form>
<div class="table-card"><div class="table-responsive"><table><thead><tr><th>Date & Time</th><th>User</th><th>Action</th><th>Module</th><th>IP Address</th><th>Browser</th></tr></thead><tbody><?php foreach($logs as $row){ ?><tr><td><?= e($row['created_at']) ?></td><td><strong><?= e($row['user_name']) ?></strong><br><small><?= e($row['user_type']) ?> #<?= e($row['user_id']) ?></small></td><td><?= e($row['action']) ?></td><td><?= e($row['module']) ?></td><td><?= e($row['ip_address']) ?></td><td style="max-width:260px;white-space:normal;"><?= e($row['browser']) ?></td></tr><?php } ?></tbody></table></div></div></div></div></div>
<?php include '../includes/footer.php'; ?>
