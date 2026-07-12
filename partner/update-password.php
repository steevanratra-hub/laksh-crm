<?php

require_once("auth.php");

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $partner_id = $_SESSION['partner_id'];

    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // New & Confirm Password Match
    if($new_password != $confirm_password){

        header("Location: change-password.php?mismatch=1");
        exit;

    }
    if(passwordValidationError($new_password)!==''){
        header("Location: change-password.php?weak=1"); exit;
    }

    // Get Current Password
    $stmt = $conn->prepare("
        SELECT password
        FROM partners
        WHERE id=?
        LIMIT 1
    ");

    $stmt->bind_param("i",$partner_id);
    $stmt->execute();

    $result = $stmt->get_result();
    $partner = $result->fetch_assoc();

    // Verify Current Password
    if(!password_verify($current_password,$partner['password'])){

        header("Location: change-password.php?error=1");
        exit;

    }

    // Hash New Password
    $hash = password_hash($new_password,PASSWORD_DEFAULT);

    $update = $conn->prepare("
        UPDATE partners
        SET password=?
        WHERE id=?
    ");

    $update->bind_param(
        "si",
        $hash,
        $partner_id
    );

    if($update->execute()){

        activityLog($conn,'Password Changed','Profile');

        header("Location: change-password.php?success=1");
        exit;

    }else{

        die("Update Failed : ".$update->error);

    }

}else{

    header("Location: change-password.php");
    exit;

}

?>
