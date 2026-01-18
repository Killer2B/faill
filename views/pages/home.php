<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <div class="hero-content fade-in-up">
            <h1 class="hero-title">
                تطوير المواقع من <br>
                <span class="gradient-text">الفكرة إلى الواقع</span>
            </h1>
            <p class="hero-description">
                تصميم وتطوير مواقع ويب احترافية، من المستوى المبتدئ حتى الأنظمة المتقدمة.
                خبرة عملية وحلول تقنية متكاملة مع أمثلة حية قابلة للتفاعل.
            </p>
            <div class="hero-buttons">
                <a href="/levels" class="btn btn-primary btn-lg">
                    اكتشف الأعمال
                </a>
                <a href="/contact" class="btn btn-outline btn-lg">
                    تواصل معنا
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Featured Projects Section -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">المشاريع المميزة</h2>
            <p class="section-subtitle">
                أمثلة عملية حية توضح مستوى الخبرة التقنية والقدرات التنفيذية
            </p>
        </div>
        
        <div class="grid grid-3">
            <?php foreach ($featuredProjects as $index => $project): ?>
                <div class="project-card stagger-item hover-lift">
                    <div class="project-card-thumb">
                        <img src="/assets/images/projects/<?= $project['slug'] ?>-thumb.jpg" 
                             alt="<?= e($project['name']) ?>"
                             loading="lazy"
                             onerror="this.src='/assets/images/placeholder-project.svg'">
                        <span class="project-card-level <?= getLevelColor($project['level']) ?>">
                            <?= getLevelLabel($project['level']) ?>
                        </span>
                    </div>
                    <div class="project-card-content">
                        <h3 class="project-card-title"><?= e($project['name']) ?></h3>
                        <p class="project-card-description"><?= e($project['description']) ?></p>
                        <div class="project-card-tech">
                            <?php foreach (array_slice($project['tech'], 0, 4) as $tech): ?>
                                <span class="tech-tag"><?= e($tech) ?></span>
                            <?php endforeach; ?>
                        </div>
                        <a href="<?= $project['url'] ?>" class="btn btn-primary">
                            استكشف المشروع ←
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Skill Levels Section -->
<section class="section" style="background: var(--color-light-100)">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">التطور التقني</h2>
            <p class="section-subtitle">
                رحلة تطوير المواقع من المستوى المبتدئ حتى المتقدم جداً
            </p>
        </div>
        
        <div class="grid grid-3">
            <!-- Beginner Level -->
            <div class="card card-gradient hover-lift scroll-reveal">
                <div class="card-header">
                    <span class="badge badge-success">مبتدئ</span>
                    <h3 class="card-title">المستوى المبتدئ</h3>
                    <p class="card-subtitle">HTML, CSS, JavaScript الأساسي</p>
                </div>
                <div class="card-body">
                    <p style="margin-bottom: var(--space-md);">مواقع بسيطة مع تصميم نظيف ومهني</p>
                    <ul style="list-style: none; padding: 0;">
                        <li style="padding: var(--space-xs) 0;">✓ صفحات هبوط جذابة</li>
                        <li style="padding: var(--space-xs) 0;">✓ مواقع شخصية</li>
                        <li style="padding: var(--space-xs) 0;">✓ قوالب مدونات</li>
                        <li style="padding: var(--space-xs) 0;">✓ تصميم responsive</li>
                    </ul>
                </div>
                <div class="card-footer">
                    <a href="/beginner" class="btn btn-secondary" style="width: 100%;">
                        عرض المشاريع (3)
                    </a>
                </div>
            </div>
            
            <!-- Intermediate Level -->
            <div class="card card-gradient hover-lift scroll-reveal">
                <div class="card-header">
                    <span class="badge badge-primary">متوسط</span>
                    <h3 class="card-title">المستوى المتوسط</h3>
                    <p class="card-subtitle">JavaScript متقدم، PHP، تفاعلية</p>
                </div>
                <div class="card-body">
                    <p style="margin-bottom: var(--space-md);">مواقع تفاعلية مع ميزات متقدمة</p>
                    <ul style="list-style: none; padding: 0;">
                        <li style="padding: var(--space-xs) 0;">✓ مواقع شركات متكاملة</li>
                        <li style="padding: var(--space-xs) 0;">✓ معارض تفاعلية</li>
                        <li style="padding: var(--space-xs) 0;">✓ أنظمة حجز بسيطة</li>
                        <li style="padding: var(--space-xs) 0;">✓ نماذج PHP متقدمة</li>
                    </ul>
                </div>
                <div class="card-footer">
                    <a href="/intermediate" class="btn btn-secondary" style="width: 100%;">
                        عرض المشاريع (3)
                    </a>
                </div>
            </div>
            
            <!-- Advanced Level -->
            <div class="card card-gradient hover-lift scroll-reveal">
                <div class="card-header">
                    <span class="badge badge-danger">متقدم</span>
                    <h3 class="card-title">المستوى المتقدم</h3>
                    <p class="card-subtitle">أنظمة متكاملة، قواعد بيانات، APIs</p>
                </div>
                <div class="card-body">
                    <p style="margin-bottom: var(--space-md);">منصات كاملة بميزات احترافية</p>
                    <ul style="list-style: none; padding: 0;">
                        <li style="padding: var(--space-xs) 0;">✓ متاجر إلكترونية</li>
                        <li style="padding: var(--space-xs) 0;">✓ لوحات تحكم</li>
                        <li style="padding: var(--space-xs) 0;">✓ منصات محتوى</li>
                        <li style="padding: var(--space-xs) 0;">✓ أنظمة حجز متقدمة</li>
                    </ul>
                </div>
                <div class="card-footer">
                    <a href="/advanced" class="btn btn-secondary" style="width: 100%;">
                        عرض المشاريع (4)
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action Section -->
<section class="section">
    <div class="container container-narrow text-center">
        <h2 class="section-title">هل أنت مستعد للبدء؟</h2>
        <p class="section-subtitle" style="margin-bottom: var(--space-xl);">
            استكشف جميع المشاريع والأعمال، أو تواصل معنا مباشرة لمناقشة مشروعك القادم
        </p>
        <div class="flex-center" style="gap: var(--space-md); flex-wrap: wrap;">
            <a href="/levels" class="btn btn-primary btn-lg">
                استكشف جميع المشاريع
            </a>
            <a href="/contact" class="btn btn-outline btn-lg">
                تواصل معنا الآن
            </a>
        </div>
    </div>
</section>
