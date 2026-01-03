<?php
require_once __DIR__ . '/config/db.php';

try {
    $pdo->exec("SET NAMES utf8mb4");
    
    // Admins
    $pdo->exec("UPDATE admins SET name = 'محمد اللعساني' WHERE id = 1");
    
    // Teachers
    $pdo->exec("UPDATE teachers SET name = 'أحمد محمود', subject = 'الرياضيات' WHERE id = 1");
    $pdo->exec("UPDATE teachers SET name = 'فاطمة علي', subject = 'اللغة العربية' WHERE id = 2");
    $pdo->exec("UPDATE teachers SET name = 'سارة حسن', subject = 'العلوم' WHERE id = 3");
    
    // Students
    $pdo->exec("UPDATE students SET name = 'خالد عبدالله', grade = 'الصف الأول المتوسط' WHERE id = 1");
    $pdo->exec("UPDATE students SET name = 'نورة سعيد', grade = 'الصف الثاني المتوسط' WHERE id = 2");
    
    // Subjects
    $pdo->exec("UPDATE subjects SET title = 'الرياضيات - الصف الأول', description = 'منهج الرياضيات للصف الأول المتوسط' WHERE id = 1");
    $pdo->exec("UPDATE subjects SET title = 'اللغة العربية - الصف الأول', description = 'منهج اللغة العربية للصف الأول المتوسط' WHERE id = 2");
    $pdo->exec("UPDATE subjects SET title = 'العلوم - الصف الثاني', description = 'منهج العلوم للصف الثاني المتوسط' WHERE id = 3");

     // News
    $pdo->exec("UPDATE news SET title = 'مرحباً بكم في العام الدراسي الجديد', content = 'نرحب بجميع الطلاب ونتمنى لهم عاماً مليئاً بالنجاح والتفوق.' WHERE id = 1");
    $pdo->exec("UPDATE news SET title = 'بدء التسجيل للأنشطة اللامنهجية', content = 'تعلن المدرسة عن فتح باب التسجيل للأنشطة الرياضية والثقافية.' WHERE id = 2");
    $pdo->exec("UPDATE news SET title = 'موعد الاختبارات النصفية', content = 'ستبدأ الاختبارات النصفية يوم الأحد القادم، نتمنى للجميع التوفيق.' WHERE id = 3");
    
    // Events
    $pdo->exec("UPDATE events SET title = 'حفل الترحيب', description = 'حفل استقبال الطلاب الجدد في القاعة الرئيسية' WHERE id = 1");
    $pdo->exec("UPDATE events SET title = 'اختبارات نصف العام', description = 'بداية اختبارات الفصل الدراسي الأول' WHERE id = 2");
    $pdo->exec("UPDATE events SET title = 'يوم المهن', description = 'يوم مفتوح للتعريف بالمهن المختلفة' WHERE id = 3");

    echo "تم تحديث البيانات بنجاح باستخدام PHP!";
} catch (PDOException $e) {
    echo "خطأ: " . $e->getMessage();
}
?>
