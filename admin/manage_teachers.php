<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// معالجة الحذف
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    try {
        $stmt = $pdo->prepare("DELETE FROM teachers WHERE id = ?");
        $stmt->execute([$id]);
        header("Location: manage_teachers.php?success=deleted");
        exit();
    } catch (PDOException $e) {
        $error = "فشل الحذف";
    }
}

// معالجة الإضافة/التعديل
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = clean($_POST['name'] ?? '');
    $email = clean($_POST['email'] ?? '');
    $subject = clean($_POST['subject'] ?? '');
    $password = $_POST['password'] ?? '';
    $id = isset($_POST['id']) ? intval($_POST['id']) : null;
    
    try {
        if ($id) {
            // تحديث
            if (!empty($password)) {
                $hashed = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE teachers SET name = ?, email = ?, subject = ?, password = ? WHERE id = ?");
                $stmt->execute([$name, $email, $subject, $hashed, $id]);
            } else {
                $stmt = $pdo->prepare("UPDATE teachers SET name = ?, email = ?, subject = ? WHERE id = ?");
                $stmt->execute([$name, $email, $subject, $id]);
            }
        } else {
            // إضافة جديد
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO teachers (name, email, subject, password) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $email, $subject, $hashed]);
        }
        header("Location: manage_teachers.php?success=saved");
        exit();
    } catch (PDOException $e) {
        $error = "فشلت العملية";
    }
}

// جلب معلم للتعديل
$edit_teacher = null;
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $stmt = $pdo->prepare("SELECT * FROM teachers WHERE id = ?");
    $stmt->execute([$id]);
    $edit_teacher = $stmt->fetch();
}

// جلب جميع المعلمين
$stmt = $pdo->query("SELECT * FROM teachers ORDER BY created_at DESC");
$all_teachers = $stmt->fetchAll();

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
    <h1 class="section-title">إدارة المعلمين</h1>
    
    <?php if (isset($_GET['success'])): ?>
        <div class="success-msg">✓ تمت العملية بنجاح</div>
    <?php endif; ?>

    <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 30px;">
        <!-- نموذج الإضافة/التعديل -->
        <div class="form-box">
            <h2><?php echo $edit_teacher ? 'تعديل المعلم' : 'إضافة معلم جديد'; ?></h2>
            <form method="POST">
                <?php if ($edit_teacher): ?>
                    <input type="hidden" name="id" value="<?php echo $edit_teacher['id']; ?>">
                <?php endif; ?>
                
                <div class="form-group">
                    <label>الاسم الكامل</label>
                    <input type="text" name="name" required 
                           value="<?php echo $edit_teacher ? htmlspecialchars($edit_teacher['name']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label>البريد الإلكتروني</label>
                    <input type="email" name="email" required 
                           value="<?php echo $edit_teacher ? htmlspecialchars($edit_teacher['email']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label>التخصص/المادة</label>
                    <select name="subject" required>
                        <option value="">اختر المادة</option>
                        <option value="اللغة العربية" <?php echo ($edit_teacher && $edit_teacher['subject'] === 'اللغة العربية') ? 'selected' : ''; ?>>اللغة العربية</option>
                        <option value="اللغة الإنجليزية" <?php echo ($edit_teacher && $edit_teacher['subject'] === 'اللغة الإنجليزية') ? 'selected' : ''; ?>>اللغة الإنجليزية</option>
                        <option value="الرياضيات" <?php echo ($edit_teacher && $edit_teacher['subject'] === 'الرياضيات') ? 'selected' : ''; ?>>الرياضيات</option>
                        <option value="العلوم" <?php echo ($edit_teacher && $edit_teacher['subject'] === 'العلوم') ? 'selected' : ''; ?>>العلوم</option>
                        <option value="الفيزياء" <?php echo ($edit_teacher && $edit_teacher['subject'] === 'الفيزياء') ? 'selected' : ''; ?>>الفيزياء</option>
                        <option value="الكيمياء" <?php echo ($edit_teacher && $edit_teacher['subject'] === 'الكيمياء') ? 'selected' : ''; ?>>الكيمياء</option>
                        <option value="الأحياء" <?php echo ($edit_teacher && $edit_teacher['subject'] === 'الأحياء') ? 'selected' : ''; ?>>الأحياء</option>
                        <option value="التاريخ" <?php echo ($edit_teacher && $edit_teacher['subject'] === 'التاريخ') ? 'selected' : ''; ?>>التاريخ</option>
                        <option value="الجغرافيا" <?php echo ($edit_teacher && $edit_teacher['subject'] === 'الجغرافيا') ? 'selected' : ''; ?>>الجغرافيا</option>
                        <option value="التربية الإسلامية" <?php echo ($edit_teacher && $edit_teacher['subject'] === 'التربية الإسلامية') ? 'selected' : ''; ?>>التربية الإسلامية</option>
                        <option value="التربية البدنية" <?php echo ($edit_teacher && $edit_teacher['subject'] === 'التربية البدنية') ? 'selected' : ''; ?>>التربية البدنية</option>
                        <option value="الحاسب الآلي" <?php echo ($edit_teacher && $edit_teacher['subject'] === 'الحاسب الآلي') ? 'selected' : ''; ?>>الحاسب الآلي</option>
                        <option value="التربية الفنية" <?php echo ($edit_teacher && $edit_teacher['subject'] === 'التربية الفنية') ? 'selected' : ''; ?>>التربية الفنية</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>كلمة المرور <?php echo $edit_teacher ? '(اتركها فارغة للإبقاء على القديمة)' : ''; ?></label>
                    <input type="password" name="password" <?php echo !$edit_teacher ? 'required' : ''; ?>>
                </div>
                
                <button type="submit" class="btn-submit">
                    <?php echo $edit_teacher ? 'تحديث' : 'إضافة'; ?>
                </button>
                
                <?php if ($edit_teacher): ?>
                    <a href="manage_teachers.php" class="btn-submit" style="background: #95a5a6; display: inline-block; text-align: center; margin-top: 10px;">
                        إلغاء التعديل
                    </a>
                <?php endif; ?>
            </form>
        </div>

        <!-- قائمة المعلمين -->
        <div>
            <h2 style="margin-bottom: 20px;">جميع المعلمين (<?php echo count($all_teachers); ?>)</h2>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>الاسم</th>
                            <th>البريد الإلكتروني</th>
                            <th>التخصص</th>
                            <th>تاريخ الانضمام</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($all_teachers as $teacher): ?>
                            <tr>
                                <td><?php echo $teacher['id']; ?></td>
                                <td><?php echo htmlspecialchars($teacher['name']); ?></td>
                                <td><?php echo htmlspecialchars($teacher['email']); ?></td>
                                <td><?php echo htmlspecialchars($teacher['subject']); ?></td>
                                <td><?php echo date('Y/m/d', strtotime($teacher['created_at'])); ?></td>
                                <td>
                                    <a href="?edit=<?php echo $teacher['id']; ?>" class="action-btn btn-edit">تعديل</a>
                                    <a href="?delete=<?php echo $teacher['id']; ?>" 
                                       class="action-btn btn-delete"
                                       onclick="return confirm('هل أنت متأكد من حذف هذا المعلم؟')">حذف</a>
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
