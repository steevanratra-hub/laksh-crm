<section class="stats-section">

<div class="container">

<div class="section-heading">

<span>

Our Achievements

</span>

<h2>

Numbers That Speak For Us

</h2>

<p>

Helping thousands of customers achieve their financial goals with trusted banking partners.

</p>

</div>

<div class="stats-grid">

<div class="stats-card">

<div class="stats-icon">

<i class="fa-solid fa-users"></i>

</div>

<h3 class="counter" data-target="10000">

0

</h3>

<p>

Happy Customers

</p>

</div>

<div class="stats-card">

<div class="stats-icon">

<i class="fa-solid fa-building-columns"></i>

</div>

<h3 class="counter" data-target="50">

0

</h3>

<p>

Banking Partners

</p>

</div>

<div class="stats-card">

<div class="stats-icon">

<i class="fa-solid fa-sack-dollar"></i>

</div>

<h3 class="counter" data-target="500">

0

</h3>

<p>

Crore+ Loans Processed

</p>

</div>

<div class="stats-card">

<div class="stats-icon">

<i class="fa-solid fa-star"></i>

</div>

<h3 class="counter" data-target="99">

0

</h3>

<p>

Customer Satisfaction

</p>

</div>

</div>

</div>

</section>

<script>

document.addEventListener("DOMContentLoaded",function(){

const counters=document.querySelectorAll(".counter");

counters.forEach(counter=>{

const update=()=>{

const target=+counter.getAttribute("data-target");

const count=+counter.innerText;

const speed=Math.ceil(target/80);

if(count<target){

counter.innerText=count+speed;

setTimeout(update,20);

}else{

counter.innerText=target;

}

};

update();

});

});

</script>