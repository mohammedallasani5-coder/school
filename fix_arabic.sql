UPDATE news SET 
title = 'مرحباً بكم في العام الدراسي الجديد', 
content = 'نرحب بجميع الطلاب ونتمنى لهم عاماً مليئاً بالنجاح والتفوق.' 
WHERE id = 1;

UPDATE news SET 
title = 'بدء التسجيل للأنشطة اللامنهجية', 
content = 'تعلن المدرسة عن فتح باب التسجيل للأنشطة الرياضية والثقافية.' 
WHERE id = 2;

UPDATE news SET 
title = 'موعد الاختبارات النصفية', 
content = 'ستبدأ الاختبارات النصفية يوم الأحد القادم، نتمنى للجميع التوفيق.' 
WHERE id = 3;

UPDATE events SET title = 'حفل الترحيب', description = 'حفل استقبال الطلاب الجدد في القاعة الرئيسية' WHERE id = 1;
UPDATE events SET title = 'اختبارات نصف العام', description = 'بداية اختبارات الفصل الدراسي الأول' WHERE id = 2;
UPDATE events SET title = 'يوم المهن', description = 'يوم مفتوح للتعريف بالمهن المختلفة' WHERE id = 3;

UPDATE subjects SET title = 'الرياضيات - الصف الأول', description = 'منهج الرياضيات للصف الأول المتوسط' WHERE id = 1;
UPDATE subjects SET title = 'اللغة العربية - الصف الأول', description = 'منهج اللغة العربية للصف الأول المتوسط' WHERE id = 2;
UPDATE subjects SET title = 'العلوم - الصف الثاني', description = 'منهج العلوم للصف الثاني المتوسط' WHERE id = 3;
