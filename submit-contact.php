<?php
require_once "config/config.php";

if($_SERVER["REQUEST_METHOD"] != "POST"){
    header("Location: contact.php");
    exit();
}

$full_name = trim($_POST['full_name']);
$mobile = trim($_POST['mobile']);
$email = trim($_POST['email']);
$subject = trim($_POST['subject']);
$message = trim($_POST['message']);

if($full_name == "" || $mobile == "" || $message == ""){
    die("Please fill all required fields.");
}

$stmt = $conn->prepare("INSERT INTO contact_enquiries (full_name,mobile,email,subject,message) VALUES (?,?,?,?,?)");
$stmt->bind_param("sssss", $full_name, $mobile, $email, $subject, $message);
$saved = $stmt->execute();
if($saved){ addNotificationForAllAdmins($conn,'Contact Form Submitted','New contact enquiry received from '.cleanInput($full_name,150).'.','info','contact-enquiries.php'); }

$pageTitle = $saved ? "Enquiry Submitted | Laksh India" : "Enquiry Issue | Laksh India";
$pageDescription = "Contact enquiry submission status for Laksh India Loan Services.";
include "includes/website-header.php";
?>
<main>
    <section class="page-hero">
        <div class="container">
            <div class="form-card" style="max-width:760px;margin:auto;text-align:center;" data-reveal>
                <?php if($saved){ ?>
                    <span class="icon-box" style="margin:0 auto 18px;"><i class="fa-solid fa-check"></i></span>
                    <span class="eyebrow">Enquiry received</span>
                    <h1>Thank you, <?= htmlspecialchars($full_name); ?>.</h1>
                    <p class="lead-text" style="margin:18px auto 0;">Your enquiry has been submitted successfully. Our team will contact you shortly.</p>
                    <div class="hero-actions" style="justify-content:center;"><a class="btn btn-primary" href="index.php">Back to Home</a><a class="btn btn-secondary" href="contact.php">Send Another</a></div>
                <?php }else{ ?>
                    <span class="eyebrow">Submission issue</span>
                    <h1>We could not submit your enquiry.</h1>
                    <p class="lead-text" style="margin:18px auto 0;">Please try again after a moment.</p>
                    <div class="hero-actions" style="justify-content:center;"><a class="btn btn-primary" href="contact.php">Try Again</a></div>
                <?php } ?>
            </div>
        </div>
    </section>
</main>
<?php include "includes/website-footer.php"; ?>
