<?php

function bankEsc($value){
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

function bankStatusClass($status){
    return strtolower($status) == "active" ? "approved" : "rejected";
}

function bankLoanNames(){
    return array(
        "Personal Loan",
        "Home Loan",
        "Business Loan",
        "Car Loan",
        "Education Loan",
        "Mortgage Loan",
        "Gold Loan",
        "LAP"
    );
}

function bankBindParams($stmt, $types, $params){
    if($types == "" || empty($params)){
        return;
    }

    $bind = array($types);
    foreach($params as $key => $value){
        $bind[] = &$params[$key];
    }

    call_user_func_array(array($stmt, "bind_param"), $bind);
}

function bankMoney($amount){
    return number_format((float)$amount, 2);
}

function bankLogoUrl($logo){
    if($logo == ""){
        return "";
    }

    return "../uploads/banks/".rawurlencode($logo);
}

function bankDeleteLogo($logo){
    if($logo == ""){
        return;
    }

    $file = "../uploads/banks/".basename($logo);
    if(is_file($file)){
        unlink($file);
    }
}

function bankUploadLogo($file, $currentLogo, &$error){
    if(!isset($file) || !isset($file['error']) || $file['error'] == UPLOAD_ERR_NO_FILE){
        return $currentLogo;
    }

    if($file['error'] != UPLOAD_ERR_OK){
        $error = "Bank logo upload failed.";
        return false;
    }

    if($file['size'] > (2 * 1024 * 1024)){
        $error = "Bank logo must be below 2 MB.";
        return false;
    }

    $allowed = array("image/jpeg"=>"jpg", "image/png"=>"png");
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    if(!isset($allowed[$mime])){
        $error = "Only JPG and PNG bank logos are allowed.";
        return false;
    }
    $extension=$allowed[$mime];

    $uploadDir = "../uploads/banks/";
    if(!is_dir($uploadDir) && !mkdir($uploadDir, 0777, true)){
        $error = "Bank logo upload folder could not be created.";
        return false;
    }

    if(!is_file($uploadDir."index.php")){
        file_put_contents($uploadDir."index.php", "<?php\nhttp_response_code(403);\nexit(\"Access denied.\");\n?>");
    }

    $newName = bin2hex(random_bytes(20)).".".$extension;

    if(!move_uploaded_file($file['tmp_name'], $uploadDir.$newName)){
        $error = "Bank logo could not be saved.";
        return false;
    }

    if($currentLogo != ""){
        bankDeleteLogo($currentLogo);
    }

    return $newName;
}

function bankPagination($totalRows, $perPage, $page){
    $totalPages = max(1, (int)ceil($totalRows / $perPage));
    $page = max(1, min($page, $totalPages));
    $offset = ($page - 1) * $perPage;

    return array($totalPages, $page, $offset);
}

function bankBuildQueryString($extra){
    $params = $_GET;

    foreach($extra as $key => $value){
        if($value === null){
            unset($params[$key]);
        }else{
            $params[$key] = $value;
        }
    }

    return http_build_query($params);
}

function bankValidStatus($status){
    return in_array($status, array("Active", "Inactive")) ? $status : "Active";
}

function bankValidCibil($value){
    return in_array($value, array("Yes", "No")) ? $value : "Yes";
}

function bankCodeBase($value, $fallback){
    $code = strtoupper(trim((string)$value));
    $code = preg_replace("/[^A-Z0-9]+/", "_", $code);
    $code = trim($code, "_");

    if($code == ""){
        $code = strtoupper($fallback);
    }

    return substr($code, 0, 50);
}

function bankGenerateUniqueCode($conn, $table, $column, $baseCode){
    $allowed = array(
        "banks" => array("bank_code"),
        "bank_loan_products" => array("loan_code")
    );

    if(!isset($allowed[$table]) || !in_array($column, $allowed[$table])){
        die("Invalid code generator request.");
    }

    $baseCode = bankCodeBase($baseCode, "CODE");
    $candidate = $baseCode;
    $counter = 1;

    while(true){
        $stmt = $conn->prepare("SELECT id FROM ".$table." WHERE ".$column."=? LIMIT 1");
        $stmt->bind_param("s", $candidate);
        $stmt->execute();

        if($stmt->get_result()->num_rows == 0){
            return $candidate;
        }

        $counter++;
        $suffix = "_".$counter;
        $candidate = substr($baseCode, 0, 50 - strlen($suffix)).$suffix;
    }
}

function bankGetLeadCountForBank($conn, $bank_id, $status = ""){
    if($status != ""){
        $stmt = $conn->prepare("
        SELECT COUNT(*) AS total
        FROM leads
        WHERE (bank_id=? OR bank_product_id IN (SELECT id FROM bank_loan_products WHERE bank_id=?))
        AND status=?
        ");
        $stmt->bind_param("iis", $bank_id, $bank_id, $status);
    }else{
        $stmt = $conn->prepare("
        SELECT COUNT(*) AS total
        FROM leads
        WHERE bank_id=? OR bank_product_id IN (SELECT id FROM bank_loan_products WHERE bank_id=?)
        ");
        $stmt->bind_param("ii", $bank_id, $bank_id);
    }

    $stmt->execute();
    return (int)$stmt->get_result()->fetch_assoc()['total'];
}

?>
