<?php
// Start session
session_start();

// Include configuration file
require_once 'includes/config.php';

// Set page title
$pageTitle = 'Contact';

// Include header
include 'includes/header.php';
?>

<!-- Page Banner -->
<section class="page-banner contact-banner">
    <div class="container">
        <h1 class="banner-title">Contact Us</h1>
        <p class="banner-subtitle">Let's start a conversation about your next project</p>
    </div>
</section>

<!-- Contact Information Section -->
<section class="contact-info-section">
    <div class="container">
        <div class="section-header">
            <h2>Get In Touch</h2>
            <p>We'd love to hear from you. Here's how you can reach us.</p>
        </div>
        
        <div class="contact-info-grid">
            <div class="contact-info-card">
                <div class="icon-container">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <h3>Our Location</h3>
                <p>123 Design Street, Creative District<br>New York, NY 10001</p>
            </div>
            
            <div class="contact-info-card">
                <div class="icon-container">
                    <i class="fas fa-phone-alt"></i>
                </div>
                <h3>Phone</h3>
                <p>+1 (555) 123-4567<br>Mon-Fri, 9am-6pm EST</p>
            </div>
            
            <div class="contact-info-card">
                <div class="icon-container">
                    <i class="fas fa-envelope"></i>
                </div>
                <h3>Email</h3>
                <p>info@mggraphics.com<br>support@mggraphics.com</p>
            </div>
            
            <div class="contact-info-card">
                <div class="icon-container">
                    <i class="fas fa-clock"></i>
                </div>
                <h3>Working Hours</h3>
                <p>Monday - Friday: 9am - 6pm<br>Saturday: 10am - 4pm</p>
            </div>
        </div>
    </div>
</section>

<!-- Contact Form Section -->
<section class="contact-form-section">
    <div class="container">
        <div class="contact-grid">
            <div class="contact-form-container">
                <h2>Send Us a Message</h2>
                <form id="contactForm" class="contact-form" action="#" method="post">
                    <div class="form-group">
                        <label for="name">Your Name</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Your Email</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone">
                    </div>
                    
                    <div class="form-group">
                        <label for="subject">Subject</label>
                        <input type="text" id="subject" name="subject" required>
                    </div>
                    
                    <div class="form-group full-width">
                        <label for="message">Your Message</label>
                        <textarea id="message" name="message" rows="6" required></textarea>
                    </div>
                    
                    <div class="form-group full-width">
                        <div class="checkbox-container">
                            <input type="checkbox" id="consent" name="consent" required>
                            <label for="consent">I agree to the privacy policy and consent to being contacted regarding my inquiry.</label>
                        </div>
                    </div>
                    
                    <div class="form-group full-width">
                        <button type="submit" class="submit-btn">Send Message</button>
                    </div>
                </form>
            </div>
            
            <div class="contact-image-container">
                <img src="assets/images/contact/contact-image.svg" alt="Contact Us" class="contact-image">
                <div class="social-links">
                    <h3>Follow Us</h3>
                    <div class="social-icons">
                        <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-behance"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
<section class="map-section">
    <div class="container">
        <div class="section-header">
            <h2>Find Us</h2>
            <p>Visit our studio in the heart of the Creative District</p>
        </div>
    </div>
    <div class="map-container">
        <!-- Map placeholder - in a real implementation, this would be replaced with an actual map API -->
        <div class="map-placeholder">
            <img src="assets/images/contact/map.svg" alt="Location Map" class="map-image">
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="faq-section">
    <div class="container">
        <div class="section-header">
            <h2>Frequently Asked Questions</h2>
            <p>Find answers to common questions about our services</p>
        </div>
        
        <div class="faq-container">
            <div class="faq-item">
                <div class="faq-question">
                    <h3>What is your typical project timeline?</h3>
                    <span class="toggle-icon">+</span>
                </div>
                <div class="faq-answer">
                    <p>Project timelines vary depending on scope and complexity. A typical branding project takes 4-6 weeks, while website design may take 6-8 weeks. We'll provide a detailed timeline during our initial consultation.</p>
                </div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question">
                    <h3>How do you determine pricing for projects?</h3>
                    <span class="toggle-icon">+</span>
                </div>
                <div class="faq-answer">
                    <p>Our pricing is based on project scope, complexity, and timeline. We offer customized quotes after understanding your specific needs. We're transparent about our pricing structure and will provide detailed proposals.</p>
                </div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question">
                    <h3>Do you offer revisions to your designs?</h3>
                    <span class="toggle-icon">+</span>
                </div>
                <div class="faq-answer">
                    <p>Yes, we include a set number of revision rounds in all our project packages. We believe in collaborative design and want to ensure you're completely satisfied with the final result.</p>
                </div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question">
                    <h3>Can you work with clients remotely?</h3>
                    <span class="toggle-icon">+</span>
                </div>
                <div class="faq-answer">
                    <p>Absolutely! We work with clients worldwide. Our process is designed to be effective regardless of location, using video calls, collaborative tools, and regular updates to ensure smooth communication.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action Section -->
<section class="cta-section contact-cta">
    <div class="container">
        <div class="cta-content">
            <h2>Ready to Start Your Project?</h2>
            <p>Let's create something amazing together. Reach out today to discuss your vision.</p>
            <a href="#contactForm" class="cta-btn">Get Started</a>
        </div>
    </div>
</section>

<script>
    // FAQ Toggle Functionality
    document.addEventListener('DOMContentLoaded', function() {
        const faqItems = document.querySelectorAll('.faq-question');
        
        faqItems.forEach(item => {
            item.addEventListener('click', function() {
                const parent = this.parentElement;
                const answer = this.nextElementSibling;
                const icon = this.querySelector('.toggle-icon');
                
                // Toggle active class
                parent.classList.toggle('active');
                
                // Toggle icon
                if (parent.classList.contains('active')) {
                    icon.textContent = '-';
                } else {
                    icon.textContent = '+';
                }
                
                // Toggle answer visibility
                if (parent.classList.contains('active')) {
                    answer.style.maxHeight = answer.scrollHeight + 'px';
                } else {
                    answer.style.maxHeight = '0';
                }
            });
        });
    });
    
    // Smooth scroll to contact form when CTA button is clicked
    document.addEventListener('DOMContentLoaded', function() {
        const ctaBtn = document.querySelector('.cta-btn');
        
        if (ctaBtn) {
            ctaBtn.addEventListener('click', function(e) {
                e.preventDefault();
                
                const targetId = this.getAttribute('href');
                const targetElement = document.querySelector(targetId);
                
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 100,
                        behavior: 'smooth'
                    });
                }
            });
        }
    });
</script>

<?php
// Include footer
include 'includes/footer.php';
?>