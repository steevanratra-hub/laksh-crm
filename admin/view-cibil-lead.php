<?php

require_once "../config/config.php";
require_once "../config/auth.php";

include "../includes/header.php";

function ensureCibilLeadsTable($conn){
    $sql = "
        CREATE TABLE IF NOT EXISTS cibil_leads (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT,
            name VARCHAR(150) NOT NULL,
            mobile VARCHAR(20) NOT NULL,
            email VARCHAR(190) NOT NULL,
            status ENUM('New','Contacted','Lead') NOT NULL DEFAULT 'New',
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY idx_cibil_leads_status (status),
            KEY idx_cibil_leads_created_at (created_at),
            KEY idx_cibil_leads_mobile (mobile),
            KEY idx_cibil_leads_email (email)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ";

    return $conn->query($sql);
}

ensureCibilLeadsTable($conn);

if(!isset($_GET["id"]) || !ctype_digit($_GET["id"])){
    header("Location: cibil-leads.php");
    exit();
}

$id = (int)$_GET["id"];
$allowedStatuses = array("New", "Contacted", "Lead");
$error = "";

if($_SERVER["REQUEST_METHOD"] === "POST"){
    $newStatus = isset($_POST["status"]) ? trim($_POST["status"]) : "";

    if(in_array($newStatus, $allowedStatuses, true)){
        $update = $conn->prepare("UPDATE cibil_leads SET status=? WHERE id=?");
        if($update){
            $update->bind_param("si", $newStatus, $id);
            $update->execute();
            $update->close();
            header("Location: view-cibil-lead.php?id=".$id."&updated=1");
            exit();
        }else{
            $error = "Unable to update status right now.";
        }
    }else{
        $error = "Invalid status selected.";
    }
}

$stmt = $conn->prepare("SELECT id, name, mobile, email, status, created_at FROM cibil_leads WHERE id=? LIMIT 1");
if(!$stmt){
    die("Unable to load CIBIL lead.");
}

$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows === 0){
    $stmt->close();
    header("Location: cibil-leads.php");
    exit();
}

$row = $result->fetch_assoc();
$stmt->close();
$statusClass = "status-".strtolower($row["status"]);
?>

<div class="wrapper">

<?php include "../includes/sidebar.php"; ?>

<div class="main">

<?php include "../includes/topbar.php"; ?>

<div class="content">

<div class="cibil-view-header">
    <div>
        <h2>View CIBIL Lead</h2>
        <p>Review submitted details and update lead status.</p>
    </div>
    <a href="cibil-leads.php" class="btn-back">Back</a>
</div>

<?php if(isset($_GET["updated"])){ ?>
<div class="success-alert">Status updated successfully.</div>
<?php } ?>

<?php if($error !== ""){ ?>
<div class="error-alert"><?= htmlspecialchars($error); ?></div>
<?php } ?>

<div class="cibil-view-grid">
    <div class="cibil-detail-card">
        <div class="detail-avatar"><?= htmlspecialchars(strtoupper(substr($row["name"], 0, 1))); ?></div>
        <h3><?= htmlspecialchars($row["name"]); ?></h3>
        <span class="badge <?= htmlspecialchars($statusClass); ?>"><?= htmlspecialchars($row["status"]); ?></span>
    </div>

    <div class="cibil-detail-card wide">
        <table class="table detail-table">
            <tr>
                <th width="220">Name</th>
                <td><?= htmlspecialchars($row["name"]); ?></td>
            </tr>
            <tr>
                <th>Mobile</th>
                <td><?= htmlspecialchars($row["mobile"]); ?></td>
            </tr>
            <tr>
                <th>Email</th>
                <td><?= htmlspecialchars($row["email"]); ?></td>
            </tr>
            <tr>
                <th>Status</th>
                <td><span class="badge <?= htmlspecialchars($statusClass); ?>"><?= htmlspecialchars($row["status"]); ?></span></td>
            </tr>
            <tr>
                <th>Created Date</th>
                <td><?= date("d M Y h:i A", strtotime($row["created_at"])); ?></td>
            </tr>
        </table>

        <form method="POST" class="status-update-form">
            <div class="form-group">
                <label for="status">Change Status</label>
                <select name="status" id="status" class="form-control" required>
                    <?php foreach($allowedStatuses as $status){ ?>
                    <option value="<?= htmlspecialchars($status); ?>" <?= $row["status"] === $status ? "selected" : ""; ?>><?= htmlspecialchars($status); ?></option>
                    <?php } ?>
                </select>
            </div>
            <button type="submit" class="btn">Update Status</button>
            <a href="cibil-leads.php" class="btn-sm view">Back</a>
        </form>
    </div>
</div>

</div>
</div>
</div>

<style>
.cibil-view-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:20px;
    margin-bottom:22px;
}
.cibil-view-header p{
    margin-top:6px;
    color:#64748b;
}
.success-alert,
.error-alert{
    padding:15px;
    border-radius:8px;
    margin-bottom:20px;
    font-weight:700;
}
.success-alert{
    background:#d1fae5;
    color:#065f46;
}
.error-alert{
    background:#fee2e2;
    color:#991b1b;
}
.cibil-view-grid{
    display:grid;
    grid-template-columns:280px 1fr;
    gap:22px;
    align-items:start;
}
.cibil-detail-card{
    background:#fff;
    border-radius:16px;
    padding:28px;
    box-shadow:0 8px 18px rgba(0,0,0,.06);
}
.cibil-detail-card.wide{
    overflow-x:auto;
}
.detail-avatar{
    width:82px;
    height:82px;
    border-radius:50%;
    background:linear-gradient(135deg,#2563eb,#0ea5e9);
    color:#fff;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:34px;
    font-weight:800;
    margin-bottom:18px;
}
.cibil-detail-card h3{
    margin:0 0 14px;
    color:#111827;
}
.detail-table{
    box-shadow:none;
    border-radius:12px;
}
.detail-table th{
    background:#f8fafc;
    color:#334155;
}
.status-update-form{
    display:grid;
    grid-template-columns:1fr auto auto;
    gap:12px;
    align-items:end;
    margin-top:24px;
}
.badge.status-new{
    background:#f59e0b;
}
.badge.status-contacted{
    background:#0ea5e9;
}
.badge.status-lead{
    background:#16a34a;
}
@media(max-width:900px){
    .cibil-view-header,
    .cibil-view-grid{
        grid-template-columns:1fr;
        align-items:flex-start;
    }
    .cibil-view-header{
        flex-direction:column;
    }
    .status-update-form{
        grid-template-columns:1fr;
    }
}
</style>

<?php include "../includes/footer.php"; ?>
