<?php
$pageTitle = "EMI Calculator | Laksh India Loan Services";
$pageDescription = "Calculate estimated loan EMI, total interest and total payment for personal, home, business, car and mortgage loans.";
include "includes/website-header.php";
?>
<main>
    <section class="page-hero">
        <div class="container calculator-grid">
            <div data-reveal>
                <span class="eyebrow">EMI calculator</span>
                <h1>Plan your monthly loan repayment instantly.</h1>
                <p>Enter loan amount, interest rate and tenure to estimate monthly EMI, total interest and total repayment.</p>
                <div class="info-list">
                    <div><span>Note</span><strong>This calculator gives an estimate only. Final EMI depends on lender terms.</strong></div>
                    <div><span>Tip</span><strong>Lower interest or longer tenure may reduce EMI but can change total interest.</strong></div>
                </div>
            </div>

            <div class="form-card" data-reveal>
                <div class="form-group"><label for="loanAmount">Loan Amount</label><input type="number" id="loanAmount" class="form-control" min="0" step="1000" value="500000"><p class="range-help">Example: 500000</p></div>
                <div class="form-group"><label for="interestRate">Interest Rate (%)</label><input type="number" id="interestRate" class="form-control" min="0" step="0.01" value="10.5"></div>
                <div class="form-group"><label for="loanTenure">Loan Tenure (Years)</label><input type="number" id="loanTenure" class="form-control" min="0" step="1" value="5"></div>
                <div class="calculator-result">
                    <div class="result-card"><span>Monthly EMI</span><strong id="monthlyEmi">Rs. 0</strong></div>
                    <div class="result-card"><span>Total Interest</span><strong id="totalInterest">Rs. 0</strong></div>
                    <div class="result-card"><span>Total Payment</span><strong id="totalPayment">Rs. 0</strong></div>
                </div>
                <div class="hero-actions"><a class="btn btn-primary" href="apply.php">Apply Now</a><a class="btn btn-secondary" href="services.php">Explore Loans</a></div>
            </div>
        </div>
    </section>
</main>
<script>
(function(){
    var loanAmount = document.getElementById('loanAmount');
    var interestRate = document.getElementById('interestRate');
    var loanTenure = document.getElementById('loanTenure');
    var monthlyEmi = document.getElementById('monthlyEmi');
    var totalInterest = document.getElementById('totalInterest');
    var totalPayment = document.getElementById('totalPayment');

    function formatCurrency(amount){ return 'Rs. ' + Math.round(amount).toLocaleString('en-IN'); }
    function calculateEmi(){
        var principal = parseFloat(loanAmount.value) || 0;
        var annualRate = parseFloat(interestRate.value) || 0;
        var years = parseFloat(loanTenure.value) || 0;
        var months = years * 12;
        var monthlyRate = annualRate / 12 / 100;
        if(principal <= 0 || months <= 0){ monthlyEmi.textContent = formatCurrency(0); totalInterest.textContent = formatCurrency(0); totalPayment.textContent = formatCurrency(0); return; }
        var emi = principal / months;
        if(monthlyRate > 0){ var power = Math.pow(1 + monthlyRate, months); emi = principal * monthlyRate * power / (power - 1); }
        var payment = emi * months;
        monthlyEmi.textContent = formatCurrency(emi);
        totalInterest.textContent = formatCurrency(payment - principal);
        totalPayment.textContent = formatCurrency(payment);
    }
    [loanAmount, interestRate, loanTenure].forEach(function(input){ input.addEventListener('input', calculateEmi); });
    calculateEmi();
})();
</script>
<?php include "includes/website-footer.php"; ?>
