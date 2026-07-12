<?php

require_once "../config/config.php";
require_once "../config/auth.php";

if(isset($_GET['id'])){

    $id = intval($_GET['id']);

    // Pehle document ki details nikalo
    $stmt = $conn->prepare("SELECT * FROM documents WHERE id=?");
    $stmt->bind_param("i",$id);
    $stmt->execute();

    $document = $stmt->get_result()->fetch_assoc();

    if($document){

        $folder = strtolower($document['document_type']);

        $filePath = "../uploads/".$folder."/".$document['file_name'];

        // File delete karo
        if(file_exists($filePath)){
            unlink($filePath);
        }

        // Database record delete karo
        $delete = $conn->prepare("DELETE FROM documents WHERE id=?");
        $delete->bind_param("i",$id);
        $delete->execute();

    }

}

header("Location: view-documents.php?deleted=1");
exit();

?>