<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    
    <!-- SEO Meta Tags -->
    <title><?= isset($title) ? e($title) : SITE_NAME ?></title>
    <meta name="description" content="<?= isset($metaDescription) ? e($metaDescription) : SITE_DESCRIPTION ?>">
    <meta name="author" content="<?= SITE_AUTHOR ?>">
    <meta name="robots" content="index, follow">
    
    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="<?= isset($title) ? e($title) : SITE_NAME ?>">
    <meta property="og:description" content="<?= isset($metaDescription) ? e($metaDescription) : SITE_DESCRIPTION ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?= currentUrl() ?>">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Poppins:wght@600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Stylesheets -->
    <link rel="stylesheet" href="/assets/css/main.css">
    <link rel="stylesheet" href="/assets/css/components.css">
    <link rel="stylesheet" href="/assets/css/animations.css">
    
    <!-- Additional page-specific styles -->
    <?php if (isset($pageStyles)): ?>
        <?= $pageStyles ?>
    <?php endif; ?>
</head>
<body class="page-transition">
    
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <div class="navbar-container">
                <!-- Logo/Brand -->
                <a href="/" class="navbar-brand">
                    تطوير المواقع
                </a>
                
                <!-- Navigation Menu -->
                <ul class="navbar-menu">
                    <li><a href="/" class="navbar-link">الرئيسية</a></li>
                    <li><a href="/levels" class="navbar-link">المستويات</a></li>
                    <li><a href="/beginner" class="navbar-link">مبتدئ</a></li>
                    <li><a href="/intermediate" class="navbar-link">متوسط</a></li>
                    <li><a href="/advanced" class="navbar-link">متقدم</a></li>
                    <li><a href="/contact" class="navbar-link">تواصل</a></li>
                </ul>
                
                <!-- Mobile Menu Toggle -->
                <button class="mobile-menu-toggle" aria-label="القائمة">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
        </div>
    </nav>
    
    <!-- Main Content -->
    <main class="main-content">
