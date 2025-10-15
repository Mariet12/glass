# 🚀 دليل التشغيل على Visual Studio Code

## المتطلبات
- ✅ Visual Studio Code مثبت
- ✅ Docker Desktop مثبت وشغال
- ✅ Google Chrome مثبت

---

## الخطوات السريعة ⚡

### 1️⃣ افتحي المشروع في VS Code

**الطريقة الأولى:**
- افتحي VS Code
- File > Open Folder
- اختاري: `C:\Users\marie\Desktop\glass`

**الطريقة الثانية (من Folder):**
- كليك يمين على مجلد `glass`
- اختاري: **Open with Code**

---

### 2️⃣ نصّبي الإضافات المطلوبة

لما يفتح VS Code، هيظهر إشعار يقترح تنصيب الإضافات الموصى بها.
اضغطي **Install All**.

أو نصّبيها يدويًا (`Ctrl+Shift+X`):
- ✅ **Docker** (من Microsoft)
- ✅ **PHP Intelephense** (للكود PHP)
- ✅ **Prettier** (لتنسيق CSS/JS)
- ✅ **Debugger for Chrome** (للتشغيل في Chrome)

---

### 3️⃣ شغّلي Docker Containers

**الطريقة الأولى - من Terminal:**
- اضغطي `` Ctrl+` `` (لفتح Terminal)
- اكتبي:
```bash
docker compose up -d
```

**الطريقة الثانية - من Tasks:**
- اضغطي `Ctrl+Shift+P`
- اكتبي: `Tasks: Run Task`
- اختاري: **🚀 Start Docker Containers**

انتظري حتى تكتمل (أول مرة ممكن تاخد 3-5 دقائق)

---

### 4️⃣ افتحي الموقع في Chrome

**الطريقة الأولى - تلقائيًا من VS Code:**
- اضغطي `F5`
- أو اضغطي على زر ▶️ الأخضر من شريط الـ Debug
- هيفتح Chrome تلقائيًا على `http://localhost:8080`

**الطريقة الثانية - يدويًا:**
- افتحي Chrome
- اكتبي: `http://localhost:8080`

**الطريقة الثالثة - من Tasks:**
- `Ctrl+Shift+P` > `Tasks: Run Task`
- اختاري: **🌐 Open WordPress in Browser**

---

### 5️⃣ أكملي إعداد ووردبريس

#### أول مرة فقط:
في المتصفح، هتشوفي شاشة تنصيب ووردبريس:

1. **اختاري اللغة**: العربية
2. **املي البيانات**:
   ```
   عنوان الموقع: متجر نظارات
   اسم المستخدم: admin
   كلمة المرور: (اختاري كلمة قوية)
   بريدك الإلكتروني: your@email.com
   ```
3. اضغطي **تثبيت ووردبريس**
4. سجلي الدخول

---

### 6️⃣ فعّلي الإضافات والقالب

في لوحة تحكم ووردبريس:

**الإضافات:**
- **إضافات** > **المثبتة**
- فعّلي:
  - ✅ **WooCommerce**
  - ✅ **Glass Try-On & Lens Selection**

**القالب:**
- **المظهر** > **القوالب**
- فعّلي: **Eyewa Child**

---

### 7️⃣ اضبطي الإعدادات الأساسية

#### WooCommerce:
- **WooCommerce** > **الإعدادات**:
  - العملة: **الريال السعودي (SAR)**
  - البلد: **السعودية**

#### تجربة النظارات:
- **WooCommerce** > **تجربة النظارات**:
  ```
  سعر بلوكت: 80
  سعر فوتوكروميك: 150
  ✅ تفعيل FaceMesh
  ```
- احفظي التغييرات

#### الروابط:
- **الإعدادات** > **الروابط الدائمة**
- اختاري: **اسم المقالة**
- احفظي

---

### 8️⃣ استوردي المنتجات النموذجية

- **WooCommerce** > **المنتجات** > **استيراد**
- اضغطي **اختر ملف**
- اختاري: `C:\Users\marie\Desktop\glass\docs\products-sample.csv`
- اضغطي **رفع الملف والمتابعة**
- اتبعي الخطوات حتى النهاية

---

### 9️⃣ جهّزي منتج للتجربة

1. افتحي أي منتج من **المنتجات**
2. انزلي لصندوق **"تجربة النظارات والعدسات"**:
   ```
   ✅ تفعيل تجربة النظارات لهذا المنتج
   رابط صورة الإطار: [ارفعي PNG شفافة]
   المقياس الافتراضي: 1.0
   ```
3. اضغطي **تحديث**

---

## 🎨 العمل على المشروع

### تعديل الملفات:

**القالب (الألوان والتنسيقات):**
```
📁 wp-content/themes/eyewa-child/
  ├── style.css              ← الألوان والتنسيقات
  ├── functions.php          ← الوظائف
  ├── header.php             ← الترويسة
  └── woocommerce/           ← قوالب المنتجات
```

**الإضافة (التجربة والعدسات):**
```
📁 wp-content/plugins/glass-tryon/
  ├── assets/js/tryon.js     ← تجربة النظارات
  ├── assets/css/tryon.css   ← تنسيقات التجربة
  └── includes/              ← الوظائف الخلفية
```

### عرض التغييرات:
- عدّلي أي ملف
- احفظي (`Ctrl+S`)
- ارجعي للمتصفح
- اعملي Refresh (`F5` أو `Ctrl+F5` للـ Hard Refresh)

---

## ⚙️ المهام السريعة (Tasks)

اضغطي `Ctrl+Shift+P` ثم `Tasks: Run Task` واختاري:

| المهمة | الوظيفة |
|--------|---------|
| 🚀 Start Docker Containers | تشغيل المشروع |
| 🛑 Stop Docker Containers | إيقاف المشروع |
| 🔄 Restart Containers | إعادة تشغيل |
| 📋 View WordPress Logs | عرض سجلات الأخطاء |
| 🌐 Open WordPress | فتح الموقع في المتصفح |
| 🗄️ Open phpMyAdmin | فتح قاعدة البيانات |

---

## 🐛 Debug في Chrome من VS Code

1. ضعي نقطة توقف (breakpoint) في أي ملف JS:
   - افتحي `wp-content/plugins/glass-tryon/assets/js/tryon.js`
   - اضغطي على رقم السطر (هيظهر دائرة حمراء)

2. اضغطي `F5` لتشغيل المشروع في وضع Debug

3. لما تفتحي الصفحة في Chrome، الكود هيتوقف عند النقطة دي

4. تقدري تشوفي قيم المتغيرات وتتبعي التنفيذ

---

## 📂 الشريط الجانبي في VS Code

### Docker Panel:
- اضغطي على أيقونة 🐳 Docker
- هتشوفي الحاويات الشغالة:
  ```
  ▶ glass-wordpress-1
  ▶ glass-db-1
  ▶ glass-phpmyadmin-1
  ```
- كليك يمين > **View Logs** لعرض السجلات

### Explorer:
- اضغطي `Ctrl+Shift+E`
- تصفحي الملفات وعدّليها مباشرة

### Search:
- اضغطي `Ctrl+Shift+F`
- ابحثي في كل الملفات

---

## 🔧 أوامر Terminal المفيدة

افتحي Terminal (`` Ctrl+` ``) واكتبي:

```bash
# عرض الحاويات الشغالة
docker ps

# الدخول لحاوية ووردبريس
docker exec -it glass-wordpress-1 bash

# عرض سجلات ووردبريس
docker compose logs -f wordpress

# إعادة بناء الحاويات
docker compose up -d --build

# مسح كل شيء والبداية من جديد
docker compose down -v
docker compose up -d
```

---

## 🌐 الروابط المهمة

| الخدمة | الرابط |
|--------|--------|
| ⚡ الموقع (Frontend) | http://localhost:8080 |
| 🔐 لوحة التحكم | http://localhost:8080/wp-admin |
| 🗄️ phpMyAdmin | http://localhost:8081 |

**بيانات الدخول لـ phpMyAdmin:**
```
خادم: db
اسم المستخدم: wp_user
كلمة المرور: wp_password
```

---

## ✨ نصائح إضافية

### 1. Auto Save:
في VS Code، فعّلي الحفظ التلقائي:
- File > Auto Save

### 2. Zen Mode (للتركيز):
اضغطي `Ctrl+K` ثم `Z` لوضع ملء الشاشة

### 3. Multi-cursor:
- اضغطي `Alt` واضغطي بالماوس لإنشاء مؤشرات متعددة
- أو `Ctrl+Alt+Down` لإضافة مؤشر للسطر التالي

### 4. Side by Side:
- اضغطي `Ctrl+\` لتقسيم المحرر
- عدّلي CSS وشوفي النتيجة جنب بعض

### 5. Emmet (اختصارات HTML/CSS):
```css
/* اكتبي: */
m20+p10 [ثم Tab]

/* هيطلع: */
margin: 20px;
padding: 10px;
```

---

## 🚨 حل المشاكل الشائعة

### المنفذ 8080 مشغول؟
عدّلي في `.env`:
```
WP_PORT=8081
```
ثم أعيدي التشغيل.

### التغييرات مش ظاهرة؟
```bash
# Hard Refresh في Chrome
Ctrl+Shift+R

# أو امسحي الكاش
Ctrl+Shift+Delete
```

### Docker مش شغال؟
- تأكدي إن Docker Desktop شغال
- اعملي Restart للـ Docker Desktop

---

## 🎉 جاهزة للعمل!

الآن عندك بيئة تطوير احترافية:
- ✅ تشغيل سريع من VS Code
- ✅ Debug مباشر في Chrome
- ✅ تعديلات فورية وتظهر مباشرة
- ✅ إدارة Docker من داخل المحرر
- ✅ مهام سريعة بضغطة واحدة

**بالتوفيق! 💪**

لو حصلت أي مشكلة، قوليلي! 😊

