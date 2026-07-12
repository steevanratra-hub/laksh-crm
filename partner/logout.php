<?php
require_once '../config/config.php';
if(isset($_SESSION['partner_id'])){ activityLog($conn,'Logout','Authentication'); loginHistoryEnd($conn); }
destroySecureSession(); header('Location: login.php'); exit;
