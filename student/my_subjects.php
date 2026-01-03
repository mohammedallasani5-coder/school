<?php
require_once __DIR__ . '/../config/db.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'student') {
    header("Location: ../login.php");
    exit();
}

// جلب المواد
// في هذا النموذج البسيط، سنعرض كل المواد
// يمكن تطويره لفلترة المواد حسب الصف الدراسي إذا كان هناك ربط في قاعدة البيانات
$stmt = $pdo->query("SELECT * FROM subjects ORDER BY title ASC");
$subjects = $stmt->fetchAll();

include '../includes/header.php';
?>

<div class="container" style="margin-top: 40px; margin-bottom: 40px;">
    <h2 class="section-title">📚 موادي الدراسية</h2>
    
    <div class="grid-container">
        <?php foreach ($subjects as $subject): ?>
            <div class="card">
                <div class="card-content">
                    <h3 style="color: var(--primary-color);">
                        <?php echo htmlspecialchars($subject['title']); ?>
                    </h3>
                    <p><?php echo htmlspecialchars($subject['description'] ?? 'لا يوجد وصف'); ?></p>
                    
                    <hr style="margin: 15px 0; border: 0; border-top: 1px solid #eee;">
                    
                    <div style="font-size: 0.9rem; margin-bottom: 10px;">
                        <strong>👨‍🏫 المعلم:</strong>
                        <?php 
                            // جلب اسم المعلم
                            $t_stmt = $pdo->prepare("SELECT name FROM teachers WHERE id = ?");
                            $t_stmt->execute([$subject['teacher_id']]);
                            $teacher = $t_stmt->fetch();
                            echo $teacher ? htmlspecialchars($teacher['name']) : 'غير محدد';
                        ?>
                    </div>
                    
                    <a href="#" class="btn btn-sm btn-outline-primary" style="display:block; text-align:center; margin-top:10px; background:#f8f9fa; border:1px solid #ddd; padding:5px; border-radius:5px;">
                        تصفح الدروس (قريباً)
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    
    <div class="mt-4 text-center">
        <a href="../student_dashboard.php" class="btn btn-secondary">عودة للرئيسية</a>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
