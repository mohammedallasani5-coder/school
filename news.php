<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';

// الحصول على ID الخبر
$news_id = isset($_GET['id']) ? intval($_GET['id']) : null;

// جلب جميع الأخبار أو خبر محدد
if ($news_id) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM news WHERE id = ?");
        $stmt->execute([$news_id]);
        $single_news = $stmt->fetch();
    } catch (PDOException $e) {
        $single_news = null;
    }
}

// جلب جميع الأخبار
try {
    $stmt = $pdo->query("SELECT * FROM news ORDER BY created_at DESC");
    $all_news = $stmt->fetchAll();
} catch (PDOException $e) {
    $all_news = [];
}

include 'includes/header.php';
?>

<style>
    .news-container {
        max-width: 1200px;
        margin: 40px auto;
        padding: 20px;
    }
    .news-detail {
        background: var(--white);
        padding: 40px;
        border-radius: 15px;
        box-shadow: var(--shadow);
        margin-bottom: 40px;
    }
    .news-meta {
        color: #999;
        font-size: 0.9rem;
        margin-bottom: 20px;
        padding-bottom: 20px;
        border-bottom: 2px solid #eee;
    }
    .news-list-item {
        background: var(--white);
        padding: 25px;
        border-radius: 10px;
        box-shadow: var(--shadow);
        margin-bottom: 20px;
        transition: var(--transition);
        border-right: 4px solid var(--primary-color);
    }
    .news-list-item:hover {
        transform: translateX(-5px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    }
</style>

<div class="news-container">
    <?php if ($news_id && $single_news): ?>
        <!-- عرض خبر واحد -->
        <div class="news-detail">
            <h1 style="color: var(--primary-color); margin-bottom: 15px;">
                <?php echo htmlspecialchars($single_news['title']); ?>
            </h1>
            <div class="news-meta">
                📅 تاريخ النشر: <?php echo date('Y/m/d - h:i A', strtotime($single_news['created_at'])); ?>
            </div>
            <div style="line-height: 1.8; font-size: 1.1rem;">
                <?php echo nl2br(htmlspecialchars($single_news['content'])); ?>
            </div>
            <div style="margin-top: 30px;">
                <a href="news.php" class="cta-button">← العودة لجميع الأخبار</a>
            </div>
        </div>
    <?php else: ?>
        <!-- عرض جميع الأخبار -->
        <h1 class="section-title">آخر الأخبار والإعلانات</h1>
        
        <?php if (count($all_news) > 0): ?>
            <?php foreach ($all_news as $item): ?>
                <div class="news-list-item">
                    <h2 style="color: var(--dark); margin-bottom: 10px;">
                        <a href="news.php?id=<?php echo $item['id']; ?>" style="color: inherit;">
                            📰 <?php echo htmlspecialchars($item['title']); ?>
                        </a>
                    </h2>
                    <div class="news-meta">
                        📅 <?php echo date('Y/m/d', strtotime($item['created_at'])); ?>
                    </div>
                    <p style="color: #666; margin-bottom: 15px;">
                        <?php echo htmlspecialchars(substr($item['content'], 0, 200)); ?>
                        <?php echo strlen($item['content']) > 200 ? '...' : ''; ?>
                    </p>
                    <a href="news.php?id=<?php echo $item['id']; ?>" class="read-more">
                        قراءة المزيد ←
                    </a>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="card">
                <div class="card-content">
                    <p style="text-align: center;">لا توجد أخبار منشورة حالياً</p>
                </div>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
