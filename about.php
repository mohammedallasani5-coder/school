<?php include 'includes/header.php'; ?>

<style>
    .about-container {
        max-width: 1200px;
        margin: 40px auto;
        padding: 20px;
    }
    .about-hero {
        background: linear-gradient(135deg, var(--primary-color), var(--dark));
        color: var(--white);
        padding: 60px 40px;
        border-radius: 20px;
        text-align: center;
        margin-bottom: 50px;
    }
    .about-section {
        background: var(--white);
        padding: 40px;
        border-radius: 15px;
        box-shadow: var(--shadow);
        margin-bottom: 30px;
    }
    .values-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 25px;
        margin-top: 30px;
    }
    .value-item {
        text-align: center;
        padding: 25px;
        background: #f8f9fa;
        border-radius: 10px;
        transition: var(--transition);
    }
    .value-item:hover {
        background: var(--primary-color);
        color: var(--white);
        transform: translateY(-5px);
    }
    .value-icon {
        font-size: 3rem;
        margin-bottom: 15px;
    }
</style>

<div class="about-container">
    <div class="about-hero">
        <h1 style="font-size: 2.5rem; margin-bottom: 20px;">عن مدرستي الرقمية</h1>
        <p style="font-size: 1.2rem; opacity: 0.9;">رؤية تعليمية حديثة لبناء جيل متميز</p>
    </div>

    <div class="about-section">
        <h2 style="color: var(--primary-color); margin-bottom: 20px;">رؤيتنا</h2>
        <p style="line-height: 1.8; font-size: 1.1rem; color: #555;">
            أن نكون منصة تعليمية رائدة تساهم في تطوير العملية التعليمية من خلال توفير بيئة تعليمية تفاعلية متكاملة 
            تربط الطالب والمعلم وولي الأمر، وتوفر أدوات حديثة تساعد على تحسين جودة التعليم وتسهيل عملية التواصل 
            والمتابعة الأكاديمية.
        </p>
    </div>

    <div class="about-section">
        <h2 style="color: var(--primary-color); margin-bottom: 20px;">رسالتنا</h2>
        <p style="line-height: 1.8; font-size: 1.1rem; color: #555;">
            نسعى لتقديم خدمات تعليمية عالية الجودة من خلال منصة رقمية متطورة تدعم العملية التعليمية بجميع جوانبها، 
            وتوفر أدوات فعالة لإدارة الفصول الدراسية، متابعة الطلاب، وتسهيل التواصل بين جميع أطراف المنظومة التعليمية.
        </p>
    </div>

    <div class="about-section">
        <h2 style="color: var(--primary-color); margin-bottom: 20px;">قيمنا</h2>
        <div class="values-grid">
            <div class="value-item">
                <div class="value-icon">🎯</div>
                <h3>التميز</h3>
                <p>نسعى دائماً لتقديم أفضل الخدمات التعليمية</p>
            </div>
            <div class="value-item">
                <div class="value-icon">💡</div>
                <h3>الابتكار</h3>
                <p>نستخدم أحدث التقنيات في التعليم</p>
            </div>
            <div class="value-item">
                <div class="value-icon">🤝</div>
                <h3>التعاون</h3>
                <p>نؤمن بأهمية الشراكة بين جميع الأطراف</p>
            </div>
            <div class="value-item">
                <div class="value-icon">🔒</div>
                <h3>الأمان</h3>
                <p>نحمي بيانات طلابنا وأعضائنا</p>
            </div>
        </div>
    </div>

    <div class="about-section">
        <h2 style="color: var(--primary-color); margin-bottom: 20px;">ما نقدمه</h2>
        <div class="grid-container">
            <div class="card">
                <div class="card-content">
                    <h3>📚 منصة تعليمية متكاملة</h3>
                    <p>جميع المواد الدراسية والموارد التعليمية في مكان واحد</p>
                </div>
            </div>
            <div class="card">
                <div class="card-content">
                    <h3>📊 متابعة الأداء</h3>
                    <p>نظام شامل لمتابعة درجات ولحضور الطلاب</p>
                </div>
            </div>
            <div class="card">
                <div class="card-content">
                    <h3>💬 تواصل فعال</h3>
                    <p>قنوات تواصل سهلة بين المعلمين والطلاب وأولياء الأمور</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
