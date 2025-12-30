<?php
require_once 'config.php';
$errors = [];
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF validation
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $errors[] = 'طلب غير صالح (CSRF).';
    }

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '') $errors[] = 'الاسم مطلوب.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'بريد إلكتروني غير صالح.';
    if ($message === '') $errors[] = 'الرسالة مطلوبة.';

    if (empty($errors)) {
        $stmt = $pdo->prepare('INSERT INTO inquiries (property_id, customer_name, customer_email, customer_phone, message) VALUES (NULL, ?, ?, NULL, ?)');
        $stmt->execute([$name, $email, $message]);
        $success = 'تم إرسال رسالتك، سنرد عليك قريبًا.';
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>اتصل بنا</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <main class="container site-content">
        <section class="contact-hero">
            <h1>اتصل بنا</h1>
            <p class="lead">نحن هنا لمساعدتك — سواء أسئلة عن عقار، دعم للحساب، أو تعاون وفرص شراكة.</p>
        </section>

        <section class="contact-grid">
            <div class="contact-info">
                <h3>معلومات التواصل</h3>
                <p><strong>الهاتف:</strong> +966 5X XXX XXXX</p>
                <p><strong>البريد:</strong> info@real-estate.local</p>
                <p><strong>المقر:</strong> شارع المثال، المدينة</p>

                <h4>أوقات العمل</h4>
                <ul>
                    <li>السبت - الأربعاء: 9:00 صباحًا - 6:00 مساءً</li>
                    <li>الخميس: 9:00 صباحًا - 3:00 مساءً</li>
                    <li>الجمعة: عطلة</li>
                </ul>

                <h4>الأسئلة الشائعة</h4>
                <details>
                    <summary>كيف يمكنني إضافة عقار للبيع؟</summary>
                    <p>سجّل دخولك إلى حسابك، ثم انتقل إلى صفحة إضافة عقار في لوحة التحكم.</p>
                </details>
                <details>
                    <summary>كيف أتابع حالة استفساري؟</summary>
                    <p>يمكن لمديري الموقع الرد مباشرةً على استفسارك، وسيصلك رد عبر البريد المدرج.</p>
                </details>
            </div>

            <div class="contact-form">
                <h3>أرسل لنا رسالة</h3>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <?php foreach ($errors as $e) echo '<div>' . htmlspecialchars($e) . '</div>'; ?>
                    </div>
                <?php endif; ?>
                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>

                <form method="POST" class="form">
                    <?php echo csrf_field(); ?>
                    <label>الاسم</label>
                    <input class="form-input" type="text" name="name" required>

                    <label>البريد الإلكتروني</label>
                    <input class="form-input" type="email" name="email" required>

                    <label>الموضوع</label>
                    <input class="form-input" type="text" name="subject">

                    <label>الرسالة</label>
                    <textarea class="form-input" name="message" rows="6" required></textarea>

                    <div style="margin-top:1rem; text-align: left;">
                        <button class="btn btn-primary" type="submit">أرسل</button>
                    </div>
                </form>

                <div class="map-placeholder">
                    <!-- يمكن استبدالها بخريطة حقيقية لاحقًا -->
                    <img src="assets/map-placeholder.png" alt="خريطة الموقع" style="width:100%; border-radius:8px;">
                </div>
            </div>
        </section>
    </main>

    <?php include 'includes/footer.php'; ?>
</body>
</html>