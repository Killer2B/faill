<?php
/**
 * Projects Configuration
 * Defines all available showcase projects
 */

return [
    'beginner' => [
        'landing-page' => [
            'name' => 'صفحة هبوط بسيطة',
            'description' => 'صفحة هبوط نظيفة وجذابة مع نموذج تواصل وتصميم responsive',
            'tech' => ['HTML5', 'CSS3', 'JavaScript'],
            'features' => [
                'تصميم responsive كامل',
                'نموذج تواصل تفاعلي',
                'قسم معرض صور',
                'تأثيرات انتقالية سلسة',
                'تحسين SEO أساسي'
            ],
            'image' => '/assets/images/projects/landing-page-thumb.jpg',
            'demoPath' => '/projects/beginner/landing-page/',
            'codeHighlights' => [
                'HTML Semantic',
                'CSS Flexbox & Grid',
                'JavaScript Events'
            ]
        ],
        'portfolio-site' => [
            'name' => 'موقع معرض أعمال',
            'description' => 'موقع شخصي احترافي لعرض الأعمال والمهارات',
            'tech' => ['HTML5', 'CSS3', 'JavaScript'],
            'features' => [
                'معرض أعمال تفاعلي',
                'صفحة من أنا',
                'نموذج تواصل',
                'تصميم responsive',
                'روابط اجتماعية'
            ],
            'image' => '/assets/images/projects/portfolio-thumb.jpg',
            'demoPath' => '/projects/beginner/portfolio-site/',
            'codeHighlights' => [
                'CSS Animations',
                'Grid Layout',
                'Form Validation'
            ]
        ],
        'blog-template' => [
            'name' => 'قالب مدونة بسيط',
            'description' => 'قالب مدونة نظيف ومنظم مع مقالات وتعليقات',
            'tech' => ['HTML5', 'CSS3', 'JavaScript'],
            'features' => [
                'صفحة رئيسية للمقالات',
                'صفحة مقال واحد',
                'شريط جانبي',
                'نظام تعليقات بسيط',
                'بحث في المقالات'
            ],
            'image' => '/assets/images/projects/blog-thumb.jpg',
            'demoPath' => '/projects/beginner/blog-template/',
            'codeHighlights' => [
                'Typography System',
                'CSS Variables',
                'JavaScript Search'
            ]
        ]
    ],
    
    'intermediate' => [
        'corporate-website' => [
            'name' => 'موقع شركة متكامل',
            'description' => 'موقع شركة احترافي متعدد الصفحات مع نظام ملاحة متقدم',
            'tech' => ['HTML5', 'CSS3', 'JavaScript', 'PHP'],
            'features' => [
                'صفحات متعددة (حول، خدمات، فريق، أعمال)',
                'نموذج تواصل مع معالجة PHP',
                'معرض أعمال بفلاتر',
                'قسم الشهادات والتقييمات',
                'نظام SEO متقدم',
                'تكامل مع خرائط Google'
            ],
            'image' => '/assets/images/projects/corporate-thumb.jpg',
            'demoPath' => '/projects/intermediate/corporate-website/',
            'codeHighlights' => [
                'PHP Form Processing',
                'Advanced CSS Architecture',
                'JavaScript Filtering'
            ]
        ],
        'restaurant-menu' => [
            'name' => 'موقع مطعم تفاعلي',
            'description' => 'موقع مطعم حديث مع قائمة طعام تفاعلية ونظام حجز',
            'tech' => ['HTML5', 'CSS3', 'JavaScript', 'PHP'],
            'features' => [
                'قائمة طعام تفاعلية مع فلاتر',
                'نظام حجز طاولات',
                'معرض صور للأطباق',
                'خريطة موقع المطعم',
                'تكامل مع Google Maps',
                'نظام تقييمات'
            ],
            'image' => '/assets/images/projects/restaurant-thumb.jpg',
            'demoPath' => '/projects/intermediate/restaurant-menu/',
            'codeHighlights' => [
                'PHP Booking System',
                'Interactive Menu',
                'Google Maps API'
            ]
        ],
        'gallery-portfolio' => [
            'name' => 'معرض أعمال متقدم',
            'description' => 'معرض أعمال احترافي مع فلاتر متقدمة وتأثيرات بصرية',
            'tech' => ['HTML5', 'CSS3', 'JavaScript', 'Isotope.js'],
            'features' => [
                'نظام فلترة متعدد المعايير',
                'Lightbox احترافي للصور',
                'تأثيرات انتقالية متقدمة',
                'Lazy loading للأداء',
                'معرض فيديو مدمج',
                'نظام بحث متقدم'
            ],
            'image' => '/assets/images/projects/gallery-thumb.jpg',
            'demoPath' => '/projects/intermediate/gallery-portfolio/',
            'codeHighlights' => [
                'Isotope.js Integration',
                'Lazy Loading',
                'Lightbox Gallery'
            ]
        ]
    ],
    
    'advanced' => [
        'ecommerce-demo' => [
            'name' => 'متجر إلكتروني متقدم',
            'description' => 'منصة تجارة إلكترونية كاملة الميزات مع سلة تسوق ونظام دفع',
            'tech' => ['PHP', 'MySQL', 'JavaScript', 'Ajax'],
            'features' => [
                'نظام منتجات كامل مع قاعدة بيانات',
                'سلة تسوق ديناميكية',
                'نظام حسابات المستخدمين',
                'عملية checkout متكاملة',
                'لوحة تحكم للمنتجات',
                'نظام تقييمات ومراجعات',
                'فلاتر بحث متقدمة',
                'نظام مدفوعات (تجريبي)'
            ],
            'image' => '/assets/images/projects/ecommerce-thumb.jpg',
            'demoPath' => '/projects/advanced/ecommerce-demo/',
            'codeHighlights' => [
                'MVC Architecture',
                'MySQL Database',
                'Ajax Shopping Cart',
                'User Authentication'
            ]
        ],
        'admin-dashboard' => [
            'name' => 'لوحة تحكم احترافية',
            'description' => 'لوحة تحكم شاملة مع إحصائيات حية ورسوم بيانية تفاعلية',
            'tech' => ['PHP', 'MySQL', 'Chart.js', 'DataTables'],
            'features' => [
                'Dashboard مع إحصائيات حية',
                'رسوم بيانية تفاعلية متعددة',
                'إدارة مستخدمين متقدمة',
                'جداول بيانات قابلة للتصفية',
                'نظام صلاحيات ومهام',
                'نظام إشعارات فوري',
                'تقارير قابلة للتصدير (PDF/Excel)',
                'نظام بحث متقدم'
            ],
            'image' => '/assets/images/projects/dashboard-thumb.jpg',
            'demoPath' => '/projects/advanced/admin-dashboard/',
            'codeHighlights' => [
                'Chart.js Integration',
                'DataTables Plugin',
                'Role-based Access',
                'Real-time Updates'
            ]
        ],
        'content-platform' => [
            'name' => 'منصة محتوى متقدمة',
            'description' => 'نظام إدارة محتوى متكامل مع نشر وتفاعل اجتماعي',
            'tech' => ['PHP', 'MySQL', 'JavaScript', 'TinyMCE'],
            'features' => [
                'نظام نشر محتوى غني',
                'محرر WYSIWYG متقدم',
                'نظام مستخدمين وأدوار',
                'تعليقات وتفاعلات',
                'نظام البحث الذكي',
                'نظام الوسوم والفئات',
                'SEO optimization متقدم',
                'نظام رفع وسائط'
            ],
            'image' => '/assets/images/projects/content-thumb.jpg',
            'demoPath' => '/projects/advanced/content-platform/',
            'codeHighlights' => [
                'CMS Architecture',
                'TinyMCE Editor',
                'Media Management',
                'Advanced SEO'
            ]
        ],
        'booking-system' => [
            'name' => 'نظام حجز متقدم',
            'description' => 'نظام حجز ومواعيد شامل مع تقويم تفاعلي وإشعارات',
            'tech' => ['PHP', 'MySQL', 'FullCalendar.js', 'Email API'],
            'features' => [
                'تقويم تفاعلي للحجوزات',
                'نظام إدارة المواعيد',
                'إشعارات email تلقائية',
                'نظام دفع مدمج',
                'تقارير وإحصائيات',
                'حسابات عملاء متقدمة',
                'تذكيرات تلقائية',
                'نظام إلغاء وتعديل'
            ],
            'image' => '/assets/images/projects/booking-thumb.jpg',
            'demoPath' => '/projects/advanced/booking-system/',
            'codeHighlights' => [
                'FullCalendar Integration',
                'Email Notifications',
                'Payment Gateway',
                'Booking Logic'
            ]
        ]
    ]
];
