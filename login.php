<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
session_start();

// إذا كان المستخدم مسجل دخول بالفعل، إعادة توجيه
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = clean($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $user_type = clean($_POST['user_type'] ?? '');
    
    if (empty($email) || empty($password) || empty($user_type)) {
        $error = 'جميع الحقول مطلوبة';
    } else {
        try {
            $table = '';
            switch ($user_type) {
                case 'admin':
                    $table = 'admins';
                    break;
                case 'teacher':
                    $table = 'teachers';
                    break;
                case 'student':
                    $table = 'students';
                    break;
                default:
                    $error = 'نوع مستخدم غير صالح';
            }
            
            if ($table) {
                $stmt = $pdo->prepare("SELECT * FROM $table WHERE email = ?");
                $stmt->execute([$email]);
                $user = $stmt->fetch();
                
                if ($user && password_verify($password, $user['password'])) {
                    // التحقق من حالة الحساب (للطلاب حالياً)
                    if ($user_type === 'student' && isset($user['status']) && $user['status'] === 'inactive') {
                        $error = ($current_lang == 'ar') 
                            ? 'تم إيقاف حسابك. يرجى مراجعة الإدارة.' 
                            : 'Your account is inactive. Contact admin.';
                    } else {
                        $_SESSION['user_id'] = $user['id'];
                        $_SESSION['user_name'] = $user['name'];
                        $_SESSION['user_email'] = $user['email'];
                        $_SESSION['user_type'] = $user_type;
                        
                        // تخزين الصلاحيات للمدير
                        if ($user_type === 'admin') {
                            $_SESSION['permissions'] = $user['permissions'] ?? 'none';
                        }
                        
                        header("Location: dashboard.php");
                        exit();
                    }
                } else {
                    $error = ($current_lang == 'ar') ? 'بيانات الدخول غير صحيحة' : 'Invalid credentials';
                }
            }
        } catch (PDOException $e) {
            $error = 'حدث خطأ في النظام، يرجى المحاولة لاحقاً';
        }
    }
}
?>
<?php
// إعداد اللغة (نسخة مبسطة للملفات المستقلة لو لم يتم تضمين الهيدر)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (isset($_GET['lang'])) {
    $_SESSION['lang'] = $_GET['lang'];
}
$current_lang = isset($_SESSION['lang']) ? $_SESSION['lang'] : 'ar';
$dir = ($current_lang == 'ar') ? 'rtl' : 'ltr';

// تضمين ملفات الترجمة
require_once __DIR__ . '/includes/languages.php';
$lang = ($current_lang == 'ar') ? $lang_ar : $lang_en;
?>
<!DOCTYPE html>
<html lang="<?php echo $current_lang; ?>" dir="<?php echo $dir; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $lang['login_title']; ?> - <?php echo $lang['school_name']; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    
    <?php if ($current_lang == 'en'): ?>
    <style>
        body { font-family: 'Roboto', 'Cairo', sans-serif; }
    </style>
    <?php endif; ?>

    <style>
        .login-container {
            min-height: 80vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .login-box {
            background: var(--white);
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            max-width: 450px;
            width: 100%;
        }
        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .login-header h2 {
            color: var(--primary-color);
            margin-bottom: 10px;
        }
        .error-msg {
            background-color: #fee;
            color: #c33;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
        }
        .user-type-selector {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            margin-bottom: 20px;
        }
        .user-type-btn {
            padding: 12px;
            border: 2px solid #ddd;
            background: var(--white);
            border-radius: 10px;
            cursor: pointer;
            transition: var(--transition);
            text-align: center;
            font-weight: 600;
        }
        .user-type-btn:hover {
            border-color: var(--primary-color);
        }
        .user-type-btn.active {
            background: var(--primary-color);
            color: var(--white);
            border-color: var(--primary-color);
        }
        input[type="radio"] {
            display: none;
        }
        
        /* Floating Lang Button Style */
        .floating-lang-btn {
            position: fixed;
            bottom: 30px;
            left: 30px;
            background-color: var(--primary-color);
            color: white;
            padding: 10px 20px;
            border-radius: 30px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.3);
            z-index: 9999;
            font-weight: bold;
            transition: all 0.3s ease;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
            border: 2px solid white;
        }
        .floating-lang-btn:hover {
            transform: translateY(-5px);
            background-color: var(--secondary-color);
            color: var(--dark);
        }
        @media (max-width: 768px) {
            .floating-lang-btn {
                bottom: 20px;
                left: 20px;
                padding: 8px 15px;
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="logo">
                <a href="index.php"><h1>🎓 <?php echo $lang['school_name']; ?></h1></a>
            </div>
        </nav>
    </header>
    
    <!-- زر اللغة العائم -->
    <a href="?lang=<?php echo ($current_lang == 'ar') ? 'en' : 'ar'; ?>" class="floating-lang-btn">
        <?php echo ($current_lang == 'ar') ? 'En' : 'عربي'; ?> 🌐
    </a>

    <main>
        <div class="login-container">
            <div class="login-box">
                <div class="login-header">
                    <h2><?php echo $lang['login_title']; ?></h2>
                    <p><?php echo $lang['login_subtitle']; ?></p>
                </div>

                <?php if ($error): ?>
                    <div class="error-msg"><?php echo $error; ?></div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="user-type-selector">
                        <label class="user-type-btn" id="label-admin">
                            <input type="radio" name="user_type" value="admin" required>
                            <div>👨‍💼 <?php echo $lang['user_type_admin']; ?></div>
                        </label>
                        <label class="user-type-btn" id="label-teacher">
                            <input type="radio" name="user_type" value="teacher" required>
                            <div>👨‍🏫 <?php echo $lang['user_type_teacher']; ?></div>
                        </label>
                        <label class="user-type-btn" id="label-student">
                            <input type="radio" name="user_type" value="student" required>
                            <div>👨‍🎓 <?php echo $lang['user_type_student']; ?></div>
                        </label>
                    </div>

                    <div class="form-group">
                        <label><?php echo $lang['email_placeholder']; ?></label>
                        <input type="email" name="email" required placeholder="<?php echo $lang['email_placeholder']; ?>">
                    </div>

                    <div class="form-group">
                        <label><?php echo $lang['password_placeholder']; ?></label>
                        <input type="password" name="password" required placeholder="<?php echo $lang['password_placeholder']; ?>">
                    </div>

                    <button type="submit" class="btn-submit"><?php echo $lang['login_btn']; ?></button>
                </form>

                <div style="margin-top: 20px; text-align: center; padding: 15px; background: #f0f7fa; border-radius: 10px;">
                    <p style="font-size: 0.9rem; color: #666; margin-bottom: 10px;"><strong><?php echo $lang['demo_accounts']; ?></strong></p>
                    <p style="font-size: 0.85rem; color: #555; direction: ltr;">
                        <strong>Admin:</strong> admin@myschool.edu / admin123<br>
                        <strong>Teacher:</strong> ahmed@myschool.edu / teacher123<br>
                        <strong>Student:</strong> khaled@student.edu / student123
                    </p>
                </div>

                <div style="margin-top: 20px; text-align: center;">
                    <a href="index.php" style="color: var(--primary-color);">← <?php echo $lang['back_home']; ?></a>
                </div>
            </div>
        </div>
    </main>

    <script>
        // تفعيل اختيار نوع المستخدم
        document.querySelectorAll('.user-type-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.user-type-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
            });
        });
    </script>
</body>
</html>
