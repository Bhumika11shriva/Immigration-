<?php

$contact_status = $_GET["contact"] ?? "";
$application_status = $_GET["application"] ?? "";
$application_number = $_GET["number"] ?? "";
$status = $_GET['status'] ?? '';

require_once "config/db.php";
require_once "includes/header.php";
?>
<!-- ================= HERO SECTION ================= -->

<section class="hero">
    
</section>
<!-- ===================================================== ABOUT ===================================================== --> <section id="about" class="about-intro section"> <div class="container about-intro-grid"> <div class="about-label"> <p class="red-text"> ABOUT US </p> <h2> Your Journey. <span>Our Expertise.</span> </h2> </div> <div class="about-text"> <p> We help students, professionals, families and individuals explore immigration opportunities across the world. </p> <p> Our goal is to make the immigration process easier to understand through organized documentation support, professional guidance and transparent communication. </p> <a href="#contact" class="btn"> Start Your Journey </a> </div> </div> <!-- MISSION / VISION --> <div class="container mission-grid about-mission"> <div class="mission-card"> <span class="mission-number"> 01 </span> <h3> Our Mission </h3> <p> To provide clear and professional immigration guidance while helping clients make informed decisions about their international future. </p> </div> <div class="mission-card dark-card"> <span class="mission-number"> 02 </span> <h3> Our Vision </h3> <p> To become a trusted immigration partner known for transparent service, responsible guidance and dedicated client support. </p> </div> </div> </section>
<!-- ===================================================== SERVICES ===================================================== --> <section id="services" class="services section"> <div class="container"> <div class="section-heading"> <p> WHAT WE OFFER </p> <h2> Immigration Services </h2> <span> Professional solutions designed around your immigration goals. </span> </div> <div class="service-grid"> <!-- 01 --> <div class="service-card"> <div class="service-number"> 01 </div> <div class="service-icon"> 🎓 </div> <h3> Study Visa </h3> <p> Guidance for students looking to study at universities and colleges abroad. </p> <a href="#contact"> Get Guidance → </a> </div> <!-- 02 --> <div class="service-card"> <div class="service-number"> 02 </div> <div class="service-icon"> 💼 </div> <h3> Work Visa </h3> <p> Explore international employment and professional opportunities. </p> <a href="#contact"> Get Guidance → </a> </div> <!-- 03 --> <div class="service-card"> <div class="service-number"> 03 </div> <div class="service-icon"> 🏠 </div> <h3> Permanent Residency </h3> <p> Assistance for individuals planning their long-term settlement abroad. </p> <a href="#contact"> Get Guidance → </a> </div> <!-- 04 --> <div class="service-card"> <div class="service-number"> 04 </div> <div class="service-icon"> 👨‍👩‍👧 </div> <h3> Family Visa </h3> <p> Support for families looking to reunite and build their future together. </p> <a href="#contact"> Get Guidance → </a> </div> <!-- 05 --> <div class="service-card"> <div class="service-number"> 05 </div> <div class="service-icon"> ✈️ </div> <h3> Visitor Visa </h3> <p> Assistance for international travel, tourism and short-term visits. </p> <a href="#contact"> Get Guidance → </a> </div> <!-- 06 --> <div class="service-card"> <div class="service-number"> 06 </div> <div class="service-icon"> 📈 </div> <h3> Business Visa </h3> <p> Explore international business and investment opportunities. </p> <a href="#contact"> Get Guidance → </a> </div> </div> </div> </section>
  <!-- ===================================================== COUNTRIES ===================================================== --> <section class="countries section"> <div class="container"> <div class="section-heading"> <p> GLOBAL DESTINATIONS </p> <h2> Choose Your Destination </h2> <span> Explore immigration opportunities across popular international destinations. </span> </div> <div class="country-grid"> <!-- CANADA --> <div class="country-card"> <div class="country-top"> <span class="country-flag"> 🇨🇦 </span> <span class="country-code"> 01 </span> </div> <h3> Canada </h3> <p> Study, work, family and permanent residency opportunities. </p> <div class="country-services"> <span>Study</span> <span>Work</span> <span>PR</span> </div> <a href="#contact"> Explore Canada → </a> </div> <!-- AUSTRALIA --> <div class="country-card"> <div class="country-top"> <span class="country-flag"> 🇦🇺 </span> <span class="country-code"> 02 </span> </div> <h3> Australia </h3> <p> Skilled migration, education and international career opportunities. </p> <div class="country-services"> <span>Study</span> <span>Work</span> <span>Skilled</span> </div> <a href="#contact"> Explore Australia → </a> </div> <!-- UK --> <div class="country-card"> <div class="country-top"> <span class="country-flag"> 🇬🇧 </span> <span class="country-code"> 03 </span> </div> <h3> United Kingdom </h3> <p> Study, work, family and visitor visa solutions for the UK. </p> <div class="country-services"> <span>Study</span> <span>Work</span> <span>Family</span> </div> <a href="#contact"> Explore UK → </a> </div> <!-- USA --> <div class="country-card"> <div class="country-top"> <span class="country-flag"> 🇺🇸 </span> <span class="country-code"> 04 </span> </div> <h3> United States </h3> <p> Study, work, business and visitor visa opportunities. </p> <div class="country-services"> <span>Study</span> <span>Work</span> <span>Business</span> </div> <a href="#contact"> Explore USA → </a> </div> <!-- GERMANY --> <div class="country-card"> <div class="country-top"> <span class="country-flag"> 🇩🇪 </span> <span class="country-code"> 05 </span> </div> <h3> Germany </h3> <p> Education, employment and job seeker visa opportunities. </p> <div class="country-services"> <span>Study</span> <span>Work</span> <span>Job Seeker</span> </div> <a href="#contact"> Explore Germany → </a> </div> <!-- NEW ZEALAND --> <div class="country-card"> <div class="country-top"> <span class="country-flag"> 🇳🇿 </span> <span class="country-code"> 06 </span> </div> <h3> New Zealand </h3> <p> Study, work and visitor visa opportunities. </p> <div class="country-services"> <span>Study</span> <span>Work</span> <span>Visitor</span> </div> <a href="#contact"> Explore NZ → </a> </div> </div> </div> </section> <!-- ===================================================== WHY CHOOSE US ===================================================== --> <section class="why section"> <div class="container why-grid"> <div class="why-content"> <p class="red-text"> WHY CHOOSE US </p> <h2> Professional Guidance. <span>Clear Direction.</span> </h2> <p> Immigration decisions can be complex. We help you understand your options and organize your journey with greater clarity. </p> <a href="#contact" class="btn"> Talk To Us </a> </div> <div class="why-boxes"> <div class="why-box"> <span class="why-number"> 01 </span> <div> <h3> Expert Guidance </h3> <p> Professional assistance throughout your immigration journey. </p> </div> </div> <div class="why-box"> <span class="why-number"> 02 </span> <div> <h3> Transparent Process </h3> <p> Clear communication and organized application support. </p> </div> </div> <div class="why-box"> <span class="why-number"> 03 </span> <div> <h3> Global Destinations </h3> <p> Solutions covering multiple international destinations. </p> </div> </div> <div class="why-box"> <span class="why-number"> 04 </span> <div> <h3> Dedicated Support </h3> <p> Support from initial consultation to application tracking. </p> </div> </div> </div> </div> </section>


<!-- ===================================================== CONTACT (FIXED) ===================================================== -->
<section id="contact" class="contact section">
    <div class="container">
        <div class="section-heading">
            <p>GET IN TOUCH</p>
            <h2>Start Your Immigration Journey</h2>
            <span>Tell us about your goals and our team will get back to you.</span>
        </div>

        <div class="contact-grid">

            <!-- CONTACT INFORMATION -->
            <div class="contact-info">
                <h3>Let's Talk</h3>
                <p>
                    Have questions about visas, study, work or immigration?
                    Send us your details and our team will help you understand your options.
                </p>
                <div class="contact-detail">
                    <strong>Phone</strong>
                    <span>+91 98765 43210</span>
                </div>
                <div class="contact-detail">
                    <strong>Email</strong>
                    <span>info@globalpath.com</span>
                </div>
                <div class="contact-detail">
                    <strong>Office</strong>
                    <span>New Delhi, India</span>
                </div>
            </div>

            <!-- CONTACT FORM -->
            <div class="contact-form">
                <form action="actions/contact_submit.php" method="POST">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Name</label>
                            <input type="text" name="name" class="form-control" placeholder="Enter your name" required>
                        </div>
                        <div class="form-group">
                            <label>Phone</label>
                            <input type="tel" name="phone" class="form-control" placeholder="Enter phone number" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" placeholder="Enter email address" required>
                    </div>

                    <div class="form-group">
                        <label>Service</label>
                        <select name="service" class="form-control" required>
                            <option value="">Select a service</option>
                            <option value="Study Visa">Study Visa</option>
                            <option value="Work Visa">Work Visa</option>
                            <option value="Permanent Residency">Permanent Residency</option>
                            <option value="Family Visa">Family Visa</option>
                            <option value="Visitor Visa">Visitor Visa</option>
                            <option value="Business Visa">Business Visa</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Message</label>
                        <textarea name="message" class="form-control" placeholder="Tell us about your requirements..." required></textarea>
                    </div>

                    <button type="submit" class="btn">Send Enquiry</button>
                </form>
            </div>

        </div>
    </div>

    <!-- SUCCESS POPUP — sibling of container, NOT nested inside the form -->
    <div class="popup-overlay" id="contactPopup" data-type="success">
        <div class="popup-box">
            <button class="popup-close" onclick="hideContactPopup()">&times;</button>

            <div class="popup-icon-wrap">
                <span class="sparkle sparkle-1"></span>
                <span class="sparkle sparkle-2"></span>
                <span class="sparkle sparkle-3"></span>
                <span class="sparkle sparkle-4"></span>
                <div class="popup-icon-circle">
                    <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"></polyline></svg>
                </div>
            </div>

            <h3>Message Sent Successfully!</h3>
            <div class="popup-divider"></div>
            <p>Thank you for contacting GlobalPath. Our team will get back to you soon.</p>
            <button class="popup-btn" onclick="hideContactPopup()">Close</button>
        </div>
    </div>
</section>

<script>
function showContactPopup() {
    document.getElementById('contactPopup').classList.add('active');
}
function hideContactPopup() {
    document.getElementById('contactPopup').classList.remove('active');
}
document.getElementById('contactPopup').addEventListener('click', function (e) {
    if (e.target === this) hideContactPopup();
});
document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') hideContactPopup();
});

<?php if ($contact_status === 'success'): ?>
    document.addEventListener('DOMContentLoaded', showContactPopup);
<?php endif; ?>
</script>

<!-- ===================================================== FAQ ===================================================== --> <section id="faq" class="faq section"> <div class="container"> <div class="section-heading"> <p> FAQ </p> <h2> Frequently Asked Questions </h2> <span> Find answers to common immigration questions. </span> </div> <div class="faq-list"> <details class="faq-item"> <summary> How do I start my immigration process? </summary> <p> You can start by submitting your enquiry through our contact form. Our team can then understand your requirements and discuss possible options. </p> </details> <details class="faq-item"> <summary> Which countries do you assist with? </summary> <p> We currently provide information and assistance for Canada, Australia, the UK, USA, Germany and New Zealand. </p> </details> <details class="faq-item"> <summary> Do you provide student visa assistance? </summary> <p> Yes. Our services include guidance related to study visa applications and the general documentation process. </p> </details> <details class="faq-item"> <summary> Can I track my application online? </summary> <p> Yes. Use the Track Application section and enter your application number to check the latest status stored in our system. </p> </details> <details class="faq-item"> <summary> How can I contact your team? </summary> <p> You can submit the contact form above and our team can get back to you using the contact details provided. </p> </details> </div> </div> </section>
<section class="application-section">

    <div class="container">

        <div class="section-heading">

            <p>START YOUR JOURNEY</p>

            <h2>
                Apply With GlobalVisa
            </h2>

            <span>
                Submit your application and our immigration
                experts will review your details.
            </span>

        </div>


        <form
            action="actions/application_submit.php"
            method="POST"
            class="application-form"
        >

            <div class="form-row">

                <div class="form-group">

                    <label>
                        Full Name *
                    </label>

                    <input
                        type="text"
                        name="name"
                        placeholder="Enter your full name"
                        required
                    >

                </div>


                <div class="form-group">

                    <label>
                        Email Address *
                    </label>

                    <input
                        type="email"
                        name="email"
                        placeholder="Enter your email"
                        required
                    >

                </div>

            </div>


            <div class="form-row">

                <div class="form-group">

                    <label>
                        Phone Number *
                    </label>

                    <input
                        type="tel"
                        name="phone"
                        placeholder="Enter phone number"
                        required
                    >

                </div>


                <div class="form-group">

                    <label>
                        Country *
                    </label>

                    <select name="country" required>

                        <option value="">
                            Select Country
                        </option>

                        <option value="Canada">
                            Canada
                        </option>

                        <option value="Australia">
                            Australia
                        </option>

                        <option value="United Kingdom">
                            United Kingdom
                        </option>

                        <option value="United States">
                            United States
                        </option>

                        <option value="Germany">
                            Germany
                        </option>

                        <option value="New Zealand">
                            New Zealand
                        </option>

                    </select>

                </div>

            </div>


            <div class="form-group">

                <label>
                    Visa Type *
                </label>

                <select name="visa_type" required>

                    <option value="">
                        Select Visa Type
                    </option>

                    <option value="Study Visa">
                        Study Visa
                    </option>

                    <option value="Work Visa">
                        Work Visa
                    </option>

                    <option value="Visitor Visa">
                        Visitor Visa
                    </option>

                    <option value="Business Visa">
                        Business Visa
                    </option>

                    <option value="Permanent Residency">
                        Permanent Residency
                    </option>

                    <option value="Family Sponsorship">
                        Family Sponsorship
                    </option>

                </select>

            </div>


            <div class="form-group">

                <label>
                    Additional Requirements
                </label>

                <textarea
                    name="remarks"
                    rows="5"
                    placeholder="Tell us about your requirements..."
                ></textarea>

            </div>


            <button
                type="submit"
                class="btn"
            >
                Submit Application
            </button>

        </form>

    </div>

</section>
 <!-- =====================================================
     STATISTICS
===================================================== -->

<section class="stats">

    <div class="container">

        <div class="stats-card">

            <div class="stat-item">

                <strong>10+</strong>

                <span>
                    Years Experience
                </span>

            </div>


            <div class="stat-item">

                <strong>25+</strong>

                <span>
                    Countries Served
                </span>

            </div>


            <div class="stat-item">

                <strong>5K+</strong>

                <span>
                    Applications Assisted
                </span>

            </div>


            <div class="stat-item">

                <strong>95%</strong>

                <span>
                    Client Satisfaction
                </span>

            </div>

        </div>

    </div>

</section>


<!-- ================= CONSULTATION CTA ================= -->

<section class="consultation">

    <div class="container consultation-box">

        <div class="consultation-content">

            <p class="red-text">
                START YOUR JOURNEY
            </p>

            <h2>
                Ready to Take the
                <span>Next Step?</span>
            </h2>

            <p>
                Get professional guidance for your immigration
                plans and discover the right pathway for you.
            </p>

        </div>


        <div class="consultation-actions">

            <a href="#contact" class="btn">
                Book a Consultation
            </a>

            

        </div>

    </div>

</section>
<?php if (isset($_GET['contact']) && $_GET['contact'] == 'success') { ?>

<div id="successPopup" class="popup-overlay">

    <div class="popup-card">

        <div class="popup-icon">✓</div>

        <h2>Message Sent Successfully</h2>

        <p>
            Thank you for contacting GlobalPath.
            Our team will contact you soon.
        </p>

        <button onclick="closePopup()">
            OK
        </button>

    </div>

</div>

<?php } ?>

 

<?php if ($status === "empty"): ?>

<script>
    alert("Please fill all required fields.");
</script>

<?php endif; ?>


<?php if ($status === "email"): ?>

<script>
    alert("Please enter a valid email address.");
</script>

<?php endif; ?>


<?php if ($status === "error"): ?>

<script>
    alert("Something went wrong. Please try again.");
</script>

<?php endif; ?>


<script>
function closePopup() {

    const popup = document.querySelector(".popup");

    if (popup) {
        popup.style.display = "none";
    }

}
</script>

<?php if ($application_status === "success"): ?>

<div class="success-popup" id="applicationPopup">

    <div class="success-popup-box">

        <button
            type="button"
            class="popup-close"
            onclick="closeApplicationPopup()"
        >
            &times;
        </button>

        <div class="success-icon">
            ✓
        </div>

        <h3>
            Application Submitted!
        </h3>

        <p>
            Your application has been submitted successfully.
        </p>

        <div class="application-number-box">

            <small>
                YOUR APPLICATION NUMBER
            </small>

            <strong>
                <?php echo htmlspecialchars($application_number); ?>
            </strong>

        </div>

        <p>
            Please save this number. You will need it
            to track your application.
        </p>

        <a
            href="track.php"
            class="popup-ok"
        >
            Track Application
        </a>

    </div>

</div>

<script>

function closeApplicationPopup() {

    const popup =
        document.getElementById("applicationPopup");

    if (popup) {
        popup.style.display = "none";
    }

}

</script>

<?php endif; ?>

<?php
require_once "includes/footer.php";
?>