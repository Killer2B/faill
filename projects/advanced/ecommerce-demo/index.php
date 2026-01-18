<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>متجر إلكتروني - عرض توضيحي</title>
    
    <!-- Import main platform styles -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="/assets/css/main.css">
    <link rel="stylesheet" href="/assets/css/components.css">
    <link rel="stylesheet" href="/assets/css/animations.css">
    
    <style>
        /* Store-specific styles */
        .store-header {
            background: white;
            border-bottom: 1px solid var(--color-light-200);
            padding: var(--space-lg) 0;
        }
        
        .store-logo {
            font-size: var(--font-size-2xl);
            font-weight: 700;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .store-nav {
            display: flex;
            gap: var(--space-xl);
        }
        
        .store-nav a {
            color: var(--color-dark);
            font-weight: 500;
            transition: color var(--transition-fast);
        }
        
        .store-nav a:hover {
            color: var(--color-primary);
        }
        
        .store-actions {
            display: flex;
            gap: var(--space-md);
            align-items: center;
        }
        
        .search-btn, .cart-btn, .user-btn {
            width: 40px;
            height: 40px;
            background: var(--color-light-100);
            border: none;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all var(--transition-base);
            position: relative;
        }
        
        .cart-btn:hover, .search-btn:hover, .user-btn:hover {
            background: var(--color-primary);
            color: white;
        }
        
        .cart-count {
            position: absolute;
            top: -5px;
            left: -5px;
            background: var(--color-secondary);
            color: white;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: var(--font-size-xs);
            font-weight: 700;
        }
        
        .store-hero {
            background: var(--gradient-dark);
            color: white;
            text-align: center;
            padding: var(--space-4xl) 0;
        }
        
        .store-hero h1 {
            color: white;
            font-size: var(--font-size-4xl);
            margin-bottom: var(--space-md);
        }
        
        .products-layout {
            display: grid;
            grid-template-columns: 250px 1fr;
            gap: var(--space-2xl);
        }
        
        .filters-sidebar {
            position: sticky;
            top: 100px;
            height: fit-content;
        }
        
        .filters-sidebar h3 {
            font-size: var(--font-size-lg);
            margin-bottom: var(--space-md);
            margin-top: var(--space-xl);
        }
        
        .filters-sidebar h3:first-child {
            margin-top: 0;
        }
        
        .filter-group label {
            display: block;
            margin-bottom: var(--space-sm);
            cursor: pointer;
        }
        
        .filter-group input[type="checkbox"] {
            margin-left: var(--space-sm);
        }
        
        .price-range input[type="range"] {
            width: 100%;
            margin: var(--space-md) 0;
        }
        
        .price-labels {
            display: flex;
            justify-content: space-between;
            font-size: var(--font-size-sm);
            color: var(--color-dark-600);
        }
        
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: var(--space-xl);
        }
        
        .product-card {
            background: white;
            border-radius: var(--radius-lg);
            overflow: hidden;
            box-shadow: var(--shadow-md);
            transition: all var(--transition-base);
        }
        
        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-xl);
        }
        
        .product-image {
            position: relative;
            width: 100%;
            height: 280px;
            background: var(--color-light-100);
            overflow: hidden;
        }
        
        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .product-info {
            padding: var(--space-lg);
        }
        
        .product-name {
            font-size: var(--font-size-lg);
            font-weight: 600;
            margin-bottom: var(--space-sm);
        }
        
        .product-rating {
            display: flex;
            align-items: center;
            gap: var(--space-sm);
            margin-bottom: var(--space-md);
            font-size: var(--font-size-sm);
        }
        
        .stars {
            color: #fbbf24;
        }
        
        .rating-value {
            color: var(--color-dark-600);
        }
        
        .product-price {
            font-size: var(--font-size-2xl);
            font-weight: 700;
            color: var(--color-primary);
            margin-bottom: var(--space-md);
        }
        
        .add-to-cart {
            width: 100%;
        }
        
        .back-platform {
            position: fixed;
            bottom: var(--space-xl);
            right: var(--space-xl);
            z-index: 1000;
        }
        
        @media (max-width: 1024px) {
            .products-layout {
                grid-template-columns: 1fr;
            }
            
            .filters-sidebar {
                position: static;
            }
        }
        
        @media (max-width: 768px) {
            .products-grid {
                grid-template-columns: 1fr;
            }
            
            .store-nav {
                display: none;
            }
        }
    </style>
</head>
<body>
    
    <!-- Store Header -->
    <header class="store-header">
        <div class="container">
            <div class="flex-between">
                <div class="store-logo">المتجر الإلكتروني</div>
                <nav class="store-nav">
                    <a href="#" class="active">الرئيسية</a>
                    <a href="#">المنتجات</a>
                    <a href="#">العروض</a>
                    <a href="#">تواصل</a>
                </nav>
                <div class="store-actions">
                    <button class="search-btn" title="بحث">🔍</button>
                    <button class="user-btn" title="الحساب">👤</button>
                    <button class="cart-btn" title="السلة">
                        🛒
                        <span class="cart-count">0</span>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <!-- Hero Banner -->
    <section class="store-hero fade-in">
        <div class="container">
            <h1>اكتشف منتجاتنا الجديدة</h1>
            <p style="font-size: var(--font-size-lg); opacity: 0.9; margin-bottom: var(--space-xl);">
                أحدث التقنيات بأفضل الأسعار - شحن مجاني للطلبات فوق 500 ريال
            </p>
            <button class="btn btn-primary btn-lg">تسوق الآن</button>
        </div>
    </section>

    <!-- Products Section -->
    <section class="section">
        <div class="container">
            <div class="products-layout">
                <!-- Filters Sidebar -->
                <aside class="filters-sidebar">
                    <h3>الفئات</h3>
                    <div class="filter-group">
                        <label>
                            <input type="checkbox" checked> الكل
                        </label>
                        <label>
                            <input type="checkbox"> إلكترونيات
                        </label>
                        <label>
                            <input type="checkbox"> إكسسوارات
                        </label>
                        <label>
                            <input type="checkbox"> أجهزة منزلية
                        </label>
                    </div>
                    
                    <h3>النطاق السعري</h3>
                    <div class="price-range">
                        <input type="range" min="0" max="2000" value="2000" id="priceRange">
                        <div class="price-labels">
                            <span>0 ر.س</span>
                            <span id="maxPrice">2000 ر.س</span>
                        </div>
                    </div>
                    
                    <h3>التقييم</h3>
                    <div class="filter-group">
                        <label>
                            <input type="checkbox"> <span class="stars">★★★★★</span>
                        </label>
                        <label>
                            <input type="checkbox"> <span class="stars">★★★★</span> فأعلى
                        </label>
                        <label>
                            <input type="checkbox"> <span class="stars">★★★</span> فأعلى
                        </label>
                    </div>
                </aside>

                <!-- Products Grid -->
                <div class="products-grid">
                    <!-- Product 1 -->
                    <div class="product-card stagger-item">
                        <div class="product-image">
                            <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; font-size: 3rem;">
                                🎧
                            </div>
                        </div>
                        <div class="product-info">
                            <h4 class="product-name">سماعات لاسلكية متقدمة</h4>
                            <div class="product-rating">
                                <span class="stars">★★★★★</span>
                                <span class="rating-value">(4.8)</span>
                            </div>
                            <div class="product-price">299 ر.س</div>
                            <button class="btn btn-primary add-to-cart">
                                أضف للسلة
                            </button>
                        </div>
                    </div>

                    <!-- Product 2 -->
                    <div class="product-card stagger-item">
                        <div class="product-image">
                            <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; font-size: 3rem;">
                                ⌚
                            </div>
                        </div>
                        <div class="product-info">
                            <h4 class="product-name">ساعة ذكية Pro</h4>
                            <div class="product-rating">
                                <span class="stars">★★★★★</span>
                                <span class="rating-value">(4.9)</span>
                            </div>
                            <div class="product-price">599 ر.س</div>
                            <button class="btn btn-primary add-to-cart">
                                أضف للسلة
                            </button>
                        </div>
                    </div>

                    <!-- Product 3 -->
                    <div class="product-card stagger-item">
                        <div class="product-image">
                            <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white; font-size: 3rem;">
                                💼
                            </div>
                        </div>
                        <div class="product-info">
                            <h4 class="product-name">حقيبة جلدية فاخرة</h4>
                            <div class="product-rating">
                                <span class="stars">★★★★</span>
                                <span class="rating-value">(4.3)</span>
                            </div>
                            <div class="product-price">450 ر.س</div>
                            <button class="btn btn-primary add-to-cart">
                                أضف للسلة
                            </button>
                        </div>
                    </div>

                    <!-- Product 4 -->
                    <div class="product-card stagger-item">
                        <div class="product-image">
                            <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); color: white; font-size: 3rem;">
                                📷
                            </div>
                        </div>
                        <div class="product-info">
                            <h4 class="product-name">كاميرا احترافية 4K</h4>
                            <div class="product-rating">
                                <span class="stars">★★★★★</span>
                                <span class="rating-value">(5.0)</span>
                            </div>
                            <div class="product-price">1,299 ر.س</div>
                            <button class="btn btn-primary add-to-cart">
                                أضف للسلة
                            </button>
                        </div>
                    </div>

                    <!-- Product 5 -->
                    <div class="product-card stagger-item">
                        <div class="product-image">
                            <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #30cfd0 0%, #330867 100%); color: white; font-size: 3rem;">
                                💻
                            </div>
                        </div>
                        <div class="product-info">
                            <h4 class="product-name">لابتوب للألعاب</h4>
                            <div class="product-rating">
                                <span class="stars">★★★★★</span>
                                <span class="rating-value">(4.7)</span>
                            </div>
                            <div class="product-price">3,999 ر.س</div>
                            <button class="btn btn-primary add-to-cart">
                                أضف للسلة
                            </button>
                        </div>
                    </div>

                    <!-- Product 6 -->
                    <div class="product-card stagger-item">
                        <div class="product-image">
                            <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%); color: #333; font-size: 3rem;">
                                🎮
                            </div>
                        </div>
                        <div class="product-info">
                            <h4 class="product-name">وحدة تحكم ألعاب</h4>
                            <div class="product-rating">
                                <span class="stars">★★★★★</span>
                                <span class="rating-value">(4.6)</span>
                            </div>
                            <div class="product-price">1,899 ر.س</div>
                            <button class="btn btn-primary add-to-cart">
                                أضف للسلة
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Back to Platform Button -->
    <div class="back-platform">
        <a href="/project/advanced/ecommerce-demo" class="btn btn-outline">
            ← العودة لمعلومات المشروع
        </a>
    </div>

    <!-- Simple Cart Script -->
    <script>
        let cartCount = 0;
        const cartCountEl = document.querySelector('.cart-count');
        const addToCartButtons = document.querySelectorAll('.add-to-cart');
        
        addToCartButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                cartCount++;
                cartCountEl.textContent = cartCount;
                btn.textContent = '✓ تمت الإضافة';
                btn.style.background = 'var(--color-accent)';
                
                setTimeout(() => {
                    btn.textContent = 'أضف للسلة';
                    btn.style.background = '';
                }, 2000);
            });
        });
        
        // Price range slider
        const priceRange = document.getElementById('priceRange');
        const maxPrice = document.getElementById('maxPrice');
        
        if (priceRange) {
            priceRange.addEventListener('input', (e) => {
                maxPrice.textContent = e.target.value + ' ر.س';
            });
        }
    </script>
    
    <script src="/assets/js/main.js"></script>
</body>
</html>
