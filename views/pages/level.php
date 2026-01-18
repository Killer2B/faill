<!-- Level Page Header -->
<section class="section" style="background: var(--gradient-dark); color: white; padding: var(--space-3xl) 0 var(--space-2xl);">
    <div class="container text-center">
        <span class="badge <?= getLevelColor($level) === 'level-beginner' ? 'badge-success' : (getLevelColor($level) === 'level-intermediate' ? 'badge-primary' : 'badge-danger') ?>" style="font-size: var(--font-size-sm); margin-bottom: var(--space-md);">
            <?= e($levelTitle) ?>
        </span>
        <h1 class="fade-in-up" style="margin-bottom: var(--space-md);">
            <?= e($levelTitle) ?>
        </h1>
        <p class="fade-in-up" style="font-size: var(--font-size-lg); opacity: 0.9; max-width: 700px; margin: 0 auto;">
            <?php
            $descriptions = [
                'beginner' => 'مشاريع بسيطة ونظيفة باستخدام HTML, CSS, و JavaScript الأساسي. نقطة الانطلاق المثالية للمبتدئين.',
                'intermediate' => 'مواقع تفاعلية ومتقدمة مع JavaScript و PHP. مستوى متقدم يجمع بين الجمال والوظائف.',
                'advanced' => 'أنظمة متكاملة ومنصات احترافية مع قواعد بيانات وميزات متقدمة. أفضل ما يمكن تقديمه.'
            ];
            echo $descriptions[$level] ?? '';
            ?>
        </p>
    </div>
</section>

<!-- Projects Grid -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">المشاريع المتاحة (<?= count($projects) ?>)</h2>
            <p class="section-subtitle">
                جميع المشاريع التي تم تطويرها في هذا المستوى
            </p>
        </div>
        
        <?php if (empty($projects)): ?>
            <div class="text-center" style="padding: var(--space-3xl) 0;">
                <p style="font-size: var(--font-size-xl); color: var(--color-dark-600);">
                    لا توجد مشاريع متاحة في هذا المستوى حالياً.
                </p>
                <a href="/levels" class="btn btn-primary" style="margin-top: var(--space-lg);">
                    العودة للمستويات
                </a>
            </div>
        <?php else: ?>
            <div class="grid grid-3">
                <?php foreach ($projects as $index => $project): ?>
                    <div class="project-card stagger-item hover-lift">
                        <div class="project-card-thumb">
                            <img src="/assets/images/projects/<?= $project['slug'] ?>-thumb.jpg" 
                                 alt="<?= e($project['name']) ?>"
                                 loading="lazy"
                                 onerror="this.src='/assets/images/placeholder-project.svg'">
                            <span class="project-card-level <?= getLevelColor($level) ?>">
                                <?= getLevelLabel($level) ?>
                            </span>
                        </div>
                        <div class="project-card-content">
                            <h3 class="project-card-title"><?= e($project['name']) ?></h3>
                            <p class="project-card-description"><?= e($project['description']) ?></p>
                            <div class="project-card-tech">
                                <?php foreach (array_slice($project['tech'], 0, 4) as $tech): ?>
                                    <span class="tech-tag"><?= e($tech) ?></span>
                                <?php endforeach; ?>
                                <?php if (count($project['tech']) > 4): ?>
                                    <span class="tech-tag">+<?= count($project['tech']) - 4 ?></span>
                                <?php endif; ?>
                            </div>
                            <a href="<?= $project['url'] ?>" class="btn btn-primary" style="width: 100%;">
                                عرض التفاصيل ←
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Other Levels Section -->
<section class="section" style="background: var(--color-light-100);">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">استكشف مستويات أخرى</h2>
            <p class="section-subtitle">
                تصفح المستويات التقنية الأخرى لمشاهدة المزيد من الأعمال
            </p>
        </div>
        
        <div class="grid grid-3">
            <?php if ($level !== 'beginner'): ?>
                <a href="/beginner" class="card hover-lift" style="text-decoration: none; color: inherit;">
                    <h4 class="card-title">المستوى المبتدئ</h4>
                    <p style="color: var(--color-dark-600);">HTML, CSS, JavaScript الأساسي</p>
                    <span class="btn btn-secondary" style="margin-top: var(--space-md); display: inline-block;">
                        عرض المشاريع →
                    </span>
                </a>
            <?php endif; ?>
            
            <?php if ($level !== 'intermediate'): ?>
                <a href="/intermediate" class="card hover-lift" style="text-decoration: none; color: inherit;">
                    <h4 class="card-title">المستوى المتوسط</h4>
                    <p style="color: var(--color-dark-600);">JavaScript متقدم، PHP، تفاعلية</p>
                    <span class="btn btn-secondary" style="margin-top: var(--space-md); display: inline-block;">
                        عرض المشاريع →
                    </span>
                </a>
            <?php endif; ?>
            
            <?php if ($level !== 'advanced'): ?>
                <a href="/advanced" class="card hover-lift" style="text-decoration: none; color: inherit;">
                    <h4 class="card-title">المستوى المتقدم</h4>
                    <p style="color: var(--color-dark-600);">أنظمة متكاملة، قواعد بيانات، APIs</p>
                    <span class="btn btn-secondary" style="margin-top: var(--space-md); display: inline-block;">
                        عرض المشاريع →
                    </span>
                </a>
            <?php endif; ?>
        </div>
    </div>
</section>
