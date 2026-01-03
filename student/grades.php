<?php
require_once __DIR__ . '/../config/db.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'student') {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// جلب الدرجات
$stmt = $pdo->prepare("
    SELECT g.*, s.title as subject_name 
    FROM grades g 
    JOIN subjects s ON g.subject_id = s.id 
    WHERE g.student_id = ? 
    ORDER BY s.title ASC
");
$stmt->execute([$user_id]);
$grades = $stmt->fetchAll();

include '../includes/header.php';
?>

<div class="container" style="margin-top: 40px; margin-bottom: 40px;">
    <div class="card shadow">
        <div class="card-header bg-success text-white">
            <h3 class="mb-0">📊 درجاتي وتقييماتي</h3>
        </div>
        <div class="card-body">
            <?php if (count($grades) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>المادة</th>
                                <th>الاختبار / التقييم</th>
                                <th>الدرجة</th>
                                <th>الدرجة العظمى</th>
                                <th>النسبة</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($grades as $grade): ?>
                                <?php 
                                    $percent = ($grade['score'] / $grade['max_score']) * 100; 
                                    $color = $percent >= 50 ? 'text-success' : 'text-danger';
                                ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($grade['subject_name']); ?></td>
                                    <td><?php echo htmlspecialchars($grade['exam_name']); ?></td>
                                    <td class="fw-bold <?php echo $color; ?>"><?php echo $grade['score']; ?></td>
                                    <td><?php echo $grade['max_score']; ?></td>
                                    <td><?php echo round($percent, 1); ?>%</td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-info text-center">
                    لم يتم رصد درجات لك حتى الآن.
                </div>
            <?php endif; ?>
            
            <div class="mt-4 text-center">
                <a href="../student_dashboard.php" class="btn btn-secondary">عودة للرئيسية</a>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
