<?php
require_once "config/config.php";

function ensureCibilLeadsTable($conn){
    $sql = "
        CREATE TABLE IF NOT EXISTS cibil_leads (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT,
            name VARCHAR(150) NOT NULL,
            mobile VARCHAR(20) NOT NULL,
            email VARCHAR(190) NOT NULL,
            status ENUM('New','Contacted','Lead') NOT NULL DEFAULT 'New',
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY idx_cibil_leads_status (status),
            KEY idx_cibil_leads_created_at (created_at),
            KEY idx_cibil_leads_mobile (mobile),
            KEY idx_cibil_leads_email (email)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ";

    return $conn->query($sql);
}

function redirectToCibilForm($error){
    header("Location: check-cibil.php?error=".urlencode($error));
    exit();
}

if($_SERVER["REQUEST_METHOD"] !== "POST"){
    header("Location: check-cibil.php");
    exit();
}

$name = isset($_POST["name"]) ? trim($_POST["name"]) : "";
$mobile = isset($_POST["mobile"]) ? preg_replace("/\D+/", "", trim($_POST["mobile"])) : "";
$email = isset($_POST["email"]) ? trim($_POST["email"]) : "";

if($name === "" || $mobile === "" || $email === ""){
    redirectToCibilForm("required");
}

if(strlen($name) > 150){
    redirectToCibilForm("required");
}

if(!preg_match("/^[6-9][0-9]{9}$/", $mobile)){
    redirectToCibilForm("mobile");
}

if(strlen($email) > 190){
    redirectToCibilForm("email");
}

if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
    redirectToCibilForm("email");
}

if(!ensureCibilLeadsTable($conn)){
    redirectToCibilForm("save");
}

$status = "New";
$stmt = $conn->prepare("INSERT INTO cibil_leads (name, mobile, email, status) VALUES (?, ?, ?, ?)");
if(!$stmt){
    redirectToCibilForm("save");
}

$stmt->bind_param("ssss", $name, $mobile, $email, $status);
if(!$stmt->execute()){
    redirectToCibilForm("save");
}

$stmt->close();
addNotificationForAllAdmins($conn,'CIBIL Request','New CIBIL request received from '.cleanInput($name,150).'.','info','cibil-leads.php');

header("Location: https://myscore.cibil.com/CreditView/enrollShort_new.page?enterprise=CIBIL&offer=FACRA");
exit();
