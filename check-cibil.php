<?php
$pageTitle = "Check Your CIBIL Score";
$pageDescription = "Check your CIBIL score and understand your credit health before applying for a loan.";
include "includes/website-header.php";

$error = "";
if(isset($_GET["error"])){
    $errorKey = trim($_GET["error"]);
    $errorMessages = array(
        "required" => "Please fill all required fields.",
        "mobile" => "Please enter a valid 10 digit mobile number.",
        "email" => "Please enter a valid email address.",
        "save" => "We could not save your request right now. Please try again."
    );
    if(isset($errorMessages[$errorKey])){
        $error = $errorMessages[$errorKey];
    }
}

$benefits = array(
    array("Better Loan Approval Chances", "Understand where your profile stands before applying for finance."),
    array("Know Your Credit Standing", "Review your credit health and prepare for lender assessment."),
    array("Raise Disputes if Needed", "Identify incorrect details and take action through the official portal."),
    array("Improve Credit Score", "Use your report insights to build better repayment habits."),
    array("Better Interest Rates", "A strong credit score can help you qualify for more suitable offers.")
);

$infoBlocks = array(
    array("What is CIBIL Score", "CIBIL score is a three digit credit score based on your repayment history, credit usage, loan enquiries and overall credit behaviour. Lenders use it as one important signal while reviewing loan applications."),
    array("Why it matters", "A healthy credit score can improve loan eligibility, speed up document review and help you access more competitive lending options. A weak score may lead to higher scrutiny, higher rates or rejection."),
    array("How often to check", "Checking your score every few months is a good habit, especially before applying for a personal loan, home loan, business loan, credit card or balance transfer."),
    array("Benefits of good credit", "A good score can support faster approvals, stronger negotiation power, better interest rates and smoother access to future credit."),
    array("When to raise disputes", "Raise a dispute if your report shows unknown loans, incorrect personal details, wrong payment status, duplicate accounts or closed loans still showing active."),
    array("Tips to improve CIBIL", "Pay EMIs on time, keep credit card usage low, avoid too many loan enquiries, close overdue amounts and review your report regularly for errors.")
);
?>
<style>
.cibil-hero{
    padding:86px 0 96px;
    background:linear-gradient(135deg,#f8fbff 0%,#eef5ff 52%,#f4fbf8 100%);
    overflow:hidden;
}
.cibil-hero-grid{
    display:grid;
    grid-template-columns:minmax(0,1fr) minmax(360px,440px);
    gap:42px;
    align-items:start;
}
.cibil-copy h1{
    max-width:720px;
}
.cibil-copy>p{
    margin:20px 0 28px;
    color:#405064;
    font-size:19px;
    max-width:640px;
}
.cibil-benefit-list{
    display:grid;
    grid-template-columns:repeat(2,1fr);
    gap:14px;
    margin:28px 0;
}
.cibil-benefit-item{
    display:flex;
    gap:12px;
    align-items:flex-start;
    padding:16px;
    border:1px solid rgba(219,229,240,.9);
    border-radius:18px;
    background:rgba(255,255,255,.82);
    box-shadow:var(--shadow-soft);
}
.cibil-benefit-item i{
    color:var(--green);
    font-size:18px;
    margin-top:3px;
}
.cibil-benefit-item strong{
    display:block;
    color:var(--ink);
    line-height:1.25;
}
.cibil-benefit-item span{
    display:block;
    color:var(--muted);
    font-size:14px;
    margin-top:4px;
    line-height:1.45;
}
.cibil-disclaimer{
    display:flex;
    gap:12px;
    align-items:flex-start;
    max-width:690px;
    padding:18px;
    border:1px solid #bfd8ff;
    border-radius:18px;
    background:#f8fbff;
    color:#334155;
    font-weight:700;
}
.cibil-disclaimer i{
    color:var(--blue);
    margin-top:4px;
}
.cibil-disclaimer p{
    margin:0;
    color:#334155;
}
.cibil-side{
    display:grid;
    gap:20px;
}
.cibil-visual-card{
    position:relative;
    overflow:hidden;
    border-radius:26px;
    background:#fff;
    border:1px solid rgba(219,229,240,.9);
    box-shadow:var(--shadow);
}
.cibil-visual-card img{
    width:100%;
    aspect-ratio:1.25/1;
    object-fit:cover;
}
.credit-score-preview{
    position:absolute;
    left:18px;
    right:18px;
    bottom:18px;
    padding:16px;
    border-radius:18px;
    background:rgba(15,23,42,.9);
    color:#fff;
    backdrop-filter:blur(10px);
}
.credit-score-preview span{
    display:block;
    color:#bfdbfe;
    font-size:12px;
    font-weight:900;
    text-transform:uppercase;
    letter-spacing:.06em;
}
.credit-score-preview strong{
    display:block;
    font-size:30px;
    line-height:1.1;
    margin-top:4px;
}
.credit-score-preview small{
    display:block;
    color:#dbeafe;
    font-weight:700;
    margin-top:6px;
}
.cibil-form-card{
    border-radius:24px;
    padding:30px;
}
.cibil-form-card h2{
    font-size:30px;
    margin-bottom:10px;
}
.form-alert{
    padding:13px 15px;
    border-radius:12px;
    margin:18px 0;
    font-weight:800;
}
.form-alert.error{
    background:#fee2e2;
    color:#991b1b;
    border:1px solid #fecaca;
}
.cibil-info-grid{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:22px;
}
.cibil-info-card{
    background:#fff;
    border:1px solid rgba(219,229,240,.88);
    border-radius:20px;
    padding:26px;
    box-shadow:var(--shadow-soft);
    min-height:100%;
}
.cibil-info-card p{
    color:var(--muted);
    margin-top:12px;
}
.cibil-note-grid{
    display:grid;
    grid-template-columns:.88fr 1.12fr;
    gap:32px;
    align-items:center;
}
@media(max-width:1050px){
    .cibil-hero-grid,
    .cibil-note-grid{
        grid-template-columns:1fr;
    }
    .cibil-info-grid{
        grid-template-columns:repeat(2,1fr);
    }
}
@media(max-width:720px){
    .cibil-hero{
        padding:58px 0 70px;
    }
    .cibil-benefit-list,
    .cibil-info-grid{
        grid-template-columns:1fr;
    }
    .cibil-form-card{
        padding:24px;
    }
}
</style>
<main>
    <section class="cibil-hero">
        <div class="container cibil-hero-grid">
            <div class="cibil-copy" data-reveal>
                <span class="eyebrow">Credit health check</span>
                <h1>Check Your CIBIL Score Free</h1>
                <p>Know your credit health before applying for a loan.</p>

                <div class="cibil-benefit-list" aria-label="CIBIL score benefits">
                    <?php foreach($benefits as $benefit){ ?>
                    <div class="cibil-benefit-item">
                        <i class="fa-solid fa-circle-check"></i>
                        <div>
                            <strong><?= htmlspecialchars($benefit[0]); ?></strong>
                            <span><?= htmlspecialchars($benefit[1]); ?></span>
                        </div>
                    </div>
                    <?php } ?>
                </div>

                <div class="cibil-disclaimer">
                    <i class="fa-solid fa-circle-info"></i>
                    <p>Checking your CIBIL score through this page will redirect you to the official CIBIL portal after submitting your information.</p>
                </div>
            </div>

            <div class="cibil-side" data-reveal>
                <div class="cibil-visual-card">
                    <img src="public-assets/hero-finance.svg" alt="Credit score and loan readiness illustration" loading="eager">
                    <div class="credit-score-preview">
                        <span>Credit Health</span>
                        <strong>Ready?</strong>
                        <small>Submit your details to continue to CIBIL.</small>
                    </div>
                </div>

                <form class="form-card cibil-form-card" action="save-cibil.php" method="POST">
                    <span class="eyebrow">Start here</span>
                    <h2>Continue to CIBIL</h2>
                    <p class="form-note">Your details will be saved as a Laksh India CIBIL lead before redirecting you to the official CIBIL portal.</p>

                    <?php if($error!=""){ ?>
                    <div class="form-alert error"><?= htmlspecialchars($error); ?></div>
                    <?php } ?>

                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="text" id="name" name="name" class="form-control" maxlength="150" required>
                    </div>

                    <div class="form-group">
                        <label for="mobile">Mobile Number</label>
                        <input type="tel" id="mobile" name="mobile" class="form-control" inputmode="numeric" pattern="[6-9][0-9]{9}" maxlength="10" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" class="form-control" maxlength="190" required>
                    </div>

                    <button type="submit" class="btn btn-primary">Continue to CIBIL</button>
                </form>
            </div>
        </div>
    </section>

    <section class="section-pad">
        <div class="container">
            <div class="section-heading">
                <span class="eyebrow">Credit awareness</span>
                <h2>Understand your credit profile before you apply.</h2>
                <p class="lead-text">A clear view of your CIBIL score helps you prepare better documents, reduce surprises and make smarter finance decisions.</p>
            </div>

            <div class="cibil-info-grid">
                <?php foreach($infoBlocks as $block){ ?>
                <article class="cibil-info-card" data-reveal>
                    <span class="icon-box"><i class="fa-solid fa-shield-halved"></i></span>
                    <h3><?= htmlspecialchars($block[0]); ?></h3>
                    <p><?= htmlspecialchars($block[1]); ?></p>
                </article>
                <?php } ?>
            </div>
        </div>
    </section>

    <section class="section-pad section-muted">
        <div class="container cibil-note-grid">
            <div data-reveal>
                <span class="eyebrow">Before applying</span>
                <h2>Better credit health can make borrowing easier.</h2>
                <p class="lead-text">Lenders review income, obligations, documents and credit history together. Your CIBIL score is not the only factor, but it is one of the most important indicators of repayment discipline.</p>
            </div>
            <div class="info-panel" data-reveal>
                <h3>Quick preparation checklist</h3>
                <ul class="check-list">
                    <li><i class="fa-solid fa-circle-check"></i> Keep EMI and card payments on time</li>
                    <li><i class="fa-solid fa-circle-check"></i> Avoid multiple loan enquiries together</li>
                    <li><i class="fa-solid fa-circle-check"></i> Check closed loans and incorrect accounts</li>
                    <li><i class="fa-solid fa-circle-check"></i> Maintain low credit card utilisation</li>
                </ul>
            </div>
        </div>
    </section>
</main>
<?php include "includes/website-footer.php"; ?>
