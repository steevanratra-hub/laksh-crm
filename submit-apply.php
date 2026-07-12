<?php
require_once "config/config.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: apply.php");
    exit();
}

$customer_name = trim($_POST['customer_name']);
$mobile = trim($_POST['mobile']);
$alternate_mobile = trim($_POST['alternate_mobile']);
$loan_type = trim($_POST['loan_type']);
$loan_amount = floatval($_POST['loan_amount']);
$monthly_income = floatval($_POST['monthly_income']);
$city = trim($_POST['city']);
$state = trim($_POST['state']);
$remarks = trim($_POST['remarks']);

$sql = "INSERT INTO leads
(customer_name, mobile, alternate_mobile, loan_type, loan_amount, monthly_income, city, state, remarks)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($conn, $sql);
if (!$stmt) { die("Unable to process your application right now."); }

mysqli_stmt_bind_param($stmt, "ssssddsss", $customer_name, $mobile, $alternate_mobile, $loan_type, $loan_amount, $monthly_income, $city, $state, $remarks);
$saved = mysqli_stmt_execute($stmt);

$pageTitle = $saved ? "Application Submitted | Laksh India" : "Application Issue | Laksh India";
$pageDescription = "Loan application submission status for Laksh India Loan Services.";
include "includes/website-header.php";
?>
<main>
    <section class="page-hero">
        <div class="container">
            <div class="form-card" style="max-width:760px;margin:auto;text-align:center;" data-reveal>
                <?php if($saved){ ?>
                    <span class="icon-box" style="margin:0 auto 18px;"><i class="fa-solid fa-check"></i></span>
                    <span class="eyebrow">Application received</span>
                    <h1>Thank you, <?= htmlspecialchars($customer_name); ?>.</h1>
                    <p class="lead-text" style="margin:18px auto 0;">Your loan application has been submitted successfully. Our team will review your details and contact you shortly.</p>
                    <div class="hero-actions" style="justify-content:center;"><a class="btn btn-primary" href="index.php">Back to Home</a><a class="btn btn-secondary" href="apply.php">Submit Another</a></div>
                <?php }else{ ?>
                    <span class="eyebrow">Submission issue</span>
                    <h1>We could not submit your application.</h1>
                    <p class="lead-text" style="margin:18px auto 0;">Please try again in a moment or contact Laksh India for assistance.</p>
                    <div class="hero-actions" style="justify-content:center;"><a class="btn btn-primary" href="apply.php">Try Again</a><a class="btn btn-secondary" href="contact.php">Contact Us</a></div>
                <?php } ?>
            </div>
        </div>
    </section>
</main>
<?php include "includes/website-footer.php"; ?>
