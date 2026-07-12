<?php

require_once "../config/config.php";
require_once "../config/auth.php";

$loanTypes = array(
    "Personal Loan",
    "Home Loan",
    "Business Loan",
    "Car Loan",
    "Education Loan",
    "Mortgage Loan",
    "Gold Loan",
    "LAP"
);

$statusOptions = array(
    "New",
    "Contacted",
    "Documents Pending",
    "Bank Processing",
    "Approved",
    "Rejected",
    "Disbursed"
);

$partnersStmt = $conn->prepare("
SELECT id, partner_name
FROM partners
WHERE status='Active'
ORDER BY partner_name ASC
");
$partnersStmt->execute();
$partners = $partnersStmt->get_result();

include "../includes/header.php";

?>
<div class="wrapper">

<?php include "../includes/sidebar.php"; ?>

<div class="main">

<?php include "../includes/topbar.php"; ?>

<div class="content">

<div class="page-title-row">
    <h2>Add New Lead</h2>
</div>

<form action="save-lead.php" method="POST" class="lead-form-card">
    <div class="form-grid">
        <div class="form-group">
            <label>Customer Name</label>
            <input type="text" name="customer_name" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Mobile Number</label>
            <input type="text" name="mobile" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Alternate Mobile</label>
            <input type="text" name="alternate_mobile" class="form-control">
        </div>

        <div class="form-group">
            <label>Loan Type</label>
            <select name="loan_type" id="loanType" class="form-control" required>
                <?php foreach($loanTypes as $loanType){ ?>
                    <option value="<?= htmlspecialchars($loanType); ?>"><?= htmlspecialchars($loanType); ?></option>
                <?php } ?>
            </select>
        </div>

        <div class="form-group">
            <label>Loan Amount</label>
            <input type="number" step="0.01" min="0" name="loan_amount" class="form-control">
        </div>

        <div class="form-group">
            <label>Monthly Income</label>
            <input type="number" step="0.01" min="0" name="monthly_income" class="form-control">
        </div>

        <div class="form-group">
            <label>Assign Partner</label>
            <select name="partner_id" class="form-control">
                <option value="">Select Partner</option>
                <?php while($partner = $partners->fetch_assoc()){ ?>
                    <option value="<?= (int)$partner['id']; ?>"><?= htmlspecialchars($partner['partner_name']); ?></option>
                <?php } ?>
            </select>
        </div>

        <div class="form-group">
            <label>City</label>
            <input type="text" name="city" class="form-control">
        </div>

        <div class="form-group">
            <label>State</label>
            <input type="text" name="state" class="form-control">
        </div>

        <div class="form-group">
            <label>Lead Status</label>
            <select name="status" class="form-control">
                <?php foreach($statusOptions as $status){ ?>
                    <option value="<?= htmlspecialchars($status); ?>"><?= htmlspecialchars($status); ?></option>
                <?php } ?>
            </select>
        </div>
    </div>

    <div class="form-group">
        <label>Remarks</label>
        <textarea name="remarks" class="form-control" rows="4"></textarea>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn">Save Lead</button>
        <button type="reset" class="btn reset-btn">Reset</button>
    </div>
</form>

</div>

</div>

</div>

<style>
.page-title-row{
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:15px;
    margin-bottom:20px;
}

.lead-form-card{
    background:#fff;
    border-radius:12px;
    padding:24px;
    box-shadow:0 8px 22px rgba(0,0,0,.08);
}

.form-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(240px,1fr));
    gap:18px;
}

textarea.form-control{
    min-height:110px;
    resize:vertical;
}

.form-actions{
    display:flex;
    gap:10px;
}

.reset-btn{
    background:#64748b;
}
</style>

<?php include "../includes/footer.php"; ?>
