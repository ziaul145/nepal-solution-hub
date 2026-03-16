<footer class="main-footer">
    <div class="footer-glow"></div>
    <div class="container">
        <div class="footer-grid">
            <div class="nav-logo">
                <a href="index.php" class="">
                    <span class="logo-box">IT</span> solutions <span class="text-gradient">Hub</span>
                </a>
                <p>Empowering businesses with cutting-edge digital solutions and premium design experiences.</p>
                <div class="social-links">
                    <a href="#" class="social-icon"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#" class="social-icon"><i class="fa-brands fa-twitter"></i></a>
                    <a href="#" class="social-icon"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#" class="social-icon"><i class="fa-brands fa-linkedin-in"></i></a>
                </div>
            </div>

            <div class="footer-links">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="services.php">Services</a></li>
                    <li><a href="projects.php">Portfolio</a></li>
                </ul>
            </div>

            <div class="footer-links">
                <h4>Services</h4>
                <ul>
                    <li><a href="#">Web Development</a></li>
                    <li><a href="#">App Development</a></li>
                    <li><a href="#">UI/UX Design</a></li>
                    <li><a href="#">SEO Marketing</a></li>
                </ul>
            </div>

            <div class="footer-links">
                <h4>Contact Us</h4>
                <p>Kathmandu, Nepal</p>
                <p>info@ithubsolution.com</p>
                <p>+977 9800000000</p>
            </div>
        </div>

        <div class="footer-bottom">
            <p>© 2026 <span class="text-gradient">IT Solution Hub</span>. All rights reserved.</p>
            <div class="footer-legal">
                <a href="#">Privacy Policy</a>
                <a href="#">Terms of Service</a>
            </div>
        </div>
    </div>
</footer>
<script src="assets/js/script.js"></script>
<script>
    document.querySelectorAll('.glass-card').forEach(card => {
        card.addEventListener('mousemove', e => {
            const rect = card.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            card.style.setProperty('--mouse-x', `${x}px`);
            card.style.setProperty('--mouse-y', `${y}px`);
        });
    });
</script>