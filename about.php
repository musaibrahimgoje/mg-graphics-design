<?php
// Start session for user authentication
session_start();

// Include database connection
require_once 'includes/config.php';

// Set page title
$pageTitle = 'About Us';

// Include header
include_once 'includes/header.php';
?>

<!-- Page Banner -->
<section class="page-banner">
    <div class="container">
        <h1 class="animate__animated animate__fadeInDown">About Us</h1>
        <p class="animate__animated animate__fadeInUp">Get to know the creative minds behind MG GRAPHICS</p>
    </div>
</section>

<!-- About Section -->
<section class="about-section">
    <div class="container">
        <div class="about-content">
            <div class="about-image" data-aos="fade-right">
                <img src="assets/images/about/designer.svg" alt="MG GRAPHICS Designer">
            </div>
            <div class="about-text" data-aos="fade-left">
                <h2>Our Story</h2>
                <p>MG GRAPHICS was founded with a simple yet powerful vision: to help businesses communicate their message effectively through exceptional design. What started as a passion project has grown into a full-service design studio dedicated to creating visual solutions that make an impact.</p>
                <p>With over a decade of experience in the graphic design industry, we've had the privilege of working with clients across various sectors, from startups to established enterprises. Each project has contributed to our growth and refined our approach to design.</p>
                <p>We believe that great design is more than just aesthetics—it's about solving problems, telling stories, and creating meaningful connections between brands and their audiences.</p>
                <div class="signature">
                    <img src="assets/images/about/signature.svg" alt="Founder's Signature">
                    <p>Founder & Creative Director</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Mission & Vision -->
<section class="mission-vision">
    <div class="container">
        <div class="mission-vision-content">
            <div class="mission-box" data-aos="fade-up">
                <div class="icon">
                    <i class="fas fa-bullseye"></i>
                </div>
                <h3>Our Mission</h3>
                <p>To empower businesses with design solutions that elevate their brand, communicate their message clearly, and help them achieve their goals. We strive to create work that not only looks exceptional but also delivers measurable results.</p>
            </div>
            <div class="vision-box" data-aos="fade-up" data-aos-delay="100">
                <div class="icon">
                    <i class="fas fa-eye"></i>
                </div>
                <h3>Our Vision</h3>
                <p>To be recognized as a leading creative force that pushes the boundaries of design while maintaining a commitment to quality, innovation, and client satisfaction. We aim to create work that inspires and stands the test of time.</p>
            </div>
            <div class="values-box" data-aos="fade-up" data-aos-delay="200">
                <div class="icon">
                    <i class="fas fa-heart"></i>
                </div>
                <h3>Our Values</h3>
                <p>Creativity, integrity, excellence, collaboration, and continuous improvement form the foundation of everything we do. We believe in building lasting relationships with our clients based on trust, transparency, and mutual respect.</p>
            </div>
        </div>
    </div>
</section>

<!-- Team Section -->
<section class="team-section">
    <div class="container">
        <div class="section-header">
            <h2>Meet Our Team</h2>
            <p>The creative minds behind our exceptional designs</p>
        </div>
        
        <div class="team-grid">
            <!-- Team Member 1 -->
            <div class="team-member" data-aos="fade-up">
                <div class="member-image">
                    <img src="assets/images/about/team-1.svg" alt="Team Member">
                    <div class="social-links">
                        <a href="#" target="_blank"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" target="_blank"><i class="fab fa-twitter"></i></a>
                        <a href="#" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#" target="_blank"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <div class="member-info">
                    <h3>Michael Grant</h3>
                    <p class="position">Founder & Creative Director</p>
                    <p class="bio">With over 15 years of experience in graphic design, Michael leads our creative team with passion and innovation.</p>
                </div>
            </div>
            
            <!-- Team Member 2 -->
            <div class="team-member" data-aos="fade-up" data-aos-delay="100">
                <div class="member-image">
                    <img src="assets/images/about/team-2.svg" alt="Team Member">
                    <div class="social-links">
                        <a href="#" target="_blank"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" target="_blank"><i class="fab fa-twitter"></i></a>
                        <a href="#" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#" target="_blank"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <div class="member-info">
                    <h3>Sarah Johnson</h3>
                    <p class="position">Senior Designer</p>
                    <p class="bio">Sarah specializes in brand identity and print design, bringing a unique perspective to every project.</p>
                </div>
            </div>
            
            <!-- Team Member 3 -->
            <div class="team-member" data-aos="fade-up" data-aos-delay="200">
                <div class="member-image">
                    <img src="assets/images/about/team-3.svg" alt="Team Member">
                    <div class="social-links">
                        <a href="#" target="_blank"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" target="_blank"><i class="fab fa-twitter"></i></a>
                        <a href="#" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#" target="_blank"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <div class="member-info">
                    <h3>David Chen</h3>
                    <p class="position">Web Designer</p>
                    <p class="bio">David combines technical expertise with creative flair to create stunning, functional websites.</p>
                </div>
            </div>
            
            <!-- Team Member 4 -->
            <div class="team-member" data-aos="fade-up" data-aos-delay="300">
                <div class="member-image">
                    <img src="assets/images/about/team-4.svg" alt="Team Member">
                    <div class="social-links">
                        <a href="#" target="_blank"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" target="_blank"><i class="fab fa-twitter"></i></a>
                        <a href="#" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#" target="_blank"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <div class="member-info">
                    <h3>Emily Rodriguez</h3>
                    <p class="position">Illustrator</p>
                    <p class="bio">Emily's hand-drawn illustrations and digital artwork add a unique touch to our design projects.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Skills Section -->
<section class="skills-section">
    <div class="container">
        <div class="section-header">
            <h2>Our Expertise</h2>
            <p>The tools and technologies we master</p>
        </div>
        
        <div class="skills-content">
            <div class="skills-text" data-aos="fade-right">
                <p>At MG GRAPHICS, we pride ourselves on staying at the forefront of design technology and trends. Our team continuously updates their skills to ensure we deliver cutting-edge solutions that meet the evolving needs of our clients.</p>
                <p>We combine technical proficiency with creative thinking to transform complex challenges into elegant design solutions. Whether you need print materials, digital assets, or a complete brand overhaul, our diverse skill set allows us to handle projects of any scale and complexity.</p>
                <a href="services.php" class="btn btn-primary">Explore Our Services</a>
            </div>
            
            <div class="skills-bars" data-aos="fade-left">
                <div class="skill">
                    <div class="skill-info">
                        <span>Adobe Photoshop</span>
                        <span>95%</span>
                    </div>
                    <div class="skill-bar">
                        <div class="skill-progress" data-width="95%"></div>
                    </div>
                </div>
                
                <div class="skill">
                    <div class="skill-info">
                        <span>Adobe Illustrator</span>
                        <span>90%</span>
                    </div>
                    <div class="skill-bar">
                        <div class="skill-progress" data-width="90%"></div>
                    </div>
                </div>
                
                <div class="skill">
                    <div class="skill-info">
                        <span>Adobe InDesign</span>
                        <span>85%</span>
                    </div>
                    <div class="skill-bar">
                        <div class="skill-progress" data-width="85%"></div>
                    </div>
                </div>
                
                <div class="skill">
                    <div class="skill-info">
                        <span>UI/UX Design</span>
                        <span>80%</span>
                    </div>
                    <div class="skill-bar">
                        <div class="skill-progress" data-width="80%"></div>
                    </div>
                </div>
                
                <div class="skill">
                    <div class="skill-info">
                        <span>HTML/CSS</span>
                        <span>75%</span>
                    </div>
                    <div class="skill-bar">
                        <div class="skill-progress" data-width="75%"></div>
                    </div>
                </div>
                
                <div class="skill">
                    <div class="skill-info">
                        <span>WordPress</span>
                        <span>70%</span>
                    </div>
                    <div class="skill-bar">
                        <div class="skill-progress" data-width="70%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Achievements Section -->
<section class="achievements-section">
    <div class="container">
        <div class="achievements-grid">
            <div class="achievement" data-aos="fade-up">
                <div class="achievement-icon">
                    <i class="fas fa-trophy"></i>
                </div>
                <div class="achievement-count" data-count="15">0</div>
                <h3>Awards Won</h3>
            </div>
            
            <div class="achievement" data-aos="fade-up" data-aos-delay="100">
                <div class="achievement-icon">
                    <i class="fas fa-smile"></i>
                </div>
                <div class="achievement-count" data-count="250">0</div>
                <h3>Happy Clients</h3>
            </div>
            
            <div class="achievement" data-aos="fade-up" data-aos-delay="200">
                <div class="achievement-icon">
                    <i class="fas fa-project-diagram"></i>
                </div>
                <div class="achievement-count" data-count="650">0</div>
                <h3>Projects Completed</h3>
            </div>
            
            <div class="achievement" data-aos="fade-up" data-aos-delay="300">
                <div class="achievement-icon">
                    <i class="fas fa-coffee"></i>
                </div>
                <div class="achievement-count" data-count="1250">0</div>
                <h3>Cups of Coffee</h3>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="testimonials-section">
    <div class="container">
        <div class="section-header">
            <h2>What Our Clients Say</h2>
            <p>Feedback from those who trust our services</p>
        </div>
        
        <div class="testimonials-slider swiper">
            <div class="swiper-wrapper">
                <!-- Testimonial 1 -->
                <div class="testimonial-item swiper-slide">
                    <div class="testimonial-content">
                        <div class="quote-icon">
                            <i class="fas fa-quote-left"></i>
                        </div>
                        <p>"MG GRAPHICS transformed our brand identity with their exceptional design work. Their attention to detail and creative approach exceeded our expectations. We've received countless compliments on our new logo and marketing materials."</p>
                        <div class="client-info">
                            <img src="assets/images/about/client-1.svg" alt="Client">
                            <div>
                                <h4>Robert Williams</h4>
                                <p>CEO, TechSolutions Inc.</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Testimonial 2 -->
                <div class="testimonial-item swiper-slide">
                    <div class="testimonial-content">
                        <div class="quote-icon">
                            <i class="fas fa-quote-left"></i>
                        </div>
                        <p>"Working with MG GRAPHICS was a game-changer for our business. Their team took the time to understand our vision and translated it into a stunning website design that perfectly represents our brand. The results have been incredible!"</p>
                        <div class="client-info">
                            <img src="assets/images/about/client-2.svg" alt="Client">
                            <div>
                                <h4>Jennifer Parker</h4>
                                <p>Marketing Director, Bloom Boutique</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Testimonial 3 -->
                <div class="testimonial-item swiper-slide">
                    <div class="testimonial-content">
                        <div class="quote-icon">
                            <i class="fas fa-quote-left"></i>
                        </div>
                        <p>"The packaging design created by MG GRAPHICS helped our product stand out on shelves and significantly boosted our sales. Their creativity, professionalism, and ability to meet tight deadlines make them our go-to design partner."</p>
                        <div class="client-info">
                            <img src="assets/images/about/client-3.svg" alt="Client">
                            <div>
                                <h4>Daniel Thompson</h4>
                                <p>Product Manager, Natural Foods Co.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="swiper-pagination"></div>
        </div>
    </div>
</section>

<!-- Clients Section -->
<section class="clients-section">
    <div class="container">
        <div class="section-header">
            <h2>Our Clients</h2>
            <p>Trusted by businesses across industries</p>
        </div>
        
        <div class="clients-grid">
            <div class="client-logo" data-aos="fade-up">
                <img src="assets/images/about/client-logo-1.svg" alt="Client Logo">
            </div>
            <div class="client-logo" data-aos="fade-up" data-aos-delay="100">
                <img src="assets/images/about/client-logo-2.svg" alt="Client Logo">
            </div>
            <div class="client-logo" data-aos="fade-up" data-aos-delay="200">
                <img src="assets/images/about/client-logo-3.svg" alt="Client Logo">
            </div>
            <div class="client-logo" data-aos="fade-up" data-aos-delay="300">
                <img src="assets/images/about/client-logo-4.svg" alt="Client Logo">
            </div>
            <div class="client-logo" data-aos="fade-up" data-aos-delay="400">
                <img src="assets/images/about/client-logo-5.svg" alt="Client Logo">
            </div>
            <div class="client-logo" data-aos="fade-up" data-aos-delay="500">
                <img src="assets/images/about/client-logo-6.svg" alt="Client Logo">
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="container">
        <div class="cta-content" data-aos="fade-up">
            <h2>Ready to start your project?</h2>
            <p>Let's create something amazing together</p>
            <div class="cta-buttons">
                <a href="contact.php" class="btn btn-light">Get in Touch</a>
                <a href="portfolio.php" class="btn btn-outline-light">View Our Work</a>
            </div>
        </div>
    </div>
</section>

<!-- Add custom JavaScript for the about page -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize testimonials slider
        new Swiper('.testimonials-slider', {
            slidesPerView: 1,
            spaceBetween: 30,
            loop: true,
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            autoplay: {
                delay: 5000,
                disableOnInteraction: false,
            },
            breakpoints: {
                768: {
                    slidesPerView: 2,
                },
                1024: {
                    slidesPerView: 3,
                },
            }
        });
        
        // Animate skill bars
        const skillBars = document.querySelectorAll('.skill-progress');
        skillBars.forEach(bar => {
            const width = bar.getAttribute('data-width');
            setTimeout(() => {
                bar.style.width = width;
            }, 500);
        });
        
        // Animate achievement counters
        const counters = document.querySelectorAll('.achievement-count');
        const speed = 200;
        
        const animateCounter = () => {
            counters.forEach(counter => {
                const target = parseInt(counter.getAttribute('data-count'));
                const count = parseInt(counter.innerText);
                const increment = Math.trunc(target / speed);
                
                if (count < target) {
                    counter.innerText = count + increment;
                    setTimeout(animateCounter, 1);
                } else {
                    counter.innerText = target;
                }
            });
        };
        
        // Start counter animation when section is in viewport
        const achievementsSection = document.querySelector('.achievements-section');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateCounter();
                    observer.unobserve(entry.target);
                }
            });
        });
        
        observer.observe(achievementsSection);
    });
</script>

<?php
// Include footer
include_once 'includes/footer.php';
?>