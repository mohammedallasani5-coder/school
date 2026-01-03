<?php
require_once __DIR__ . '/config/db.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'teacher') {
    header("Location: login.php");
    exit();
}

// الحصول على معلومات المعلم
$teacher_id = $_SESSION['user_id'];
$my_subjects = [];
try {
    $stmt = $pdo->prepare("SELECT * FROM subjects WHERE teacher_id = ?");
    $stmt->execute([$teacher_id]);
    $my_subjects = $stmt->fetchAll();
} catch (PDOException $e) {
    // Handle error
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
        background: linear-gradient(135deg, #16a085, #27ae60);
        color: var(--white);
        padding: 30px;
        border-radius: 15px;
        margin-bottom: 40px;
    }
    .subject-card {
        background: var(--white);
        padding: 20px;
        border-radius: 15px;
        box-shadow: var(--shadow);
        margin-bottom: 20px;
        transition: var(--transition);
    }
    .subject-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    }
</style>

<div class="dashboard-container">
    <div class="welcome-banner">
        <h1>مرحباً، <?php echo htmlspecialchars($_SESSION['user_name']); ?> 👨‍🏫</h1>
        <p>لوحة التحكم الخاصة بالمعلم</p>
    </div>

    <h2 class="section-title">موادي الدراسية</h2>
    <?php if (count($my_subjects) > 0): ?>
        <?php foreach ($my_subjects as $subject): ?>
            <div class="subject-card">
                <h3 style="color: var(--primary-color); margin-bottom: 10px;">
                    📚 <?php echo htmlspecialchars($subject['title']); ?>
                </h3>
                <p><?php echo htmlspecialchars($subject['description'] ?? 'لا يوجد وصف'); ?></p>
                <div style="margin-top: 15px;">
                    <a href="/schoolnumber/admin/manage_assignments.php?subject_id=<?php echo $subject['id']; ?>" 
                       class="cta-button" style="display: inline-block; padding: 10px 20px; font-size: 0.9rem;">
                        رفع مواد دراسية
                    </a>
                    <a href="/schoolnumber/admin/manage_assignments.php?subject_id=<?php echo $subject['id']; ?>" 
                       class="cta-button" style="display: inline-block; padding: 10px 20px; font-size: 0.9rem; background: var(--accent-color);">
                        إدارة الواجبات
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="card">
            <div class="card-content">
                <p>لم يتم تعيين أي مواد دراسية لك بعد.</p>
            </div>
        </div>
    <?php endif; ?>

    <h2 class="section-title" style="margin-top: 40px;">الإجراءات السريعة</h2>
    <div class="grid-container">
        <div class="card" style="cursor: pointer;" onclick="location.href='/schoolnumber/admin/manage_students.php'">
            <div class="card-content">
                <h3>👥 قائمة الطلاب</h3>
                <p>عرض وإدارة معلومات الطلاب</p>
            </div>
        </div>
        <div class="card" style="cursor: pointer;" onclick="location.href='/schoolnumber/admin/manage_grades.php'">
            <div class="card-content">
                <h3>📊 الدرجات والتقييمات</h3>
                <p>إدخال وتعديل درجات الطلاب</p>
            </div>
        </div>
        <div class="card" style="cursor: pointer;" onclick="location.href='/schoolnumber/admin/manage_attendance.php'">
            <div class="card-content">
                <h3>✅ الحضور والغياب</h3>
                <p>تسجيل حضور وغياب الطلاب</p>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
