<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - MG GRAPHICS' : 'MG GRAPHICS - Home Of Graphics Design'; ?></title>
    <meta name="description" content="MG GRAPHICS - Professional graphic design services for your business needs.">
    
    <!-- Favicon -->
    <link rel="shortcut icon" href="assets/images/favicon.ico" type="image/x-icon">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://unpkg.com/swiper@8/swiper-bundle.min.css">
    
    <!-- AOS Animation -->
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    <?php if($pageTitle == 'Services'): ?>
    <!-- Services Page CSS -->
    <link rel="stylesheet" href="assets/css/services.css">
    <?php endif; ?>
    <?php if($pageTitle == 'About Us'): ?>
    <!-- About Page CSS -->
    <link rel="stylesheet" href="assets/css/about.css">
    <?php endif; ?>
    <?php if($pageTitle == 'Portfolio'): ?>
    <!-- Portfolio Page CSS -->
    <link rel="stylesheet" href="assets/css/portfolio.css">
    <?php endif; ?>
    <?php if($pageTitle == 'Contact'): ?>
    <!-- Contact Page CSS -->
    <link rel="stylesheet" href="assets/css/contact.css">
    <?php endif; ?>
    
</head>
<body>
    <!-- Preloader -->
    <div id="preloader">
        <div class="loader">
            <svg width="50" height="50" viewBox="0 0 50 50">
                <circle cx="25" cy="25" r="20" fill="none" stroke="#b41e12" stroke-width="5" stroke-linecap="round" stroke-dasharray="31.415, 31.415" stroke-dashoffset="0">
                    <animateTransform attributeName="transform" type="rotate" repeatCount="indefinite" dur="1s" values="0 25 25;360 25 25" keyTimes="0;1"></animateTransform>
                </circle>
            </svg>
        </div>
    </div>

    <!-- Header -->
    <header class="header">
        <div class="container header-container">
            <div class="logo">
                <a href="index.php">
                    <img src="assets/images/logo.svg" alt="MG GRAPHICS Logo">
                    <span class="logo-text">MG GRAPHICS</span>
                </a>
            </div>
            
            <div class="mobile-toggle">
                <i class="fas fa-bars"></i>
            </div>
            
            <ul class="nav-menu">
                <li class="nav-item">
                    <a href="index.php" class="nav-link <?php echo ($pageTitle == 'Home') ? 'active' : ''; ?>">Home</a>
                </li>
                <li class="nav-item">
                    <a href="services.php" class="nav-link <?php echo ($pageTitle == 'Services') ? 'active' : ''; ?>">Services</a>
                </li>
                <li class="nav-item">
                    <a href="portfolio.php" class="nav-link <?php echo ($pageTitle == 'Portfolio') ? 'active' : ''; ?>">Portfolio</a>
                </li>
                <li class="nav-item">
                    <a href="about.php" class="nav-link <?php echo ($pageTitle == 'About Us') ? 'active' : ''; ?>">About</a>
                </li>
                <li class="nav-item">
                    <a href="blog.php" class="nav-link <?php echo ($pageTitle == 'Blog') ? 'active' : ''; ?>">Blog</a>
                </li>
                <li class="nav-item">
                    <a href="contact.php" class="nav-link <?php echo ($pageTitle == 'Contact') ? 'active' : ''; ?>">Contact</a>
                </li>
                <li class="nav-item">
                    <div class="theme-toggle" title="Toggle Dark/Light Mode">
                        <i class="fas fa-moon"></i>
                    </div>
                </li>
            </ul>
        </div>
    </header>