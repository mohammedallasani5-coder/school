<?php
require_once __DIR__ . '/../config/db.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// معالجة الحذف
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    try {
        $stmt = $pdo->prepare("DELETE FROM subjects WHERE id = ?");
        $stmt->execute([$id]);
        header("Location: manage_subjects.php?success=deleted");
        exit();
    } catch (PDOException $e) {
        $error = "فشل الحذف";
    }
}

// معالجة الإضافة/التعديل
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = clean($_POST['title'] ?? '');
    $description = clean($_POST['description'] ?? '');
    $teacher_id = intval($_POST['teacher_id'] ?? 0);
    $id = isset($_POST['id']) ? intval($_POST['id']) : null;
    
    try {
        if ($id) {
            // تحديث
            $stmt = $pdo->prepare("UPDATE subjects SET title = ?, description = ?, teacher_id = ? WHERE id = ?");
            $stmt->execute([$title, $description, $teacher_id, $id]);
        } else {
            // إضافة جديد
            $stmt = $pdo->prepare("INSERT INTO subjects (title, description, teacher_id) VALUES (?, ?, ?)");
            $stmt->execute([$title, $description, $teacher_id]);
        }
        header("Location: manage_subjects.php?success=saved");
        exit();
    } catch (PDOException $e) {
        $error = "فشلت العملية";
    }
}

// جلب مادة للتعديل
$edit_subject = null;
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $stmt = $pdo->prepare("SELECT * FROM subjects WHERE id = ?");
    $stmt->execute([$id]);
    $edit_subject = $stmt->fetch();
}

// جلب جميع المواد
$stmt = $pdo->query("SELECT s.*, t.name as teacher_name FROM subjects s 
                     LEFT JOIN teachers t ON s.teacher_id = t.id 
                     ORDER BY s.id DESC");
$all_subjects = $stmt->fetchAll();

// جلب جميع المعلمين للقائمة المنسدلة
$teachers = $pdo->query("SELECT id, name, subject FROM teachers ORDER BY name")->fetchAll();

include '../includes/header.php';
?>

<style>
    .admin-container {
        max-width: 1400px;
        margin: 40px auto;
        padding: 20px;
    }
    .action-btn {
        padding: 6px 12px;
        border-radius: 5px;
        font-size: 0.85rem;
        display: inline-block;
        margin-left: 5px;
    }
    .btn-edit {
        background: var(--accent-color);
        color: white;
    }
    .btn-delete {
        background: #e74c3c;
        color: white;
    }
    .success-msg {
        background: #d4edda;
        color: #155724;
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 20px;
    }
</style>

<div class="admin-container">
    <h1 class="section-title">إدارة المواد الدراسية</h1>
    
    <?php if (isset($_GET['success'])): ?>
        <div class="success-msg">✓ تمت العملية بنجاح</div>
    <?php endif; ?>

    <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 30px;">
        <!-- نموذج الإضافة/التعديل -->
        <div class="form-box">
            <h2><?php echo $edit_subject ? 'تعديل المادة' : 'إضافة مادة جديدة'; ?></h2>
            <form method="POST">
                <?php if ($edit_subject): ?>
                    <input type="hidden" name="id" value="<?php echo $edit_subject['id']; ?>">
                <?php endif; ?>
                
                <div class="form-group">
                    <label>عنوان المادة</label>
                    <input type="text" name="title" required 
                           value="<?php echo $edit_subject ? htmlspecialchars($edit_subject['title']) : ''; ?>"
                           placeholder="مثال: الرياضيات - الصف الأول المتوسط">
                </div>
                
                <div class="form-group">
                    <label>الوصف</label>
                    <textarea name="description" rows="4" placeholder="وصف المادة والمنهج..."><?php echo $edit_subject ? htmlspecialchars($edit_subject['description']) : ''; ?></textarea>
                </div>
                
                <div class="form-group">
                    <label>المعلم المسؤول</label>
                    <select name="teacher_id">
                        <option value="0">غير محدد</option>
                        <?php foreach ($teachers as $teacher): ?>
                            <option value="<?php echo $teacher['id']; ?>" 
                                    <?php echo ($edit_subject && $edit_subject['teacher_id'] == $teacher['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($teacher['name']) . ' - ' . htmlspecialchars($teacher['subject']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <button type="submit" class="btn-submit">
                    <?php echo $edit_subject ? 'تحديث' : 'إضافة'; ?>
                </button>
                
                <?php if ($edit_subject): ?>
                    <a href="manage_subjects.php" class="btn-submit" style="background: #95a5a6; display: inline-block; text-align: center; margin-top: 10px;">
                        إلغاء التعديل
                    </a>
                <?php endif; ?>
            </form>
        </div>

        <!-- قائمة المواد -->
        <div>
            <h2 style="margin-bottom: 20px;">جميع المواد (<?php echo count($all_subjects); ?>)</h2>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>المادة</th>
                            <th>المعلم</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($all_subjects as $subject): ?>
                            <tr>
                                <td><?php echo $subject['id']; ?></td>
                                <td>
                                    <strong><?php echo htmlspecialchars($subject['title']); ?></strong><br>
                                    <small style="color: #666;"><?php echo htmlspecialchars(substr($subject['description'] ?? '', 0, 60)); ?></small>
                                </td>
                                <td><?php echo htmlspecialchars($subject['teacher_name'] ?? 'غير محدد'); ?></td>
                                <td>
                                    <a href="?edit=<?php echo $subject['id']; ?>" class="action-btn btn-edit">تعديل</a>
                                    <a href="?delete=<?php echo $subject['id']; ?>" 
                                       class="action-btn btn-delete"
                                       onclick="return confirm('هل أنت متأكد من حذف هذه المادة؟')">حذف</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
