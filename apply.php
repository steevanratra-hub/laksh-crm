<?php
$pageTitle = "Apply for a Loan | Laksh India Loan Services";
$pageDescription = "Submit a secure loan enquiry for personal, business, home, car, education, mortgage, LAP or gold loan assistance.";
include "includes/website-header.php";
?>
<main>
    <section class="page-hero">
        <div class="container apply-grid">
            <div data-reveal>
                <span class="eyebrow">Loan application</span>
                <h1>Share your loan requirement securely.</h1>
                <p>Fill in your details and our team will review your profile, understand your requirement and call you for the next step.</p>
                <div class="info-list">
                    <div><span>Response</span><strong>Quick advisor callback during business hours</strong></div>
                    <div><span>Security</span><strong>Your details are handled only for loan assistance</strong></div>
                    <div><span>Guidance</span><strong>Eligibility, processing fee and document checklist support</strong></div>
                </div>
            </div>

            <form class="form-card" action="submit-apply.php" method="POST" data-reveal>
                <div class="form-grid">
                    <div class="form-group"><label for="customer_name">Customer Name</label><input type="text" id="customer_name" name="customer_name" class="form-control" required></div>
                    <div class="form-group"><label for="mobile">Mobile Number</label><input type="text" id="mobile" name="mobile" class="form-control" required></div>
                    <div class="form-group"><label for="alternate_mobile">Alternate Mobile</label><input type="text" id="alternate_mobile" name="alternate_mobile" class="form-control"></div>
                    <div class="form-group"><label for="loan_type">Loan Type</label><select id="loan_type" name="loan_type" class="form-control" required><option value="">Select Loan Type</option><option>Personal Loan</option><option>Business Loan</option><option>Home Loan</option><option>Car Loan</option><option>Education Loan</option><option>Mortgage Loan</option><option>Loan Against Property</option><option>Gold Loan</option></select></div>
                    <div class="form-group"><label for="loan_amount">Loan Amount</label><input type="number" id="loan_amount" name="loan_amount" class="form-control" min="0" step="1"></div>
                    <div class="form-group"><label for="monthly_income">Monthly Income</label><input type="number" id="monthly_income" name="monthly_income" class="form-control" min="0" step="1"></div>
                    <div class="form-group"><label for="city">City</label><input type="text" id="city" name="city" class="form-control"></div>
                    <div class="form-group"><label for="state">State</label><input type="text" id="state" name="state" class="form-control"></div>
                </div>
                <div class="form-group"><label for="remarks">Requirement / Remarks</label><textarea id="remarks" name="remarks" class="form-control"></textarea></div>
                <button type="submit" class="btn btn-primary">Submit Application</button>
                <p class="form-note">Submitting this form does not guarantee approval. Final approval depends on lender policy and eligibility.</p>
            </form>
        </div>
    </section>
</main>
<?php include "includes/website-footer.php"; ?>
