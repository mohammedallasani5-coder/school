<?php
require_once __DIR__ . '/config/db.php';
session_start();

// التحقق من تسجيل الدخول
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// إعادة توجيه حسب نوع المستخدم
$user_type = $_SESSION['user_type'];
$redirect_page = '';

switch ($user_type) {
    case 'admin':
        $redirect_page = 'admin_dashboard.php';
        break;
    case 'teacher':
        $redirect_page = 'teacher_dashboard.php';
        break;
    case 'student':
        $redirect_page = 'student_dashboard.php';
        break;
    default:
        session_destroy();
        header("Location: login.php");
        exit();
}

header("Location: $redirect_page");
exit();
?>
