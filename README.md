# منصة تطوير المواقع | Web Development Portfolio Platform

منصة احترافية متكاملة لعرض خدمات تطوير المواقع من المستوى المبتدئ حتى المتقدم، مع أمثلة عملية حية قابلة للتفاعل.

## المميزات | Features

✅ **منصة قابلة للتوسع** - إضافة مشاريع جديدة بسهولة  
✅ **تنظيم احترافي** - فصل واضح بين المكونات والوظائف  
✅ **تجربة مستخدم متميزة** - تصميم حديث وسلس  
✅ **أمثلة عملية حية** - مشاريع حقيقية قابلة للتفاعل  
✅ **سهولة الصيانة** - كود نظيف وموثق  
✅ **جاهز للنشر** - يعمل على استضافة PHP بسيطة  

## البنية التقنية | Tech Stack

- **Frontend**: HTML5, CSS3, JavaScript (ES6+)
- **Backend**: PHP 7.4+
- **Architecture**: MVC Pattern
- **Database**: MySQL (اختياري للميزات المتقدمة)
- **Styling**: CSS Variables, Modern Design System
- **Routing**: Custom Router with .htaccess

## هيكل المشروع | Project Structure

```
web-dev-portfolio/
├── index.php                 # نقطة الدخول الرئيسية
├── .htaccess                 # إعادة توجيه URL وإعدادات الأمان
├── config/                   # ملفات التكوين
│   ├── config.php           # إعدادات عامة
│   ├── routes.php           # تعريف المسارات
│   └── projects.php         # قاعدة بيانات المشاريع
├── core/                     # الملفات الأساسية
│   ├── Router.php           # محرك التوجيه
│   ├── Controller.php       # المتحكم الأساسي
│   └── helpers.php          # دوال مساعدة
├── controllers/              # المتحكمات
│   ├── HomeController.php
│   ├── ProjectsController.php
│   ├── LevelsController.php
│   └── PagesController.php
├── views/                    # واجهات العرض
│   ├── layouts/             # القوالب الأساسية
│   └── pages/               # الصفحات
├── assets/                   # الموارد الثابتة
│   ├── css/                 # ملفات التنسيق
│   ├── js/                  # ملفات JavaScript
│   └── images/              # الصور
└── projects/                 # المشاريع الداخلية
    ├── beginner/
    ├── intermediate/
    └── advanced/
```

## التثبيت | Installation

### المتطلبات | Requirements

- PHP 7.4 أو أحدث
- Apache/Nginx web server
- mod_rewrite enabled (for Apache)

### خطوات التثبيت | Setup Steps

1. **نسخ الملفات**
   ```bash
   git clone <repository-url>
   cd sd
   ```

2. **تكوين الإعدادات**
   - افتح `config/config.php`
   - عدّل `SITE_URL` حسب بيئتك
   - ضبط إعدادات قاعدة البيانات (إذا لزم الأمر)

3. **إعدادات الخادم**
   
   **Apache:**
   - تأكد من تفعيل `mod_rewrite`
   - ملف `.htaccess` موجود بالفعل
   
   **Nginx:**
   ```nginx
   location / {
       try_files $uri $uri/ /index.php?url=$uri&$args;
   }
   ```

4. **الصلاحيات**
   ```bash
   chmod 755 -R .
   chmod 644 index.php
   ```

5. **الوصول**
   افتح المتصفح على: `http://localhost/` أو عنوان الخادم الخاص بك

## الاستخدام | Usage

### إضافة مشروع جديد

1. **إضافة معلومات المشروع** في `config/projects.php`:
   ```php
   'intermediate' => [
       'my-new-project' => [
           'name' => 'اسم المشروع',
           'description' => 'وصف المشروع',
           'tech' => ['HTML5', 'CSS3', 'JavaScript'],
           'features' => ['ميزة 1', 'ميزة 2'],
           'image' => '/assets/images/projects/my-project-thumb.jpg',
           'demoPath' => '/projects/intermediate/my-new-project/'
       ]
   ]
   ```

2. **إنشاء مجلد المشروع**:
   ```bash
   mkdir projects/intermediate/my-new-project
   ```

3. **إنشاء `index.php`** داخل مجلد المشروع

4. **إضافة المسار** في `config/routes.php` (اختياري)

### تخصيص التصميم

جميع متغيرات التصميم موجودة في `assets/css/main.css`:

```css
:root {
    --color-primary: #6366f1;
    --color-secondary: #ec4899;
    --color-accent: #14b8a6;
    /* ... المزيد من المتغيرات */
}
```

## المستويات التقنية | Skill Levels

### مبتdئ | Beginner
- **التقنيات**: HTML5, CSS3, JavaScript الأساسي
- **المشاريع**: صفحات هبوط، مواقع شخصية، قوالب مدونات
- **الرابط**: `/beginner`

### متوسط | Intermediate
- **التقنيات**: JavaScript متقدم, PHP, معالجة النماذج
- **المشاريع**: مواقع شركات، معارض تفاعلية، أنظمة حجز
- **الرابط**: `/intermediate`

### متقدم | Advanced
- **التقنيات**: PHP, MySQL, APIs, أنظمة معقدة
- **المشاريع**: متاجر إلكترونية، لوحات تحكم، منصات محتوى
- **الرابط**: `/advanced`

## المسارات الرئيسية | Main Routes

- `/` - الصفحة الرئيسية
- `/levels` - نظرة عامة على المستويات
- `/beginner` - مشاريع المستوى المبتدئ
- `/intermediate` - مشاريع المستوى المتوسط
- `/advanced` - مشاريع المستوى المتقدم
- `/project/{level}/{slug}` - صفحة معاينة المشروع
- `/contact` - صفحة التواصل

## الأمان | Security

يتضمن المشروع:
- ✅ حماية من Directory Traversal
- ✅ CSRF Token للنماذج
- ✅ تنظيف المدخلات (Input Sanitization)
- ✅ منع تصفح المجلدات
- ✅ حماية الملفات الحساسة

## التطوير المستقبلي | Future Enhancements

- [ ] نظام إدارة محتوى للمشاريع
- [ ] قاعدة بيانات MySQL للمشاريع الديناميكية
- [ ] لوحة تحكم إدارية
- [ ] نظام مستخدمين
- [ ] دعم متعدد اللغات
- [ ] قسم مدونة تعليمية
- [ ] API للوصول للمشاريع

## الترخيص | License

هذا المشروع مفتوح المصدر ومتاح للاستخدام الشخصي والتجاري.

## الدعم | Support

للأسئلة والدعم:
- البريد الإلكتروني: info@example.com
- الموقع: [example.com](https://example.com)

---

**تم التطوير بواسطة | Developed by**: [Your Name]  
**التاريخ | Date**: 2026  
**النسخة | Version**: 1.0.0
