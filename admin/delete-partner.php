<?php

require_once "../config/config.php";
require_once "../config/auth.php";

if(isset($_GET['id'])){

    $id = intval($_GET['id']);

    $stmt = $conn->prepare("DELETE FROM partners WHERE id=?");

    $stmt->bind_param("i",$id);

    $stmt->execute();

}

header("Location: all-partners.php?deleted=1");
exit();

?>