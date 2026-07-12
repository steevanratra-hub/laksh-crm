<?php

require_once "../config/config.php";
require_once "../config/auth.php";

// CSV Headers
header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="leads_'.date('Y-m-d_H-i-s').'.csv"');

echo "\xEF\xBB\xBF"; // UTF-8 BOM

$output = fopen("php://output", "w");

// Header Row
fputcsv($output, [
    "ID",
    "Customer Name",
    "Mobile",
    "Alternate Mobile",
    "Loan Type",
    "Loan Amount",
    "Monthly Income",
    "City",
    "State",
    "Status",
    "Created At"
]);

$search = cleanInput($_GET['search'] ?? '',150);
$status = validEnum($_GET['status'] ?? '',array('New','Contacted','Documents Pending','Bank Processing','Approved','Rejected','Disbursed'),'');

// SQL
$sql = "SELECT * FROM leads";
$where = [];
$types=''; $params=[];

if ($search != "") {
    $where[] = "(customer_name LIKE ? OR mobile LIKE ? OR alternate_mobile LIKE ?)";
    $like='%'.$search.'%'; $types.='sss'; array_push($params,$like,$like,$like);
}

if ($status != "") {
    $where[] = "status=?"; $types.='s'; $params[]=$status;
}

if (!empty($where)) {
    $sql .= " WHERE " . implode(" AND ", $where);
}

$sql .= " ORDER BY id DESC";

$stmt=$conn->prepare($sql); if($params) $stmt->bind_param($types,...$params); $stmt->execute(); $result=$stmt->get_result();

// Export Data
while ($row = $result->fetch_assoc()) {

    fputcsv($output, [
        $row['id'],
        $row['customer_name'],
        $row['mobile'],
        $row['alternate_mobile'],
        $row['loan_type'],
        $row['loan_amount'],
        $row['monthly_income'],
        $row['city'],
        $row['state'],
        $row['status'],
        $row['created_at']
    ]);
}

fclose($output);
exit;
