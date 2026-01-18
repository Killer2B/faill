<!-- Contact Header -->
<section class="section" style="background: var(--gradient-dark); color: white;">
    <div class="container text-center">
        <h1 class="fade-in-up">تواصل معنا</h1>
        <p class="fade-in-up" style="font-size: var(--font-size-lg); opacity: 0.9; max-width: 600px; margin: var(--space-lg) auto 0;">
            هل لديك مشروع في ذهنك؟ دعنا نناقشه ونحوله إلى واقع
        </p>
    </div>
</section>

<!-- Contact Form & Info -->
<section class="section">
    <div class="container">
        <div class="grid" style="grid-template-columns: 1fr 1fr; gap: var(--space-3xl);">
            <!-- Contact Form -->
            <div class="card">
                <h3 class="card-title">أرسل رسالتك</h3>
                <form method="POST" action="/contact/send" style="margin-top: var(--space-lg);">
                    <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                    
                    <div style="margin-bottom: var(--space-lg);">
                        <label for="name" style="display: block; margin-bottom: var(--space-sm); font-weight: 600;">الاسم</label>
                        <input type="text" 
                               id="name" 
                               name="name" 
                               required
                               style="width: 100%; padding: var(--space-sm); border: 2px solid var(--color-light-200); border-radius: var(--radius-md); font-size: var(--font-size-base);">
                    </div>
                    
                    <div style="margin-bottom: var(--space-lg);">
                        <label for="email" style="display: block; margin-bottom: var(--space-sm); font-weight: 600;">البريد الإلكتروني</label>
                        <input type="email" 
                               id="email" 
                               name="email" 
                               required
                               style="width: 100%; padding: var(--space-sm); border: 2px solid var(--color-light-200); border-radius: var(--radius-md); font-size: var(--font-size-base);">
                    </div>
                    
                    <div style="margin-bottom: var(--space-lg);">
                        <label for="subject" style="display: block; margin-bottom: var(--space-sm); font-weight: 600;">الموضوع</label>
                        <input type="text" 
                               id="subject" 
                               name="subject" 
                               required
                               style="width: 100%; padding: var(--space-sm); border: 2px solid var(--color-light-200); border-radius: var(--radius-md); font-size: var(--font-size-base);">
                    </div>
                    
                    <div style="margin-bottom: var(--space-lg);">
                        <label for="message" style="display: block; margin-bottom: var(--space-sm); font-weight: 600;">الرسالة</label>
                        <textarea id="message" 
                                  name="message" 
                                  required
                                  rows="6"
                                  style="width: 100%; padding: var(--space-sm); border: 2px solid var(--color-light-200); border-radius: var(--radius-md); font-size: var(--font-size-base); font-family: inherit; resize: vertical;"></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-lg" style="width: 100%;">
                        إرسال الرسالة
                    </button>
                </form>
            </div>
            
            <!-- Contact Info -->
            <div>
                <div class="card" style="margin-bottom: var(--space-lg);">
                    <h4 class="card-title">معلومات التواصل</h4>
                    <div style="margin-top: var(--space-lg);">
                        <div style="padding: var(--space-md) 0; border-bottom: 1px solid var(--color-light-200);">
                            <strong>البريد الإلكتروني</strong><br>
                            <a href="mailto:info@example.com" style="color: var(--color-primary);">info@example.com</a>
                        </div>
                        <div style="padding: var(--space-md) 0; border-bottom: 1px solid var(--color-light-200);">
                            <strong>الهاتف</strong><br>
                            <a href="tel:+966XXXXXXXXX" style="color: var(--color-primary);">+966 XX XXX XXXX</a>
                        </div>
                        <div style="padding: var(--space-md) 0;">
                            <strong>الموقع</strong><br>
                            <span style="color: var(--color-dark-600);">المملكة العربية السعودية</span>
                        </div>
                    </div>
                </div>
                
                <div class="card">
                    <h4 class="card-title">روابط سريعة</h4>
                    <ul style="list-style: none; padding: 0; margin-top: var(--space-md);">
                        <li style="margin-bottom: var(--space-sm);">
                            <a href="/levels" style="color: var(--color-primary);">المستويات التقنية</a>
                        </li>
                        <li style="margin-bottom: var(--space-sm);">
                            <a href="/beginner" style="color: var(--color-primary);">مشاريع المبتدئين</a>
                        </li>
                        <li style="margin-bottom: var(--space-sm);">
                            <a href="/intermediate" style="color: var(--color-primary);">مشاريع المتوسطين</a>
                        </li>
                        <li style="margin-bottom: var(--space-sm);">
                            <a href="/advanced" style="color: var(--color-primary);">مشاريع المتقدمين</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
