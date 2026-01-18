<!-- Project Preview Header -->
<section class="section" style="background: var(--gradient-dark); color: white; padding: var(--space-3xl) 0;">
    <div class="container">
        <div class="fade-in-up">
            <!-- Breadcrumb -->
            <div style="margin-bottom: var(--space-lg); opacity: 0.8;">
                <a href="/" style="color: white;">الرئيسية</a> / 
                <a href="/<?= $level ?>" style="color: white;"><?= getLevelLabel($level) ?></a> / 
                <span><?= e($project['name']) ?></span>
            </div>
            
            <!-- Project Title -->
            <span class="badge <?= getLevelColor($level) === 'level-beginner' ? 'badge-success' : (getLevelColor($level) === 'level-intermediate' ? 'badge-primary' : 'badge-danger') ?>" style="margin-bottom: var(--space-md);">
                <?= getLevelLabel($level) ?>
            </span>
            <h1 style="margin-bottom: var(--space-md);"><?= e($project['name']) ?></h1>
            <p style="font-size: var(--font-size-xl); opacity: 0.95;">
                <?= e($project['description']) ?>
            </p>
        </div>
    </div>
</section>

<!-- Project Details -->
<section class="section">
    <div class="container">
        <div class="grid" style="grid-template-columns: 2fr 1fr; gap: var(--space-2xl);">
            <!-- Main Content -->
            <div>
                <!-- Live Demo Link -->
                <div class="card" style="background: var(--gradient-primary); color: white; text-align: center; padding: var(--space-2xl);">
                    <h3 style="color: white; margin-bottom: var(--space-md);">معاينة المشروع المباشرة</h3>
                    <p style="opacity: 0.95; margin-bottom: var(--space-xl);">
                        تصفح المشروع الحقيقي وتفاعل معه مباشرة
                    </p>
                    <a href="<?= $project['demoPath'] ?>" 
                       class="btn btn-outline btn-lg" 
                       style="background: white; color: var(--color-primary); border: none;"
                       target="_blank">
                        فتح المعاينة المباشرة →
                    </a>
                </div>
                
                <!-- Features -->
                <div class="card" style="margin-top: var(--space-xl);">
                    <h3 class="card-title">الميزات الرئيسية</h3>
                    <ul style="list-style: none; padding: 0;">
                        <?php foreach ($project['features'] as $feature): ?>
                            <li style="padding: var(--space-sm) 0; border-bottom: 1px solid var(--color-light-200);">
                                <span style="color: var(--color-primary); margin-left: var(--space-sm);">✓</span>
                                <?= e($feature) ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                
                <!-- Code Highlights -->
                <?php if (isset($project['codeHighlights'])): ?>
                    <div class="card" style="margin-top: var(--space-xl);">
                        <h3 class="card-title">أبرز التقنيات المستخدمة</h3>
                        <div style="display: flex; flex-wrap: wrap; gap: var(--space-md);">
                            <?php foreach ($project['codeHighlights'] as $highlight): ?>
                                <div class="badge badge-primary" style="font-size: var(--font-size-sm); padding: var(--space-sm) var(--space-md);">
                                    <?= e($highlight) ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Sidebar -->
            <div>
                <!-- Tech Stack -->
                <div class="card">
                    <h4 class="card-title">التقنيات المستخدمة</h4>
                    <div style="display: flex; flex-direction: column; gap: var(--space-sm);">
                        <?php foreach ($project['tech'] as $tech): ?>
                            <span class="tech-tag" style="text-align: center; padding: var(--space-sm);">
                                <?= e($tech) ?>
                            </span>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <!-- Level Info -->
                <div class="card" style="margin-top: var(--space-lg);">
                    <h4 class="card-title">معلومات المشروع</h4>
                    <div style="padding: var(--space-md) 0; border-bottom: 1px solid var(--color-light-200);">
                        <strong>المستوى:</strong><br>
                        <span class="badge <?= getLevelColor($level) === 'level-beginner' ? 'badge-success' : (getLevelColor($level) === 'level-intermediate' ? 'badge-primary' : 'badge-danger') ?>" style="margin-top: var(--space-xs);">
                            <?= getLevelLabel($level) ?>
                        </span>
                    </div>
                    <div style="padding: var(--space-md) 0;">
                        <strong>نوع المشروع:</strong><br>
                        <span style="color: var(--color-dark-600);">
                            <?php
                            $types = [
                                'beginner' => 'موقع ثابت',
                                'intermediate' => 'موقع تفاعلي',
                                'advanced' => 'نظام متكامل'
                            ];
                            echo $types[$level] ?? 'موقع ويب';
                            ?>
                        </span>
                    </div>
                </div>
                
                <!-- Navigation -->
                <div class="card" style="margin-top: var(--space-lg);">
                    <a href="/<?= $level ?>" class="btn btn-secondary" style="width: 100%; margin-bottom: var(--space-sm);">
                        ← العودة للمستوى
                    </a>
                    <a href="/levels" class="btn btn-outline" style="width: 100%;">
                        عرض جميع المستويات
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Related Projects -->
<section class="section" style="background: var(--color-light-100);">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">مشاريع ذات صلة</h2>
            <p class="section-subtitle">
                استكشف المزيد من المشاريع في نفس المستوى
            </p>
        </div>
        
        <div class="text-center">
            <a href="/<?= $level ?>" class="btn btn-primary btn-lg">
                عرض جميع مشاريع <?= getLevelLabel($level) ?>
            </a>
        </div>
    </div>
</section>
