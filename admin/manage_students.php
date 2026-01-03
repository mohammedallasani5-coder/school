<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['user_type'], ['admin', 'teacher'])) {
    header("Location: ../login.php");
    exit();
}

// معالجة تغيير الحالة
if (isset($_GET['toggle_status'])) {
    if (!has_permission('edit_student')) {
        header("Location: manage_students.php?error=no_permission");
        exit();
    }
    $id = intval($_GET['toggle_status']);
    try {
        $stmt = $pdo->prepare("SELECT status FROM students WHERE id = ?");
        $stmt->execute([$id]);
        $status = $stmt->fetchColumn();
        $new_status = ($status === 'active') ? 'inactive' : 'active';
        $stmt = $pdo->prepare("UPDATE students SET status = ? WHERE id = ?");
        $stmt->execute([$new_status, $id]);
        header("Location: manage_students.php?success=status_updated");
        exit();
    } catch (PDOException $e) {
        $error = "فشل تغيير الحالة";
    }
}

// معالجة الحذف
if (isset($_GET['delete'])) {
    if (!has_permission('delete_student')) {
        header("Location: manage_students.php?error=no_permission");
        exit();
    }
    $id = intval($_GET['delete']);
    try {
        $stmt = $pdo->prepare("DELETE FROM students WHERE id = ?");
        $stmt->execute([$id]);
        header("Location: manage_students.php?success=deleted");
        exit();
    } catch (PDOException $e) {
        $error = "فشل الحذف";
    }
}

// معالجة الإضافة والتعديل
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // معالجة إرسال SMS (محاكاة)
    if (isset($_POST['send_sms'])) {
        $phone = clean($_POST['phone_number']);
        $message = clean($_POST['sms_message']);
        $success_msg = "تم إرسال SMS إلى ولي الأمر ($phone) بنجاح ✅";
    }
    // معالجة إرسال Email (محاكاة)
    elseif (isset($_POST['send_email'])) {
        $email = clean($_POST['email_address']);
        $subject = clean($_POST['email_subject']);
        $message = clean($_POST['email_message']);
        
        // هنا يمكن استخدام دالة mail() الحقيقية
        // mail($email, $subject, $message, "From: school@example.com");
        
        $success_msg = "تم إرسال البريد الإلكتروني إلى ($email) بنجاح 📧";
    }
    // معالجة حفظ الطالب
    else {
        if (!has_permission('add_student') && !has_permission('edit_student')) {
            $error = "ليس لديك صلاحية لإضافة أو تعديل الطلاب";
        } else {
            $name = clean($_POST['name'] ?? '');
            $email = clean($_POST['email'] ?? '');
            $grade = clean($_POST['grade'] ?? '');
            $parent_phone = clean($_POST['parent_phone'] ?? '');
            $parent_email = clean($_POST['parent_email'] ?? ''); // حقل جديد
            $password = $_POST['password'] ?? '';
            $id = isset($_POST['id']) ? intval($_POST['id']) : null;
            
            try {
                if ($id) {
                    // تحديث
                    if (!empty($password)) {
                        $hashed = password_hash($password, PASSWORD_DEFAULT);
                        $stmt = $pdo->prepare("UPDATE students SET name=?, email=?, grade=?, parent_phone=?, parent_email=?, password=? WHERE id=?");
                        $stmt->execute([$name, $email, $grade, $parent_phone, $parent_email, $hashed, $id]);
                    } else {
                        $stmt = $pdo->prepare("UPDATE students SET name=?, email=?, grade=?, parent_phone=?, parent_email=? WHERE id=?");
                        $stmt->execute([$name, $email, $grade, $parent_phone, $parent_email, $id]);
                    }
                } else {
                    // إضافة جديد
                    $hashed = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare("INSERT INTO students (name, email, grade, parent_phone, parent_email, password) VALUES (?, ?, ?, ?, ?, ?)");
                    $stmt->execute([$name, $email, $grade, $parent_phone, $parent_email, $hashed]);
                }
                header("Location: manage_students.php?success=saved");
                exit();
            } catch (PDOException $e) {
                $error = "فشلت العملية: " . $e->getMessage();
            }
        }
    }
}

// جلب طالب للتعديل
$edit_student = null;
if (isset($_GET['edit'])) {
    if (!has_permission('edit_student')) {
        header("Location: manage_students.php?error=no_permission");
        exit();
    }
    $id = intval($_GET['edit']);
    $stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
    $stmt->execute([$id]);
    $edit_student = $stmt->fetch();
}

$stmt = $pdo->query("SELECT * FROM students ORDER BY created_at DESC");
$all_students = $stmt->fetchAll();

include '../includes/header.php';
?>

<style>
    .admin-container { max-width: 1400px; margin: 40px auto; padding: 20px; }
    .action-btn { padding: 6px 12px; border-radius: 5px; font-size: 0.85rem; display: inline-block; margin-left: 5px; }
    .btn-edit { background: var(--accent-color); color: white; }
    .btn-delete { background: #e74c3c; color: white; }
    .contact-btn { border: none; padding: 4px 8px; border-radius: 4px; cursor: pointer; font-size: 0.8rem; margin-top: 5px; display: inline-block; color: white; text-decoration: none; }
    .sms-btn { background: #2ecc71; }
    .email-btn { background: #3498db; }
    .success-msg { background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 20px; }
    .error-msg { background: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; margin-bottom: 20px; }
    
    /* Modal Styles */
    .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9999; align-items: center; justify-content: center; }
    .modal-content { background: white; padding: 30px; border-radius: 15px; width: 500px; max-width: 90%; position: relative; }
    .close-btn { position: absolute; top: 15px; left: 15px; cursor: pointer; font-size: 1.2rem; color: #999; }
</style>

<div class="admin-container">
    <h1 class="section-title">إدارة الطلاب</h1>
    
    <?php if (isset($_GET['success'])): ?><div class="success-msg">✓ تمت العملية بنجاح</div><?php endif; ?>
    <?php if (isset($success_msg)): ?><div class="success-msg"><?php echo $success_msg; ?></div><?php endif; ?>
    <?php if (isset($_GET['error']) && $_GET['error'] == 'no_permission'): ?><div class="error-msg">⛔ ليس لديك صلاحية.</div><?php endif; ?>
    <?php if (isset($error)): ?><div class="error-msg">❌ <?php echo $error; ?></div><?php endif; ?>

    <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 30px;">
        <!-- نموذج الإضافة/التعديل -->
        <?php if (has_permission('add_student') || has_permission('edit_student')): ?>
        <div class="form-box">
            <h2><?php echo $edit_student ? 'تعديل بيانات الطالب' : 'إضافة طالب جديد'; ?></h2>
            <form method="POST">
                <?php if ($edit_student): ?><input type="hidden" name="id" value="<?php echo $edit_student['id']; ?>"><?php endif; ?>
                
                <h3 style="font-size:1rem; color:#666; margin-bottom:10px; border-bottom:1px solid #eee; padding-bottom:5px;">بيانات الطالب:</h3>
                <div class="form-group">
                    <label>الاسم الكامل</label>
                    <input type="text" name="name" required value="<?php echo $edit_student ? htmlspecialchars($edit_student['name']) : ''; ?>">
                </div>
                <div class="form-group">
                    <label>البريد الإلكتروني (للطالب)</label>
                    <input type="email" name="email" required value="<?php echo $edit_student ? htmlspecialchars($edit_student['email']) : ''; ?>">
                </div>
                <div class="form-group">
                    <label>الصف الدراسي</label>
                    <select name="grade" required>
                        <option value="">اختر الصف</option>
                        <optgroup label="المرحلة الابتدائية">
                            <option value="الصف الأول الابتدائي" <?php echo ($edit_student && $edit_student['grade'] === 'الصف الأول الابتدائي') ? 'selected' : ''; ?>>الصف الأول الابتدائي</option>
                            <option value="الصف الثاني الابتدائي" <?php echo ($edit_student && $edit_student['grade'] === 'الصف الثاني الابتدائي') ? 'selected' : ''; ?>>الصف الثاني الابتدائي</option>
                            <option value="الصف الثالث الابتدائي" <?php echo ($edit_student && $edit_student['grade'] === 'الصف الثالث الابتدائي') ? 'selected' : ''; ?>>الصف الثالث الابتدائي</option>
                            <option value="الصف الرابع الابتدائي" <?php echo ($edit_student && $edit_student['grade'] === 'الصف الرابع الابتدائي') ? 'selected' : ''; ?>>الصف الرابع الابتدائي</option>
                            <option value="الصف الخامس الابتدائي" <?php echo ($edit_student && $edit_student['grade'] === 'الصف الخامس الابتدائي') ? 'selected' : ''; ?>>الصف الخامس الابتدائي</option>
                            <option value="الصف السادس الابتدائي" <?php echo ($edit_student && $edit_student['grade'] === 'الصف السادس الابتدائي') ? 'selected' : ''; ?>>الصف السادس الابتدائي</option>
                        </optgroup>
                        <optgroup label="المرحلة المتوسطة">
                            <option value="الصف الأول المتوسط" <?php echo ($edit_student && $edit_student['grade'] === 'الصف الأول المتوسط') ? 'selected' : ''; ?>>الصف الأول المتوسط</option>
                            <option value="الصف الثاني المتوسط" <?php echo ($edit_student && $edit_student['grade'] === 'الصف الثاني المتوسط') ? 'selected' : ''; ?>>الصف الثاني المتوسط</option>
                            <option value="الصف الثالث المتوسط" <?php echo ($edit_student && $edit_student['grade'] === 'الصف الثالث المتوسط') ? 'selected' : ''; ?>>الصف الثالث المتوسط</option>
                        </optgroup>
                        <optgroup label="المرحلة الثانوية">
                            <option value="الصف الأول الثانوي" <?php echo ($edit_student && $edit_student['grade'] === 'الصف الأول الثانوي') ? 'selected' : ''; ?>>الصف الأول الثانوي</option>
                            <option value="الصف الثاني الثانوي" <?php echo ($edit_student && $edit_student['grade'] === 'الصف الثاني الثانوي') ? 'selected' : ''; ?>>الصف الثاني الثانوي</option>
                            <option value="الصف الثالث الثانوي" <?php echo ($edit_student && $edit_student['grade'] === 'الصف الثالث الثانوي') ? 'selected' : ''; ?>>الصف الثالث الثانوي</option>
                        </optgroup>
                    </select>
                </div>

                <h3 style="font-size:1rem; color:#666; margin:20px 0 10px; border-bottom:1px solid #eee; padding-bottom:5px;">بيانات ولي الأمر (للتواصل):</h3>
                <div class="form-group">
                    <label>رقم الجوال</label>
                    <input type="tel" name="parent_phone" placeholder="9665xxxxxxxx" value="<?php echo ($edit_student && isset($edit_student['parent_phone'])) ? htmlspecialchars($edit_student['parent_phone']) : ''; ?>">
                </div>
                <div class="form-group">
                    <label>البريد الإلكتروني</label>
                    <input type="email" name="parent_email" placeholder="parent@example.com" value="<?php echo ($edit_student && isset($edit_student['parent_email'])) ? htmlspecialchars($edit_student['parent_email']) : ''; ?>">
                </div>

                <div class="form-group" style="margin-top:20px;">
                    <label>كلمة مرور الطالب <?php echo $edit_student ? '(اتركها فارغة للإبقاء)' : ''; ?></label>
                    <input type="password" name="password" <?php echo !$edit_student ? 'required' : ''; ?>>
                </div>

                <button type="submit" class="btn-submit"><?php echo $edit_student ? 'تحديث البيانات' : 'إضافة الطالب'; ?></button>
                <?php if ($edit_student): ?><a href="manage_students.php" class="btn-submit" style="background: #95a5a6; display: inline-block; text-align: center; margin-top: 10px;">إلغاء</a><?php endif; ?>
            </form>
        </div>
        <?php else: ?>
        <div class="form-box" style="display:flex; justify-content:center; align-items:center;background:#f9f9f9;">🔒 إضافة الطلاب مقيدة</div>
        <?php endif; ?>

        <!-- قائمة الطلاب -->
        <div>
            <h2 style="margin-bottom: 20px;">الطلاب (<?php echo count($all_students); ?>)</h2>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>الاسم</th>
                            <th>ولي الأمر</th>
                            <th>الصف</th>
                            <th>الحالة</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($all_students as $student): ?>
                            <tr>
                                <td>
                                    <?php echo htmlspecialchars($student['name']); ?><br>
                                    <span style="font-size:0.8rem; color:#777;"><?php echo htmlspecialchars($student['email']); ?></span>
                                </td>
                                <td>
                                    <!-- معلومات ولي الأمر وأزرار التواصل -->
                                    <?php if (!empty($student['parent_phone'])): ?>
                                        <div style="margin-bottom:5px;">
                                            📞 <span style="font-weight:bold;"><?php echo htmlspecialchars($student['parent_phone']); ?></span>
                                            <button onclick="openSMSModal('<?php echo $student['parent_phone']; ?>')" class="contact-btn sms-btn">SMS</button>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php if (!empty($student['parent_email'])): ?>
                                        <div>
                                            📧 <span style="font-size:0.9rem;"><?php echo htmlspecialchars($student['parent_email']); ?></span>
                                            <button onclick="openEmailModal('<?php echo $student['parent_email']; ?>')" class="contact-btn email-btn">Email</button>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php if (empty($student['parent_phone']) && empty($student['parent_email'])) echo '<span style="color:#aaa;">لا توجد بيانات</span>'; ?>
                                </td>
                                <td><?php echo htmlspecialchars($student['grade']); ?></td>
                                <td>
                                    <?php if (has_permission('edit_student')): ?>
                                        <a href="?toggle_status=<?php echo $student['id']; ?>" class="contact-btn" style="background:<?php echo $student['status'] === 'active' ? '#2ecc71' : '#e74c3c'; ?>; width:100%; text-align:center;">
                                            <?php echo $student['status'] === 'active' ? 'نشط' : 'موقوف'; ?>
                                        </a>
                                    <?php else: ?>
                                        <?php echo $student['status'] === 'active' ? '✅' : '❌'; ?>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (has_permission('edit_student')): ?>
                                        <a href="?edit=<?php echo $student['id']; ?>" style="color:blue;">تعديل</a>
                                    <?php endif; ?>
                                    <?php if (has_permission('delete_student')): ?>
                                        <span style="color:#ddd;">|</span> <a href="?delete=<?php echo $student['id']; ?>" style="color:red;" onclick="return confirm('حذف؟')">حذف</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- SMS Modal -->
<div id="smsModal" class="modal">
    <div class="modal-content">
        <span class="close-btn" onclick="document.getElementById('smsModal').style.display='none'">&times;</span>
        <h3 style="margin-bottom:20px; color:var(--primary-color);">📩 إرسال SMS</h3>
        <form method="POST">
            <input type="hidden" name="send_sms" value="1">
            <div class="form-group"><label>رقم الجوال</label><input type="text" name="phone_number" id="smsPhone" readonly style="background:#eee;"></div>
            <div class="form-group"><label>نص الرسالة</label><textarea name="sms_message" rows="4" required placeholder="نص الرسالة..."></textarea></div>
            <button type="submit" class="btn-submit" style="background:#2ecc71;">إرسال</button>
        </form>
    </div>
</div>

<!-- Email Modal -->
<div id="emailModal" class="modal">
    <div class="modal-content">
        <span class="close-btn" onclick="document.getElementById('emailModal').style.display='none'">&times;</span>
        <h3 style="margin-bottom:20px; color:#3498db;">📧 إرسال بريد إلكتروني</h3>
        <form method="POST">
            <input type="hidden" name="send_email" value="1">
            <div class="form-group"><label>البريد الإلكتروني</label><input type="email" name="email_address" id="emailAddress" readonly style="background:#eee;"></div>
            <div class="form-group"><label>موضوع الرسالة</label><input type="text" name="email_subject" required placeholder="مثال: إشعار بخصوص..."></div>
            <div class="form-group"><label>نص الرسالة</label><textarea name="email_message" rows="6" required placeholder="محتوى الإيميل..."></textarea></div>
            <button type="submit" class="btn-submit" style="background:#3498db;">إرسال الإيميل</button>
        </form>
    </div>
</div>

<script>
    function openSMSModal(phone) {
        document.getElementById('smsPhone').value = phone;
        document.getElementById('smsModal').style.display = 'flex';
    }
    function openEmailModal(email) {
        document.getElementById('emailAddress').value = email;
        document.getElementById('emailModal').style.display = 'flex';
    }
    window.onclick = function(event) {
        if (event.target.classList.contains('modal')) {
            event.target.style.display = 'none';
        }
    }
</script>

<?php include '../includes/footer.php'; ?>
