<?php
// Start session for user authentication
session_start();

// Include database connection
require_once 'includes/config.php';

// Set page title
$pageTitle = 'Services';

// Include header
include_once 'includes/header.php';
?>

<!-- Page Banner -->
<section class="page-banner">
    <div class="container">
        <h1 class="animate__animated animate__fadeInDown">Our Services</h1>
        <p class="animate__animated animate__fadeInUp">Professional design solutions tailored to your needs</p>
    </div>
</section>

<!-- Services Overview -->
<section class="services-overview">
    <div class="container">
        <div class="section-header">
            <h2>What We Offer</h2>
            <p>Comprehensive design solutions to help your business stand out</p>
        </div>
        
        <div class="services-grid">
            <!-- Graphic Design Service -->
            <div class="service-card" id="graphic-design" data-aos="fade-up">
                <div class="service-icon">
                    <i class="fas fa-paint-brush"></i>
                </div>
                <h3>Graphic Design</h3>
                <p>Professional designs that communicate your brand message effectively.</p>
                <ul class="service-features">
                    <li><i class="fas fa-check"></i> Logo Design</li>
                    <li><i class="fas fa-check"></i> Marketing Materials</li>
                    <li><i class="fas fa-check"></i> Social Media Graphics</li>
                    <li><i class="fas fa-check"></i> Infographics</li>
                </ul>
                <a href="#graphic-design-details" class="btn btn-outline service-details-btn">Learn More</a>
            </div>
            
            <!-- Web Design Service -->
            <div class="service-card" id="web-design" data-aos="fade-up" data-aos-delay="100">
                <div class="service-icon">
                    <i class="fas fa-desktop"></i>
                </div>
                <h3>Web Design</h3>
                <p>Responsive websites that look great on any device.</p>
                <ul class="service-features">
                    <li><i class="fas fa-check"></i> Responsive Design</li>
                    <li><i class="fas fa-check"></i> UI/UX Design</li>
                    <li><i class="fas fa-check"></i> Website Redesign</li>
                    <li><i class="fas fa-check"></i> Landing Pages</li>
                </ul>
                <a href="#web-design-details" class="btn btn-outline service-details-btn">Learn More</a>
            </div>
            
            <!-- Brand Identity Service -->
            <div class="service-card" id="branding" data-aos="fade-up" data-aos-delay="200">
                <div class="service-icon">
                    <i class="fas fa-bullhorn"></i>
                </div>
                <h3>Brand Identity</h3>
                <p>Comprehensive branding solutions to make your business stand out.</p>
                <ul class="service-features">
                    <li><i class="fas fa-check"></i> Brand Strategy</li>
                    <li><i class="fas fa-check"></i> Visual Identity</li>
                    <li><i class="fas fa-check"></i> Brand Guidelines</li>
                    <li><i class="fas fa-check"></i> Brand Messaging</li>
                </ul>
                <a href="#branding-details" class="btn btn-outline service-details-btn">Learn More</a>
            </div>
            
            <!-- Print Design Service -->
            <div class="service-card" id="print-design" data-aos="fade-up" data-aos-delay="300">
                <div class="service-icon">
                    <i class="fas fa-print"></i>
                </div>
                <h3>Print Design</h3>
                <p>High-quality print materials that leave a lasting impression.</p>
                <ul class="service-features">
                    <li><i class="fas fa-check"></i> Business Cards</li>
                    <li><i class="fas fa-check"></i> Brochures & Flyers</li>
                    <li><i class="fas fa-check"></i> Posters & Banners</li>
                    <li><i class="fas fa-check"></i> Packaging Design</li>
                </ul>
                <a href="#print-design-details" class="btn btn-outline service-details-btn">Learn More</a>
            </div>
            
            <!-- Packaging Design Service -->
            <div class="service-card" id="packaging" data-aos="fade-up" data-aos-delay="400">
                <div class="service-icon">
                    <i class="fas fa-box-open"></i>
                </div>
                <h3>Packaging Design</h3>
                <p>Eye-catching packaging that enhances your product's appeal.</p>
                <ul class="service-features">
                    <li><i class="fas fa-check"></i> Product Packaging</li>
                    <li><i class="fas fa-check"></i> Label Design</li>
                    <li><i class="fas fa-check"></i> Box Design</li>
                    <li><i class="fas fa-check"></i> Mockups</li>
                </ul>
                <a href="#packaging-details" class="btn btn-outline service-details-btn">Learn More</a>
            </div>
            
            <!-- Illustration Service -->
            <div class="service-card" id="illustration" data-aos="fade-up" data-aos-delay="500">
                <div class="service-icon">
                    <i class="fas fa-pencil-alt"></i>
                </div>
                <h3>Illustration</h3>
                <p>Custom illustrations that bring your ideas to life.</p>
                <ul class="service-features">
                    <li><i class="fas fa-check"></i> Digital Illustration</li>
                    <li><i class="fas fa-check"></i> Character Design</li>
                    <li><i class="fas fa-check"></i> Editorial Illustration</li>
                    <li><i class="fas fa-check"></i> Icon Design</li>
                </ul>
                <a href="#illustration-details" class="btn btn-outline service-details-btn">Learn More</a>
            </div>
        </div>
    </div>
</section>

<!-- Service Details Sections -->
<div class="service-details-container">
    <!-- Graphic Design Details -->
    <section id="graphic-design-details" class="service-details">
        <div class="container">
            <div class="service-details-content">
                <div class="service-details-text" data-aos="fade-right">
                    <h2>Graphic Design</h2>
                    <p class="service-tagline">Visually communicate your message with impact</p>
                    <p>Our graphic design services help businesses create visual content that communicates messages effectively and leaves a lasting impression on your audience. We combine creativity with strategic thinking to deliver designs that not only look great but also achieve your business objectives.</p>
                    <p>Whether you need a complete visual identity or standalone graphics for a specific campaign, our team of experienced designers will work closely with you to understand your needs and deliver solutions that exceed your expectations.</p>
                    
                    <h3>Our Graphic Design Services Include:</h3>
                    <ul class="service-list">
                        <li>
                            <strong>Logo Design:</strong> Create a distinctive visual mark that represents your brand's identity and values.
                        </li>
                        <li>
                            <strong>Marketing Materials:</strong> Design compelling visuals for your marketing campaigns, including ads, posters, and banners.
                        </li>
                        <li>
                            <strong>Social Media Graphics:</strong> Develop eye-catching graphics optimized for different social media platforms to boost engagement.
                        </li>
                        <li>
                            <strong>Infographics:</strong> Transform complex information into visually appealing and easy-to-understand graphics.
                        </li>
                    </ul>
                    
                    <a href="contact.php" class="btn btn-primary mt-4">Get a Quote</a>
                </div>
                
                <div class="service-details-image" data-aos="fade-left">
                    <img src="assets/images/services/graphic-design.svg" alt="Graphic Design Service">
                </div>
            </div>
        </div>
    </section>
    
    <!-- Web Design Details -->
    <section id="web-design-details" class="service-details">
        <div class="container">
            <div class="service-details-content reverse">
                <div class="service-details-text" data-aos="fade-left">
                    <h2>Web Design</h2>
                    <p class="service-tagline">Create a stunning online presence that converts</p>
                    <p>In today's digital world, your website is often the first point of contact between your business and potential customers. Our web design services focus on creating responsive, user-friendly websites that not only look beautiful but also drive conversions and support your business goals.</p>
                    <p>We combine aesthetics with functionality to deliver websites that provide an exceptional user experience across all devices. Our designs are built with SEO best practices in mind to help improve your online visibility.</p>
                    
                    <h3>Our Web Design Services Include:</h3>
                    <ul class="service-list">
                        <li>
                            <strong>Responsive Design:</strong> Create websites that adapt seamlessly to different screen sizes and devices.
                        </li>
                        <li>
                            <strong>UI/UX Design:</strong> Develop intuitive user interfaces and experiences that guide visitors toward taking action.
                        </li>
                        <li>
                            <strong>Website Redesign:</strong> Transform your existing website with a fresh, modern design that aligns with current web standards.
                        </li>
                        <li>
                            <strong>Landing Pages:</strong> Design high-converting landing pages for specific campaigns or product launches.
                        </li>
                    </ul>
                    
                    <a href="contact.php" class="btn btn-primary mt-4">Get a Quote</a>
                </div>
                
                <div class="service-details-image" data-aos="fade-right">
                    <img src="assets/images/services/web-design.svg" alt="Web Design Service">
                </div>
            </div>
        </div>
    </section>
    
    <!-- Brand Identity Details -->
    <section id="branding-details" class="service-details">
        <div class="container">
            <div class="service-details-content">
                <div class="service-details-text" data-aos="fade-right">
                    <h2>Brand Identity</h2>
                    <p class="service-tagline">Build a cohesive brand that resonates with your audience</p>
                    <p>Your brand is more than just a logo—it's the complete experience customers have with your business. Our branding services help you develop a cohesive identity that communicates your values, differentiates you from competitors, and creates emotional connections with your audience.</p>
                    <p>We take a strategic approach to branding, starting with understanding your business goals, target audience, and market position. This foundation guides the development of visual and verbal elements that work together to tell your brand story.</p>
                    
                    <h3>Our Brand Identity Services Include:</h3>
                    <ul class="service-list">
                        <li>
                            <strong>Brand Strategy:</strong> Define your brand's positioning, values, personality, and messaging to guide all branding efforts.
                        </li>
                        <li>
                            <strong>Visual Identity:</strong> Develop a cohesive visual system including logo, color palette, typography, and imagery.
                        </li>
                        <li>
                            <strong>Brand Guidelines:</strong> Create comprehensive guidelines to ensure consistent application of your brand across all touchpoints.
                        </li>
                        <li>
                            <strong>Brand Messaging:</strong> Craft a distinctive voice and messaging framework that resonates with your target audience.
                        </li>
                    </ul>
                    
                    <a href="contact.php" class="btn btn-primary mt-4">Get a Quote</a>
                </div>
                
                <div class="service-details-image" data-aos="fade-left">
                    <img src="assets/images/services/branding.svg" alt="Brand Identity Service">
                </div>
            </div>
        </div>
    </section>
    
    <!-- Print Design Details -->
    <section id="print-design-details" class="service-details">
        <div class="container">
            <div class="service-details-content reverse">
                <div class="service-details-text" data-aos="fade-left">
                    <h2>Print Design</h2>
                    <p class="service-tagline">Create tangible brand experiences</p>
                    <p>Despite the digital revolution, print materials remain a powerful way to connect with your audience. Our print design services help you create tangible brand experiences that make a lasting impression and complement your digital presence.</p>
                    <p>We understand the technical requirements of print production and design with both aesthetics and practicality in mind. From selecting the right paper stock to ensuring color accuracy, we handle all the details to deliver high-quality print materials.</p>
                    
                    <h3>Our Print Design Services Include:</h3>
                    <ul class="service-list">
                        <li>
                            <strong>Business Cards:</strong> Design professional cards that make a memorable first impression.
                        </li>
                        <li>
                            <strong>Brochures & Flyers:</strong> Create informative and visually appealing materials that effectively communicate your offerings.
                        </li>
                        <li>
                            <strong>Posters & Banners:</strong> Design eye-catching large-format graphics for events, retail spaces, and promotions.
                        </li>
                        <li>
                            <strong>Stationery:</strong> Develop consistent letterheads, envelopes, and other business stationery that reinforces your brand.
                        </li>
                    </ul>
                    
                    <a href="contact.php" class="btn btn-primary mt-4">Get a Quote</a>
                </div>
                
                <div class="service-details-image" data-aos="fade-right">
                    <img src="assets/images/services/print-design.svg" alt="Print Design Service">
                </div>
            </div>
        </div>
    </section>
    
    <!-- Packaging Design Details -->
    <section id="packaging-details" class="service-details">
        <div class="container">
            <div class="service-details-content">
                <div class="service-details-text" data-aos="fade-right">
                    <h2>Packaging Design</h2>
                    <p class="service-tagline">Turn your product into a shelf standout</p>
                    <p>Packaging is often the first physical interaction customers have with your product. Our packaging design services help you create functional, attractive packaging that protects your product while communicating its value and enticing customers to purchase.</p>
                    <p>We consider both the practical aspects of packaging (materials, structure, production costs) and the emotional impact it has on consumers. Our designs aim to create a memorable unboxing experience that enhances your overall brand experience.</p>
                    
                    <h3>Our Packaging Design Services Include:</h3>
                    <ul class="service-list">
                        <li>
                            <strong>Product Packaging:</strong> Design packaging that stands out on shelves and communicates your product's benefits.
                        </li>
                        <li>
                            <strong>Label Design:</strong> Create attractive and informative labels for bottles, jars, and other containers.
                        </li>
                        <li>
                            <strong>Box Design:</strong> Develop custom box designs for retail products, subscription boxes, or shipping.
                        </li>
                        <li>
                            <strong>Mockups:</strong> Provide realistic 3D mockups to visualize how your packaging will look in the real world.
                        </li>
                    </ul>
                    
                    <a href="contact.php" class="btn btn-primary mt-4">Get a Quote</a>
                </div>
                
                <div class="service-details-image" data-aos="fade-left">
                    <img src="assets/images/services/packaging.svg" alt="Packaging Design Service">
                </div>
            </div>
        </div>
    </section>
    
    <!-- Illustration Details -->
    <section id="illustration-details" class="service-details">
        <div class="container">
            <div class="service-details-content reverse">
                <div class="service-details-text" data-aos="fade-left">
                    <h2>Illustration</h2>
                    <p class="service-tagline">Bring your ideas to life with custom artwork</p>
                    <p>Custom illustrations add a unique, personal touch to your brand communications. Our illustration services help you create distinctive visuals that can't be found in stock libraries and perfectly align with your brand identity.</p>
                    <p>Whether you need character designs, editorial illustrations, or decorative elements, our illustrators can work in various styles to match your brand's personality and the specific needs of your project.</p>
                    
                    <h3>Our Illustration Services Include:</h3>
                    <ul class="service-list">
                        <li>
                            <strong>Digital Illustration:</strong> Create custom artwork for websites, apps, marketing materials, and more.
                        </li>
                        <li>
                            <strong>Character Design:</strong> Develop mascots or characters that personify your brand and connect with your audience.
                        </li>
                        <li>
                            <strong>Editorial Illustration:</strong> Produce illustrations that complement and enhance written content.
                        </li>
                        <li>
                            <strong>Icon Design:</strong> Create consistent icon sets that simplify complex concepts and enhance user experience.
                        </li>
                    </ul>
                    
                    <a href="contact.php" class="btn btn-primary mt-4">Get a Quote</a>
                </div>
                
                <div class="service-details-image" data-aos="fade-right">
                    <img src="assets/images/services/illustration.svg" alt="Illustration Service">
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Process Section -->
<section class="process">
    <div class="container">
        <div class="section-header">
            <h2>Our Process</h2>
            <p>How we bring your vision to life</p>
        </div>
        
        <div class="process-timeline">
            <div class="process-step" data-aos="fade-up">
                <div class="process-number">1</div>
                <div class="process-content">
                    <h3>Discovery</h3>
                    <p>We start by understanding your business, goals, target audience, and project requirements through in-depth consultation.</p>
                </div>
            </div>
            
            <div class="process-step" data-aos="fade-up" data-aos-delay="100">
                <div class="process-number">2</div>
                <div class="process-content">
                    <h3>Strategy</h3>
                    <p>Based on our findings, we develop a strategic approach that aligns with your objectives and resonates with your audience.</p>
                </div>
            </div>
            
            <div class="process-step" data-aos="fade-up" data-aos-delay="200">
                <div class="process-number">3</div>
                <div class="process-content">
                    <h3>Design</h3>
                    <p>Our creative team develops design concepts that bring your vision to life while adhering to brand guidelines.</p>
                </div>
            </div>
            
            <div class="process-step" data-aos="fade-up" data-aos-delay="300">
                <div class="process-number">4</div>
                <div class="process-content">
                    <h3>Refinement</h3>
                    <p>We collaborate with you to refine the designs based on your feedback until they perfectly meet your expectations.</p>
                </div>
            </div>
            
            <div class="process-step" data-aos="fade-up" data-aos-delay="400">
                <div class="process-number">5</div>
                <div class="process-content">
                    <h3>Delivery</h3>
                    <p>Once approved, we prepare and deliver the final files in all required formats for your immediate use.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="faq">
    <div class="container">
        <div class="section-header">
            <h2>Frequently Asked Questions</h2>
            <p>Answers to common questions about our services</p>
        </div>
        
        <div class="faq-container" data-aos="fade-up">
            <div class="faq-item">
                <div class="faq-question">
                    <h3>How long does a typical design project take?</h3>
                    <span class="faq-toggle"><i class="fas fa-plus"></i></span>
                </div>
                <div class="faq-answer">
                    <p>Project timelines vary depending on the scope and complexity. A logo design might take 2-3 weeks, while a complete brand identity could take 4-6 weeks. Website designs typically take 4-8 weeks from concept to completion. During our initial consultation, we'll provide a more specific timeline based on your project requirements.</p>
                </div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question">
                    <h3>How do you price your design services?</h3>
                    <span class="faq-toggle"><i class="fas fa-plus"></i></span>
                </div>
                <div class="faq-answer">
                    <p>We offer both project-based and retainer pricing models. Project-based pricing is determined by the scope, complexity, and timeline of your specific needs. Retainer arrangements are ideal for ongoing design support. We provide detailed quotes after understanding your requirements during the initial consultation.</p>
                </div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question">
                    <h3>Do you offer revisions to the designs?</h3>
                    <span class="faq-toggle"><i class="fas fa-plus"></i></span>
                </div>
                <div class="faq-answer">
                    <p>Yes, our design process includes revision rounds. The number of revisions depends on the project type and is specified in our agreement. We believe in collaborative design and work closely with you to ensure the final result meets your expectations. Additional revisions beyond the included rounds can be arranged at an hourly rate.</p>
                </div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question">
                    <h3>What information do you need to start a project?</h3>
                    <span class="faq-toggle"><i class="fas fa-plus"></i></span>
                </div>
                <div class="faq-answer">
                    <p>To get started, we need information about your business, target audience, project goals, and any existing brand materials. We'll provide a detailed questionnaire to gather this information efficiently. For specific projects, we may request additional details. The more information you provide, the better we can align our designs with your vision.</p>
                </div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question">
                    <h3>Do you provide the source files of the designs?</h3>
                    <span class="faq-toggle"><i class="fas fa-plus"></i></span>
                </div>
                <div class="faq-answer">
                    <p>Yes, upon project completion and final payment, we provide all relevant source files and assets. For logos and brand identities, you'll receive various file formats suitable for different applications. For web designs, we provide design files that can be handed off to developers. We ensure you have everything needed to implement and maintain your designs.</p>
                </div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question">
                    <h3>Can you work with clients remotely?</h3>
                    <span class="faq-toggle"><i class="fas fa-plus"></i></span>
                </div>
                <div class="faq-answer">
                    <p>Absolutely! We work with clients worldwide and have established efficient remote collaboration processes. We use video conferencing for meetings, collaborative tools for feedback, and secure file sharing for deliverables. Our process ensures smooth communication regardless of geographical location.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="container">
        <div class="cta-content" data-aos="fade-up">
            <h2>Ready to elevate your brand?</h2>
            <p>Let's create something amazing together</p>
            <div class="cta-buttons">
                <a href="contact.php" class="btn btn-light">Get in Touch</a>
                <a href="portfolio.php" class="btn btn-outline-light">View Our Work</a>
            </div>
        </div>
    </div>
</section>

<!-- Add custom JavaScript for the services page -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // FAQ Toggle
        const faqItems = document.querySelectorAll('.faq-item');
        
        faqItems.forEach(item => {
            const question = item.querySelector('.faq-question');
            const answer = item.querySelector('.faq-answer');
            const icon = item.querySelector('.faq-toggle i');
            
            question.addEventListener('click', () => {
                // Close all other items
                faqItems.forEach(otherItem => {
                    if (otherItem !== item && otherItem.classList.contains('active')) {
                        otherItem.classList.remove('active');
                        otherItem.querySelector('.faq-answer').style.maxHeight = null;
                        otherItem.querySelector('.faq-toggle i').className = 'fas fa-plus';
                    }
                });
                
                // Toggle current item
                item.classList.toggle('active');
                
                if (item.classList.contains('active')) {
                    answer.style.maxHeight = answer.scrollHeight + 'px';
                    icon.className = 'fas fa-minus';
                } else {
                    answer.style.maxHeight = null;
                    icon.className = 'fas fa-plus';
                }
            });
        });
        
        // Service Details Button
        const serviceDetailsBtns = document.querySelectorAll('.service-details-btn');
        
        serviceDetailsBtns.forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                
                const targetId = this.getAttribute('href');
                const targetSection = document.querySelector(targetId);
                
                if (targetSection) {
                    // Smooth scroll to target section
                    window.scrollTo({
                        top: targetSection.offsetTop - 80,
                        behavior: 'smooth'
                    });
                    
                    // Add highlight animation
                    targetSection.classList.add('highlight');
                    setTimeout(() => {
                        targetSection.classList.remove('highlight');
                    }, 1500);
                }
            });
        });
    });
</script>

<?php
// Include footer
include_once 'includes/footer.php';
?>