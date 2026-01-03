<?php
// تضمين ملف الإعدادات
require_once __DIR__ . '/../config/db.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// إعداد اللغة
if (isset($_GET['lang'])) {
    $_SESSION['lang'] = $_GET['lang'];
}
$current_lang = isset($_SESSION['lang']) ? $_SESSION['lang'] : 'ar';
$dir = ($current_lang == 'ar') ? 'rtl' : 'ltr';

// تضمين ملفات الترجمة
require_once __DIR__ . '/languages.php';
$lang = ($current_lang == 'ar') ? $lang_ar : $lang_en;

// تحديد المسار الأساسي
$base_url = '/schoolnumber/';
?>
<!DOCTYPE html>
<html lang="<?php echo $current_lang; ?>" dir="<?php echo $dir; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $lang['school_name']; ?> - منصة تعليمية متكاملة</title>
    <!-- خط القاهرة من جوجل -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo $base_url; ?>assets/css/style.css">
    
    <?php if ($current_lang == 'en'): ?>
    <style>
        body { font-family: 'Roboto', 'Cairo', sans-serif; }
        .nav-links { margin-left: auto; margin-right: 0; }
    </style>
    <?php endif; ?>
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="logo">
                <a href="<?php echo $base_url; ?>index.php"><h1>🎓 <?php echo $lang['school_name']; ?></h1></a>
                <div class="mobile-menu-btn" onclick="toggleMenu()">☰</div>
            </div>
            <ul class="nav-links" id="navLinks">
                <li><a href="<?php echo $base_url; ?>index.php"><?php echo $lang['home']; ?></a></li>
                <li><a href="<?php echo $base_url; ?>about.php"><?php echo $lang['about']; ?></a></li>
                <li><a href="<?php echo $base_url; ?>news.php"><?php echo $lang['news']; ?></a></li>
                <li><a href="<?php echo $base_url; ?>contact.php"><?php echo $lang['contact']; ?></a></li>
                
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li><a href="<?php echo $base_url; ?>dashboard.php"><?php echo $lang['dashboard']; ?></a></li>
                    <li><a href="<?php echo $base_url; ?>logout.php" style="color: red;"><?php echo $lang['logout']; ?></a></li>
                <?php else: ?>
                    <li><a href="<?php echo $base_url; ?>login.php" class="btn-login"><?php echo $lang['login']; ?></a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>

    <!-- أدوات عائمة (لغة + ثيم) -->
    <div class="floating-tools">
        <button id="themeToggle" class="tool-btn" onclick="toggleTheme()" title="<?php echo ($current_lang == 'ar') ? 'تبديل المظهر' : 'Toggle Theme'; ?>">
            🌙
        </button>
        <a href="?lang=<?php echo ($current_lang == 'ar') ? 'en' : 'ar'; ?>" class="tool-btn lang-btn" title="<?php echo ($current_lang == 'ar') ? 'English' : 'العربية'; ?>">
            <?php echo ($current_lang == 'ar') ? 'EN' : 'عربي'; ?>
        </a>
    </div>

    <style>
    .floating-tools {
        position: fixed;
        bottom: 30px;
        left: 30px;
        z-index: 9999;
        display: flex;
        flex-direction: column; /* أزرار فوق بعض */
        gap: 10px;
    }

    .tool-btn {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background-color: var(--primary-color);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 10px rgba(0,0,0,0.3);
        border: 2px solid var(--white);
        cursor: pointer;
        font-weight: bold;
        transition: all 0.3s ease;
        text-decoration: none;
        font-size: 1.2rem;
    }

    .tool-btn:hover {
        transform: scale(1.1);
        background-color: var(--secondary-color);
        color: var(--dark);
    }
    
    .lang-btn {
        font-size: 0.9rem; /* تصغير الخط للزر النصي */
    }

    /* تحسين للموبايل */
    @media (max-width: 768px) {
        .floating-tools {
            bottom: 20px;
            left: 20px;
        }
        .tool-btn {
            width: 45px;
            height: 45px;
        }
    }
    </style>

    <main>
    
    <script>
        function toggleMenu() {
            const nav = document.getElementById('navLinks');
            nav.classList.toggle('active');
        }

        /* Dark Mode Logic */
        const themeBtn = document.getElementById('themeToggle');
        const body = document.body;
        
        // Check local storage
        if (localStorage.getItem('theme') === 'dark') {
            body.classList.add('dark-mode');
            themeBtn.innerText = '☀️';
        }

        function toggleTheme() {
            body.classList.toggle('dark-mode');
            if (body.classList.contains('dark-mode')) {
                localStorage.setItem('theme', 'dark');
                themeBtn.innerText = '☀️';
            } else {
                localStorage.setItem('theme', 'light');
                themeBtn.innerText = '🌙';
            }
        }
    </script>
