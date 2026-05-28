<?php
/**
 * Database Configuration File
 * MG GRAPHICS Portfolio Website
 */

// Error reporting for development (remove in production)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Database credentials
define('DB_HOST', 'localhost');
define('DB_NAME', 'mg_graphics');
define('DB_USER', 'root'); // Default XAMPP username
define('DB_PASS', '');     // Default XAMPP password (empty)

// Attempt to connect to the database
try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];
    
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
} catch (PDOException $e) {
    // For development only (change in production to log errors instead)
    // echo "Connection failed: " . $e->getMessage();
    
    // For production, just set $pdo to null and handle the absence of a connection elsewhere
    $pdo = null;
}

// Site configuration
$config = [
    'site_name' => 'MG GRAPHICS',
    'site_tagline' => 'Home Of Graphics Design',
    'site_description' => 'Professional graphic design services for your business needs.',
    'site_email' => 'info@mggraphics.com',
    'site_phone' => '+1 234 567 890',
    'site_address' => '123 Design Street, Creative City, Country',
    'social_media' => [
        'facebook' => 'https://facebook.com/mggraphics',
        'twitter' => 'https://twitter.com/mggraphics',
        'instagram' => 'https://instagram.com/mggraphics',
        'linkedin' => 'https://linkedin.com/company/mggraphics',
        'behance' => 'https://behance.net/mggraphics'
    ]
];

/**
 * Helper Functions
 */

// Function to sanitize user input
function sanitize($input) {
    if (is_array($input)) {
        foreach ($input as $key => $value) {
            $input[$key] = sanitize($value);
        }
        return $input;
    }
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

// Function to generate a random string
function generateRandomString($length = 10) {
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, strlen($characters) - 1)];
    }
    return $randomString;
}

// Function to check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

// Function to check if user is admin
function isAdmin() {
    return isLoggedIn() && isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

// Function to redirect with a message
function redirectWithMessage($url, $message, $type = 'success') {
    $_SESSION['flash_message'] = [
        'message' => $message,
        'type' => $type
    ];
    header("Location: $url");
    exit;
}

// Function to display flash messages
function displayFlashMessages() {
    if (isset($_SESSION['flash_message'])) {
        $message = $_SESSION['flash_message']['message'];
        $type = $_SESSION['flash_message']['type'];
        
        echo "<div class='alert alert-{$type}'>{$message}</div>";
        
        // Clear the message after displaying
        unset($_SESSION['flash_message']);
    }
}

// Function to format date
function formatDate($date, $format = 'F j, Y') {
    return date($format, strtotime($date));
}

// Function to truncate text
function truncateText($text, $length = 100, $append = '...') {
    if (strlen($text) > $length) {
        $text = substr($text, 0, $length) . $append;
    }
    return $text;
}

// Function to get active page
function getActivePage() {
    $currentFile = basename($_SERVER['PHP_SELF']);
    return pathinfo($currentFile, PATHINFO_FILENAME);
}

// Function to upload image
function uploadImage($file, $directory = 'uploads', $allowedTypes = ['image/jpeg', 'image/png', 'image/gif']) {
    // Check if file was uploaded without errors
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'Error uploading file.'];
    }
    
    // Check file type
    if (!in_array($file['type'], $allowedTypes)) {
        return ['success' => false, 'message' => 'Invalid file type. Only JPG, PNG and GIF are allowed.'];
    }
    
    // Create directory if it doesn't exist
    if (!file_exists($directory)) {
        mkdir($directory, 0777, true);
    }
    
    // Generate unique filename
    $filename = generateRandomString() . '_' . time() . '_' . basename($file['name']);
    $targetPath = $directory . '/' . $filename;
    
    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
        return ['success' => true, 'filename' => $filename, 'path' => $targetPath];
    } else {
        return ['success' => false, 'message' => 'Failed to move uploaded file.'];
    }
}