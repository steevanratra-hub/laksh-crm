<?php
require_once "../config/config.php";
require_once "../config/auth.php";

if(isset($_GET['id']) && (int)$_GET['id'] > 0){
    header("Location: verify-document.php?id=".(int)$_GET['id']."&action=reject");
    exit();
}

header("Location: view-documents.php");
exit();

?>
