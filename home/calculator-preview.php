<section class="calculator-preview">

<div class="container">

<div class="calculator-wrapper">

<div class="calculator-left">

<span>

EMI Calculator

</span>

<h2>

Calculate Your Monthly EMI Instantly

</h2>

<p>

Estimate your monthly EMI before applying for a loan.
Change the values below to instantly view your estimated EMI.

</p>

</div>

<div class="calculator-card">

<div class="form-group">

<label>

Loan Amount (₹)

</label>

<input
type="number"
id="loanAmount"
value="500000"
min="50000">

</div>

<div class="form-group">

<label>

Interest Rate (%)

</label>

<input
type="number"
id="interestRate"
value="10"
step="0.1">

</div>

<div class="form-group">

<label>

Loan Tenure (Years)

</label>

<input
type="number"
id="loanTenure"
value="5">

</div>

<button
type="button"
class="btn-primary full-btn"
onclick="calculateEMI()">

Calculate EMI

</button>

<div class="emi-result">

<h3>

Estimated EMI

</h3>

<h2 id="emiValue">

₹10,624

</h2>

<p>

Approximate Monthly Installment

</p>

</div>

</div>

</div>

</div>

</section>

<script>

function calculateEMI(){

let P=parseFloat(document.getElementById("loanAmount").value);

let annualRate=parseFloat(document.getElementById("interestRate").value);

let years=parseFloat(document.getElementById("loanTenure").value);

let R=annualRate/12/100;

let N=years*12;

let EMI=(P*R*Math.pow(1+R,N))/(Math.pow(1+R,N)-1);

if(isNaN(EMI) || !isFinite(EMI)){

EMI=0;

}

document.getElementById("emiValue").innerHTML="₹"+Math.round(EMI).toLocaleString("en-IN");

}

calculateEMI();

</script>