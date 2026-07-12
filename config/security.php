<?php
/**
 * Laksh CRM security helpers. This file is loaded by config.php for every request.
 */

const SESSION_IDLE_TIMEOUT = 1800;
const LOGIN_MAX_ATTEMPTS = 5;
const LOGIN_LOCK_SECONDS = 900;

function securityHeaders(){
    if(headers_sent()) return;
    header("X-Frame-Options: SAMEORIGIN");
    header("X-Content-Type-Options: nosniff");
    header("Referrer-Policy: strict-origin-when-cross-origin");
    header("Permissions-Policy: camera=(), microphone=(), geolocation=()");
    header("Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://cdnjs.cloudflare.com; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdn.jsdelivr.net https://cdnjs.cloudflare.com; font-src 'self' https://fonts.gstatic.com https://cdnjs.cloudflare.com data:; img-src 'self' data: https:; connect-src 'self'; frame-ancestors 'self'; base-uri 'self'; form-action 'self' https://www.cibil.com");
    if(!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'){
        header("Strict-Transport-Security: max-age=31536000; includeSubDomains");
    }
}

function clientIp(){
    return substr($_SERVER['REMOTE_ADDR'] ?? 'unknown', 0, 45);
}

function clientBrowser(){
    return substr($_SERVER['HTTP_USER_AGENT'] ?? 'Unknown', 0, 500);
}

function clientDevice(){
    $agent = strtolower(clientBrowser());
    if(strpos($agent, 'tablet') !== false || strpos($agent, 'ipad') !== false) return 'Tablet';
    if(strpos($agent, 'mobile') !== false || strpos($agent, 'android') !== false || strpos($agent, 'iphone') !== false) return 'Mobile';
    return 'Desktop';
}

function e($value){
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function cleanInput($value, $maxLength = 255){
    if(is_array($value)) return '';
    $value = trim((string)$value);
    $value = str_replace("\0", '', $value);
    return mb_substr($value, 0, $maxLength, 'UTF-8');
}

function validInt($value, $min = 1){
    $filtered = filter_var($value, FILTER_VALIDATE_INT);
    return ($filtered !== false && $filtered >= $min) ? $filtered : null;
}

function validEnum($value, array $allowed, $default = ''){
    $value = cleanInput($value, 100);
    return in_array($value, $allowed, true) ? $value : $default;
}

function passwordValidationError($password){
    if(strlen($password) < 8) return 'Password must contain at least 8 characters.';
    if(!preg_match('/[A-Z]/', $password)) return 'Password must contain an uppercase letter.';
    if(!preg_match('/[a-z]/', $password)) return 'Password must contain a lowercase letter.';
    if(!preg_match('/\d/', $password)) return 'Password must contain a number.';
    if(!preg_match('/[^A-Za-z0-9]/', $password)) return 'Password must contain a special character.';
    return '';
}

function currentActor(){
    if(isset($_SESSION['user_id'])){
        return ['id'=>(int)$_SESSION['user_id'], 'name'=>$_SESSION['user_name'] ?? 'Admin User', 'role'=>ucfirst(strtolower($_SESSION['user_role'] ?? 'Executive')), 'type'=>'Admin'];
    }
    if(isset($_SESSION['partner_id'])){
        return ['id'=>(int)$_SESSION['partner_id'], 'name'=>$_SESSION['partner_name'] ?? 'Partner', 'role'=>'Partner', 'type'=>'Partner'];
    }
    return ['id'=>null, 'name'=>'Guest', 'role'=>'Guest', 'type'=>'Guest'];
}

function rolePermissions(){
    return [
        'Admin'=>['*'],
        'Manager'=>['dashboard','leads.view','leads.add','leads.edit','partners.view','banks.view','documents.view','documents.manage','commissions.view','reports.view','activity.view','login_history.view','profile.manage'],
        'Executive'=>['dashboard','leads.view','leads.add','leads.edit','documents.view','documents.manage','profile.manage'],
        'Partner'=>['partner.dashboard','partner.leads.view','partner.leads.add','partner.documents','profile.manage']
    ];
}

function hasPermission($permission, $role = null){
    $role = $role ?: currentActor()['role'];
    $map = rolePermissions();
    if(!isset($map[$role])) return false;
    return in_array('*', $map[$role], true) || in_array($permission, $map[$role], true);
}

function pagePermission($file){
    $map = [
        'dashboard.php'=>'dashboard', 'all-leads.php'=>'leads.view', 'view-lead.php'=>'leads.view', 'export-leads.php'=>'reports.view',
        'add-lead.php'=>'leads.add', 'save-lead.php'=>'leads.add', 'edit-lead.php'=>'leads.edit', 'update-lead.php'=>'leads.edit', 'delete-lead.php'=>'leads.delete',
        'all-partners.php'=>'partners.view', 'view-partner.php'=>'partners.view', 'view-partner-leads.php'=>'partners.view', 'partner-wise-leads.php'=>'partners.view', 'partner-bank.php'=>'partners.manage', 'partner-bank-details.php'=>'partners.manage', 'save-partner-bank-details.php'=>'partners.manage', 'view-partner-bank.php'=>'partners.manage', 'verify-partner-bank.php'=>'partners.manage', 'reject-partner-bank.php'=>'partners.manage',
        'add-partner.php'=>'partners.manage', 'save-partner.php'=>'partners.manage', 'edit-partner.php'=>'partners.manage', 'update-partner.php'=>'partners.manage', 'delete-partner.php'=>'partners.manage',
        'all-banks.php'=>'banks.view', 'bank-details.php'=>'banks.view', 'bank-products.php'=>'banks.view',
        'add-bank.php'=>'banks.manage', 'edit-bank.php'=>'banks.manage', 'delete-bank.php'=>'banks.manage', 'add-bank-product.php'=>'banks.manage', 'edit-bank-product.php'=>'banks.manage', 'delete-bank-product.php'=>'banks.manage',
        'view-documents.php'=>'documents.view', 'download-document.php'=>'documents.view', 'upload-document.php'=>'documents.manage', 'save-document.php'=>'documents.manage', 'verify-document.php'=>'documents.manage', 'reject-document.php'=>'documents.manage',
        'document-master.php'=>'documents.manage', 'document-categories.php'=>'documents.manage', 'save-document-master.php'=>'documents.manage', 'delete-document-master.php'=>'documents.manage', 'delete-document.php'=>'documents.manage',
        'partner-commission-history.php'=>'commissions.view', 'mark-commission-paid.php'=>'commissions.manage',
        'contact-enquiries.php'=>'leads.view', 'view-enquiry.php'=>'leads.view', 'cibil-leads.php'=>'leads.view', 'view-cibil-lead.php'=>'leads.edit',
        'activity-logs.php'=>'activity.view', 'login-history.php'=>'login_history.view', 'notifications.php'=>'dashboard', 'open-notification.php'=>'dashboard', 'notification-actions.php'=>'dashboard', 'my-profile.php'=>'profile.manage', 'change-password.php'=>'profile.manage'
    ];
    return $map[$file] ?? 'admin.only';
}

function accessDenied(){
    if(!headers_sent()) header('Location: access-denied.php');
    exit;
}

function requirePermission($permission){
    if(!hasPermission($permission)) accessDenied();
}

function activityLog($conn, $action, $module, $details = ''){
    $actor = currentActor();
    $ip=clientIp(); $browser=clientBrowser();
    $stmt = $conn->prepare("INSERT INTO activity_logs (user_id,user_name,user_type,action,module,details,ip_address,browser,created_at) VALUES (?,?,?,?,?,?,?,?,NOW())");
    if(!$stmt) return false;
    $stmt->bind_param('isssssss', $actor['id'], $actor['name'], $actor['type'], $action, $module, $details, $ip, $browser);
    return $stmt->execute();
}

/**
 * Creates an in-app notification for one Admin or Partner account.
 * The target URL is stored for future notification links; it is not rendered here.
 */
function addNotification($conn, $recipientType, $recipientId, $title, $message, $type = 'info', $targetUrl = null){
    $recipientType = validEnum($recipientType, ['Admin','Partner']);
    $recipientId = validInt($recipientId);
    $title = cleanInput($title, 180);
    $message = cleanInput($message, 5000);
    $type = validEnum($type, ['info','success','warning','error'], 'info');
    $targetUrl = $targetUrl === null ? null : cleanInput($targetUrl, 500);

    if($recipientType === '' || !$recipientId || $title === '' || $message === '') return false;
    if($targetUrl !== null && preg_match('/^\s*(javascript|data):/i', $targetUrl)) return false;

    $stmt = $conn->prepare("INSERT INTO notifications (recipient_type,recipient_id,title,message,type,target_url,is_read,created_at) VALUES (?,?,?,?,?,?,0,NOW())");
    if(!$stmt) return false;
    $stmt->bind_param('sissss', $recipientType, $recipientId, $title, $message, $type, $targetUrl);
    return $stmt->execute() ? (int)$conn->insert_id : false;
}

function addAdminNotification($conn, $adminId, $title, $message, $type = 'info', $targetUrl = null){
    return addNotification($conn, 'Admin', $adminId, $title, $message, $type, $targetUrl);
}

function addPartnerNotification($conn, $partnerId, $title, $message, $type = 'info', $targetUrl = null){
    return addNotification($conn, 'Partner', $partnerId, $title, $message, $type, $targetUrl);
}

function addNotificationForAllAdmins($conn, $title, $message, $type = 'info', $targetUrl = null){
    $result=$conn->query("SELECT id FROM users WHERE LOWER(role)='admin' AND status='Active'");
    if(!$result) return 0;
    $created=0;
    while($admin=$result->fetch_assoc()){
        if(addAdminNotification($conn,(int)$admin['id'],$title,$message,$type,$targetUrl)!==false) $created++;
    }
    return $created;
}

function unreadNotificationCount($conn, $recipientType, $recipientId){
    $recipientType = validEnum($recipientType, ['Admin','Partner']);
    $recipientId = validInt($recipientId);
    if($recipientType === '' || !$recipientId) return 0;
    $stmt = $conn->prepare("SELECT COUNT(*) AS total FROM notifications WHERE recipient_type=? AND recipient_id=? AND is_read=0");
    if(!$stmt) return 0;
    $stmt->bind_param('si', $recipientType, $recipientId);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    return (int)($row['total'] ?? 0);
}

function notificationCount($conn, $recipientType, $recipientId){
    $recipientType = validEnum($recipientType, ['Admin','Partner']);
    $recipientId = validInt($recipientId);
    if($recipientType === '' || !$recipientId) return 0;
    $stmt = $conn->prepare("SELECT COUNT(*) AS total FROM notifications WHERE recipient_type=? AND recipient_id=?");
    if(!$stmt) return 0;
    $stmt->bind_param('si', $recipientType, $recipientId);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    return (int)($row['total'] ?? 0);
}

function getNotifications($conn, $recipientType, $recipientId, $limit = 20, $unreadOnly = false, $offset = 0){
    $recipientType = validEnum($recipientType, ['Admin','Partner']);
    $recipientId = validInt($recipientId);
    $limit = max(1, min((int)$limit, 100));
    $offset = max(0, (int)$offset);
    if($recipientType === '' || !$recipientId) return [];
    $query = "SELECT id,title,message,type,target_url,is_read,read_at,created_at FROM notifications WHERE recipient_type=? AND recipient_id=?";
    if($unreadOnly) $query .= " AND is_read=0";
    $query .= " ORDER BY created_at DESC, id DESC LIMIT ?,?";
    $stmt = $conn->prepare($query);
    if(!$stmt) return [];
    $stmt->bind_param('siii', $recipientType, $recipientId, $offset, $limit);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

function notificationTimeAgo($dateTime){
    $timestamp = strtotime((string)$dateTime);
    if(!$timestamp) return '';
    $seconds = max(0, time() - $timestamp);
    if($seconds < 60) return 'Just now';
    if($seconds < 3600) return floor($seconds / 60).'m ago';
    if($seconds < 86400) return floor($seconds / 3600).'h ago';
    if($seconds < 604800) return floor($seconds / 86400).'d ago';
    return date('d M Y', $timestamp);
}

function markNotificationRead($conn, $notificationId, $recipientType, $recipientId){
    $notificationId = validInt($notificationId);
    $recipientType = validEnum($recipientType, ['Admin','Partner']);
    $recipientId = validInt($recipientId);
    if(!$notificationId || $recipientType === '' || !$recipientId) return false;
    $stmt = $conn->prepare("UPDATE notifications SET is_read=1,read_at=COALESCE(read_at,NOW()) WHERE id=? AND recipient_type=? AND recipient_id=?");
    if(!$stmt) return false;
    $stmt->bind_param('isi', $notificationId, $recipientType, $recipientId);
    return $stmt->execute();
}

function markAllNotificationsRead($conn, $recipientType, $recipientId){
    $recipientType = validEnum($recipientType, ['Admin','Partner']);
    $recipientId = validInt($recipientId);
    if($recipientType === '' || !$recipientId) return false;
    $stmt = $conn->prepare("UPDATE notifications SET is_read=1,read_at=NOW() WHERE recipient_type=? AND recipient_id=? AND is_read=0");
    if(!$stmt) return false;
    $stmt->bind_param('si', $recipientType, $recipientId);
    return $stmt->execute();
}

function deleteNotification($conn, $notificationId, $recipientType, $recipientId){
    $notificationId = validInt($notificationId);
    $recipientType = validEnum($recipientType, ['Admin','Partner']);
    $recipientId = validInt($recipientId);
    if(!$notificationId || $recipientType === '' || !$recipientId) return false;
    $stmt = $conn->prepare("DELETE FROM notifications WHERE id=? AND recipient_type=? AND recipient_id=?");
    if(!$stmt) return false;
    $stmt->bind_param('isi', $notificationId, $recipientType, $recipientId);
    return $stmt->execute();
}

function loginHistoryStart($conn, $userId, $userName, $userType, $status){
    $ip=clientIp(); $device=clientDevice(); $browser=clientBrowser();
    $stmt = $conn->prepare("INSERT INTO login_history (user_id,user_name,user_type,login_time,ip_address,device,browser,status) VALUES (?,?,?,NOW(),?,?,?,?)");
    $stmt->bind_param('issssss', $userId, $userName, $userType, $ip, $device, $browser, $status);
    $stmt->execute();
    return (int)$conn->insert_id;
}

function loginHistoryEnd($conn){
    $historyId = isset($_SESSION['login_history_id']) ? (int)$_SESSION['login_history_id'] : 0;
    if($historyId > 0){
        $stmt = $conn->prepare("UPDATE login_history SET logout_time=NOW() WHERE id=? AND logout_time IS NULL");
        $stmt->bind_param('i', $historyId);
        $stmt->execute();
    }
}

function destroySecureSession(){
    $_SESSION = [];
    if(ini_get('session.use_cookies')){
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time()-42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
}

function secureUpload(array $file, $targetDirectory, &$error){
    $error = '';
    if(($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK){ $error='Please select a valid file.'; return false; }
    if(($file['size'] ?? 0) <= 0 || $file['size'] > 5*1024*1024){ $error='File size must not exceed 5 MB.'; return false; }
    $allowed = ['application/pdf'=>'pdf','image/jpeg'=>'jpg','image/png'=>'png'];
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    if(!isset($allowed[$mime])){ $error='Only PDF, JPG, JPEG and PNG files are allowed.'; return false; }
    $extension = $allowed[$mime];
    $name = bin2hex(random_bytes(20)).'.'.$extension;
    if(!is_dir($targetDirectory) && !mkdir($targetDirectory, 0755, true)){ $error='Upload directory is unavailable.'; return false; }
    $target = rtrim($targetDirectory, '/\\').DIRECTORY_SEPARATOR.$name;
    if(!move_uploaded_file($file['tmp_name'], $target)){ $error='The file could not be uploaded.'; return false; }
    return ['name'=>$name,'path'=>$target,'mime'=>$mime,'original'=>cleanInput($file['name'] ?? '',255)];
}

securityHeaders();
