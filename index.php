<?php
$pageTitle = "Laksh India Loan Services | Easy Loan Approval & Fast Processing";
$pageDescription = "Apply for personal, business, home, car, education, mortgage, LAP and gold loans with Laksh India. Get fast guidance, secure documentation and trusted lender coordination.";
include "includes/website-header.php";

$loanCards = array(
    array("icon" => "fa-user-tie", "title" => "Personal Loan", "text" => "Flexible funding for travel, medical, wedding, education or urgent personal needs.", "items" => array("Quick eligibility check", "Minimal paperwork", "Flexible tenure"), "link" => "services.php#personal-loan"),
    array("icon" => "fa-briefcase", "title" => "Business Loan", "text" => "Working capital and expansion support for self-employed professionals and businesses.", "items" => array("Business profile review", "Bank-ready documents", "Structured guidance"), "link" => "services.php#business-loan"),
    array("icon" => "fa-house-chimney", "title" => "Home Loan", "text" => "Assistance for new home purchase, resale property, balance transfer and top-up loans.", "items" => array("Property checklist", "Balance transfer support", "Long tenure options"), "link" => "services.php#home-loan"),
    array("icon" => "fa-car", "title" => "Car Loan", "text" => "New and used car loan assistance with clear documentation and lender coordination.", "items" => array("New and used cars", "Fast processing", "Simple steps"), "link" => "services.php#car-loan"),
    array("icon" => "fa-graduation-cap", "title" => "Education Loan", "text" => "Funding guidance for domestic and overseas education requirements.", "items" => array("Course-based review", "Co-applicant guidance", "Document checklist"), "link" => "services.php#education-loan"),
    array("icon" => "fa-building-columns", "title" => "Mortgage Loan", "text" => "Property-backed finance support for larger personal or business requirements.", "items" => array("Property-backed funding", "Higher ticket size", "Longer tenure"), "link" => "services.php#mortgage-loan"),
    array("icon" => "fa-landmark", "title" => "Loan Against Property", "text" => "Unlock value from residential, commercial or industrial property assets.", "items" => array("Residential property", "Commercial property", "Transparent process"), "link" => "services.php#lap"),
    array("icon" => "fa-coins", "title" => "Gold Loan", "text" => "Short-term finance support against gold with quick documentation guidance.", "items" => array("Fast evaluation", "Short-term liquidity", "Simple process"), "link" => "services.php#gold-loan")
);

$faqs = array(
    array("What loan amount can I get?", "The eligible amount depends on your income, repayment capacity, credit profile, existing obligations and lender policy."),
    array("How long does loan processing take?", "Initial profile review can be quick. Final approval depends on document completion, lender verification and credit checks."),
    array("Do you guarantee loan approval?", "No. We assist with eligibility, documentation and coordination. Final approval is always subject to lender policy."),
    array("What documents are usually required?", "KYC, income proof, bank statements, photographs, address proof and loan-specific documents are commonly required."),
    array("Can self-employed customers apply?", "Yes. Self-employed customers can apply with business vintage, income documents, bank statements and KYC details."),
    array("Can I apply with a low CIBIL score?", "You can still discuss options, but lender approval and pricing depend heavily on credit history and repayment behavior."),
    array("What are typical interest rates?", "Rates vary by product, lender, profile, loan amount and tenure. Our team explains available options after reviewing your details."),
    array("Are there hidden charges?", "We explain known charges such as processing fee, valuation, legal, insurance or foreclosure terms wherever applicable."),
    array("Can I transfer my existing loan?", "Yes, balance transfer may be possible for home loans, LAP and selected loan products based on lender criteria."),
    array("Is my information secure?", "Your details are used only for loan assistance and application coordination as per required process."),
    array("Can I apply online?", "Yes. You can submit the application form online and our team will contact you for the next step."),
    array("Which cities do you serve?", "Laksh India supports customers remotely and through advisor coordination. Contact us to confirm service availability for your city.")
);
?>
<main>
    <section class="hero" id="home">
        <div class="container hero-grid">
            <div class="hero-copy" data-reveal>
                <span class="eyebrow">Premium finance assistance</span>
                <h1>Easy Loan Approval with Fast Processing and Lowest Possible Rates.</h1>
                <p>Compare suitable loan options, prepare bank-ready documents and move your application with confidence through Laksh India Loan Services.</p>
                <div class="hero-actions">
                    <a href="apply.php" class="btn btn-primary"><i class="fa-solid fa-paper-plane"></i> Apply Now</a>
                    <a href="services.php" class="btn btn-secondary"><i class="fa-solid fa-arrow-right"></i> Get Started</a>
                    <a href="check-cibil.php" class="btn btn-secondary"><i class="fa-solid fa-chart-line"></i> Check Your CIBIL Score</a>
                </div>
                <div class="hero-points" aria-label="Trust points">
                    <span>Low processing fee options</span>
                    <span>Secure document handling</span>
                    <span>Dedicated loan advisor</span>
                </div>
            </div>

            <div class="hero-visual premium-visual" data-reveal>
                <div class="hero-photo-card">
                    <img src="public-assets/hero-finance.svg" alt="Premium loan advisory dashboard and finance team illustration" loading="eager">
                    <div class="photo-badge">
                        <i class="fa-solid fa-lock"></i>
                        <span>Secure process</span>
                    </div>
                </div>
                <div class="finance-card">
                    <div class="finance-card-top">
                        <div>
                            <small>Application Readiness</small>
                            <strong>92%</strong>
                        </div>
                        <span class="approval-pill">Pre-check</span>
                    </div>
                    <small>Document completion</small>
                    <div class="progress-track"><span></span></div>
                    <div class="metric-grid">
                        <div class="metric"><small>Processing</small><b>24-72 hrs</b></div>
                        <div class="metric"><small>Loan Types</small><b>8+</b></div>
                    </div>
                    <ul class="check-list">
                        <li><i class="fa-solid fa-circle-check"></i> Eligibility reviewed before submission</li>
                        <li><i class="fa-solid fa-circle-check"></i> Advisor-guided document checklist</li>
                        <li><i class="fa-solid fa-circle-check"></i> Lender coordination at each stage</li>
                    </ul>
                </div>
                <div class="hero-mini-card">
                    <strong>500 Cr+</strong>
                    <span>Loan assistance handled</span>
                </div>
            </div>
        </div>
    </section>

    <section class="section-pad" id="why-us">
        <div class="container">
            <div class="section-heading">
                <span class="eyebrow">Why choose us</span>
                <h2>Built for speed, trust and clear financial decisions.</h2>
                <p class="lead-text">We make loan applications easier with structured guidance, transparent communication and document-first preparation.</p>
            </div>
            <div class="card-grid">
                <?php
                $features = array(
                    array("fa-percent", "Lowest Processing Fee", "We help you understand lender charges and compare cost-efficient options."),
                    array("fa-bolt", "Fast Approval", "Profile review and document preparation are handled quickly to reduce avoidable delays."),
                    array("fa-handshake", "Trusted Partners", "We coordinate with multiple lending channels to match suitable requirements."),
                    array("fa-shield-halved", "100% Secure Process", "Your application details and documents are handled with care and confidentiality."),
                    array("fa-user-group", "Experienced Team", "Get practical support from advisors who understand retail loan workflows."),
                    array("fa-chart-line", "High Approval Ratio", "Better preparation improves your chances of a smoother lender assessment.")
                );
                foreach($features as $feature){ ?>
                <article class="feature-card" data-reveal>
                    <span class="icon-box"><i class="fa-solid <?= $feature[0]; ?>"></i></span>
                    <h3><?= htmlspecialchars($feature[1]); ?></h3>
                    <p><?= htmlspecialchars($feature[2]); ?></p>
                </article>
                <?php } ?>
            </div>
        </div>
    </section>

    <section class="section-pad section-muted" id="services">
        <div class="container">
            <div class="section-heading">
                <span class="eyebrow">Loan categories</span>
                <h2>Choose the finance solution that fits your next move.</h2>
                <p class="lead-text">Every loan category includes eligibility guidance, documentation support and application coordination.</p>
            </div>
            <div class="card-grid">
                <?php foreach($loanCards as $loan){ ?>
                <article class="loan-card" data-reveal>
                    <span class="icon-box"><i class="fa-solid <?= $loan['icon']; ?>"></i></span>
                    <h3><?= htmlspecialchars($loan['title']); ?></h3>
                    <p><?= htmlspecialchars($loan['text']); ?></p>
                    <ul>
                        <?php foreach($loan['items'] as $item){ ?><li><?= htmlspecialchars($item); ?></li><?php } ?>
                    </ul>
                    <a class="card-link" href="<?= htmlspecialchars($loan['link']); ?>">View details</a>
                </article>
                <?php } ?>
            </div>
        </div>
    </section>

    <section class="section-pad">
        <div class="container">
            <div class="section-heading">
                <span class="eyebrow">Our process</span>
                <h2>Four simple steps from application to disbursement.</h2>
            </div>
            <div class="process-line">
                <?php
                $steps = array(
                    array("Apply Online", "Submit your requirement and basic profile details."),
                    array("Document Verification", "Our team reviews KYC, income and bank documents."),
                    array("Bank Approval", "Your application is coordinated with suitable lender channels."),
                    array("Loan Disbursed", "After lender approval and formalities, the amount is disbursed.")
                );
                $n = 1;
                foreach($steps as $step){ ?>
                <article class="process-card" data-reveal>
                    <span class="process-number"><?= $n++; ?></span>
                    <h3><?= htmlspecialchars($step[0]); ?></h3>
                    <p><?= htmlspecialchars($step[1]); ?></p>
                </article>
                <?php } ?>
            </div>
        </div>
    </section>

    <section class="section-pad section-muted">
        <div class="container">
            <div class="section-heading">
                <span class="eyebrow">Partner banks</span>
                <h2>Guidance across leading banking and finance channels.</h2>
                <p class="lead-text">Banking partner logos are shown for customer awareness. Final options depend on profile, location and lender policy.</p>
            </div>
            <?php
            $bankLogos = array(
                array("name" => "HDFC Bank", "file" => "hdfc.svg"),
                array("name" => "ICICI Bank", "file" => "icici.svg"),
                array("name" => "Axis Bank", "file" => "axis.svg"),
                array("name" => "Kotak Mahindra Bank", "file" => "kotak.svg"),
                array("name" => "IDFC FIRST Bank", "file" => "idfc.svg"),
                array("name" => "IndusInd Bank", "file" => "indus.svg"),
                array("name" => "Punjab National Bank", "file" => "pnb.svg"),
                array("name" => "State Bank of India", "file" => "sbi.svg"),
                array("name" => "Bank of Baroda", "file" => "bob.svg"),
                array("name" => "Federal Bank", "file" => "federal.svg"),
                array("name" => "Canara Bank", "file" => "canara.svg"),
                array("name" => "Union Bank of India", "file" => "ubi.svg")
            );
            ?>
            <div class="logo-strip" aria-label="Partner bank logos">
                <?php foreach($bankLogos as $bank){
                    $logoUrl = "public-assets/banks/" . $bank["file"];
                ?>
                <div class="bank-logo-tile" data-reveal>
                    <img src="<?= htmlspecialchars($logoUrl); ?>" alt="<?= htmlspecialchars($bank["name"]); ?> logo" loading="lazy" decoding="async" onerror="this.style.display='none';">
                    <span class="bank-logo-fallback"><?= htmlspecialchars($bank["name"]); ?></span>
                </div>
                <?php } ?>
            </div>
        </div>
    </section>

    <section class="stats-band">
        <div class="container stats-grid">
            <div class="stat-card"><strong data-count="10000" data-suffix="+">0</strong><span>Happy Customers</span></div>
            <div class="stat-card"><strong data-count="100" data-suffix="+">0</strong><span>Bank Partners</span></div>
            <div class="stat-card"><strong data-count="500" data-suffix=" Cr+">0</strong><span>Loan Disbursed</span></div>
            <div class="stat-card"><strong data-count="98" data-suffix="%">0</strong><span>Customer Satisfaction</span></div>
        </div>
    </section>

    <section class="section-pad">
        <div class="container">
            <div class="section-heading">
                <span class="eyebrow">Customer reviews</span>
                <h2>Customers appreciate clear guidance and timely updates.</h2>
            </div>
            <div class="review-grid">
                <?php
                $reviews = array(
                    array("Rahul Sharma", "Home Loan Customer", "Laksh India helped me understand the documents before applying, which made the lender discussion much smoother."),
                    array("Priya Verma", "Personal Loan Customer", "The team explained eligibility and charges clearly. I received practical guidance without pressure."),
                    array("Amit Singh", "Business Owner", "My business loan documentation was confusing at first, but their checklist and follow-ups helped a lot."),
                    array("Neha Gupta", "Car Loan Customer", "The process was simple and the advisor kept me informed at each stage."),
                    array("Rohit Mehta", "LAP Customer", "I liked that they explained the property-document requirements before sending the file ahead.")
                );
                foreach($reviews as $review){ ?>
                <article class="review-card" data-reveal>
                    <div class="stars">★★★★★</div>
                    <p>"<?= htmlspecialchars($review[2]); ?>"</p>
                    <div class="review-person">
                        <span class="avatar"><?= htmlspecialchars(substr($review[0], 0, 1)); ?></span>
                        <div><strong><?= htmlspecialchars($review[0]); ?></strong><span><?= htmlspecialchars($review[1]); ?></span></div>
                    </div>
                </article>
                <?php } ?>
            </div>
        </div>
    </section>

    <section class="section-pad section-muted">
        <div class="container">
            <div class="section-heading">
                <span class="eyebrow">Benefits</span>
                <h2>A better way to apply for finance.</h2>
            </div>
            <div class="benefit-grid">
                <?php foreach(array(array("fa-percent","Low Interest"),array("fa-eye-slash","Zero Hidden Charges"),array("fa-file-lines","Minimal Documentation"),array("fa-bolt","Fast Approval"),array("fa-money-bill-transfer","Quick Disbursement"),array("fa-headset","Dedicated Support")) as $benefit){ ?>
                <article class="benefit-card" data-reveal><span class="icon-box"><i class="fa-solid <?= $benefit[0]; ?>"></i></span><h3><?= htmlspecialchars($benefit[1]); ?></h3></article>
                <?php } ?>
            </div>
        </div>
    </section>

    <section class="section-pad" id="faq">
        <div class="container">
            <div class="section-heading">
                <span class="eyebrow">FAQ</span>
                <h2>Common loan questions answered clearly.</h2>
            </div>
            <div class="faq-wrap">
                <?php foreach($faqs as $faq){ ?>
                <article class="faq-item">
                    <button class="faq-question" type="button"><?= htmlspecialchars($faq[0]); ?><i class="fa-solid fa-plus"></i></button>
                    <div class="faq-answer"><?= htmlspecialchars($faq[1]); ?></div>
                </article>
                <?php } ?>
            </div>
        </div>
    </section>

    <section class="cta-section">
        <div class="container cta-box" data-reveal>
            <div>
                <span class="eyebrow">Need financial help?</span>
                <h2>Apply today and get guided loan assistance.</h2>
                <p>Tell us your loan requirement and our team will help you understand eligibility, documents, processing fee and lender options.</p>
            </div>
            <div class="cta-actions">
                <a href="apply.php" class="btn btn-primary">Apply Now</a>
                <a href="contact.php" class="btn btn-secondary">Contact Us</a>
            </div>
        </div>
    </section>
</main>
<?php include "includes/website-footer.php"; ?>
