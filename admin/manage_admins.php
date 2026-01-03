<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// التحقق من أن المستخدم أدمن
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// التحقق من صلاحية إدارة المديرين (أو أنه المدير الرئيسي رقم 1)
$is_super_admin = ($_SESSION['user_id'] == 1);
if (!$is_super_admin && !has_permission('manage_admins')) {
    echo "<div style='padding:50px; text-align:center;'><h2>⛔ عذراً، هذه الصفحة مخصصة للمدير العام فقط.</h2><a href='../dashboard.php'>عودة للرئيسية</a></div>";
    exit();
}

// قائمة الصلاحيات المتاحة
$available_permissions = [
    'add_student' => 'إضافة طلاب',
    'edit_student' => 'تعديل طلاب',
    'delete_student' => 'حذف طلاب',
    'manage_teachers' => 'إدارة المعلمين',
    'manage_subjects' => 'إدارة المواد',
    'manage_news' => 'إدارة الأخبار والأحداث',
    'manage_admins' => 'إدارة المديرين (صلاحية خطرة ⚠️)'
];

// معالجة الحذف
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    // لا يسمح بحذف المدير رقم 1 أو حذف النفس
    if ($id == 1 || $id == $_SESSION['user_id']) {
        $error = "لا يمكن حذف هذا المدير";
    } else {
        $stmt = $pdo->prepare("DELETE FROM admins WHERE id = ?");
        $stmt->execute([$id]);
        header("Location: manage_admins.php?success=deleted");
        exit();
    }
}

// معالجة الإضافة/التعديل
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = clean($_POST['name']);
    $email = clean($_POST['email']);
    $password = $_POST['password'];
    $perms = isset($_POST['perms']) ? $_POST['perms'] : [];
    
    // تحويل مصفوفة الصلاحيات لنص
    $permissions_str = implode(',', $perms);
    
    $id = isset($_POST['id']) ? intval($_POST['id']) : null;

    try {
        if ($id) {
            // تحديث (لا تسمح بتعديل المدير رقم 1)
            if ($id == 1) {
                $error = "لا يمكن تعديل بيانات المدير العام من هذه الصفحة";
            } else {
                if (!empty($password)) {
                    $hashed = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare("UPDATE admins SET name=?, email=?, password=?, permissions=? WHERE id=?");
                    $stmt->execute([$name, $email, $hashed, $permissions_str, $id]);
                } else {
                    $stmt = $pdo->prepare("UPDATE admins SET name=?, email=?, permissions=? WHERE id=?");
                    $stmt->execute([$name, $email, $permissions_str, $id]);
                }
                header("Location: manage_admins.php?success=saved");
                exit();
            }
        } else {
            // إضافة جديد
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO admins (name, email, password, permissions) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $email, $hashed, $permissions_str]);
            header("Location: manage_admins.php?success=saved");
            exit();
        }
    } catch (PDOException $e) {
        $error = "فشلت العملية (ربما البريد مكرر)";
    }
}

// جلب مدير للتعديل
$edit_admin = null;
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    if ($id == 1) {
        $error = "لا يمكن تعديل المدير العام";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM admins WHERE id = ?");
        $stmt->execute([$id]);
        $edit_admin = $stmt->fetch();
    }
}

// جلب قائمة المديرين
$stmt = $pdo->query("SELECT * FROM admins ORDER BY id ASC");
$all_admins = $stmt->fetchAll();

include '../includes/header.php';
?>

<style>
    .admin-container { max-width: 1200px; margin: 40px auto; padding: 20px; }
    .perm-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px; margin-top: 10px; border: 1px solid #ddd; padding: 15px; border-radius: 8px; background: #f9f9f9; }
    .perm-item label { cursor: pointer; display: flex; align-items: center; gap: 8px; }
</style>

<div class="admin-container">
    <h1 class="section-title">إدارة صلاحيات المديرين</h1>
    
    <?php if (isset($_GET['success'])): ?><div class="success-msg" style="background:#d4edda; padding:10px; border-radius:5px; margin-bottom:20px;">✓ تمت العملية بنجاح</div><?php endif; ?>
    <?php if (isset($error)): ?><div class="error-msg" style="background:#f8d7da; padding:10px; border-radius:5px; margin-bottom:20px;">❌ <?php echo $error; ?></div><?php endif; ?>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
        <!-- نموذج -->
        <div class="form-box">
            <h2><?php echo $edit_admin ? 'تعديل صلاحيات مدير' : 'إضافة مدير جديد'; ?></h2>
            <form method="POST">
                <?php if ($edit_admin): ?><input type="hidden" name="id" value="<?php echo $edit_admin['id']; ?>"><?php endif; ?>
                
                <div class="form-group">
                    <label>الاسم</label>
                    <input type="text" name="name" required value="<?php echo $edit_admin ? $edit_admin['name'] : ''; ?>">
                </div>
                <div class="form-group">
                    <label>البريد الإلكتروني</label>
                    <input type="email" name="email" required value="<?php echo $edit_admin ? $edit_admin['email'] : ''; ?>">
                </div>
                <div class="form-group">
                    <label>كلمة المرور <?php echo $edit_admin ? '(اتركها فارغة للإبقاء)' : ''; ?></label>
                    <input type="password" name="password" <?php echo !$edit_admin ? 'required' : ''; ?>>
                </div>

                <div class="form-group">
                    <label style="font-weight:bold; color:var(--primary-color);">الصلاحيات:</label>
                    <div class="perm-grid">
                        <?php
                        $current_perms = $edit_admin ? explode(',', $edit_admin['permissions']) : [];
                        foreach ($available_permissions as $key => $label) {
                            $checked = in_array($key, $current_perms) ? 'checked' : '';
                            echo "<div class='perm-item'><label><input type='checkbox' name='perms[]' value='$key' $checked> $label</label></div>";
                        }
                        ?>
                    </div>
                </div>

                <button type="submit" class="btn-submit" style="margin-top:20px;">حفظ</button>
                <?php if ($edit_admin): ?><a href="manage_admins.php" style="display:inline-block; margin-top:10px; color:#666;">إلغاء</a><?php endif; ?>
            </form>
        </div>

        <!-- جدول -->
        <div>
            <h2>المديرون الحاليون</h2>
            <table style="width:100%; border-collapse:collapse; margin-top:15px;">
                <thead>
                    <tr style="background:#eee; text-align:right;">
                        <th style="padding:10px;">ID</th>
                        <th style="padding:10px;">الاسم</th>
                        <th style="padding:10px;">الصلاحيات</th>
                        <th style="padding:10px;">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($all_admins as $admin): ?>
                        <tr style="border-bottom:1px solid #ddd;">
                            <td style="padding:10px;"><?php echo $admin['id']; ?></td>
                            <td style="padding:10px;">
                                <?php echo htmlspecialchars($admin['name']); ?>
                                <?php if ($admin['id'] == 1) echo " <span style='color:gold'>★ (Super Admin)</span>"; ?>
                            </td>
                            <td style="padding:10px; font-size:0.8rem; color:#555;">
                                <?php 
                                if ($admin['permissions'] == 'all') echo "كامل الصلاحيات";
                                else {
                                    $perms = explode(',', $admin['permissions']);
                                    echo count($perms) . " صلاحيات";
                                }
                                ?>
                            </td>
                            <td style="padding:10px;">
                                <?php if ($admin['id'] != 1 && $admin['id'] != $_SESSION['user_id']): ?>
                                    <a href="?edit=<?php echo $admin['id']; ?>" style="color:blue;">تعديل</a> | 
                                    <a href="?delete=<?php echo $admin['id']; ?>" style="color:red;" onclick="return confirm('حذف؟')">حذف</a>
                                <?php else: ?>
                                    <span style="color:#ccc;">--</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
