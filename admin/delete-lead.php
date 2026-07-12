<?php

require_once "../config/config.php";
require_once "../config/auth.php";

if (!isset($_GET['id'])) {
    header("Location: all-leads.php");
    exit();
}

$id = intval($_GET['id']);

$stmt = $conn->prepare("DELETE FROM leads WHERE id=?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    activityLog($conn,'Delete Lead','Leads','Lead #'.$id);
    header("Location: all-leads.php?deleted=1");
    exit();
} else {
    echo "Error deleting lead.";
}
