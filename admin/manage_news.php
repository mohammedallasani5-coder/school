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
        $stmt = $pdo->prepare("DELETE FROM news WHERE id = ?");
        $stmt->execute([$id]);
        header("Location: manage_news.php?success=deleted");
        exit();
    } catch (PDOException $e) {
        $error = "فشل الحذف";
    }
}

// معالجة الإضافة/التعديل
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = clean($_POST['title'] ?? '');
    $content = clean($_POST['content'] ?? '');
    $id = isset($_POST['id']) ? intval($_POST['id']) : null;
    
    try {
        if ($id) {
            // تحديث
            $stmt = $pdo->prepare("UPDATE news SET title = ?, content = ? WHERE id = ?");
            $stmt->execute([$title, $content, $id]);
        } else {
            // إضافة جديد
            $stmt = $pdo->prepare("INSERT INTO news (title, content) VALUES (?, ?)");
            $stmt->execute([$title, $content]);
        }
        header("Location: manage_news.php?success=saved");
        exit();
    } catch (PDOException $e) {
        $error = "فشلت العملية";
    }
}

// جلب خبر للتعديل
$edit_news = null;
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $stmt = $pdo->prepare("SELECT * FROM news WHERE id = ?");
    $stmt->execute([$id]);
    $edit_news = $stmt->fetch();
}

// جلب جميع الأخبار
$stmt = $pdo->query("SELECT * FROM news ORDER BY created_at DESC");
$all_news = $stmt->fetchAll();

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
    <h1 class="section-title">إدارة الأخبار</h1>
    
    <?php if (isset($_GET['success'])): ?>
        <div class="success-msg">✓ تمت العملية بنجاح</div>
    <?php endif; ?>

    <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 30px;">
        <!-- نموذج الإضافة/التعديل -->
        <div class="form-box">
            <h2><?php echo $edit_news ? 'تعديل الخبر' : 'إضافة خبر جديد'; ?></h2>
            <form method="POST">
                <?php if ($edit_news): ?>
                    <input type="hidden" name="id" value="<?php echo $edit_news['id']; ?>">
                <?php endif; ?>
                
                <div class="form-group">
                    <label>عنوان الخبر</label>
                    <input type="text" name="title" required 
                           value="<?php echo $edit_news ? htmlspecialchars($edit_news['title']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label>محتوى الخبر</label>
                    <textarea name="content" rows="8" required><?php echo $edit_news ? htmlspecialchars($edit_news['content']) : ''; ?></textarea>
                </div>
                
                <button type="submit" class="btn-submit">
                    <?php echo $edit_news ? 'تحديث' : 'إضافة'; ?>
                </button>
                
                <?php if ($edit_news): ?>
                    <a href="manage_news.php" class="btn-submit" style="background: #95a5a6; display: inline-block; text-align: center; margin-top: 10px;">
                        إلغاء التعديل
                    </a>
                <?php endif; ?>
            </form>
        </div>

        <!-- قائمة الأخبار -->
        <div>
            <h2 style="margin-bottom: 20px;">جميع الأخبار (<?php echo count($all_news); ?>)</h2>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>العنوان</th>
                            <th>التاريخ</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($all_news as $news): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($news['title']); ?></td>
                                <td><?php echo date('Y/m/d', strtotime($news['created_at'])); ?></td>
                                <td>
                                    <a href="?edit=<?php echo $news['id']; ?>" class="action-btn btn-edit">تعديل</a>
                                    <a href="?delete=<?php echo $news['id']; ?>" 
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
