<?php
require_once __DIR__ . '/config/db.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'student') {
    header("Location: login.php");
    exit();
}

// الحصول على معلومات الطالب
$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$student = $stmt->fetch();

// الحصول على المواد والواجبات
$assignments = [];
try {
    $stmt = $pdo->query("SELECT a.*, s.title as subject_title FROM assignments a 
                         LEFT JOIN subjects s ON a.subject_id = s.id 
                         ORDER BY a.due_date DESC LIMIT 5");
    $assignments = $stmt->fetchAll();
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
        background: linear-gradient(135deg, #3498db, #9b59b6);
        color: var(--white);
        padding: 30px;
        border-radius: 15px;
        margin-bottom: 40px;
    }
    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-bottom: 40px;
    }
    .info-card {
        background: var(--white);
        padding: 20px;
        border-radius: 15px;
        box-shadow: var(--shadow);
    }
    .assignment-item {
        background: var(--white);
        padding: 20px;
        border-radius: 10px;
        box-shadow: var(--shadow);
        margin-bottom: 15px;
        border-right: 4px solid var(--secondary-color);
    }
</style>

<div class="dashboard-container">
    <div class="welcome-banner">
        <h1>مرحباً، <?php echo htmlspecialchars($student['name']); ?> 👨‍🎓</h1>
        <p>لوحة التحكم الخاصة بالطالب</p>
    </div>

    <div class="info-grid">
        <div class="info-card">
            <h3 style="color: var(--primary-color); margin-bottom: 10px;">📧 البريد الإلكتروني</h3>
            <p><?php echo htmlspecialchars($student['email']); ?></p>
        </div>
        <div class="info-card">
            <h3 style="color: var(--primary-color); margin-bottom: 10px;">🎓 الصف الدراسي</h3>
            <p><?php echo htmlspecialchars($student['grade']); ?></p>
        </div>
        <div class="info-card">
            <h3 style="color: var(--primary-color); margin-bottom: 10px;">📅 تاريخ التسجيل</h3>
            <p><?php echo date('Y/m/d', strtotime($student['created_at'])); ?></p>
        </div>
    </div>

    <h2 class="section-title">الواجبات الأخيرة</h2>
    <?php if (count($assignments) > 0): ?>
        <?php foreach ($assignments as $assignment): ?>
            <div class="assignment-item">
                <h3 style="color: var(--dark);">📝 <?php echo htmlspecialchars($assignment['title']); ?></h3>
                <p style="color: #666; margin: 5px 0;">
                    المادة: <?php echo htmlspecialchars($assignment['subject_title'] ?? 'غير محدد'); ?>
                </p>
                <p style="color: var(--primary-color); font-weight: bold;">
                    موعد التسليم: <?php echo date('Y/m/d', strtotime($assignment['due_date'])); ?>
                </p>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="card">
            <div class="card-content">
                <p>لا توجد واجبات حالياً</p>
            </div>
        </div>
    <?php endif; ?>

    <h2 class="section-title" style="margin-top: 40px;">الخدمات المتاحة</h2>
    <div class="grid-container">
        <div class="card" style="cursor: pointer;" onclick="location.href='student/my_subjects.php'">
            <div class="card-content">
                <h3>📚 موادي الدراسية</h3>
                <p>عرض جميع المواد والدروس</p>
            </div>
        </div>
        <div class="card" style="cursor: pointer;" onclick="location.href='student/grades.php'">
            <div class="card-content">
                <h3>📊 درجاتي</h3>
                <p>متابعة الدرجات والتقييمات</p>
            </div>
        </div>
        <div class="card" style="cursor: pointer;" onclick="location.href='student/schedule.php'">
            <div class="card-content">
                <h3>🗓️ الجدول الدراسي</h3>
                <p>عرض الجدول الأسبوعي</p>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
