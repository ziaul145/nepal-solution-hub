<?php include 'includes/header.php'; ?>

<div class="page-wrapper">
    <section class="contact-hero">
        <div class="container">
            <span class="badge">Get In Touch</span>
            <h1>Let’s build something <span class="text-gradient">extraordinary</span></h1>
            <p>Have a project in mind? Reach out and let's start the conversation.</p>
        </div>
    </section>

    <section class="container contact-section">
        <div class="contact-wrapper">

            <div class="contact-info-panel">
                <div class="info-item">
                    <div class="info-icon"><i class="fa-solid fa-location-dot"></i></div>
                    <div>
                        <h4>Our Location</h4>
                        <p>Kathmandu, Nepal</p>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon"><i class="fa-solid fa-envelope"></i></div>
                    <div>
                        <h4>Email Us</h4>
                        <p>info@ithubsolution.com</p>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon"><i class="fa-solid fa-phone"></i></div>
                    <div>
                        <h4>Call Now</h4>
                        <p>+977 9800000000</p>
                    </div>
                </div>

                <div class="social-box">
                    <h4>Follow Our Journey</h4>
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>

            <div class="contact-form-panel">
                <form action="https://formspree.io/f/mldbgyvz" method="POST">
                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" name="name" placeholder="John Doe" required>
                    </div>
                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" name="email" placeholder="john@example.com" required>
                    </div>
                    <div class="form-group">
                        <label>Service Interested In</label>
                        <select name="service">
                            <option>Web Development</option>
                            <option>Mobile App</option>
                            <option>UI/UX Design</option>
                            <option>SEO & Marketing</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Message</label>
                        <textarea name="message" rows="5" placeholder="Tell us about your project..."></textarea>
                    </div>
                    <div class="text-end">
                        <button type="submit" class="btn btn-primary">Send Message</button>
                    </div>
                </form>
            </div>

        </div>
    </section>
</div>

<?php include 'includes/footer.php'; ?>