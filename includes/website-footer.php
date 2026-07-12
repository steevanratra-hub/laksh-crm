<footer class="site-footer">
    <div class="container footer-grid">
        <div class="footer-brand">
            <a href="index.php" class="brand footer-logo" aria-label="Laksh India home">
                <span class="brand-mark">LI</span>
                <span>
                    <strong>Laksh India</strong>
                    <small>Loan Services</small>
                </span>
            </a>
            <p>Professional loan assistance for salaried, self-employed and business customers across major retail finance categories.</p>
            <div class="social-links" aria-label="Social media links">
                <a href="https://www.facebook.com/" target="_blank" rel="noopener" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="https://www.instagram.com/" target="_blank" rel="noopener" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                <a href="https://www.linkedin.com/" target="_blank" rel="noopener" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
                <a href="https://wa.me/918699001754" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
            </div>
        </div>

        <div>
            <h3>Quick Links</h3>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="services.php">Loan Services</a></li>
                <li><a href="about.php">About Us</a></li>
                <li><a href="emi-calculator.php">EMI Calculator</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
        </div>

        <div>
            <h3>Loan Types</h3>
            <ul>
                <li><a href="services.php#personal-loan">Personal Loan</a></li>
                <li><a href="services.php#business-loan">Business Loan</a></li>
                <li><a href="services.php#home-loan">Home Loan</a></li>
                <li><a href="services.php#car-loan">Car Loan</a></li>
                <li><a href="services.php#education-loan">Education Loan</a></li>
                <li><a href="services.php#lap">Loan Against Property</a></li>
            </ul>
        </div>

        <div>
            <h3>Company</h3>
            <ul>
                <li><a href="about.php#mission">Mission & Vision</a></li>
                <li><a href="contact.php">Support</a></li>
                <li><a href="privacy-policy.php">Privacy Policy</a></li>
                <li><a href="terms.php">Terms</a></li>
                <li><a href="disclaimer.php">Disclaimer</a></li>
            </ul>
        </div>
    </div>

    <div class="container footer-contact-strip">
        <span><i class="fa-solid fa-phone"></i> +91 86990 01784</span>
        <span><i class="fa-solid fa-envelope"></i> info@lakshindia.com</span>
        <span><i class="fa-solid fa-location-dot"></i> Cabin 18, Madhok Complex, Opp. Silver Arc Mall, Ferozpur Road, Ludhiana-141001, Punjab</span>
    </div>

    <div class="container footer-bottom">
        <p>Copyright <?= date('Y'); ?> Laksh India Loan Services. All rights reserved.</p>
        <p>Loan approval is subject to lender policy, eligibility, documentation and credit assessment.</p>
    </div>
</footer>

<a class="floating-whatsapp" href="https://wa.me/918699001754?text=Hello%20Laksh%20India%2C%20I%20need%20loan%20assistance" target="_blank" rel="noopener" aria-label="Chat on WhatsApp">
    <i class="fa-brands fa-whatsapp"></i>
</a>

<button class="scroll-top" type="button" aria-label="Scroll to top">
    <i class="fa-solid fa-arrow-up"></i>
</button>

<script>
(function(){
    var toggle = document.querySelector('.mobile-nav-toggle');
    var nav = document.querySelector('.main-nav');
    var scrollTop = document.querySelector('.scroll-top');

    if(toggle && nav){
        toggle.addEventListener('click', function(){
            var open = nav.classList.toggle('open');
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
        nav.querySelectorAll('a').forEach(function(link){
            link.addEventListener('click', function(){
                nav.classList.remove('open');
                toggle.setAttribute('aria-expanded', 'false');
            });
        });
    }

    var revealItems = document.querySelectorAll('[data-reveal]');
    if('IntersectionObserver' in window){
        var observer = new IntersectionObserver(function(entries){
            entries.forEach(function(entry){
                if(entry.isIntersecting){
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, {threshold: 0.16});

        revealItems.forEach(function(item){ observer.observe(item); });
    }else{
        revealItems.forEach(function(item){ item.classList.add('is-visible'); });
    }

    var counters = document.querySelectorAll('[data-count]');
    function animateCounter(counter){
        var target = parseFloat(counter.getAttribute('data-count')) || 0;
        var suffix = counter.getAttribute('data-suffix') || '';
        var duration = 1400;
        var start = performance.now();

        function frame(now){
            var progress = Math.min((now - start) / duration, 1);
            var value = target * (1 - Math.pow(1 - progress, 3));
            counter.textContent = Math.round(value).toLocaleString('en-IN') + suffix;
            if(progress < 1){ requestAnimationFrame(frame); }
        }
        requestAnimationFrame(frame);
    }

    if('IntersectionObserver' in window){
        var counterObserver = new IntersectionObserver(function(entries){
            entries.forEach(function(entry){
                if(entry.isIntersecting && !entry.target.dataset.done){
                    entry.target.dataset.done = '1';
                    animateCounter(entry.target);
                }
            });
        }, {threshold: 0.5});
        counters.forEach(function(counter){ counterObserver.observe(counter); });
    }else{
        counters.forEach(animateCounter);
    }

    document.querySelectorAll('.faq-question').forEach(function(button){
        button.setAttribute('aria-expanded', 'false');
        button.addEventListener('click', function(){
            var item = button.closest('.faq-item');
            item.classList.toggle('open');
            button.setAttribute('aria-expanded', item.classList.contains('open') ? 'true' : 'false');
        });
    });

    document.querySelectorAll('.btn').forEach(function(button){
        button.addEventListener('pointerdown', function(event){
            var circle = document.createElement('span');
            var size = Math.max(button.clientWidth, button.clientHeight);
            var rect = button.getBoundingClientRect();
            circle.className = 'btn-ripple';
            circle.style.width = circle.style.height = size + 'px';
            circle.style.left = (event.clientX - rect.left - size / 2) + 'px';
            circle.style.top = (event.clientY - rect.top - size / 2) + 'px';
            button.appendChild(circle);
            window.setTimeout(function(){ circle.remove(); }, 650);
        });
    });

    window.addEventListener('scroll', function(){
        document.body.classList.toggle('scrolled', window.scrollY > 24);
        if(scrollTop){ scrollTop.classList.toggle('show', window.scrollY > 500); }
    });

    document.body.classList.toggle('scrolled', window.scrollY > 24);

    if(scrollTop){
        scrollTop.addEventListener('click', function(){ window.scrollTo({top:0, behavior:'smooth'}); });
    }
})();
</script>
</body>
</html>
