<?php
// Start session for user authentication
session_start();

// Include database connection
require_once 'includes/config.php';

// Set page title
$pageTitle = 'Portfolio';

// Include header
include_once 'includes/header.php';
?>

<!-- Page Banner -->
<section class="page-banner">
    <div class="container">
        <h1 class="animate__animated animate__fadeInDown">Our Portfolio</h1>
        <p class="animate__animated animate__fadeInUp">Explore our creative work and design projects</p>
    </div>
</section>

<!-- Portfolio Filter -->
<section class="portfolio-filter">
    <div class="container">
        <div class="filter-buttons" data-aos="fade-up">
            <button class="filter-btn active" data-filter="all">All</button>
            <button class="filter-btn" data-filter="graphic-design">Graphic Design</button>
            <button class="filter-btn" data-filter="web-design">Web Design</button>
            <button class="filter-btn" data-filter="branding">Branding</button>
            <button class="filter-btn" data-filter="print">Print Design</button>
            <button class="filter-btn" data-filter="packaging">Packaging</button>
            <button class="filter-btn" data-filter="illustration">Illustration</button>
        </div>
    </div>
</section>

<!-- Portfolio Grid -->
<section class="portfolio-grid">
    <div class="container">
        <div class="portfolio-items">
            <!-- Portfolio Item 1 -->
            <div class="portfolio-item" data-category="branding" data-aos="fade-up">
                <div class="portfolio-img">
                    <img src="assets/images/portfolio/project-1.svg" alt="Brand Identity for Tech Startup">
                    <div class="portfolio-overlay">
                        <div class="overlay-content">
                            <h3>Brand Identity</h3>
                            <p>Tech Startup Rebrand</p>
                            <a href="#portfolio-modal-1" class="btn btn-light btn-sm portfolio-modal-trigger">View Project</a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Portfolio Item 2 -->
            <div class="portfolio-item" data-category="print" data-aos="fade-up" data-aos-delay="100">
                <div class="portfolio-img">
                    <img src="assets/images/portfolio/project-2.svg" alt="Magazine Layout Design">
                    <div class="portfolio-overlay">
                        <div class="overlay-content">
                            <h3>Print Design</h3>
                            <p>Magazine Layout</p>
                            <a href="#portfolio-modal-2" class="btn btn-light btn-sm portfolio-modal-trigger">View Project</a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Portfolio Item 3 -->
            <div class="portfolio-item" data-category="packaging" data-aos="fade-up" data-aos-delay="200">
                <div class="portfolio-img">
                    <img src="assets/images/portfolio/project-3.svg" alt="Product Packaging Design">
                    <div class="portfolio-overlay">
                        <div class="overlay-content">
                            <h3>Packaging Design</h3>
                            <p>Organic Food Product</p>
                            <a href="#portfolio-modal-3" class="btn btn-light btn-sm portfolio-modal-trigger">View Project</a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Portfolio Item 4 -->
            <div class="portfolio-item" data-category="web-design" data-aos="fade-up">
                <div class="portfolio-img">
                    <img src="assets/images/portfolio/project-4.svg" alt="E-commerce Website Design">
                    <div class="portfolio-overlay">
                        <div class="overlay-content">
                            <h3>Web Design</h3>
                            <p>E-commerce Platform</p>
                            <a href="#portfolio-modal-4" class="btn btn-light btn-sm portfolio-modal-trigger">View Project</a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Portfolio Item 5 -->
            <div class="portfolio-item" data-category="illustration" data-aos="fade-up" data-aos-delay="100">
                <div class="portfolio-img">
                    <img src="assets/images/portfolio/project-5.svg" alt="Custom Illustration Series">
                    <div class="portfolio-overlay">
                        <div class="overlay-content">
                            <h3>Illustration</h3>
                            <p>Character Design Series</p>
                            <a href="#portfolio-modal-5" class="btn btn-light btn-sm portfolio-modal-trigger">View Project</a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Portfolio Item 6 -->
            <div class="portfolio-item" data-category="graphic-design" data-aos="fade-up" data-aos-delay="200">
                <div class="portfolio-img">
                    <img src="assets/images/portfolio/project-6.svg" alt="Annual Report Design">
                    <div class="portfolio-overlay">
                        <div class="overlay-content">
                            <h3>Graphic Design</h3>
                            <p>Annual Report</p>
                            <a href="#portfolio-modal-6" class="btn btn-light btn-sm portfolio-modal-trigger">View Project</a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Portfolio Item 7 -->
            <div class="portfolio-item" data-category="branding" data-aos="fade-up">
                <div class="portfolio-img">
                    <img src="assets/images/portfolio/project-7.svg" alt="Restaurant Branding">
                    <div class="portfolio-overlay">
                        <div class="overlay-content">
                            <h3>Branding</h3>
                            <p>Restaurant Identity</p>
                            <a href="#portfolio-modal-7" class="btn btn-light btn-sm portfolio-modal-trigger">View Project</a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Portfolio Item 8 -->
            <div class="portfolio-item" data-category="print" data-aos="fade-up" data-aos-delay="100">
                <div class="portfolio-img">
                    <img src="assets/images/portfolio/project-8.svg" alt="Event Poster Design">
                    <div class="portfolio-overlay">
                        <div class="overlay-content">
                            <h3>Print Design</h3>
                            <p>Event Poster Series</p>
                            <a href="#portfolio-modal-8" class="btn btn-light btn-sm portfolio-modal-trigger">View Project</a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Portfolio Item 9 -->
            <div class="portfolio-item" data-category="web-design" data-aos="fade-up" data-aos-delay="200">
                <div class="portfolio-img">
                    <img src="assets/images/portfolio/project-9.svg" alt="Mobile App UI Design">
                    <div class="portfolio-overlay">
                        <div class="overlay-content">
                            <h3>UI/UX Design</h3>
                            <p>Mobile App Interface</p>
                            <a href="#portfolio-modal-9" class="btn btn-light btn-sm portfolio-modal-trigger">View Project</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Portfolio Modals -->
<!-- Modal 1 - Brand Identity -->
<div id="portfolio-modal-1" class="portfolio-modal">
    <div class="modal-content">
        <span class="close-modal">&times;</span>
        <div class="modal-container">
            <div class="modal-header">
                <h2>Tech Startup Rebrand</h2>
                <p class="category">Brand Identity</p>
            </div>
            <div class="modal-body">
                <div class="project-images">
                    <img src="assets/images/portfolio/project-1-detail.svg" alt="Brand Identity for Tech Startup">
                </div>
                <div class="project-info">
                    <div class="project-description">
                        <h3>Project Overview</h3>
                        <p>A complete brand identity redesign for a growing tech startup. The client needed a modern, versatile identity system that would appeal to both enterprise clients and individual consumers while conveying innovation and reliability.</p>
                        
                        <h3>The Challenge</h3>
                        <p>The existing brand lacked consistency and failed to communicate the company's core values. We needed to create a cohesive visual language that would work across digital and print applications while positioning the company as a forward-thinking industry leader.</p>
                        
                        <h3>The Solution</h3>
                        <p>We developed a flexible identity system centered around a dynamic logo that represents connectivity and growth. The color palette combines deep blues for trust with vibrant accent colors that signify innovation. The typography system balances professionalism with approachability, using a clean sans-serif for headlines and a highly readable serif for body text.</p>
                        
                        <h3>The Results</h3>
                        <p>The new brand identity has been successfully implemented across all touchpoints, resulting in increased brand recognition and positive feedback from both clients and employees. The company reported a 40% increase in website engagement and a significant improvement in conversion rates following the rebrand.</p>
                    </div>
                    <div class="project-meta">
                        <div class="meta-item">
                            <h4>Client</h4>
                            <p>TechNova Solutions</p>
                        </div>
                        <div class="meta-item">
                            <h4>Services</h4>
                            <p>Brand Strategy, Logo Design, Visual Identity, Brand Guidelines, Stationery Design</p>
                        </div>
                        <div class="meta-item">
                            <h4>Year</h4>
                            <p>2023</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal 2 - Print Design -->
<div id="portfolio-modal-2" class="portfolio-modal">
    <div class="modal-content">
        <span class="close-modal">&times;</span>
        <div class="modal-container">
            <div class="modal-header">
                <h2>Magazine Layout Design</h2>
                <p class="category">Print Design</p>
            </div>
            <div class="modal-body">
                <div class="project-images">
                    <img src="assets/images/portfolio/project-2-detail.svg" alt="Magazine Layout Design">
                </div>
                <div class="project-info">
                    <div class="project-description">
                        <h3>Project Overview</h3>
                        <p>A complete redesign of a quarterly lifestyle magazine, focusing on improved readability, visual hierarchy, and a contemporary aesthetic that appeals to a younger demographic while retaining existing readers.</p>
                        
                        <h3>The Challenge</h3>
                        <p>The magazine's previous design was outdated and failed to engage readers effectively. Content was dense and difficult to navigate, with inconsistent visual elements throughout the publication.</p>
                        
                        <h3>The Solution</h3>
                        <p>We created a flexible grid system that allows for dynamic layouts while maintaining consistency. The typography was updated with a modern, readable typeface family that works well in both headlines and body text. We introduced a cohesive color system and developed custom icons and illustrations to enhance the visual storytelling.</p>
                        
                        <h3>The Results</h3>
                        <p>The redesigned magazine has received overwhelmingly positive feedback from readers and advertisers alike. Newsstand sales increased by 25% following the redesign, and the publication has attracted new advertisers in previously untapped market segments.</p>
                    </div>
                    <div class="project-meta">
                        <div class="meta-item">
                            <h4>Client</h4>
                            <p>Urban Living Magazine</p>
                        </div>
                        <div class="meta-item">
                            <h4>Services</h4>
                            <p>Editorial Design, Typography, Layout Design, Art Direction, Illustration</p>
                        </div>
                        <div class="meta-item">
                            <h4>Year</h4>
                            <p>2022</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal 3 - Packaging Design -->
<div id="portfolio-modal-3" class="portfolio-modal">
    <div class="modal-content">
        <span class="close-modal">&times;</span>
        <div class="modal-container">
            <div class="modal-header">
                <h2>Organic Food Product Packaging</h2>
                <p class="category">Packaging Design</p>
            </div>
            <div class="modal-body">
                <div class="project-images">
                    <img src="assets/images/portfolio/project-3-detail.svg" alt="Product Packaging Design">
                </div>
                <div class="project-info">
                    <div class="project-description">
                        <h3>Project Overview</h3>
                        <p>A comprehensive packaging system for a new line of organic food products, designed to stand out on crowded retail shelves while communicating the brand's commitment to sustainability and natural ingredients.</p>
                        
                        <h3>The Challenge</h3>
                        <p>The organic food market is highly competitive, with many products vying for consumer attention. Our client needed packaging that would differentiate their products while clearly conveying their organic credentials and premium quality.</p>
                        
                        <h3>The Solution</h3>
                        <p>We developed a packaging system using recycled and biodegradable materials that aligned with the brand's eco-friendly values. The design features hand-drawn illustrations of ingredients, a natural color palette, and clear information hierarchy to help consumers quickly identify product benefits. Each product category has a distinct color code while maintaining overall brand consistency.</p>
                        
                        <h3>The Results</h3>
                        <p>The packaging has been highly successful in retail environments, with the client reporting a 45% increase in sales compared to their previous packaging. Consumer research showed that the new design significantly improved brand perception and purchase intent among the target audience.</p>
                    </div>
                    <div class="project-meta">
                        <div class="meta-item">
                            <h4>Client</h4>
                            <p>Natural Harvest Foods</p>
                        </div>
                        <div class="meta-item">
                            <h4>Services</h4>
                            <p>Packaging Design, Illustration, Typography, Sustainable Materials Consultation</p>
                        </div>
                        <div class="meta-item">
                            <h4>Year</h4>
                            <p>2023</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Additional modals would follow the same pattern -->

<!-- CTA Section -->
<section class="cta-section">
    <div class="container">
        <div class="cta-content" data-aos="fade-up">
            <h2>Ready to start your project?</h2>
            <p>Let's create something amazing together</p>
            <div class="cta-buttons">
                <a href="contact.php" class="btn btn-light">Get in Touch</a>
                <a href="services.php" class="btn btn-outline-light">Our Services</a>
            </div>
        </div>
    </div>
</section>

<!-- Add custom JavaScript for the portfolio page -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Portfolio filtering
        const filterButtons = document.querySelectorAll('.filter-btn');
        const portfolioItems = document.querySelectorAll('.portfolio-item');
        
        filterButtons.forEach(button => {
            button.addEventListener('click', function() {
                // Remove active class from all buttons
                filterButtons.forEach(btn => btn.classList.remove('active'));
                
                // Add active class to clicked button
                this.classList.add('active');
                
                // Get filter value
                const filterValue = this.getAttribute('data-filter');
                
                // Filter items
                portfolioItems.forEach(item => {
                    if (filterValue === 'all' || item.getAttribute('data-category') === filterValue) {
                        item.style.display = 'block';
                        setTimeout(() => {
                            item.classList.add('show');
                        }, 50);
                    } else {
                        item.classList.remove('show');
                        setTimeout(() => {
                            item.style.display = 'none';
                        }, 300);
                    }
                });
            });
        });
        
        // Portfolio modal functionality
        const modalTriggers = document.querySelectorAll('.portfolio-modal-trigger');
        const modals = document.querySelectorAll('.portfolio-modal');
        const closeButtons = document.querySelectorAll('.close-modal');
        
        // Open modal
        modalTriggers.forEach(trigger => {
            trigger.addEventListener('click', function(e) {
                e.preventDefault();
                const modalId = this.getAttribute('href');
                const modal = document.querySelector(modalId);
                
                if (modal) {
                    modal.style.display = 'block';
                    document.body.style.overflow = 'hidden'; // Prevent scrolling when modal is open
                    
                    setTimeout(() => {
                        modal.classList.add('show');
                    }, 50);
                }
            });
        });
        
        // Close modal
        closeButtons.forEach(button => {
            button.addEventListener('click', function() {
                const modal = this.closest('.portfolio-modal');
                
                modal.classList.remove('show');
                
                setTimeout(() => {
                    modal.style.display = 'none';
                    document.body.style.overflow = 'auto'; // Re-enable scrolling
                }, 300);
            });
        });
        
        // Close modal when clicking outside of modal content
        modals.forEach(modal => {
            modal.addEventListener('click', function(e) {
                if (e.target === this) {
                    modal.classList.remove('show');
                    
                    setTimeout(() => {
                        modal.style.display = 'none';
                        document.body.style.overflow = 'auto'; // Re-enable scrolling
                    }, 300);
                }
            });
        });
    });
</script>

<?php
// Include footer
include_once 'includes/footer.php';
?>