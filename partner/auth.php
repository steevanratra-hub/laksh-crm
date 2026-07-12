<?php

require_once("../config/config.php");

// Partner Login Check
if (!isset($_SESSION['partner_id'])) {
    header("Location: login.php?error=sessionexpired");
    exit;
}

if(isset($_SESSION['last_activity']) && time()-(int)$_SESSION['last_activity']>SESSION_IDLE_TIMEOUT){
    loginHistoryEnd($conn); destroySecureSession(); header('Location: login.php?error=sessionexpired'); exit;
}
$_SESSION['last_activity']=time();

$partner_id = $_SESSION['partner_id'];

// Verify Partner
$stmt = $conn->prepare("SELECT * FROM partners WHERE id=? AND status='Active' LIMIT 1");
$stmt->bind_param("i", $partner_id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {

    session_destroy();

    header("Location: login.php");

    exit;

}

$partner = $result->fetch_assoc();

$partner_name = $partner['partner_name'];
$partner_email = $partner['email'];
$_SESSION['user_role']='Partner';

?>
