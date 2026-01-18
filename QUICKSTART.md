# تشغيل المنصة | Quick Start Guide

## التشغيل المحلي | Running Locally

### الطريقة 1: PHP Built-in Server (الأسرع)

افتح Terminal/PowerShell في مجلد المشروع واكتب:

```bash
php -S localhost:8000
```

ثم افتح المتصفح على:
```
http://localhost:8000
```

### الطريقة 2: XAMPP/WAMP/MAMP

1. انسخ مجلد `sd` إلى `htdocs` (أو `www`)
2. ابدأ Apache
3. افتح المتصفح على: `http://localhost/sd`

---

## اختبار الصفحات | Test Pages

بعد التشغيل، جرب هذه الصفحات:

✅ **الرئيسية**: http://localhost:8000/  
✅ **المستويات**: http://localhost:8000/levels  
✅ **مبتدئ**: http://localhost:8000/beginner  
✅ **متوسط**: http://localhost:8000/intermediate  
✅ **متقدم**: http://localhost:8000/advanced  
✅ **متجر إلكتروني**: http://localhost:8000/project/advanced/ecommerce-demo  
✅ **تواصل**: http://localhost:8000/contact  

---

## حل المشاكل | Troubleshooting

### CSS لا يعمل؟
- تأكد أن مجلد `assets/css` موجود
- تحقق من Console في المتصفح (F12)
- تأكد من تشغيل الخادم بشكل صحيح

### صفحة 404؟
- تأكد من وجود ملف `.htaccess` في المجلد الرئيسي
- إذا كنت تستخدم Nginx، راجع README.md للتكوين

### الصور لا تظهر؟
- الصور ستظهر كـ placeholder SVG حتى تضع صور حقيقية
- ضع صور المشاريع في: `assets/images/projects/`
- اسم الملف يجب أن يكون: `{project-slug}-thumb.jpg`

---

## إضافة صور المشاريع | Adding Project Images

1. ضع الصور في `assets/images/projects/`
2. اسم الملف مثل: `ecommerce-demo-thumb.jpg`
3. الحجم الموصى به: 800x600 بكسل

مثال:
```
assets/images/projects/
├── ecommerce-demo-thumb.jpg
├── admin-dashboard-thumb.jpg
├── corporate-website-thumb.jpg
└── ...
```

---

✅ **جاهز للاستخدام!**
