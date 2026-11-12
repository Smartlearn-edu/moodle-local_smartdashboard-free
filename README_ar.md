<p align="center">
  <img src=".github/banner.png" alt="لوحة المعلومات الذكية لنظام Moodle" width="100%">
</p>

<p align="center">
  <a href="https://moodle.org/plugins"><img src="https://img.shields.io/badge/Moodle-4.0%2B-ff6c00?style=for-the-badge&logo=moodle&logoColor=white" alt="Moodle 4.0+"></a>
  <a href="https://www.gnu.org/licenses/gpl-3.0"><img src="https://img.shields.io/badge/License-GPL_v3-blue?style=for-the-badge" alt="GPL v3"></a>
  <a href="#"><img src="https://img.shields.io/badge/Release-v1.0.0-brightgreen?style=for-the-badge" alt="Release"></a>
  <a href="#"><img src="https://img.shields.io/badge/PHP-7.4%2B-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP"></a>
</p>

<p align="center">
  <strong>لوحة معلومات تحليلية قوية وشاملة لنظام Moodle.</strong><br>
  مصممة <b>للمعلمين</b>، <b>المديرين</b>، و<b>المسؤولين</b> — مع واجهة مستخدم جميلة تدعم الوضع الليلي.
</p>

---

## ✨ نظرة سريعة على الميزات

<table>
<tr>
<td width="50%">

### 📊 نظرة عامة على الدورة
- بطاقات الدورات مع أعداد الطلاب وصور مخصصة
- متصفح فئات للمسؤولين مع إحصائيات التسجيل
- لافتة ترحيب مخصصة للطالب مع شبكة أيقونات للاختصارات (تصل إلى 10 روابط قابلة للتخصيص)

</td>
<td width="50%">

### 👥 تقدم الطالب والدرجات
- تتبع التقدم والإكمال عبر الدورات المختلفة
- تفاصيل دقيقة لإكمال الأنشطة لكل طالب
- قائمة سجل درجات الطلاب قابلة للفلترة
- تصدير البيانات إلى ملفات CSV

</td>
</tr>
<tr>
<td width="50%">

### ✅ التصحيح وجدول الأعمال
- طوابير التصحيح المعلقة عبر جميع الدورات التدريبية
- تفصيل الواجبات/التكليفات مع تواريخ الاستحقاق
- **جدول أعمال اليوم (الخطة اليومية)**: يزامن جدول مهام الطالب ديناميكيًا (يتكامل مع خطط الدراسة التكيفية)

</td>
<td width="50%">

### 📈 تحليلات النظام
- إحصائيات التسجيل على مستوى النظام
- رسوم بيانية تفصيلية على مستوى الفئة
- تصورات لنسبة الطلاب إلى المعلمين
- سجلات قابلة للتصدير بصيغة CSV

</td>
</tr>
<tr>
<td width="50%">

### ⚠️ تنبيه الطلاب المعرضين للخطر (تتبع المخاطر)
- تقييم معياري للمخاطر عبر الإضافات الفرعية (`smartdashboardrule`)
- تتبع مقاييس تفاعل الطلاب (حداثة تسجيل الدخول، الإكمال، الدرجات، المتأخرات، الخطط التكيفية)
- يتكامل مع n8n webhooks للتنبيهات الخارجية الفورية

</td>
<td width="50%">

### 🔮 التقارير السحرية (Magic Reports)
- معالج تقارير مخصص للمسؤولين باستخدام الذكاء الاصطناعي
- إنشاء تقارير متقدمة مبنية على SQL ومصوّرات استعلام
- حفظ وتحميل وحذف الرؤى المخصصة

</td>
</tr>
<tr>
<td width="50%">

### 💰 تحليلات الدفع
- تتبع الإيرادات الفعلية مقابل التقديرية
- رسوم بيانية للإيرادات لكل فئة
- فلاتر للنطاق الزمني وتبديل العملات
- سجلات قابلة للتصدير بصيغة CSV

</td>
<td width="50%">

### ⚙️ الإعدادات والتكوين
- تكوين أيقونات الاختصار المخصصة (الاسم، الفئة، الرابط)
- إعدادات وضع حساب الدفع
- إعدادات n8n webhook (الرابط والرمز المؤقت) لإشعارات المخاطر

</td>
</tr>
</table>

---

## 🚀 التثبيت

### الخيار 1 — تنزيل ملف ZIP
1. قم بتنزيل أحدث إصدار ZIP من [الإصدارات](../../releases)
2. في نظام Moodle، انتقل إلى **إدارة الموقع ← الإضافات ← تثبيت الإضافات**
3. قم برفع ملف ZIP واتبع التعليمات

### الخيار 2 — الاستنساخ عبر Git
```bash
cd /path/to/moodle/local
git clone https://github.com/Smartlearn-edu/moodle_local_smartdashboard.git smartdashboard
```
ثم قم بزيارة **إدارة الموقع ← الإشعارات** لإكمال التثبيت.

> **مهم جدًا:** يجب أن يكون اسم المجلد داخل مسار `/local/` هو **`smartdashboard`**.

---

## 🔧 الاستخدام

بعد التثبيت، انتقل إلى الرابط التالي:

```
https://your-site.com/local/smartdashboard/
```

| الدور | ما الذي تراه |
|---|---|
| **الطالب** | لافتة الترحيب، شبكة الاختصارات المخصصة، والخطة اليومية/جدول الأعمال |
| **المعلم** | نظرة عامة على الدورة، تقدم الطلاب ودرجاتهم، طابور التصحيح، تحليل المخاطر، والخطة اليومية |
| **المدير** | كل ما سبق + تحليلات الفئات، وإحصائيات النظام |
| **المسؤول (Admin)** | وصول كامل يشمل تحليلات الدفع، وتكوين الإعدادات، والتقارير السحرية |

### 🧩 إضافة كتل Moodle (Blocks) إلى لوحة المعلومات

افتراضيًا، تُقيد بعض كتل Moodle نفسها بصفحات الدورات التدريبية أو لوحة التحكم القياسية. لإتاحة إمكانية إضافة كتلة إلى لوحة المعلومات الذكية، يجب عليك إضافة نوع صفحة لوحة المعلومات (`local-smartdashboard-*`) إلى التنسيقات المسموح بها للكتلة.

**مثال: تعديل كود الكتلة**
1. افتح ملف PHP الرئيسي للكتلة: `blocks/<blockname>/block_<blockname>.php`
2. حدد موقع دالة `applicable_formats()`.
3. أضف `'local-smartdashboard-*' => true,` إلى المصفوفة المرجعة.

```php
public function applicable_formats() {
    return [
        'course-view'            => true,
        'site'                   => true,
        'my'                     => true,
        'local-smartdashboard-*' => true, // <-- أضف هذا السطر
    ];
}
```
> **ملاحظة:** تأكد من **مسح جميع ذاكرات التخزين المؤقت (Purge all caches)** (*إدارة الموقع ← التطوير ← مسح ذاكرة التخزين المؤقت*) بعد حفظ الملف لرؤية الكتلة في قائمة "إضافة كتلة"!

### 🎨 إصلاح / كود CSS احتياطي للتوافق مع قالب New Learning (`mb2nl`)

عند استخدام قالب **New Learning (`mb2nl`)** مع تفعيل الترويسة الشفافة (`theader_transparent`)، قد يؤدي إخفاء `#page-header` وإعادة ضبط هوامش `.container-fluid` في لوحة المعلومات الذكية إلى ظهور شريط التنقل العلوي بنص أبيض على خلفية بيضاء. لإصلاح هذه المشكلة دون تعديل ملفات الإضافة، أضف كود CSS التالي في **إدارة الموقع ← المظهر ← القوالب ← New Learning (`mb2nl`) ← Custom CSS** ثم امسح ذاكرة التخزين المؤقت لمودل:

```css
/* Give mb2nl's transparent header-inner2 its dark navy backdrop & flow height on Smart Dashboard */
body.path-local-smartdashboard.theader_transparent header#main-header,
body.path-local-smartdashboard.theader_transparent .header-inner2 {
    position: relative;
    min-height: var(--headerh);
    background-color: var(--mb2-pb-pheadergrad1, #001d62);
    background-image: linear-gradient(155deg, var(--mb2-pb-pheadergrad1, #001d62) 3.6%, var(--mb2-pb-pheadergrad2, #001d62) 100.2%);
}

/* Restore #main-header .container-fluid padding & width overridden by local_smartdashboard */
body.path-local-smartdashboard #main-header .container-fluid {
    max-width: 1270px;
    margin-left: auto;
    margin-right: auto;
    padding-left: 15px;
    padding-right: 15px;
}
@media only screen and (min-width: 992px) {
    body.path-local-smartdashboard #main-header .container-fluid {
        padding-left: 30px;
        padding-right: 30px;
    }
}
@media only screen and (min-width: 1300px) {
    body.path-local-smartdashboard.headerfw #main-header .container-fluid {
        max-width: 100%;
    }
}

/* Optional: fix "Kopere Dashboard" link contrast against the dark navy navbar */
body.path-local-smartdashboard #main-header ul.mb2mm li.nav-item > a.nav-link {
    color: var(--mb2-pb-navcolor, #fff);
}
```

### 🎨 إصلاح / كود CSS احتياطي للتوافق مع تبويبات تصفية المقررات (القوالب غير SmartLearn)

عند استخدام قالب آخر غير **SmartLearn** (مثل Boost أو Classic أو Moove أو New Learning `mb2nl` أو أي قالب Bootstrap مخصص)، قد يؤدي تحديد تبويب **قريبة الانتهاء (Expiring Soon)** أو **منتهية الصلاحية (Expired Courses)** في قسم **مقرراتي (`#studentCourseTabs`)** إلى ظهور نص داكن فوق خلفية داكنة، كما قد يظهر تبويب **المقررات النشطة** بلون الروابط عند عدم تحديده. لإصلاح هذه المشكلة دون تعديل ملفات الإضافة، أضف كود CSS التالي في **إدارة الموقع ← المظهر ← القوالب ← *(القالب النشط)* ← الإعدادات المتقدمة ← Raw SCSS** (أو **Custom CSS**) ثم امسح ذاكرة التخزين المؤقت لمودل:

```css
/* Fix #studentCourseTabs pill contrast (inactive & active) on non-SmartLearn themes */
.smartdashboard-light #studentCourseTabs .nav-link:not(.active) {
    color: #1e293b !important;
    background-color: transparent;
}

.smartdashboard-light #studentCourseTabs .nav-link:not(.active):hover {
    color: #0f172a !important;
    background-color: rgba(15, 23, 42, 0.06);
}

.smartdashboard-dark #studentCourseTabs .nav-link:not(.active) {
    color: #e2e8f0 !important;
    background-color: transparent;
}

.smartdashboard-dark #studentCourseTabs .nav-link:not(.active):hover {
    color: #ffffff !important;
    background-color: rgba(255, 255, 255, 0.1);
}

.dashboard-container #studentCourseTabs .nav-link.active {
    background-color: var(--bs-nav-pills-link-active-bg, #3b82f6) !important;
    color: var(--bs-nav-pills-link-active-color, #ffffff) !important;
}
```

---

## 📋 المتطلبات

| المتطلب | الإصدار |
|---|---|
| Moodle | 4.0 أو أحدث |
| PHP | 7.4 أو أحدث |
| الإضافات الاعتمادية | لا يوجد |

---

## 🗂️ هيكل الإضافة

```
smartdashboard/
├── amd/
│   ├── src/main.js                    # منطق الواجهة الأمامية (AMD module)
│   └── build/main.min.js             # النسخة المصغرة
├── classes/
│   ├── external/
│   │   ├── analytics.php             # واجهة برمجة التطبيقات: التقدم، التحليلات، المدفوعات، الإعدادات
│   │   └── grading.php               # واجهة برمجة التطبيقات: نظرة عامة على التصحيح
│   └── output/
│       └── dashboard.php             # فئة المخرجات القابلة للعرض
├── db/
│   └── services.php                  # تعريفات الخدمة الخارجية
├── lang/en/
│   └── local_smartdashboard.php      # ملفات اللغة (سلاسل النصوص)
├── templates/
│   └── dashboard.mustache            # قالب Mustache
├── index.php                         # نقطة الدخول (Entry point)
├── styles.css                        # تصميم الوضع الليلي (Dark mode)
└── version.php                       # البيانات الوصفية للإضافة
```

---

## 🤝 المساهمة

1. قم بإنشاء **نسخة (Fork)** من المستودع
2. قم بإنشاء **فرع للميزة** — `git checkout -b feature/your-feature`
3. **التزم (Commit)** بتغييراتك — `git commit -m 'Add your feature'`
4. **ادفع (Push)** — `git push origin feature/your-feature`
5. افتح **طلب سحب (Pull Request)**

---

## 📄 الترخيص

مرخص بموجب [رخصة جنو العمومية الإصدار 3.0 (GNU General Public License v3.0)](https://www.gnu.org/licenses/gpl-3.0.html).

---

<p align="center">
  تم الصنع بـ ❤️ بواسطة <a href="https://smartlearn.education"><strong>SmartLearn Education</strong></a>
</p>
