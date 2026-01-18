<?php
/**
 * Helper Functions
 * Useful utility functions used throughout the application
 */

/**
 * Safe HTML output with escaping
 */
function e($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

/**
 * Get base URL
 */
function baseUrl($path = '') {
    return SITE_URL . '/' . ltrim($path, '/');
}

/**
 * Get asset URL
 */
function asset($path = '') {
    return SITE_URL . '/assets/' . ltrim($path, '/');
}

/**
 * Redirect to URL
 */
function redirect($url) {
    header("Location: " . $url);
    exit;
}

/**
 * Get current URL
 */
function currentUrl() {
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
    return $protocol . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
}

/**
 * Check if current route matches
 */
function isRoute($route) {
    $current = isset($_GET['url']) ? $_GET['url'] : '';
    return $current === $route;
}

/**
 * Get level label in Arabic
 */
function getLevelLabel($level) {
    $labels = [
        'beginner' => 'مبتدئ',
        'intermediate' => 'متوسط',
        'advanced' => 'متقدم'
    ];
    return $labels[$level] ?? $level;
}

/**
 * Get level color class
 */
function getLevelColor($level) {
    $colors = [
        'beginner' => 'level-beginner',
        'intermediate' => 'level-intermediate',
        'advanced' => 'level-advanced'
    ];
    return $colors[$level] ?? '';
}

/**
 * Format number to Arabic
 */
function arabicNumber($number) {
    $arabic = ['٠','١','٢','٣','٤','٥','٦','٧','٨','٩'];
    $english = ['0','1','2','3','4','5','6','7','8','9'];
    return str_replace($english, $arabic, (string)$number);
}

/**
 * Time ago in Arabic
 */
function timeAgo($timestamp) {
    $diff = time() - strtotime($timestamp);
    
    if ($diff < 60) {
        return 'الآن';
    } elseif ($diff < 3600) {
        $minutes = floor($diff / 60);
        return "منذ {$minutes} دقيقة";
    } elseif ($diff < 86400) {
        $hours = floor($diff / 3600);
        return "منذ {$hours} ساعة";
    } elseif ($diff < 604800) {
        $days = floor($diff / 86400);
        return "منذ {$days} يوم";
    } else {
        return date('Y/m/d', strtotime($timestamp));
    }
}

/**
 * Load JSON data from file
 */
function loadJsonData($file) {
    if (file_exists($file)) {
        $json = file_get_contents($file);
        return json_decode($json, true);
    }
    return null;
}

/**
 * Generate CSRF token
 */
function csrfToken() {
    if (!isset($_SESSION[CSRF_TOKEN_NAME])) {
        $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
    }
    return $_SESSION[CSRF_TOKEN_NAME];
}

/**
 * Verify CSRF token
 */
function verifyCsrfToken($token) {
    return isset($_SESSION[CSRF_TOKEN_NAME]) && 
           hash_equals($_SESSION[CSRF_TOKEN_NAME], $token);
}

/**
 * Clean input string
 */
function clean($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

/**
 * Validate email
 */
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

/**
 * Debug helper (disable in production)
 */
function dd($data) {
    if (ENVIRONMENT === 'development') {
        echo '<pre style="background:#1e293b;color:#e2e8f0;padding:20px;border-radius:8px;direction:ltr;text-align:left;">';
        var_dump($data);
        echo '</pre>';
        die();
    }
}

/**
 * Dump without die
 */
function dump($data) {
    if (ENVIRONMENT === 'development') {
        echo '<pre style="background:#1e293b;color:#e2e8f0;padding:20px;border-radius:8px;direction:ltr;text-align:left;">';
        var_dump($data);
        echo '</pre>';
    }
}

/**
 * Check if user is on mobile device
 */
function isMobile() {
    return preg_match(
        '/(android|webos|iphone|ipad|ipod|blackberry|iemobile|opera mini)/i',
        $_SERVER['HTTP_USER_AGENT'] ?? ''
    );
}

/**
 * Truncate text
 */
function truncate($text, $length = 100, $suffix = '...') {
    if (mb_strlen($text) <= $length) {
        return $text;
    }
    return mb_substr($text, 0, $length) . $suffix;
}
