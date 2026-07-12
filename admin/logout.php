<?php
require_once '../config/config.php';
if(isset($_SESSION['user_id'])){ activityLog($conn,'Logout','Authentication'); loginHistoryEnd($conn); }
destroySecureSession();
header('Cache-Control: no-cache, no-store, must-revalidate'); header('Pragma: no-cache'); header('Expires: 0');
header('Location: index.php'); exit;
