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
        $stmt = $pdo->prepare("DELETE FROM events WHERE id = ?");
        $stmt->execute([$id]);
        header("Location: manage_events.php?success=deleted");
        exit();
    } catch (PDOException $e) {
        $error = "فشل الحذف";
    }
}

// معالجة الإضافة/التعديل
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = clean($_POST['title'] ?? '');
    $event_date = clean($_POST['event_date'] ?? '');
    $description = clean($_POST['description'] ?? '');
    $id = isset($_POST['id']) ? intval($_POST['id']) : null;
    
    try {
        if ($id) {
            // تحديث
            $stmt = $pdo->prepare("UPDATE events SET title = ?, event_date = ?, description = ? WHERE id = ?");
            $stmt->execute([$title, $event_date, $description, $id]);
        } else {
            // إضافة جديد
            $stmt = $pdo->prepare("INSERT INTO events (title, event_date, description) VALUES (?, ?, ?)");
            $stmt->execute([$title, $event_date, $description]);
        }
        header("Location: manage_events.php?success=saved");
        exit();
    } catch (PDOException $e) {
        $error = "فشلت العملية";
    }
}

// جلب حدث للتعديل
$edit_event = null;
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $stmt = $pdo->prepare("SELECT * FROM events WHERE id = ?");
    $stmt->execute([$id]);
    $edit_event = $stmt->fetch();
}

// جلب جميع الأحداث
$stmt = $pdo->query("SELECT * FROM events ORDER BY event_date DESC");
$all_events = $stmt->fetchAll();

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
    <h1 class="section-title">إدارة الأحداث والتقويم</h1>
    
    <?php if (isset($_GET['success'])): ?>
        <div class="success-msg">✓ تمت العملية بنجاح</div>
    <?php endif; ?>

    <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 30px;">
        <!-- نموذج الإضافة/التعديل -->
        <div class="form-box">
            <h2><?php echo $edit_event ? 'تعديل الحدث' : 'إضافة حدث جديد'; ?></h2>
            <form method="POST">
                <?php if ($edit_event): ?>
                    <input type="hidden" name="id" value="<?php echo $edit_event['id']; ?>">
                <?php endif; ?>
                
                <div class="form-group">
                    <label>عنوان الحدث</label>
                    <input type="text" name="title" required 
                           value="<?php echo $edit_event ? htmlspecialchars($edit_event['title']) : ''; ?>"
                           placeholder="مثال: اختبارات نهاية الفصل">
                </div>
                
                <div class="form-group">
                    <label>تاريخ الحدث</label>
                    <input type="date" name="event_date" required 
                           value="<?php echo $edit_event ? $edit_event['event_date'] : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label>التفاصيل</label>
                    <textarea name="description" rows="5" placeholder="تفاصيل الحدث..."><?php echo $edit_event ? htmlspecialchars($edit_event['description']) : ''; ?></textarea>
                </div>
                
                <button type="submit" class="btn-submit">
                    <?php echo $edit_event ? 'تحديث' : 'إضافة'; ?>
                </button>
                
                <?php if ($edit_event): ?>
                    <a href="manage_events.php" class="btn-submit" style="background: #95a5a6; display: inline-block; text-align: center; margin-top: 10px;">
                        إلغاء التعديل
                    </a>
                <?php endif; ?>
            </form>
        </div>

        <!-- قائمة الأحداث -->
        <div>
            <h2 style="margin-bottom: 20px;">جميع الأحداث (<?php echo count($all_events); ?>)</h2>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>العنوان</th>
                            <th>التاريخ</th>
                            <th>التفاصيل</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($all_events as $event): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($event['title']); ?></td>
                                <td><?php echo date('Y/m/d', strtotime($event['event_date'])); ?></td>
                                <td><?php echo htmlspecialchars(substr($event['description'], 0, 50)) . '...'; ?></td>
                                <td>
                                    <a href="?edit=<?php echo $event['id']; ?>" class="action-btn btn-edit">تعديل</a>
                                    <a href="?delete=<?php echo $event['id']; ?>" 
                                       class="action-btn btn-delete"
                                       onclick="return confirm('هل أنت متأكد من الحذف؟')">حذف</a>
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
