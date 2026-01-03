<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';

// الحصول على المستوى الدراسي
$level = isset($_GET['level']) ? clean($_GET['level']) : null;

// جلب جميع المواد
try {
    $query = "SELECT s.*, t.name as teacher_name FROM subjects s 
              LEFT JOIN teachers t ON s.teacher_id = t.id 
              ORDER BY s.id DESC";
    $stmt = $pdo->query($query);
    $subjects = $stmt->fetchAll();
} catch (PDOException $e) {
    $subjects = [];
}

include 'includes/header.php';
?>

<style>
    .subjects-container {
        max-width: 1200px;
        margin: 40px auto;
        padding: 20px;
    }
    .level-tabs {
        display: flex;
        gap: 15px;
        justify-content: center;
        margin-bottom: 40px;
        flex-wrap: wrap;
    }
    .level-tab {
        padding: 12px 30px;
        background: var(--white);
        border: 2px solid var(--primary-color);
        border-radius: 25px;
        cursor: pointer;
        transition: var(--transition);
        font-weight: bold;
    }
    .level-tab:hover, .level-tab.active {
        background: var(--primary-color);
        color: var(--white);
    }
    .subject-card {
        background: var(--white);
        padding: 30px;
        border-radius: 15px;
        box-shadow: var(--shadow);
        transition: var(--transition);
        border-right: 5px solid var(--accent-color);
    }
    .subject-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    }
</style>

<div class="subjects-container">
    <h1 class="section-title">المواد الدراسية</h1>
    
    <div class="level-tabs">
        <a href="subjects.php" class="level-tab <?php echo !$level ? 'active' : ''; ?>">الكل</a>
        <a href="subjects.php?level=elementary" class="level-tab <?php echo $level === 'elementary' ? 'active' : ''; ?>">المرحلة الابتدائية</a>
        <a href="subjects.php?level=middle" class="level-tab <?php echo $level === 'middle' ? 'active' : ''; ?>">المرحلة المتوسطة</a>
        <a href="subjects.php?level=high" class="level-tab <?php echo $level === 'high' ? 'active' : ''; ?>">المرحلة الثانوية</a>
    </div>

    <div class="grid-container">
        <?php if (count($subjects) > 0): ?>
            <?php foreach ($subjects as $subject): ?>
                <div class="subject-card">
                    <h3 style="color: var(--primary-color); margin-bottom: 10px;">
                        📚 <?php echo htmlspecialchars($subject['title']); ?>
                    </h3>
                    <p style="color: #666; margin-bottom: 15px;">
                        <?php echo htmlspecialchars($subject['description'] ?? 'لا يوجد وصف متاح'); ?>
                    </p>
                    <div style="padding-top: 15px; border-top: 1px solid #eee;">
                        <p style="color: var(--dark); font-weight: bold; margin-bottom: 10px;">
                            👨‍🏫 المعلم: <?php echo htmlspecialchars($subject['teacher_name'] ?? 'غير محدد'); ?>
                        </p>
                        <?php if (isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'student'): ?>
                            <a href="student/view_subject.php?id=<?php echo $subject['id']; ?>" 
                               class="cta-button" style="display: inline-block; padding: 8px 20px; font-size: 0.9rem;">
                                عرض المادة
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="card" style="grid-column: 1 / -1;">
                <div class="card-content">
                    <p style="text-align: center;">لا توجد مواد متاحة حالياً</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
