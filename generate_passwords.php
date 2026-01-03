<?php
// سكريبت لتوليد كلمات مرور مشفرة
// هذا السكريبت للمطورين فقط - احذفه في الإنتاج

echo "<h2>تشفير كلمات المرور</h2>";

$passwords = [
    'admin123' => password_hash('admin123', PASSWORD_DEFAULT),
    'teacher123' => password_hash('teacher123', PASSWORD_DEFAULT),
    'student123' => password_hash('student123', PASSWORD_DEFAULT),
];

echo "<pre>";
foreach ($passwords as $plain => $hash) {
    echo "كلمة المرور: $plain\n";
    echo "المشفرة: $hash\n\n";
}
echo "</pre>";

echo "<p><strong>ملاحظة:</strong> استخدم هذه القيم في ملف database.sql</p>";
echo "<p style='color: red;'><strong>تحذير:</strong> احذف هذا الملف بعد الاستخدام!</p>";
?>
