<?php
$pageTitle = "Contact Laksh India | Loan Assistance & Customer Support";
$pageDescription = "Contact Laksh India for loan eligibility guidance, application support, documentation help and finance queries.";
include "includes/website-header.php";
?>
<main>
    <section class="page-hero">
        <div class="container contact-grid">
            <div data-reveal>
                <span class="eyebrow">Contact us</span>
                <h1>Speak with a loan assistance advisor.</h1>
                <p>Have a loan question, document doubt or application requirement? Send us a message and the Laksh India team will respond.</p>
                <div class="info-list">
                    <div><span>Call</span><strong>+91 86990 01754</strong></div>
                    <div><span>Email</span><strong>info@lakshindia.com</strong></div>
                    <div><span>Office</span><strong>Ludhiana, Punjab, India</strong></div>
                </div>
            </div>

            <form class="form-card" action="submit-contact.php" method="POST" data-reveal>
                <div class="form-grid">
                    <div class="form-group"><label for="full_name">Full Name</label><input type="text" id="full_name" name="full_name" class="form-control" required></div>
                    <div class="form-group"><label for="mobile">Mobile Number</label><input type="text" id="mobile" name="mobile" class="form-control" required></div>
                    <div class="form-group"><label for="email">Email</label><input type="email" id="email" name="email" class="form-control"></div>
                    <div class="form-group"><label for="subject">Subject</label><input type="text" id="subject" name="subject" class="form-control"></div>
                </div>
                <div class="form-group"><label for="message">Message</label><textarea id="message" name="message" class="form-control" required></textarea></div>
                <button type="submit" class="btn btn-primary">Send Message</button>
                <p class="form-note">We generally respond during business hours after reviewing your enquiry.</p>
            </form>
        </div>
    </section>

    <section class="section-pad">
        <div class="container contact-grid">
            <div class="map-placeholder" data-reveal>
                <div>
                    <i class="fa-solid fa-location-dot" style="font-size:38px;color:#1d4ed8;margin-bottom:12px;"></i>
                    <h3>Google Map Placeholder</h3>
                    <p>Embed your official Google Map here once the office map link is finalized.</p>
                </div>
            </div>
            <div class="contact-card info-panel" data-reveal>
                <h3>Office Details</h3>
                <div class="business-hours">
                    <div><strong>Monday - Friday</strong><span>10:00 AM - 6:30 PM</span></div>
                    <div><strong>Saturday</strong><span>10:00 AM - 4:00 PM</span></div>
                    <div><strong>Sunday</strong><span>Closed</span></div>
                </div>
                <div class="social-links" style="margin-top:22px;"><a href="https://www.facebook.com/" target="_blank" rel="noopener"><i class="fa-brands fa-facebook-f"></i></a><a href="https://www.instagram.com/" target="_blank" rel="noopener"><i class="fa-brands fa-instagram"></i></a><a href="https://www.linkedin.com/" target="_blank" rel="noopener"><i class="fa-brands fa-linkedin-in"></i></a><a href="https://wa.me/918699001754" target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp"></i></a></div>
            </div>
        </div>
    </section>
</main>
<?php include "includes/website-footer.php"; ?>
