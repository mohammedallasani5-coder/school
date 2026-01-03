<?php
// دالة للتحقق من الصلاحيات
function has_permission($permission) {
    if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
        return false;
    }

    // إذا لم تكن الصلاحيات مخزنة، لا تسمح (إلا إذا تم تحديث الجلسة)
    if (!isset($_SESSION['permissions'])) {
        return false;
    }

    $user_perms = $_SESSION['permissions'];

    // المدير العام (all) يملك كل الصلاحيات
    if ($user_perms === 'all') {
        return true;
    }

    // تحويل النص إلى مصفوفة
    $perms_array = explode(',', $user_perms);

    return in_array($permission, $perms_array);
}

// دالة لتنظيف المدخلات
function clean($data) {
    if (is_array($data)) {
        foreach ($data as $key => $value) {
            $data[$key] = clean($value);
        }
        return $data;
    }
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}
?>
