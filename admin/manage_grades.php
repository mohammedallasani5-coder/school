<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

session_start();

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['user_type'], ['admin', 'teacher'])) {
    header("Location: ../login.php");
    exit();
}

$message = '';
$selected_grade = '';
$selected_subject = '';
$exam_name = '';
$max_score = 100;

// معالجة حفظ الدرجات
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_grades'])) {
    $subject_id = $_POST['subject_id'];
    $exam_name_input = $_POST['exam_name'];
    $max_score_input = $_POST['max_score'];
    $grades_data = $_POST['grades'] ?? [];
    
    try {
        $pdo->beginTransaction();
        
        foreach ($grades_data as $student_id => $score) {
            if ($score === '') continue; // skip empty scores
            
            // هل يوجد درجة لهذه المادة وهذا الاختبار لهذا الطالب؟
            // ملاحظة: هنا نفترض أن اسم الاختبار يميز الاختبار، يفضل أن يكون هناك id للاختبار، لكن سنستخدم الاسم للسهولة
            
            // سنضيف سجل جديد دائماً
            // أو يمكننا التحقق وتحديثه. لتبسيط الأمر، سنقوم بالتحقق بدلالة (student, subject, exam_name)
            
            $stmt = $pdo->prepare("SELECT id FROM grades WHERE student_id = ? AND subject_id = ? AND exam_name = ?");
            $stmt->execute([$student_id, $subject_id, $exam_name_input]);
            $existing = $stmt->fetch();
            
            if ($existing) {
                $update = $pdo->prepare("UPDATE grades SET score = ?, max_score = ? WHERE id = ?");
                $update->execute([$score, $max_score_input, $existing['id']]);
            } else {
                $insert = $pdo->prepare("INSERT INTO grades (student_id, subject_id, exam_name, score, max_score) VALUES (?, ?, ?, ?, ?)");
                $insert->execute([$student_id, $subject_id, $exam_name_input, $score, $max_score_input]);
            }
        }
        
        $pdo->commit();
        $message = "تم حفظ الدرجات بنجاح ✅";
        $msg_type = "success";
    } catch (PDOException $e) {
        $pdo->rollBack();
        $message = "حدث خطأ أثناء الحفظ: " . $e->getMessage();
        $msg_type = "error";
    }
    
    $selected_grade = $_POST['grade_filter'] ?? '';
    $selected_subject = $subject_id;
    $exam_name = $exam_name_input;
    $max_score = $max_score_input;
}

// الفلترة
if (isset($_GET['grade'])) $selected_grade = $_GET['grade'];
if (isset($_GET['subject'])) $selected_subject = $_GET['subject'];

// جلب المواد
if ($_SESSION['user_type'] === 'teacher') {
    $stmt = $pdo->prepare("SELECT * FROM subjects WHERE teacher_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $all_subjects = $stmt->fetchAll();
} else {
    $all_subjects = $pdo->query("SELECT * FROM subjects")->fetchAll();
}

// جلب الطلاب
$students = [];
if ($selected_grade) {
    // نحاول جلب الدرجات الموجودة إذا كان اسم الاختبار محددًا (واجعله اختياريًا في العرض)
    $students_query = "SELECT * FROM students WHERE grade = ? ORDER BY name ASC";
    $stmt = $pdo->prepare($students_query);
    $stmt->execute([$selected_grade]);
    $students = $stmt->fetchAll();
}

include '../includes/header.php';
?>

<div class="container" style="margin-top: 40px; margin-bottom: 40px;">
    <div class="card shadow">
        <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
            <h3 class="mb-0">📊 رصد الدرجات والتقييمات</h3>
            <a href="../dashboard.php" class="btn btn-light btn-sm">عودة</a>
        </div>
        <div class="card-body">
            
            <?php if ($message): ?>
                <div class="alert alert-<?php echo $msg_type == 'success' ? 'success' : 'danger'; ?>">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <form method="GET" class="row g-3 mb-4 p-3 bg-light rounded border">
                <div class="col-md-5">
                    <label class="form-label fw-bold">اختر الصف الدراسي</label>
                    <select name="grade" class="form-select" onchange="this.form.submit()">
                        <option value="">-- اختر الصف --</option>
                        <optgroup label="المرحلة الابتدائية">
                            <option value="الصف الأول الابتدائي" <?php if($selected_grade == 'الصف الأول الابتدائي') echo 'selected'; ?>>الصف الأول الابتدائي</option>
                            <option value="الصف الثاني الابتدائي" <?php if($selected_grade == 'الصف الثاني الابتدائي') echo 'selected'; ?>>الصف الثاني الابتدائي</option>
                            <option value="الصف الثالث الابتدائي" <?php if($selected_grade == 'الصف الثالث الابتدائي') echo 'selected'; ?>>الصف الثالث الابتدائي</option>
                            <option value="الصف الرابع الابتدائي" <?php if($selected_grade == 'الصف الرابع الابتدائي') echo 'selected'; ?>>الصف الرابع الابتدائي</option>
                            <option value="الصف الخامس الابتدائي" <?php if($selected_grade == 'الصف الخامس الابتدائي') echo 'selected'; ?>>الصف الخامس الابتدائي</option>
                            <option value="الصف السادس الابتدائي" <?php if($selected_grade == 'الصف السادس الابتدائي') echo 'selected'; ?>>الصف السادس الابتدائي</option>
                        </optgroup>
                        <optgroup label="المرحلة المتوسطة">
                            <option value="الصف الأول المتوسط" <?php if($selected_grade == 'الصف الأول المتوسط') echo 'selected'; ?>>الصف الأول المتوسط</option>
                            <option value="الصف الثاني المتوسط" <?php if($selected_grade == 'الصف الثاني المتوسط') echo 'selected'; ?>>الصف الثاني المتوسط</option>
                            <option value="الصف الثالث المتوسط" <?php if($selected_grade == 'الصف الثالث المتوسط') echo 'selected'; ?>>الصف الثالث المتوسط</option>
                        </optgroup>
                        <optgroup label="المرحلة الثانوية">
                            <option value="الصف الأول الثانوي" <?php if($selected_grade == 'الصف الأول الثانوي') echo 'selected'; ?>>الصف الأول الثانوي</option>
                            <option value="الصف الثاني الثانوي" <?php if($selected_grade == 'الصف الثاني الثانوي') echo 'selected'; ?>>الصف الثاني الثانوي</option>
                            <option value="الصف الثالث الثانوي" <?php if($selected_grade == 'الصف الثالث الثانوي') echo 'selected'; ?>>الصف الثالث الثانوي</option>
                        </optgroup>
                    </select>
                </div>
                <!-- زر وهمي لتناسق الشكل -->
                 <div class="col-md-2 d-flex align-items-end">
                    <!-- إذا أردنا زر فلترة منفصل -->
                </div>
            </form>

            <?php if ($selected_grade && count($students) > 0): ?>
                <form method="POST">
                    <input type="hidden" name="grade_filter" value="<?php echo $selected_grade; ?>">
                    <input type="hidden" name="save_grades" value="1">
                    
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <label class="form-label fw-bold">المادة الدراسية <span class="text-danger">*</span></label>
                            <select name="subject_id" class="form-select" required>
                                <option value="">-- اختر المادة --</option>
                                <?php foreach ($all_subjects as $subject): ?>
                                    <option value="<?php echo $subject['id']; ?>" <?php if($selected_subject == $subject['id']) echo 'selected'; ?>>
                                        <?php echo htmlspecialchars($subject['title']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">عنوان التقييم / الاختبار <span class="text-danger">*</span></label>
                            <input type="text" name="exam_name" class="form-control" placeholder="مثال: الاختبار الأول، المشاركة" value="<?php echo htmlspecialchars($exam_name); ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">الدرجة العظمى</label>
                            <input type="number" name="max_score" class="form-control" value="<?php echo $max_score; ?>" min="1">
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle">
                            <thead class="table-secondary">
                                <tr>
                                    <th width="5%">#</th>
                                    <th width="40%">اسم الطالب</th>
                                    <th width="55%">الدرجة المستحقة</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($students as $index => $student): ?>
                                    <tr>
                                        <td><?php echo $index + 1; ?></td>
                                        <td class="fw-bold"><?php echo htmlspecialchars($student['name']); ?></td>
                                        <td>
                                            <input type="number" step="0.5" name="grades[<?php echo $student['id']; ?>]" class="form-control" placeholder="أدخل الدرجة" style="max-width: 150px;">
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="text-center mt-4">
                        <button type="submit" class="btn btn-success btn-lg px-5">✅ حفظ الدرجات</button>
                    </div>
                </form>
            <?php elseif ($selected_grade): ?>
                <div class="alert alert-info text-center">لا يوجد طلاب في هذا الصف.</div>
            <?php endif; ?>
            
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>
