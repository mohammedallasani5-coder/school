<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

session_start();

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['user_type'], ['admin', 'teacher'])) {
    header("Location: ../login.php");
    exit();
}

$message = '';
$edit_assignment = null;

// إنشاء مجلد للملفات
$upload_dir = __DIR__ . '/../uploads/assignments/';
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

// معالجة الحذف
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    try {
        // حذف الملف القديم
        $stmt = $pdo->prepare("SELECT file FROM assignments WHERE id = ?");
        $stmt->execute([$id]);
        $file = $stmt->fetchColumn();
        if ($file && file_exists(__DIR__ . '/../' . $file)) {
            unlink(__DIR__ . '/../' . $file);
        }

        $stmt = $pdo->prepare("DELETE FROM assignments WHERE id = ?");
        $stmt->execute([$id]);
        $message = "تم حذف الواجب بنجاح ✅";
        $msg_type = "success";
    } catch (PDOException $e) {
        $message = "خطأ في الحذف: " . $e->getMessage();
        $msg_type = "error";
    }
}

// معالجة الإضافة/التعديل
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = clean($_POST['title']);
    $subject_id = intval($_POST['subject_id']);
    $due_date = $_POST['due_date'];
    $id = isset($_POST['id']) ? intval($_POST['id']) : null;
    
    // رفع الملف
    $file_path = null;
    if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
        $file_name = time() . '_' . basename($_FILES['file']['name']);
        $target_path = $upload_dir . $file_name;
        if (move_uploaded_file($_FILES['file']['tmp_name'], $target_path)) {
            $file_path = 'uploads/assignments/' . $file_name;
        }
    }

    try {
        if ($id) {
            // تحديث
            if ($file_path) {
                // حذف الملف القديم
                $stmt = $pdo->prepare("SELECT file FROM assignments WHERE id = ?");
                $stmt->execute([$id]);
                $old_file = $stmt->fetchColumn();
                if ($old_file && file_exists(__DIR__ . '/../' . $old_file)) {
                    unlink(__DIR__ . '/../' . $old_file);
                }
                
                $stmt = $pdo->prepare("UPDATE assignments SET title=?, subject_id=?, due_date=?, file=? WHERE id=?");
                $stmt->execute([$title, $subject_id, $due_date, $file_path, $id]);
            } else {
                $stmt = $pdo->prepare("UPDATE assignments SET title=?, subject_id=?, due_date=? WHERE id=?");
                $stmt->execute([$title, $subject_id, $due_date, $id]);
            }
            $message = "تم تحديث الواجب بنجاح ✅";
        } else {
            // إضافة
            $stmt = $pdo->prepare("INSERT INTO assignments (title, subject_id, due_date, file) VALUES (?, ?, ?, ?)");
            $stmt->execute([$title, $subject_id, $due_date, $file_path]);
            $message = "تم رفع الواجب بنجاح ✅";
        }
        $msg_type = "success";
    } catch (PDOException $e) {
        $message = "خطأ في قاعدة البيانات: " . $e->getMessage();
        $msg_type = "error";
    }
}

// جلب المواد
if ($_SESSION['user_type'] === 'teacher') {
    $stmt = $pdo->prepare("SELECT * FROM subjects WHERE teacher_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $subjects = $stmt->fetchAll();

    // جلب الواجبات الخاصة بالمعلم فقط
    $stmt = $pdo->prepare("SELECT a.*, s.title as subject_name FROM assignments a JOIN subjects s ON a.subject_id = s.id WHERE s.teacher_id = ? ORDER BY a.due_date DESC");
    $stmt->execute([$_SESSION['user_id']]);
    $assignments = $stmt->fetchAll();
} else {
    $subjects = $pdo->query("SELECT * FROM subjects")->fetchAll();
    
    // جلب جميع الواجبات للمدير
    $stmt = $pdo->query("SELECT a.*, s.title as subject_name FROM assignments a LEFT JOIN subjects s ON a.subject_id = s.id ORDER BY a.due_date DESC");
    $assignments = $stmt->fetchAll();
}

include '../includes/header.php';
?>

<div class="container" style="margin-top: 40px; margin-bottom: 40px;">
    <div class="card shadow">
        <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">
            <h3 class="mb-0">📚 رفع مواد دراسية وإدارة الواجبات</h3>
            <a href="../dashboard.php" class="btn btn-light btn-sm">عودة</a>
        </div>
        <div class="card-body">
            
            <?php if ($message): ?>
                <div class="alert alert-<?php echo $msg_type == 'success' ? 'success' : 'danger'; ?>">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data" class="p-4 bg-light rounded border mb-4">
                <input type="hidden" name="id" value="<?php echo $edit_assignment ? $edit_assignment['id'] : ''; ?>">
                <h4 class="mb-3">➕ إضافة واجب / مادة دراسية جديدة</h4>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">عنوان الواجب / المادة</label>
                        <input type="text" name="title" class="form-control" required placeholder="مثال: واجب الرياضيات - الفصل الأول">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">المادة الدراسية</label>
                        <select name="subject_id" class="form-select" required>
                            <option value="">-- اختر المادة --</option>
                            <?php foreach ($subjects as $subject): ?>
                                <option value="<?php echo $subject['id']; ?>"><?php echo htmlspecialchars($subject['title']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">تاريخ التسليم (للواجبات)</label>
                        <input type="date" name="due_date" class="form-control">
                    </div>
                    <div class="col-md-12">
                        <label class="form-label fw-bold">ملف المرفق (PDF, Excel, Word, صورة)</label>
                        <input type="file" name="file" class="form-control">
                        <small class="text-muted">ارفع ملف الشرح أو ورقة العمل هنا.</small>
                    </div>
                    <div class="col-12 text-center mt-3">
                        <button type="submit" class="btn btn-warning px-5 w-50">رفع المادة / الواجب</button>
                    </div>
                </div>
            </form>

            <h4 class="mb-3">📂 الواجبات والمواد المرفوعة</h4>
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>العنوان</th>
                            <th>المادة</th>
                            <th>تاريخ التسليم</th>
                            <th>الملف المرفق</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($assignments as $assignment): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($assignment['title']); ?></td>
                                <td><?php echo htmlspecialchars($assignment['subject_name']); ?></td>
                                <td><?php echo $assignment['due_date'] ? $assignment['due_date'] : '<span class="text-muted">غير محدد</span>'; ?></td>
                                <td>
                                    <?php if ($assignment['file']): ?>
                                        <a href="../<?php echo $assignment['file']; ?>" target="_blank" class="btn btn-sm btn-info">📥 تحميل</a>
                                    <?php else: ?>
                                        <span class="text-muted">لا يوجد ملف</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="?delete=<?php echo $assignment['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد من الحذف؟')">🗑️ حذف</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (count($assignments) === 0): ?>
                            <tr><td colspan="5" class="text-center">لا توجد واجبات مرفوعة حالياً.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>
