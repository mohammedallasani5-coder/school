<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
session_start();

// التعامل مع إرسال النموذج
$success = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = clean($_POST['name'] ?? '');
    $email = clean($_POST['email'] ?? '');
    $message = clean($_POST['message'] ?? '');
    
    if (empty($name) || empty($email) || empty($message)) {
        $error = 'جميع الحقول مطلوبة';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'البريد الإلكتروني غير صالح';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO messages (name, email, message) VALUES (?, ?, ?)");
            $stmt->execute([$name, $email, $message]);
            $success = true;
        } catch (PDOException $e) {
            $error = 'حدث خطأ أثناء إرسال الرسالة. يرجى المحاولة لاحقاً.';
        }
    }
}

include 'includes/header.php';
?>

<style>
    .contact-container {
        max-width: 1200px;
        margin: 40px auto;
        padding: 20px;
    }
    .contact-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 40px;
        margin-top: 40px;
    }
    .contact-info {
        background: var(--white);
        padding: 30px;
        border-radius: 15px;
        box-shadow: var(--shadow);
    }
    .contact-item {
        margin-bottom: 25px;
        padding: 20px;
        background: #f8f9fa;
        border-radius: 10px;
        border-right: 4px solid var(--primary-color);
    }
    .contact-item h3 {
        color: var(--primary-color);
        margin-bottom: 10px;
    }
    .success-msg {
        background-color: #d4edda;
        color: #155724;
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 20px;
        text-align: center;
        font-weight: bold;
    }
    .error-msg {
        background-color: #fee;
        color: #c33;
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 20px;
        text-align: center;
    }
    @media (max-width: 768px) {
        .contact-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="contact-container">
    <h1 class="section-title"><?php echo $lang['contact_title']; ?></h1>
    <p style="text-align: center; color: #666; max-width: 600px; margin: 0 auto 40px;">
        <?php echo $lang['contact_subtitle']; ?>
    </p>

    <div class="contact-grid">
        <div class="contact-info">
            <h2 style="color: var(--primary-color); margin-bottom: 25px;"><?php echo $lang['contact_info']; ?></h2>
            
            <div class="contact-item">
                <h3>📍 <?php echo ($current_lang == 'ar') ? 'العنوان' : 'Address'; ?></h3>
                <p><?php echo $lang['address']; ?></p>
            </div>
            
            <div class="contact-item">
                <h3>📞 <?php echo ($current_lang == 'ar') ? 'الهاتف' : 'Phone'; ?></h3>
                <p>920000000</p>
                <p>+966 11 123 4567</p>
            </div>
            
            <div class="contact-item">
                <h3>📧 <?php echo ($current_lang == 'ar') ? 'البريد الإلكتروني' : 'Email'; ?></h3>
                <p>info@myschool.edu</p>
                <p>support@myschool.edu</p>
            </div>
            
            <div class="contact-item">
                <h3>🕐 <?php echo ($current_lang == 'ar') ? 'ساعات العمل' : 'Working Hours'; ?></h3>
                <p><?php echo ($current_lang == 'ar') ? 'الأحد - الخميس: 7:00 ص - 3:00 م' : 'Sun - Thu: 7:00 AM - 3:00 PM'; ?></p>
                <p><?php echo ($current_lang == 'ar') ? 'الجمعة - السبت: مغلق' : 'Fri - Sat: Closed'; ?></p>
            </div>

            <div class="contact-item">
                <h3>🌐 <?php echo ($current_lang == 'ar') ? 'موقعنا على الخريطة' : 'Our Location'; ?></h3>
                <div style="margin-top: 15px; border-radius: 10px; overflow: hidden;">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3624.798326!2d46.7385!3d24.7136!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMjTCsDQyJzQ5LjAiTiA0NsKwNDQnMTguNiJF!5e0!3m2!1sar!2ssa!4v1234567890"
                        width="100%" 
                        height="250" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy">
                    </iframe>
                </div>
            </div>
        </div>

        <div class="form-box">
            <h2 style="color: var(--primary-color); margin-bottom: 25px;"><?php echo $lang['send_message']; ?></h2>
            
            <?php if ($success): ?>
                <div class="success-msg">
                    ✓ <?php echo $lang['sent_success']; ?>
                </div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="error-msg"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label><?php echo $lang['your_name']; ?> *</label>
                    <input type="text" name="name" required placeholder="<?php echo $lang['your_name']; ?>">
                </div>

                <div class="form-group">
                    <label><?php echo $lang['your_email']; ?> *</label>
                    <input type="email" name="email" required placeholder="example@email.com">
                </div>

                <div class="form-group">
                    <label><?php echo $lang['your_message']; ?> *</label>
                    <textarea name="message" rows="6" required placeholder="<?php echo $lang['your_message']; ?>..."></textarea>
                </div>

                <button type="submit" class="btn-submit"><?php echo $lang['send_message']; ?></button>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
