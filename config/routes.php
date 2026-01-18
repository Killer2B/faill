<?php
/**
 * Route Definitions
 * Maps URLs to controllers and methods
 */

return [
    // Main platform routes
    '' => ['controller' => 'Home', 'method' => 'index'],
    'home' => ['controller' => 'Home', 'method' => 'index'],
    'about' => ['controller' => 'Pages', 'method' => 'about'],
    'services' => ['controller' => 'Pages', 'method' => 'services'],
    'levels' => ['controller' => 'Pages', 'method' => 'levels'],
    'contact' => ['controller' => 'Pages', 'method' => 'contact'],
    
    // Skill level routes
    'beginner' => ['controller' => 'Levels', 'method' => 'beginner'],
    'intermediate' => ['controller' => 'Levels', 'method' => 'intermediate'],
    'advanced' => ['controller' => 'Levels', 'method' => 'advanced'],
    
    // Project showcase routes - Beginner
    'project/beginner/landing-page' => [
        'controller' => 'Projects', 
        'method' => 'show', 
        'params' => ['beginner', 'landing-page']
    ],
    'project/beginner/portfolio-site' => [
        'controller' => 'Projects', 
        'method' => 'show', 
        'params' => ['beginner', 'portfolio-site']
    ],
    'project/beginner/blog-template' => [
        'controller' => 'Projects', 
        'method' => 'show', 
        'params' => ['beginner', 'blog-template']
    ],
    
    // Project showcase routes - Intermediate
    'project/intermediate/corporate-website' => [
        'controller' => 'Projects', 
        'method' => 'show', 
        'params' => ['intermediate', 'corporate-website']
    ],
    'project/intermediate/restaurant-menu' => [
        'controller' => 'Projects', 
        'method' => 'show', 
        'params' => ['intermediate', 'restaurant-menu']
    ],
    'project/intermediate/gallery-portfolio' => [
        'controller' => 'Projects', 
        'method' => 'show', 
        'params' => ['intermediate', 'gallery-portfolio']
    ],
    
    // Project showcase routes - Advanced
    'project/advanced/ecommerce-demo' => [
        'controller' => 'Projects', 
        'method' => 'show', 
        'params' => ['advanced', 'ecommerce-demo']
    ],
    'project/advanced/admin-dashboard' => [
        'controller' => 'Projects', 
        'method' => 'show', 
        'params' => ['advanced', 'admin-dashboard']
    ],
    'project/advanced/content-platform' => [
        'controller' => 'Projects', 
        'method' => 'show', 
        'params' => ['advanced', 'content-platform']
    ],
    'project/advanced/booking-system' => [
        'controller' => 'Projects', 
        'method' => 'show', 
        'params' => ['advanced', 'booking-system']
    ],
];
