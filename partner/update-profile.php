<?php

require_once("auth.php");

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $partner_id = $_SESSION['partner_id'];

    $partner_name = trim($_POST['partner_name']);
    $mobile       = trim($_POST['mobile']);
    $email        = trim($_POST['email']);
    $city         = trim($_POST['city']);
    $state        = trim($_POST['state']);

    $stmt = $conn->prepare("
        UPDATE partners
        SET
            partner_name=?,
            mobile=?,
            email=?,
            city=?,
            state=?
        WHERE id=?
    ");

    $stmt->bind_param(
        "sssssi",
        $partner_name,
        $mobile,
        $email,
        $city,
        $state,
        $partner_id
    );

    if($stmt->execute()){

        // Topbar me updated name dikhane ke liye
        $_SESSION['partner_name'] = $partner_name;

        header("Location: my-profile.php?updated=1");
        exit;

    }else{

        die("Update Failed : ".$stmt->error);

    }

}else{

    header("Location: my-profile.php");
    exit;

}

?>