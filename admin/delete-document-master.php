<?php

require_once "../config/config.php";
require_once "../config/auth.php";

if(!isset($_GET['id'])){

    header("Location: document-master.php");
    exit;

}

$id=(int)$_GET['id'];

/* ===========================
   Check Document Exists
=========================== */

$stmt=$conn->prepare("
SELECT id
FROM documents_master
WHERE id=?
LIMIT 1
");

$stmt->bind_param(
"i",
$id
);

$stmt->execute();

$result=$stmt->get_result();

if($result->num_rows==0){

    header("Location: document-master.php");
    exit;

}

/* ===========================
   Check Used In Lead Documents
=========================== */

$stmt=$conn->prepare("
SELECT id
FROM lead_documents
WHERE document_id=?
LIMIT 1
");

$stmt->bind_param(
"i",
$id
);

$stmt->execute();

$used=$stmt->get_result();

if($used->num_rows){

    die("
    <h2 style='font-family:Arial'>
    ❌ This document cannot be deleted because it is already linked with customer documents.
    </h2>

    <br>

    <a href='document-master.php'>
    ← Back
    </a>
    ");

}

/* ===========================
   Delete
=========================== */

$stmt=$conn->prepare("
DELETE
FROM documents_master
WHERE id=?
");

$stmt->bind_param(
"i",
$id);

$stmt->execute();

header("Location: document-master.php?deleted=1");
exit;

?>