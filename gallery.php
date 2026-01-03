<?php
require_once __DIR__ . '/includes/functions.php';
$category = isset($_GET['category']) ? clean($_GET['category']) : 'all';

include 'includes/header.php';
?>

<style>
    .gallery-container {
        max-width: 1400px;
        margin: 40px auto;
        padding: 20px;
    }
    .category-filter {
        display: flex;
        gap: 15px;
        justify-content: center;
        margin-bottom: 40px;
        flex-wrap: wrap;
    }
    .filter-btn {
        padding: 12px 25px;
        background: var(--white);
        border: 2px solid var(--primary-color);
        border-radius: 25px;
        cursor: pointer;
        transition: var(--transition);
        font-weight: bold;
    }
    .filter-btn:hover, .filter-btn.active {
        background: var(--primary-color);
        color: var(--white);
    }
    .gallery-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 25px;
    }
    .gallery-item {
        position: relative;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: var(--shadow);
        cursor: pointer;
        transition: var(--transition);
        height: 300px;
    }
    .gallery-item:hover {
        transform: scale(1.05);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
    }
    .gallery-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: var(--transition);
    }
    .gallery-item:hover .gallery-img {
        filter: brightness(0.7);
    }
    .gallery-overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: linear-gradient(transparent, rgba(0, 0, 0, 0.8));
        padding: 20px;
        color: var(--white);
        transform: translateY(100%);
        transition: var(--transition);
    }
    .gallery-item:hover .gallery-overlay {
        transform: translateY(0);
    }
</style>

<div class="gallery-container">
    <h1 class="section-title">معرض الأنشطة والفعاليات</h1>
    
    <div class="category-filter">
        <a href="gallery.php" class="filter-btn <?php echo $category === 'all' ? 'active' : ''; ?>">الكل</a>
        <a href="gallery.php?category=sports" class="filter-btn <?php echo $category === 'sports' ? 'active' : ''; ?>">الرياضة</a>
        <a href="gallery.php?category=cultural" class="filter-btn <?php echo $category === 'cultural' ? 'active' : ''; ?>">الثقافة</a>
        <a href="gallery.php?category=trips" class="filter-btn <?php echo $category === 'trips' ? 'active' : ''; ?>">الرحلات</a>
        <a href="gallery.php?category=science" class="filter-btn <?php echo $category === 'science' ? 'active' : ''; ?>">العلوم</a>
    </div>

    <div class="gallery-grid">
        <!-- رياضة -->
        <div class="gallery-item">
            <img src="https://images.pexels.com/photos/47730/the-ball-stadion-football-the-pitch-47730.jpeg?auto=compress&cs=tinysrgb&w=600" 
                 onerror="this.onerror=null;this.src='https://placehold.co/600x400/2ecc71/ffffff?text=Football';"
                 alt="كرة قدم" class="gallery-img">
            <div class="gallery-overlay">
                <h3>⚽ بطولة كرة القدم</h3>
                <p>نهائي بطولة المدارس 2026</p>
            </div>
        </div>

        <!-- ثقافة/كتب -->
        <div class="gallery-item">
            <img src="https://images.pexels.com/photos/159711/books-bookstore-book-reading-159711.jpeg?auto=compress&cs=tinysrgb&w=600" 
                 onerror="this.onerror=null;this.src='https://placehold.co/600x400/3498db/ffffff?text=Library';"
                 alt="معرض الكتاب" class="gallery-img">
            <div class="gallery-overlay">
                <h3>📚 معرض الكتاب</h3>
                <p>المعرض السنوي للكتب والقراءة</p>
            </div>
        </div>

        <!-- علوم -->
        <div class="gallery-item">
            <img src="https://images.pexels.com/photos/2280571/pexels-photo-2280571.jpeg?auto=compress&cs=tinysrgb&w=600" 
                 onerror="this.onerror=null;this.src='https://placehold.co/600x400/9b59b6/ffffff?text=Science';"
                 alt="مختبر العلوم" class="gallery-img">
            <div class="gallery-overlay">
                <h3>🔬 مسابقة العلوم</h3>
                <p>المشاريع العلمية المتميزة</p>
            </div>
        </div>

        <!-- فن وثقافة -->
        <div class="gallery-item">
            <img src="https://images.pexels.com/photos/2691608/pexels-photo-2691608.jpeg?auto=compress&cs=tinysrgb&w=600" 
                 onerror="this.onerror=null;this.src='https://placehold.co/600x400/e74c3c/ffffff?text=Theater';"
                 alt="مسرح" class="gallery-img">
            <div class="gallery-overlay">
                <h3>🎭 اليوم الثقافي</h3>
                <p>الفعاليات الثقافية والفنية المسرحية</p>
            </div>
        </div>

        <!-- رحلات -->
        <div class="gallery-item">
            <img src="https://images.pexels.com/photos/2108845/pexels-photo-2108845.jpeg?auto=compress&cs=tinysrgb&w=600" 
                 onerror="this.onerror=null;this.src='https://placehold.co/600x400/f39c12/ffffff?text=Trip';"
                 alt="متحف" class="gallery-img">
            <div class="gallery-overlay">
                <h3>🏕️ رحلة تعليمية</h3>
                <p>زيارة المتحف الوطني للتعرف على التاريخ</p>
            </div>
        </div>

        <!-- فنون تشكيلية -->
        <div class="gallery-item">
            <img src="https://images.pexels.com/photos/102127/pexels-photo-102127.jpeg?auto=compress&cs=tinysrgb&w=600" 
                 onerror="this.onerror=null;this.src='https://placehold.co/600x400/e91e63/ffffff?text=Art';"
                 alt="رسم" class="gallery-img">
            <div class="gallery-overlay">
                <h3>🎨 معرض الفنون</h3>
                <p>إبداعات طلابنا الفنية واللوحات التشكيلية</p>
            </div>
        </div>

        <!-- تكريم -->
        <div class="gallery-item">
            <img src="https://images.pexels.com/photos/7005697/pexels-photo-7005697.jpeg?auto=compress&cs=tinysrgb&w=600" 
                 onerror="this.onerror=null;this.src='https://placehold.co/600x400/f1c40f/ffffff?text=Trophy';"
                 alt="كأس" class="gallery-img">
            <div class="gallery-overlay">
                <h3>🏆 حفل التكريم</h3>
                <p>تكريم الطلاب المتفوقين لهذا العام</p>
            </div>
        </div>

        <!-- شعر وإلقاء -->
        <div class="gallery-item">
            <img src="https://images.pexels.com/photos/64057/pexels-photo-64057.jpeg?auto=compress&cs=tinysrgb&w=600" 
                 onerror="this.onerror=null;this.src='https://placehold.co/600x400/34495e/ffffff?text=Microphone';"
                 alt="ميكروفون" class="gallery-img">
            <div class="gallery-overlay">
                <h3>🎤 المسابقة الشعرية</h3>
                <p>مسابقة الإلقاء والشعر الفصيح</p>
            </div>
        </div>

        <!-- بيئة -->
        <div class="gallery-item">
            <img src="https://images.pexels.com/photos/1072824/pexels-photo-1072824.jpeg?auto=compress&cs=tinysrgb&w=600" 
                 onerror="this.onerror=null;this.src='https://placehold.co/600x400/27ae60/ffffff?text=Nature';"
                 alt="طبيعة" class="gallery-img">
            <div class="gallery-overlay">
                <h3>🌳 يوم البيئة</h3>
                <p>فعاليات التشجير والمحافظة على البيئة</p>
            </div>
        </div>
    </div>

    <div style="text-align: center; margin-top: 40px; padding: 30px; background: var(--white); border-radius: 15px;">
        <p style="color: #666; font-size: 1.1rem;">
            📸 هذا معرض تجريبي. في النسخة الكاملة، يمكن للمدير رفع الصور والفيديوهات الفعلية للأنشطة المدرسية.
        </p>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
