<?php
// Start session for user authentication
session_start();

// Include database connection
require_once 'includes/config.php';

// Set page title
$pageTitle = 'Home';

// Include header
include_once 'includes/header.php';
?>  

<!-- Hero Section with Animation -->
<section class="hero">
    <div class="container">
        <div class="hero-content">
            <h1 class="animate__animated animate__fadeInDown">MG GRAPHICS</h1>
            <p class="animate__animated animate__fadeInUp">Home Of Graphics Design</p>
            <div class="cta-buttons animate__animated animate__fadeInUp animate__delay-1s">
                <a href="#portfolio" class="btn btn-primary">View Portfolio</a>
                <a href="contact.php" class="btn btn-outline">Get In Touch</a>
            </div>
        </div>
        <div class="hero-image animate__animated animate__fadeIn animate__delay-1s">
            <img src="assets/images/hero-image.svg" alt="Creative Design Illustration">
        </div>
    </div>
</section>

<!-- Services Section -->
<section id="services" class="services">
    <div class="container">
        <div class="section-header">
            <h2>Our Services</h2>
            <p>Professional design solutions for your business</p>
        </div>
        <div class="services-grid">
            <div class="service-card" data-aos="fade-up">
                <div class="service-icon">
                    <i class="fas fa-paint-brush"></i>
                </div>
                <h3>Graphic Design</h3>
                <p>Professional designs that communicate your brand message effectively.</p>
            </div>
            <div class="service-card" data-aos="fade-up" data-aos-delay="100">
                <div class="service-icon">
                    <i class="fas fa-desktop"></i>
                </div>
                <h3>Web Design</h3>
                <p>Responsive websites that look great on any device.</p>
            </div>
            <div class="service-card" data-aos="fade-up" data-aos-delay="200">
                <div class="service-icon">
                    <i class="fas fa-bullhorn"></i>
                </div>
                <h3>Brand Identity</h3>
                <p>Comprehensive branding solutions to make your business stand out.</p>
            </div>
            <div class="service-card" data-aos="fade-up" data-aos-delay="300">
                <div class="service-icon">
                    <i class="fas fa-camera"></i>
                </div>
                <h3>Photo Editing</h3>
                <p>Professional photo retouching and manipulation services.</p>
            </div>
        </div>
    </div>
</section>

<!-- Portfolio Section -->
<section id="portfolio" class="portfolio">
    <div class="container">
        <div class="section-header">
            <h2>Portfolio</h2>
            <p>Check out some of our recent work</p>
        </div>
        <div class="portfolio-filter">
            <button class="filter-btn active" data-filter="all">All</button>
            <button class="filter-btn" data-filter="branding">Branding</button>
            <button class="filter-btn" data-filter="web">Web Design</button>
            <button class="filter-btn" data-filter="print">Print</button>
        </div>
        <div class="portfolio-grid">
            <?php
            // Fetch portfolio items from database
            if ($pdo !== null) {
                $query = "SELECT * FROM portfolio_items ORDER BY created_at DESC LIMIT 6";
                $stmt = $pdo->prepare($query);
                $stmt->execute();
                
                if ($stmt->rowCount() > 0) {
                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        echo '<div class="portfolio-item" data-category="' . $row['category'] . '" data-aos="fade-up">';
                        echo '<div class="portfolio-image">';
                        echo '<img src="assets/images/portfolio/' . $row['image'] . '" alt="' . $row['title'] . '">';
                        echo '<div class="portfolio-overlay">';
                        echo '<div class="portfolio-info">';
                        echo '<h3>' . $row['title'] . '</h3>';
                        echo '<p>' . $row['category'] . '</p>';
                        echo '<a href="portfolio-single.php?id=' . $row['id'] . '" class="btn-view">View Details</a>';
                        echo '</div></div></div></div>';
                    }
                } else {
                    // Display placeholder items if no database items exist
                    for ($i = 1; $i <= 6; $i++) {
                        echo '<div class="portfolio-item" data-category="branding" data-aos="fade-up">';
                        echo '<div class="portfolio-image">';
                        echo '<img src="assets/images/portfolio/project-' . $i . '.svg" alt="Portfolio Item ' . $i . '">';
                        echo '<div class="portfolio-overlay">';
                        echo '<div class="portfolio-info">';
                        echo '<h3>Project Title ' . $i . '</h3>';
                        echo '<p>Branding</p>';
                        echo '<a href="#" class="btn-view">View Details</a>';
                        echo '</div></div></div></div>';
                    }
                }
            } else {
                // Display placeholder items if database connection failed
                for ($i = 1; $i <= 6; $i++) {
                    echo '<div class="portfolio-item" data-category="branding" data-aos="fade-up">';
                    echo '<div class="portfolio-image">';
                    echo '<img src="assets/images/portfolio/project-' . $i . '.svg" alt="Portfolio Item ' . $i . '">';
                    echo '<div class="portfolio-overlay">';
                    echo '<div class="portfolio-info">';
                    echo '<h3>Project Title ' . $i . '</h3>';
                    echo '<p>Branding</p>';
                    echo '<a href="#" class="btn-view">View Details</a>';
                    echo '</div></div></div></div>';
                }
            }
            ?>
        </div>
        <div class="text-center mt-5">
            <a href="portfolio.php" class="btn btn-primary">View All Work</a>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="testimonials">
    <div class="container">
        <div class="section-header">
            <h2>Client Testimonials</h2>
            <p>What our clients say about us</p>
        </div>
        <div class="testimonial-slider" data-aos="fade-up">
            <?php
            // Fetch testimonials from database
            if ($pdo !== null) {
                $query = "SELECT * FROM testimonials ORDER BY created_at DESC LIMIT 5";
                $stmt = $pdo->prepare($query);
                $stmt->execute();
                
                if ($stmt->rowCount() > 0) {
                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        echo '<div class="testimonial-item">';
                        echo '<div class="testimonial-content">';
                        echo '<p>"' . $row['content'] . '"</p>';
                        echo '</div>';
                        echo '<div class="testimonial-author">';
                        echo '<img src="assets/images/testimonials/' . $row['image'] . '" alt="' . $row['name'] . '">';
                        echo '<div class="author-info">';
                        echo '<h4>' . $row['name'] . '</h4>';
                        echo '<p>' . $row['position'] . ', ' . $row['company'] . '</p>';
                        echo '</div></div></div>';
                    }
                } else {
                    // Display placeholder testimonials if no database items exist
                    for ($i = 1; $i <= 3; $i++) {
                        echo '<div class="testimonial-item">';
                        echo '<div class="testimonial-content">';
                        echo '<p>"MG Graphics delivered exceptional design work that perfectly captured our brand vision. Their attention to detail and creativity exceeded our expectations."</p>';
                        echo '</div>';
                        echo '<div class="testimonial-author">';
                        echo '<img src="assets/images/about/client-' . $i . '.svg" alt="Client ' . $i . '">';
                        echo '<div class="author-info">';
                        echo '<h4>Client Name ' . $i . '</h4>';
                        echo '<p>Position, Company</p>';
                        echo '</div></div></div>';
                    }
                }
            } else {
                // Display placeholder testimonials if database connection failed
                for ($i = 1; $i <= 3; $i++) {
                    echo '<div class="testimonial-item">';
                    echo '<div class="testimonial-content">';
                    echo '<p>"MG Graphics delivered exceptional design work that perfectly captured our brand vision. Their attention to detail and creativity exceeded our expectations."</p>';
                    echo '</div>';
                    echo '<div class="testimonial-author">';
                    echo '<img src="assets/images/about/client-' . $i . '.svg" alt="Client ' . $i . '">';
                    echo '<div class="author-info">';
                    echo '<h4>Client Name ' . $i . '</h4>';
                    echo '<p>Position, Company</p>';
                    echo '</div></div></div>';
                }
            }
            ?>
        </div>
    </div>
</section>

<!-- Blog Section -->
<section class="blog">
    <div class="container">
        <div class="section-header">
            <h2>Latest Blog Posts</h2>
            <p>Insights and updates from our team</p>
        </div>
        <div class="blog-grid">
            <?php
            // Fetch blog posts from database
            if ($pdo !== null) {
                $query = "SELECT * FROM blog_posts ORDER BY created_at DESC LIMIT 3";
                $stmt = $pdo->prepare($query);
                $stmt->execute();
                
                if ($stmt->rowCount() > 0) {
                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        echo '<div class="blog-card" data-aos="fade-up">';
                        echo '<div class="blog-image">';
                        echo '<img src="assets/images/blog/' . $row['image'] . '" alt="' . $row['title'] . '">';
                        echo '</div>';
                        echo '<div class="blog-content">';
                        echo '<div class="blog-date">' . date('M d, Y', strtotime($row['created_at'])) . '</div>';
                        echo '<h3><a href="blog-single.php?id=' . $row['id'] . '">' . $row['title'] . '</a></h3>';
                        echo '<p>' . substr($row['excerpt'], 0, 120) . '...</p>';
                        echo '<a href="blog-single.php?id=' . $row['id'] . '" class="read-more">Read More</a>';
                        echo '</div></div>';
                    }
                } else {
                    // Display placeholder blog posts if no database items exist
                    $titles = [
                        'Design Trends to Watch in ' . date('Y'),
                        'How to Choose the Right Color Palette for Your Brand',
                        'The Importance of Responsive Design in Today\'s Digital World'
                    ];
                    
                    for ($i = 0; $i < 3; $i++) {
                        echo '<div class="blog-card" data-aos="fade-up">';
                        echo '<div class="blog-image">';
                        echo '<img src="assets/images/blog/placeholder-' . ($i+1) . '.jpg" alt="Blog Post ' . ($i+1) . '">';
                        echo '</div>';
                        echo '<div class="blog-content">';
                        echo '<div class="blog-date">' . date('M d, Y', strtotime('-' . $i . ' days')) . '</div>';
                        echo '<h3><a href="#">' . $titles[$i] . '</a></h3>';
                        echo '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua...</p>';
                        echo '<a href="#" class="read-more">Read More</a>';
                        echo '</div></div>';
                    }
                }
            } else {
                // Display placeholder blog posts if database connection failed
                $titles = [
                    'Design Trends to Watch in ' . date('Y'),
                    'How to Choose the Right Color Palette for Your Brand',
                    'The Importance of Responsive Design in Today\'s Digital World'
                ];
                
                for ($i = 0; $i < 3; $i++) {
                    echo '<div class="blog-card" data-aos="fade-up">';
                    echo '<div class="blog-image">';
                    echo '<img src="assets/images/blog/placeholder-' . ($i+1) . '.jpg" alt="Blog Post ' . ($i+1) . '">';
                    echo '</div>';
                    echo '<div class="blog-content">';
                    echo '<div class="blog-date">' . date('M d, Y', strtotime('-' . $i . ' days')) . '</div>';
                    echo '<h3><a href="#">' . $titles[$i] . '</a></h3>';
                    echo '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua...</p>';
                    echo '<a href="#" class="read-more">Read More</a>';
                    echo '</div></div>';
                }
            }
            ?>
        </div>
        <div class="text-center mt-5">
            <a href="blog.php" class="btn btn-primary">View All Posts</a>
        </div>
    </div>
</section>

<!-- Contact CTA Section -->
<section class="contact-cta">
    <div class="container">
        <div class="cta-content" data-aos="fade-up">
            <h2>Ready to start your project?</h2>
            <p>Let's create something amazing together</p>
            <a href="contact.php" class="btn btn-light">Get In Touch</a>
        </div>
    </div>
</section>

<?php
// Include footer
include_once 'includes/footer.php';
?>