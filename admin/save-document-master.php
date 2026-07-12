<?php

require_once "../config/config.php";
require_once "../config/auth.php";

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

$document_code = strtoupper(trim($_POST['document_code']));
$document_name = trim($_POST['document_name']);
$is_required = (int)$_POST['is_required'];
$status = trim($_POST['status']);
$sort_order = (int)$_POST['sort_order'];

if(
    $document_code=="" ||
    $document_name==""
){

    header("Location: document-master.php");
    exit;

}

/* ===========================
   Duplicate Code Check
=========================== */

if($id==0){

$stmt=$conn->prepare("
SELECT id
FROM documents_master
WHERE document_code=?
LIMIT 1
");

$stmt->bind_param(
"s",
$document_code
);

}else{

$stmt=$conn->prepare("
SELECT id
FROM documents_master
WHERE document_code=?
AND id!=?
LIMIT 1
");

$stmt->bind_param(
"si",
$document_code,
$id
);

}

$stmt->execute();

$check=$stmt->get_result();

if($check->num_rows){

die("Document Code already exists.");

}

/* ===========================
   Duplicate Name Check
=========================== */

if($id==0){

$stmt=$conn->prepare("
SELECT id
FROM documents_master
WHERE document_name=?
LIMIT 1
");

$stmt->bind_param(
"s",
$document_name
);

}else{

$stmt=$conn->prepare("
SELECT id
FROM documents_master
WHERE document_name=?
AND id!=?
LIMIT 1
");

$stmt->bind_param(
"si",
$document_name,
$id
);

}

$stmt->execute();

$check=$stmt->get_result();

if($check->num_rows){

die("Document Name already exists.");

}
/* ===========================
   SAVE
=========================== */

if($id==0){

$stmt=$conn->prepare("
INSERT INTO documents_master
(
document_code,
document_name,
is_required,
status,
sort_order
)
VALUES
(
?,
?,
?,
?,
?
)
");

$stmt->bind_param(
"ssisi",
$document_code,
$document_name,
$is_required,
$status,
$sort_order
);

$stmt->execute();

header("Location: document-master.php?success=1");
exit;

}

/* ===========================
   UPDATE
=========================== */

$stmt=$conn->prepare("
UPDATE documents_master
SET
document_code=?,
document_name=?,
is_required=?,
status=?,
sort_order=?
WHERE id=?
");

$stmt->bind_param(
"ssisii",
$document_code,
$document_name,
$is_required,
$status,
$sort_order,
$id
);

$stmt->execute();

header("Location: document-master.php?updated=1");
exit;

?>