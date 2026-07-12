<?php require_once '../config/config.php'; http_response_code(403); include '../includes/header.php'; ?>
<div class="main-content"><div class="topbar"><h2>Access Denied</h2></div><div class="content-area">
<div class="card" style="max-width:650px;margin:60px auto;text-align:center;padding:45px;">
<div style="font-size:54px;color:#ef4444;margin-bottom:15px;">&#128274;</div><h2>Access Denied</h2>
<p style="color:#64748b;margin:15px 0 25px;">Your role does not have permission to access this page.</p>
<a href="dashboard.php" class="btn btn-primary">Return to Dashboard</a></div></div></div>
<?php include '../includes/footer.php'; ?>
