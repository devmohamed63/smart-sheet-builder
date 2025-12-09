# 📋 منشئ الجداول الذكي - Smart Sheet Builder

Web application for creating and managing sheets with Excel and CSV export functionality. Built with Laravel with full Arabic language support and RTL interface.

## 🎯 نظرة عامة على المشروع

تطبيق ويب لإنشاء وإدارة الجداول (Sheets) مع إمكانية التصدير إلى Excel و CSV. التطبيق مبني بـ Laravel ويدعم اللغة العربية بالكامل مع واجهة RTL.

---

## 🎨 نظام الألوان (Color System)

### الألوان الأساسية:
- **Primary Color**: `#2563eb` (أزرق)
- **Primary Dark**: `#1e40af` (أزرق داكن)
- **Primary Light**: `#3b82f6` (أزرق فاتح)
- **Secondary**: `#64748b` (رمادي)
- **Success**: `#10b981` (أخضر)
- **Danger**: `#ef4444` (أحمر)
- **Warning**: `#f59e0b` (برتقالي)
- **Info**: `#06b6d4` (سماوي)

### ألوان النصوص:
- **Text Primary**: `#1e293b` (أسود/رمادي داكن)
- **Text Secondary**: `#64748b` (رمادي)

### خلفية الصفحة:
- **Background Gradient**: `linear-gradient(135deg, #667eea 0%, #764ba2 100%)`
  - من بنفسجي فاتح `#667eea` إلى بنفسجي `#764ba2`
  - ثابتة (fixed) - لا تتحرك مع التمرير

### Shadows:
- **Shadow SM**: `0 1px 2px 0 rgba(0, 0, 0, 0.05)`
- **Shadow MD**: `0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06)`
- **Shadow LG**: `0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05)`
- **Shadow XL**: `0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04)`

---

## 📱 الصفحات والواجهات

### 1. **صفحة تسجيل الدخول** (`/login`)

#### العناصر:
- **Card مركزي** بخلفية بيضاء مع shadow
- **عنوان**: "تسجيل الدخول" مع أيقونة
- **حقل البريد الإلكتروني**: مع أيقونة envelope
- **حقل كلمة المرور**: مع أيقونة lock + زر إظهار/إخفاء
- **Checkbox "تذكرني"**: مفعّل بشكل افتراضي
- **زر تسجيل الدخول**: Primary button بالكامل
- **رابط "سجل الآن"**: للانتقال لصفحة التسجيل

#### التصميم:
- Card بحدود مستديرة (border-radius: 20px)
- خلفية بيضاء مع shadow
- تخطيط مركزي على الشاشة
- متجاوب (responsive)

---

### 2. **صفحة التسجيل** (`/register`)

#### العناصر:
- **Card مركزي** مشابه لصفحة تسجيل الدخول
- **حقل الاسم**
- **حقل البريد الإلكتروني**
- **حقل كلمة المرور**
- **حقل تأكيد كلمة المرور**
- **زر إنشاء حساب**
- **رابط "تسجيل الدخول"** للعودة

---

### 3. **صفحة الصفحة الرئيسية** (`/`)

#### العناصر:
- **Hero Section** مع عنوان ترحيبي
- **أزرار**: تسجيل الدخول / إنشاء حساب
- **معلومات عن التطبيق**

---

### 4. **صفحة قائمة الشيتات** (`/sheets`) - **الأهم**

#### Header Section:
- **عنوان**: "جميع الشيتات" مع أيقونة table
- **عدد الشيتات**: "X شيت إجمالي" (لون داكن وواضح)
- **زر "شيت جديد"**: Primary button على اليمين

#### Statistics Cards (4 بطاقات):
1. **إجمالي الشيتات**
   - خلفية: `linear-gradient(135deg, #e3f2fd 0%, #f8f9fa 100%)`
   - لون الأيقونة والرقم: `#1976d2` (أزرق)
   - أيقونة: collection

2. **اليوم** (الشيتات المنشأة اليوم)
   - خلفية: `linear-gradient(135deg, #e8f5e8 0%, #f8f9fa 100%)`
   - لون: `#388e3c` (أخضر)
   - أيقونة: calendar-plus

3. **هذا الأسبوع**
   - خلفية: `linear-gradient(135deg, #e1f5fe 0%, #f8f9fa 100%)`
   - لون: `#0288d1` (سماوي)
   - أيقونة: calendar-week

4. **محدث اليوم**
   - خلفية: `linear-gradient(135deg, #fff3e0 0%, #f8f9fa 100%)`
   - لون: `#f57c00` (برتقالي)
   - أيقونة: clock-history

#### Search Section:
- **حقل بحث**: placeholder "ابحث بالعنوان أو ID..."
- **زر بحث**: Primary button
- **زر مسح**: يظهر فقط عند وجود بحث

#### Table (جدول الشيتات):
- **Header**: 
  - Checkbox (للتحديد المتعدد) - يظهر على الشاشات المتوسطة+
  - ID - يظهر على الشاشات الصغيرة+
  - العنوان (مطلوب دائماً)
  - عدد الأعمدة - يظهر على الشاشات الكبيرة+
  - عدد الصفوف - يظهر على الشاشات الكبيرة+
  - تاريخ الإنشاء - يظهر على الشاشات المتوسطة+
  - آخر تحديث - يظهر على الشاشات الكبيرة جداً+
  - الإجراءات (مطلوب دائماً)

- **Rows**: 
  - كل صف يحتوي على بيانات الشيت
  - على الموبايل: البيانات تظهر بشكل مضغوط
  - على الديسكتوب: جميع الأعمدة ظاهرة

- **Action Buttons** (في عمود الإجراءات):
  - **عرض** (outline-info)
  - **تعديل** (outline-primary)
  - **Excel** (success) - تصدير Excel
  - **CSV** (outline-success) - تصدير CSV
  - **نسخ** (outline-info) - نسخ الشيت
  - **حذف** (outline-danger) - حذف الشيت

#### Bulk Actions Card:
- يظهر فقط عند تحديد شيتات
- يعرض عدد الشيتات المحددة
- زر "حذف المحدد"
- زر "إلغاء التحديد"

#### Empty State:
- أيقونة inbox كبيرة
- رسالة "لا توجد شيتات بعد"
- زر "إنشاء شيت جديد"

#### Pagination:
- في الأسفل بعد الجدول

---

### 5. **صفحة إنشاء شيت جديد** (`/sheets/create`)

#### العناصر:
- **Card** بخلفية بيضاء
- **حقل العنوان** (اختياري)
- **حقل الوصف** (اختياري)
- **اختيار الاتجاه**: RTL (عربي) أو LTR (إنجليزي)
- **إضافة الأعمدة**: 
  - زر "إضافة عمود"
  - زر "حذف" بجانب كل عمود
  - الحد الأدنى: عمود واحد
- **زر "التالي"**: للانتقال لصفحة إدخال البيانات

---

### 6. **صفحة إدخال البيانات** (`/sheets/build`)

#### العناصر:
- **جدول ديناميكي**:
  - Header: أسماء الأعمدة
  - Rows: حقول إدخال لكل خلية
- **زر "إضافة 10 صفوف"**: لإضافة صفوف جديدة
- **زر "حفظ الشيت"**: Primary button

---

### 7. **صفحة تعديل الشيت** (`/sheets/{id}/edit`)

#### العناصر:
- مشابهة لصفحة إدخال البيانات
- البيانات موجودة مسبقاً (pre-filled)
- **زر "حفظ التغييرات"**

---

### 8. **صفحة عرض الشيت** (`/sheets/{id}`)

#### العناصر:
- **جدول للعرض فقط** (read-only)
- **أزرار**: تعديل، تصدير Excel، تصدير CSV، حذف

---

## 🧩 المكونات المشتركة (Shared Components)

### 1. **Navbar (Header) - ثابت في الأعلى**

#### العناصر:
- **ثابت** (fixed) في أعلى الصفحة
- **خلفية**: `linear-gradient(135deg, rgba(255, 255, 255, 0.98) 0%, rgba(255, 255, 255, 0.95) 100%)`
- **Backdrop blur**: `blur(20px)`
- **Border**: `1px solid rgba(255, 255, 255, 0.3)`
- **Border-radius**: `0 0 20px 20px` (مستدير من الأسفل فقط)
- **Shadow**: `0 8px 32px rgba(0, 0, 0, 0.1)`

#### المحتوى:
- **الشعار**: أيقونة table + نص "منشئ الجداول الذكي"
- **القائمة**:
  - عند تسجيل الدخول:
    - رابط "الشيتات" مع badge يظهر عدد الشيتات
    - Dropdown للمستخدم:
      - اسم المستخدم
      - زر تسجيل الخروج
  - بدون تسجيل دخول:
    - رابط "تسجيل الدخول"
    - رابط "إنشاء حساب"

#### Responsive:
- على الموبايل: القائمة تتحول لـ hamburger menu
- الشعار يظهر دائماً

---

### 2. **Footer - ثابت في الأسفل**

#### العناصر:
- **ثابت** (fixed) في أسفل الصفحة
- **خلفية**: `linear-gradient(135deg, rgba(255, 255, 255, 0.98) 0%, rgba(255, 255, 255, 0.95) 100%)`
- **Backdrop blur**: `blur(20px)`
- **Border-top**: `1px solid rgba(255, 255, 255, 0.3)`
- **Shadow**: `0 -4px 20px rgba(0, 0, 0, 0.1)`

#### المحتوى:
- **عمودين**:
  - اليسار: "© 2025 جميع الحقوق محفوظة"
  - اليمين: "Mohamed Mahmoud"

---

### 3. **Modals (النوافذ المنبثقة)**

#### Delete Confirmation Modal:
- **Header**: 
  - خلفية: `linear-gradient(135deg, #667eea 0%, #764ba2 100%)`
  - لون النص: أبيض
  - أيقونة تحذير في دائرة شفافة
  - عنوان: "تأكيد الحذف"
  - وصف: "عملية لا يمكن التراجع عنها"

- **Body**:
  - أيقونة كبيرة (trash) في دائرة بخلفية gradient خفيفة
  - نص السؤال
  - تحذير باللون البرتقالي

- **Footer**:
  - زر "إلغاء" (secondary)
  - زر "نعم، احذف" (gradient بنفسجي/أزرق)

#### Logout Modal:
- نفس التصميم لكن مع أيقونة logout
- Header بنفس gradient

#### Bulk Delete Modal:
- نفس التصميم لكن للحذف المتعدد

---

### 4. **Cards (البطاقات)**

#### Statistics Cards:
- **خلفية**: gradient حسب النوع
- **Border**: `1px solid` بنفس لون gradient
- **Border-radius**: `12px`
- **Shadow**: `shadow-sm`
- **Padding**: `py-3`
- **أيقونة كبيرة** في الأعلى
- **رقم كبير** في المنتصف
- **نص صغير** في الأسفل

#### Content Cards:
- **خلفية**: بيضاء
- **Border-radius**: `20px`
- **Shadow**: `shadow-md`
- **Padding**: `p-4` أو `p-3`

---

### 5. **Buttons (الأزرار)**

#### Primary Button:
- **خلفية**: `linear-gradient(135deg, #667eea 0%, #764ba2 100%)`
- **لون النص**: أبيض
- **Border-radius**: `12px`
- **Padding**: `btn-lg` أو `btn`

#### Secondary Button:
- **خلفية**: رمادي فاتح
- **لون النص**: داكن

#### Outline Buttons:
- **خلفية**: شفافة
- **Border**: `1px solid` بلون معين
- **لون النص**: نفس لون الـ border

#### Danger Button:
- **لون**: أحمر `#ef4444`

---

## 📐 Layout & Spacing

### Container:
- **Max-width**: `1400px`
- **Padding**: حسب Bootstrap

### Body Padding:
- **Top**: `90px` (لتعويض navbar الثابت)
- **Bottom**: `60px` (لتعويض footer الثابت)

### Gaps:
- **Between sections**: `mb-4` أو `mb-5`
- **Between cards**: `gap-2` أو `gap-3`

---

## 🎭 Responsive Design

### Breakpoints:
- **Mobile**: `< 576px`
- **Tablet**: `576px - 991px`
- **Desktop**: `992px - 1399px`
- **Large Desktop**: `≥ 1400px`

### Responsive Behavior:
- **Statistics Cards**: 
  - Mobile: 2 columns (col-6)
  - Desktop: 4 columns (col-md-3)

- **Table**:
  - Mobile: أعمدة مخفية، بيانات مضغوطة
  - Desktop: جميع الأعمدة ظاهرة

- **Navbar**:
  - Mobile: hamburger menu
  - Desktop: قائمة كاملة

- **Buttons**:
  - Mobile: نص مختصر أو أيقونات فقط
  - Desktop: نص كامل

---

## 🔤 Typography

### Font Family:
- `-apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', 'Oxygen', 'Ubuntu', 'Cantarell', 'Fira Sans', 'Droid Sans', 'Helvetica Neue', sans-serif`

### Font Sizes:
- **H1**: `2.5rem` (Mobile: `2rem`)
- **H2**: `2rem`
- **H3**: `1.75rem`
- **Body**: `1rem`
- **Small**: `0.875rem`

### Font Weights:
- **Normal**: `400`
- **Medium**: `500`
- **Bold**: `700`
- **Extra Bold**: `800`

---

## 🎨 Icons

### Icon Library:
- **Bootstrap Icons** (bi)

### Common Icons:
- `bi-table` - الجداول
- `bi-collection` - المجموعات
- `bi-plus-circle` - إضافة
- `bi-pencil` - تعديل
- `bi-trash` - حذف
- `bi-eye` - عرض
- `bi-file-earmark-excel` - Excel
- `bi-filetype-csv` - CSV
- `bi-files` - نسخ
- `bi-search` - بحث
- `bi-box-arrow-in-right` - تسجيل دخول
- `bi-box-arrow-right` - تسجيل خروج
- `bi-person-plus` - إنشاء حساب

---

## ✨ Animations & Effects

### Hover Effects:
- **Navbar**: يتحرك قليلاً للأعلى مع shadow أقوى
- **Buttons**: تغيير لون خفيف
- **Cards**: shadow أقوى

### Transitions:
- **Duration**: `0.3s` أو `0.4s`
- **Easing**: `cubic-bezier(0.4, 0, 0.2, 1)`

### Modal Animations:
- **Scale**: من `0.8` إلى `1`
- **Opacity**: من `0` إلى `1`

---

## 🌐 RTL Support

- **Direction**: `rtl` للغة العربية
- **Text Alignment**: يمين للعربي، يسار للإنجليزي
- **Icons**: تظهر على الجانب الصحيح حسب الاتجاه

---

## 📝 Notes للمصمم

1. **الخلفية**: gradient بنفسجي/أزرق ثابت - يجب أن تكون واضحة في التصميم
2. **Cards**: جميع البطاقات بخلفية بيضاء مع shadow
3. **Navbar & Footer**: ثابتان - يجب أن يكونا واضحين في جميع الصفحات
4. **Modals**: تصميم موحد - gradient بنفسجي/أزرق في header
5. **Responsive**: مهم جداً - التصميم يجب أن يعمل على جميع الشاشات
6. **الألوان**: استخدام نظام الألوان المحدد أعلاه
7. **Icons**: Bootstrap Icons - يجب أن تكون واضحة ومقروءة
8. **Typography**: خطوط نظامية - لا حاجة لخطوط مخصصة

---

## 🎯 Priority Pages للتصميم

1. **صفحة قائمة الشيتات** (`/sheets`) - الأهم
2. **صفحة تسجيل الدخول** (`/login`)
3. **صفحة إنشاء شيت** (`/sheets/create`)
4. **صفحة تعديل شيت** (`/sheets/{id}/edit`)
5. **Navbar & Footer** (مكونات مشتركة)

---

## 📞 Contact

**Developer**: Mohamed Mahmoud

---

**ملاحظة**: هذا التصميم يجب أن يكون متجاوب بالكامل ويعمل على جميع الأجهزة والشاشات.
