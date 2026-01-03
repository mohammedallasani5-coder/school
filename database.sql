-- إنشاء قاعدة البيانات
CREATE DATABASE IF NOT EXISTS school_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE school_db;

-- جدول المديرين/الإدارة
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- جدول الطلاب
CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    grade VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    attendance TEXT DEFAULT NULL, -- يمكن تخزين JSON أو ربطه بجدول منفصل
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- جدول المعلمين
CREATE TABLE IF NOT EXISTS teachers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    subject VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- جدول المواد
CREATE TABLE IF NOT EXISTS subjects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    description TEXT,
    teacher_id INT,
    files TEXT, -- مسارات الملفات
    FOREIGN KEY (teacher_id) REFERENCES teachers(id) ON DELETE SET NULL
);

-- جدول الواجبات
CREATE TABLE IF NOT EXISTS assignments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    subject_id INT,
    due_date DATE,
    file VARCHAR(255),
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE
);

-- جدول الأخبار
CREATE TABLE IF NOT EXISTS news (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    image VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- جدول الأحداث والتقويم
CREATE TABLE IF NOT EXISTS events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    event_date DATE NOT NULL,
    description TEXT
);

-- جدول الرسائل
CREATE TABLE IF NOT EXISTS messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- بيانات تجريبية (للاختبار)
-- إضافة المالك محمد اللعساني (كلمة المرور: admin123)
INSERT INTO admins (name, email, password) VALUES 
('محمد اللعساني', 'admin@myschool.edu', '$2y$10$FAGK85W5G.XDj2mWCC/k/eZeT8t1qRPKtquRaQDrybvgBKTOdgbI6');
-- كلمة المرور المشفرة = admin123

-- إضافة معلمين تجريبيين (كلمة المرور: teacher123)
INSERT INTO teachers (name, email, subject, password) VALUES 
('أحمد محمود', 'ahmed@myschool.edu', 'الرياضيات', '$2y$10$2mQ6N/EVetdQBlIC93iFGeC6rK.FDWwpx4m3h9/hj.W0AigrmEZf2'),
('فاطمة علي', 'fatima@myschool.edu', 'اللغة العربية', '$2y$10$2mQ6N/EVetdQBlIC93iFGeC6rK.FDWwpx4m3h9/hj.W0AigrmEZf2'),
('سارة حسن', 'sara@myschool.edu', 'العلوم', '$2y$10$2mQ6N/EVetdQBlIC93iFGeC6rK.FDWwpx4m3h9/hj.W0AigrmEZf2');

-- إضافة طلاب تجريبيين (كلمة المرور: student123)
INSERT INTO students (name, email, grade, password) VALUES 
('خالد عبدالله', 'khaled@student.edu', 'الصف الأول المتوسط', '$2y$10$Ve3HDiDm/V/ZiY0bagdtqulUpmNQUMj6YOwz0wscGGcRN01Pd1mbe'),
('نورة سعيد', 'noura@student.edu', 'الصف الثاني المتوسط', '$2y$10$Ve3HDiDm/V/ZiY0bagdtqulUpmNQUMj6YOwz0wscGGcRN01Pd1mbe');

-- إضافة مواد دراسية
INSERT INTO subjects (title, description, teacher_id) VALUES 
('الرياضيات - الصف الأول', 'منهج الرياضيات للصف الأول المتوسط', 1),
('اللغة العربية - الصف الأول', 'منهج اللغة العربية للصف الأول المتوسط', 2),
('العلوم - الصف الثاني', 'منهج العلوم للصف الثاني المتوسط', 3);

-- إضافة أخبار
INSERT INTO news (title, content) VALUES 
('مرحباً بكم في العام الدراسي الجديد', 'نرحب بجميع الطلاب ونتمنى لهم عاماً مليئاً بالنجاح والتفوق.'),
('بدء التسجيل للأنشطة اللامنهجية', 'تعلن المدرسة عن فتح باب التسجيل للأنشطة الرياضية والثقافية.'),
('موعد الاختبارات النصفية', 'ستبدأ الاختبارات النصفية يوم الأحد القادم، نتمنى للجميع التوفيق.');

-- إضافة أحداث
INSERT INTO events (title, event_date, description) VALUES 
('حفل الترحيب', '2026-02-01', 'حفل استقبال الطلاب الجدد في القاعة الرئيسية'),
('اختبارات نصف العام', '2026-03-15', 'بداية اختبارات الفصل الدراسي الأول'),
('يوم المهن', '2026-04-10', 'يوم مفتوح للتعريف بالمهن المختلفة');
