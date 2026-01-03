<?php
require_once __DIR__ . '/../config/db.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// جلب جميع الرسائل
$stmt = $pdo->query("SELECT * FROM messages ORDER BY created_at DESC");
$messages = $stmt->fetchAll();

// حذف رسالة
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    try {
        $stmt = $pdo->prepare("DELETE FROM messages WHERE id = ?");
        $stmt->execute([$id]);
        header("Location: view_messages.php?success=deleted");
        exit();
    } catch (PDOException $e) {
        $error = "فشل الحذف";
    }
}

include '../includes/header.php';
?>

<style>
    .admin-container {
        max-width: 1400px;
        margin: 40px auto;
        padding: 20px;
    }
    .message-card {
        background: var(--white);
        padding: 25px;
        border-radius: 10px;
        box-shadow: var(--shadow);
        margin-bottom: 20px;
        border-right: 4px solid var(--primary-color);
    }
    .message-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
        padding-bottom: 15px;
        border-bottom: 1px solid #eee;
    }
</style>

<div class="admin-container">
    <h1 class="section-title">رسائل التواصل (<?php echo count($messages); ?>)</h1>
    
    <?php if (isset($_GET['success'])): ?>
        <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            ✓ تم حذف الرسالة بنجاح
        </div>
    <?php endif; ?>

    <?php if (count($messages) > 0): ?>
        <?php foreach ($messages as $message): ?>
            <div class="message-card">
                <div class="message-header">
                    <div>
                        <h3 style="color: var(--dark); margin-bottom: 5px;">
                            👤 <?php echo htmlspecialchars($message['name']); ?>
                        </h3>
                        <p style="color: #666; font-size: 0.9rem;">
                            📧 <?php echo htmlspecialchars($message['email']); ?>
                        </p>
                    </div>
                    <div>
                        <p style="color: #999; font-size: 0.85rem;">
                            <?php echo date('Y/m/d h:i A', strtotime($message['created_at'])); ?>
                        </p>
                        <a href="?delete=<?php echo $message['id']; ?>" 
                           onclick="return confirm('حذف هذه الرسالة؟')"
                           style="color: #e74c3c; font-size: 0.9rem; font-weight: bold;">
                            🗑️ حذف
                        </a>
                    </div>
                </div>
                <div style="padding: 15px; background: #f8f9fa; border-radius: 8px;">
                    <p style="line-height: 1.6; color: #555;">
                        <?php echo nl2br(htmlspecialchars($message['message'])); ?>
                    </p>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="card">
            <div class="card-content">
                <p style="text-align: center;">لا توجد رسائل بعد</p>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
