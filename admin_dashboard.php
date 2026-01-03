<?php
require_once __DIR__ . '/config/db.php';
session_start();

// التحقق من صلاحية المدير
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// إحصائيات سريعة
$stats = [];
try {
    $stats['students'] = $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
    $stats['teachers'] = $pdo->query("SELECT COUNT(*) FROM teachers")->fetchColumn();
    $stats['subjects'] = $pdo->query("SELECT COUNT(*) FROM subjects")->fetchColumn();
    $stats['news'] = $pdo->query("SELECT COUNT(*) FROM news")->fetchColumn();
} catch (PDOException $e) {
    // Handle error silently
}

include 'includes/header.php';
?>

<style>
    .dashboard-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 40px 20px;
    }
    .welcome-banner {
        background: linear-gradient(135deg, var(--primary-color), var(--dark));
        color: var(--white);
        padding: 30px;
        border-radius: 15px;
        margin-bottom: 40px;
    }
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-bottom: 40px;
    }
    .stat-card {
        background: var(--white);
        padding: 25px;
        border-radius: 15px;
        box-shadow: var(--shadow);
        text-align: center;
        transition: var(--transition);
    }
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    }
    .stat-number {
        font-size: 3rem;
        font-weight: bold;
        color: var(--primary-color);
        margin: 10px 0;
    }
    .stat-label {
        color: #666;
        font-size: 1.1rem;
    }
    .admin-actions {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 20px;
    }
    .action-card {
        background: var(--white);
        padding: 30px;
        border-radius: 15px;
        box-shadow: var(--shadow);
        cursor: pointer;
        transition: var(--transition);
        border-right: 5px solid var(--primary-color);
    }
    .action-card:hover {
        transform: translateX(-5px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    }
    .action-icon {
        font-size: 3rem;
        margin-bottom: 15px;
    }
</style>

<div class="dashboard-container">
    <div class="welcome-banner">
        <h1>مرحباً، <?php echo htmlspecialchars($_SESSION['user_name']); ?> 👋</h1>
        <p>لوحة التحكم الخاصة بالمدير - إدارة كاملة للنظام المدرسي</p>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">👨‍🎓</div>
            <div class="stat-number"><?php echo $stats['students'] ?? '0'; ?></div>
            <div class="stat-label">إجمالي الطلاب</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">👨‍🏫</div>
            <div class="stat-number"><?php echo $stats['teachers'] ?? '0'; ?></div>
            <div class="stat-label">إجمالي المعلمين</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">📚</div>
            <div class="stat-number"><?php echo $stats['subjects'] ?? '0'; ?></div>
            <div class="stat-label">المواد الدراسية</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">📰</div>
            <div class="stat-number"><?php echo $stats['news'] ?? '0'; ?></div>
            <div class="stat-label">الأخبار المنشورة</div>
        </div>
    </div>

    <h2 class="section-title">إدارة النظام</h2>
    <div class="admin-actions">
        <!-- إدارة الطلاب -->
        <div class="action-card" onclick="location.href='admin/manage_students.php'">
            <div class="action-icon">👥</div>
            <h3>إدارة الطلاب</h3>
            <p>إضافة، تعديل، وحذف بيانات الطلاب</p>
        </div>

        <!-- الحضور والغياب (جديد) -->
        <div class="action-card" onclick="location.href='admin/manage_attendance.php'" style="border-right-color: #2ecc71;">
            <div class="action-icon">✅</div>
            <h3>الحضور والغياب</h3>
            <p>تسجيل ومتابعة حضور وغياب الطلاب</p>
        </div>

        <!-- الدرجات والتقييمات (جديد) -->
        <div class="action-card" onclick="location.href='admin/manage_grades.php'" style="border-right-color: #f1c40f;">
            <div class="action-icon">📊</div>
            <h3>الدرجات والتقييمات</h3>
            <p>رصد الدرجات وإصدار التقارير</p>
        </div>

        <!-- الواجبات والمواد (جديد) -->
        <div class="action-card" onclick="location.href='admin/manage_assignments.php'" style="border-right-color: #9b59b6;">
            <div class="action-icon">📚</div>
            <h3>الواجبات والمواد</h3>
            <p>رفع المواد الدراسية وإدارة الواجبات</p>
        </div>

        <!-- إدارة المعلمين -->
        <div class="action-card" onclick="location.href='admin/manage_teachers.php'">
            <div class="action-icon">🧑‍🏫</div>
            <h3>إدارة المعلمين</h3>
            <p>إدارة حسابات وبيانات المعلمين</p>
        </div>

        <!-- إدارة المواد -->
        <div class="action-card" onclick="location.href='admin/manage_subjects.php'">
            <div class="action-icon">📖</div>
            <h3>إدارة المواد</h3>
            <p>إضافة وتعديل المواد الدراسية</p>
        </div>

        <!-- إدارة الأخبار -->
        <div class="action-card" onclick="location.href='admin/manage_news.php'">
            <div class="action-icon">📢</div>
            <h3>إدارة الأخبار</h3>
            <p>نشر وتعديل الأخبار والإعلانات</p>
        </div>

        <!-- إدارة الأحداث -->
        <div class="action-card" onclick="location.href='admin/manage_events.php'">
            <div class="action-icon">📅</div>
            <h3>إدارة الأحداث</h3>
            <p>إضافة وتعديل الأحداث والتقويم</p>
        </div>

        <!-- الرسائل -->
        <div class="action-card" onclick="location.href='admin/view_messages.php'">
            <div class="action-icon">✉️</div>
            <h3>رسائل التواصل</h3>
            <p>عرض رسائل "اتصل بنا"</p>
        </div>

        <!-- إدارة الصلاحيات -->
        <div class="action-card" onclick="location.href='admin/manage_admins.php'" style="border-right-color: #e67e22;">
            <div class="action-icon">🔑</div>
            <h3>إدارة الصلاحيات</h3>
            <p>إدارة المديرين وتوزيع الصلاحيات</p>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
