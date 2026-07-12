<?php
$pageTitle = "Loan Services | Personal, Business, Home, Car, Education, LAP & Gold Loans";
$pageDescription = "Explore Laksh India loan services with eligibility, benefits, processing time, required documents and application guidance.";
include "includes/website-header.php";

$services = array(
    array("personal-loan", "Personal Loan", "fa-user-tie", "For salaried and self-employed customers needing funds for personal requirements.", "Monthly income, age, credit profile and repayment capacity are reviewed.", "Fast processing, flexible tenure, multipurpose usage.", "Usually 24-72 hours after complete documents.", "PAN, Aadhaar, salary slips or income proof, bank statement, photograph."),
    array("business-loan", "Business Loan", "fa-briefcase", "For business growth, working capital, stock purchase or expansion needs.", "Business vintage, turnover, bank statements, GST/ITR and repayment capacity are reviewed.", "Collateral-free options may be available, structured repayment and business-focused guidance.", "Typically 3-7 working days depending on profile and lender checks.", "KYC, business proof, bank statements, ITR, GST details where applicable."),
    array("home-loan", "Home Loan", "fa-house-chimney", "For purchase, resale property, construction, balance transfer or top-up requirements.", "Income, property papers, legal/technical checks and credit profile are considered.", "Long tenure, balance transfer possibilities and top-up support.", "Usually 5-15 working days after property and document verification.", "KYC, income proof, bank statement, property documents, photographs."),
    array("car-loan", "Car Loan", "fa-car", "For new and used car purchases with lender coordination support.", "Income, car quotation, credit history and repayment capacity are checked.", "Quick documentation, new/used car options and flexible repayment.", "Often 24-72 hours after complete documents.", "KYC, income proof, bank statement, car quotation, photograph."),
    array("education-loan", "Education Loan", "fa-graduation-cap", "For domestic and overseas education funding with co-applicant support.", "Course, institution, co-applicant income and collateral requirements may apply.", "Covers tuition and selected education-related costs depending on lender policy.", "Usually 7-15 working days after document completion.", "Admission letter, fee structure, KYC, academic documents, co-applicant income proof."),
    array("mortgage-loan", "Mortgage Loan", "fa-building-columns", "Property-backed finance for high-value personal or business requirements.", "Property value, ownership, income and credit profile are reviewed.", "Higher ticket size, longer tenure and multipurpose usage.", "Usually 7-20 working days due to legal and valuation checks.", "KYC, income proof, property papers, bank statements, valuation/legal documents."),
    array("lap", "Loan Against Property", "fa-landmark", "Unlock liquidity from residential, commercial or industrial property.", "Property ownership, income, credit history and valuation are considered.", "High-value funding, flexible tenure and business/personal usage.", "Usually 7-20 working days after property verification.", "KYC, income proof, bank statements, property chain, photographs."),
    array("gold-loan", "Gold Loan", "fa-coins", "Short-term funding support against gold jewellery or assets.", "Gold quality, weight, KYC and lender policy are reviewed.", "Quick liquidity, simple documentation and flexible repayment options.", "Can be processed quickly after gold evaluation.", "KYC, photograph and gold asset evaluation details.")
);
?>
<main>
    <section class="page-hero">
        <div class="container page-hero-grid">
            <div data-reveal>
                <span class="eyebrow">Loan services</span>
                <h1>Finance options for every important milestone.</h1>
                <p>Explore eligibility, benefits, processing time and documents required for each loan type before you apply.</p>
                <div class="hero-actions"><a href="apply.php" class="btn btn-primary">Apply Now</a><a href="emi-calculator.php" class="btn btn-secondary">Calculate EMI</a></div>
            </div>
            <div class="page-visual" data-reveal>
                <img src="public-assets/hero-finance.svg" alt="Loan documents and financial planning" loading="lazy">
            </div>
        </div>
    </section>

    <section class="section-pad">
        <div class="container">
            <div class="section-heading">
                <span class="eyebrow">Detailed services</span>
                <h2>Every loan type with clear eligibility and document guidance.</h2>
            </div>
            <div class="card-grid">
                <?php foreach($services as $service){ ?>
                <article class="service-detail-card" id="<?= htmlspecialchars($service[0]); ?>" data-reveal>
                    <span class="icon-box"><i class="fa-solid <?= htmlspecialchars($service[2]); ?>"></i></span>
                    <h3><?= htmlspecialchars($service[1]); ?></h3>
                    <p><?= htmlspecialchars($service[3]); ?></p>
                    <ul>
                        <li><strong>Eligibility:</strong> <?= htmlspecialchars($service[4]); ?></li>
                        <li><strong>Benefits:</strong> <?= htmlspecialchars($service[5]); ?></li>
                        <li><strong>Processing Time:</strong> <?= htmlspecialchars($service[6]); ?></li>
                        <li><strong>Required Documents:</strong> <?= htmlspecialchars($service[7]); ?></li>
                    </ul>
                    <a class="btn btn-secondary" href="apply.php">Apply for <?= htmlspecialchars($service[1]); ?></a>
                </article>
                <?php } ?>
            </div>
        </div>
    </section>

    <section class="section-pad section-muted">
        <div class="container cta-box" data-reveal>
            <div>
                <span class="eyebrow">Need help choosing?</span>
                <h2>Talk to Laksh India before selecting a loan.</h2>
                <p>Our advisor can help you compare eligibility, documentation and processing expectations.</p>
            </div>
            <div class="cta-actions"><a href="contact.php" class="btn btn-primary">Contact Us</a><a href="apply.php" class="btn btn-secondary">Apply Now</a></div>
        </div>
    </section>
</main>
<?php include "includes/website-footer.php"; ?>
