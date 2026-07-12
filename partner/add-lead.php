<?php
require_once "auth.php";
require_once "../config/config.php";
include "../includes/header.php";
?>
<div class="wrapper">
<?php include "../includes/sidebar-partner.php"; ?>
<div class="main">
<?php include "../includes/topbar-partner.php"; ?>
<main class="content partner-add-lead-page">
    <div class="page-title-row partner-lead-title-row">
        <div>
            <span class="eyebrow-label"><i class="fa-solid fa-user-plus"></i> Lead Management</span>
            <h2>Add New Lead</h2>
            <p>Submit customer details to begin the loan eligibility process.</p>
        </div>
        <a href="all-leads.php" class="partner-cancel-btn partner-lead-back"><i class="fa-solid fa-arrow-left"></i> My Leads</a>
    </div>

    <div class="partner-lead-layout">
        <form action="save-lead.php" method="POST" class="lead-form-card partner-lead-form">
            <div class="form-section-heading">
                <span><i class="fa-regular fa-user"></i></span>
                <div><h3>Customer Information</h3><p>Enter accurate contact and location details for the customer.</p></div>
            </div>
            <div class="form-grid">
                <div class="form-group"><label for="customer_name">Customer Name <em>*</em></label><input id="customer_name" type="text" name="customer_name" class="form-control" placeholder="Enter full name" required></div>
                <div class="form-group"><label for="mobile">Mobile Number <em>*</em></label><input id="mobile" type="text" name="mobile" class="form-control" inputmode="numeric" placeholder="Enter 10-digit mobile number" required></div>
                <div class="form-group"><label for="alternate_mobile">Alternate Mobile <small>(Optional)</small></label><input id="alternate_mobile" type="text" name="alternate_mobile" class="form-control" inputmode="numeric" placeholder="Enter alternate number"></div>
                <div class="form-group"><label for="city">City</label><input id="city" type="text" name="city" class="form-control" placeholder="Enter city"></div>
                <div class="form-group"><label for="state">State</label><input id="state" type="text" name="state" class="form-control" placeholder="Enter state"></div>
            </div>

            <div class="partner-lead-divider"><span>Loan Requirement</span></div>
            <div class="form-grid">
                <div class="form-group"><label for="loan_type">Loan Type</label><select id="loan_type" name="loan_type" class="form-control"><option>Personal Loan</option><option>Home Loan</option><option>Business Loan</option><option>Car Loan</option><option>Education Loan</option></select></div>
                <div class="form-group"><label for="loan_amount">Loan Amount</label><div class="field-with-icon"><i class="fa-solid fa-indian-rupee-sign"></i><input id="loan_amount" type="number" name="loan_amount" class="form-control" min="0" placeholder="Enter required amount"></div></div>
                <div class="form-group"><label for="monthly_income">Monthly Income</label><div class="field-with-icon"><i class="fa-solid fa-indian-rupee-sign"></i><input id="monthly_income" type="number" name="monthly_income" class="form-control" min="0" placeholder="Enter monthly income"></div></div>
                <div class="form-group partner-lead-remarks"><label for="remarks">Remarks <small>(Optional)</small></label><textarea id="remarks" name="remarks" class="form-control" placeholder="Add any useful information about this lead"></textarea></div>
            </div>
            <input type="hidden" name="status" value="New">
            <div class="partner-lead-form-footer"><div><i class="fa-solid fa-circle-info"></i><span>New leads are submitted with <strong>New</strong> status.</span></div><button class="btn partner-submit-lead" type="submit"><i class="fa-solid fa-paper-plane"></i> Submit Lead</button></div>
        </form>

        <aside class="partner-lead-aside">
            <section class="partner-lead-help-card">
                <span class="partner-lead-help-icon"><i class="fa-solid fa-shield-halved"></i></span>
                <h3>Before you submit</h3>
                <p>Accurate lead details help the team process applications faster.</p>
                <ul><li><i class="fa-solid fa-check"></i> Confirm the mobile number</li><li><i class="fa-solid fa-check"></i> Choose the correct loan type</li><li><i class="fa-solid fa-check"></i> Add income and loan amount when known</li></ul>
            </section>
            <section class="partner-lead-status-card"><span><i class="fa-solid fa-bolt"></i> Quick processing</span><p>Your lead will appear in <strong>My Leads</strong> immediately after submission.</p></section>
        </aside>
    </div>
</main>
</div>
</div>
<?php include "../includes/footer.php"; ?>
