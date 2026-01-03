<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

session_start();

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['user_type'], ['admin', 'teacher'])) {
    header("Location: ../login.php");
    exit();
}

$message = '';
$selected_date = date('Y-m-d');
$selected_grade = '';

// معالجة حفظ الحضور
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_attendance'])) {
    $date = $_POST['date'];
    $attendance_data = $_POST['attendance'] ?? [];
    
    try {
        $pdo->beginTransaction();
        
        foreach ($attendance_data as $student_id => $status) {
            // التحقق مما إذا كان السجل موجودًا
            $stmt = $pdo->prepare("SELECT id FROM attendance WHERE student_id = ? AND date = ?");
            $stmt->execute([$student_id, $date]);
            $existing = $stmt->fetch();
            
            if ($existing) {
                // تحديث
                $update = $pdo->prepare("UPDATE attendance SET status = ? WHERE id = ?");
                $update->execute([$status, $existing['id']]);
            } else {
                // إدراج جديد
                $insert = $pdo->prepare("INSERT INTO attendance (student_id, date, status) VALUES (?, ?, ?)");
                $insert->execute([$student_id, $date, $status]);
            }
        }
        
        $pdo->commit();
        $message = "تم حفظ تحضير الطلاب بنجاح لليوم: " . $date;
        $msg_type = "success";
    } catch (PDOException $e) {
        $pdo->rollBack();
        $message = "حدث خطأ أثناء الحفظ: " . $e->getMessage();
        $msg_type = "error";
    }
    
    // الاحتفاظ بالفلتر
    $selected_date = $date;
    $selected_grade = $_POST['grade_filter'] ?? '';
}

// الفلترة
if (isset($_GET['date'])) $selected_date = $_GET['date'];
if (isset($_GET['grade'])) $selected_grade = $_GET['grade'];

// جلب الطلاب بناءً على الفلتر
$students = [];
if ($selected_grade) {
    $stmt = $pdo->prepare("
        SELECT s.*, a.status as attendance_status 
        FROM students s 
        LEFT JOIN attendance a ON s.id = a.student_id AND a.date = ? 
        WHERE s.grade = ? 
        ORDER BY s.name ASC
    ");
    $stmt->execute([$selected_date, $selected_grade]);
    $students = $stmt->fetchAll();
}

include '../includes/header.php';
?>

<div class="container" style="margin-top: 40px; margin-bottom: 40px;">
    <div class="card shadow">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h3 class="mb-0">📋 تسجيل الحضور والغياب</h3>
            <a href="../dashboard.php" class="btn btn-light btn-sm">عودة للوحة التحكم</a>
        </div>
        <div class="card-body">
            
            <?php if ($message): ?>
                <div class="alert alert-<?php echo $msg_type == 'success' ? 'success' : 'danger'; ?>">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <!-- نموذج الفلترة -->
            <form method="GET" class="row g-3 mb-4 p-3 bg-light rounded border">
                <div class="col-md-4">
                    <label class="form-label fw-bold">تاريخ التحضير</label>
                    <input type="date" name="date" class="form-control" value="<?php echo $selected_date; ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">الصف الدراسي</label>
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
                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100"> عرض الطلاب 🔍</button>
                </div>
            </form>

            <?php if ($selected_grade && count($students) > 0): ?>
                <form method="POST">
                    <input type="hidden" name="date" value="<?php echo $selected_date; ?>">
                    <input type="hidden" name="grade_filter" value="<?php echo $selected_grade; ?>">
                    <input type="hidden" name="save_attendance" value="1">
                    
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th width="5%">#</th>
                                    <th width="35%">اسم الطالب</th>
                                    <th width="60%" class="text-center">حالة الحضور</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($students as $index => $student): ?>
                                    <tr>
                                        <td><?php echo $index + 1; ?></td>
                                        <td class="fw-bold"><?php echo htmlspecialchars($student['name']); ?></td>
                                        <td>
                                            <div class="d-flex justify-content-center gap-3">
                                                <?php
                                                $status = $student['attendance_status'] ?? 'present'; // Default to present
                                                ?>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="attendance[<?php echo $student['id']; ?>]" id="status_p_<?php echo $student['id']; ?>" value="present" <?php if($status == 'present') echo 'checked'; ?>>
                                                    <label class="form-check-label text-success fw-bold" for="status_p_<?php echo $student['id']; ?>">
                                                        ✔ حضور
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="attendance[<?php echo $student['id']; ?>]" id="status_a_<?php echo $student['id']; ?>" value="absent" <?php if($status == 'absent') echo 'checked'; ?>>
                                                    <label class="form-check-label text-danger fw-bold" for="status_a_<?php echo $student['id']; ?>">
                                                        ❌ غياب
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="attendance[<?php echo $student['id']; ?>]" id="status_l_<?php echo $student['id']; ?>" value="late" <?php if($status == 'late') echo 'checked'; ?>>
                                                    <label class="form-check-label text-warning fw-bold" for="status_l_<?php echo $student['id']; ?>">
                                                        ⚠️ تأخر
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="attendance[<?php echo $student['id']; ?>]" id="status_e_<?php echo $student['id']; ?>" value="excused" <?php if($status == 'excused') echo 'checked'; ?>>
                                                    <label class="form-check-label text-info fw-bold" for="status_e_<?php echo $student['id']; ?>">
                                                        📄 عذر
                                                    </label>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="text-center mt-4">
                        <button type="submit" class="btn btn-success btn-lg px-5">✅ حفظ سجل الحضور</button>
                    </div>
                </form>
            <?php elseif ($selected_grade): ?>
                <div class="alert alert-info text-center">لا يوجد طلاب في هذا الصف.</div>
            <?php else: ?>
                <div class="alert alert-secondary text-center">الرجاء اختيار الصف لعرض قائمة الطلاب.</div>
            <?php endif; ?>
            
        </div>
    </div>
</div>

<style>
    /* Custom Styling improvements */
    .form-check-input:checked + .form-check-label {
        text-decoration: underline;
    }
    .form-check {
        cursor: pointer;
    }
</style>

<?php include '../includes/footer.php'; ?>
