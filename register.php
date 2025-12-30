<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF validation
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $errors[] = 'طلب غير صالح (CSRF).';
    }

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    $dob = $_POST['dob'] ?? null;
    $type = $_POST['type'] ?? 'user';

    // Basic validation
    $errors = [];
    if ($name === '') $errors[] = 'الاسم مطلوب.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'بريد إلكتروني غير صالح.';
    if (strlen($password) < 6) $errors[] = 'كلمة المرور يجب أن تكون 6 أحرف على الأقل.';
    if ($password !== $confirm) $errors[] = 'كلمتا المرور غير متطابقتين.';

    // Check email unique
    if (empty($errors)) {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = 'البريد الإلكتروني مستخدم مسبقًا.';
        }
    }

    // Handle simple image upload
    $imagePath = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $allowed = ['jpg','jpeg','png','gif'];
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed)) {
            $errors[] = 'نوع الصورة غير مدعوم.';
        } else {
            $dest = 'uploads/' . time() . '_' . basename($_FILES['image']['name']);
            if (move_uploaded_file($_FILES['image']['tmp_name'], $dest)) {
                $imagePath = $dest;
            }
        }
    }

    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('INSERT INTO users (name, email, password, type, image, dob, is_active) VALUES (?, ?, ?, ?, ?, ?, 0)');
        $stmt->execute([$name, $email, $hash, $type, $imagePath, $dob]);
        // Do NOT auto-login: account requires admin activation
        $success_message = 'تم إنشاء الحساب بنجاح. ينتظر تفعيل الحساب من قبل الإدارة.';
        // Clear any entered password variables
        $password = $confirm = '';
    }
}

?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل حساب</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    <main class="container" style="padding:2rem 0;">
        <section class="auth-grid">
            <div class="benefits">
                <h2>لماذا تسجل؟</h2>
                <ul>
                    <li>إضافة وإدارة عقاراتك بسهولة</li>
                    <li>متابعة استفسارات المهتمين بعقاراتك</li>
                    <li>حفظ بياناتك وتسهيل عملية التواصل</li>
                    <li>واجهة آمنة وبسيطة لإدارة العقارات</li>
                </ul>
            </div>
            <div class="form-card">
                <h2>إنشاء حساب جديد</h2>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <?php foreach ($errors as $e) echo '<div>' . htmlspecialchars($e) . '</div>'; ?>
            </div>
        <?php endif; ?>
        <?php if (!empty($success_message)): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success_message); ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data" class="form">
            <?php echo csrf_field(); ?>
            <label class="form-label">الاسم</label>
            <input class="form-input" type="text" name="name" value="<?php echo htmlspecialchars($name ?? ''); ?>" required>

            <label class="form-label">البريد الإلكتروني</label>
            <input class="form-input" type="email" name="email" value="<?php echo htmlspecialchars($email ?? ''); ?>" required>

            <label class="form-label">كلمة المرور</label>
            <input class="form-input" type="password" name="password" required>

            <label class="form-label">تأكيد كلمة المرور</label>
            <input class="form-input" type="password" name="confirm_password" required>

            <label class="form-label">تاريخ الميلاد</label>
            <input class="form-input" type="date" name="dob" value="<?php echo htmlspecialchars($dob ?? ''); ?>">

            <label class="form-label">صورة الملف الشخصي (اختياري)</label>
            <input class="form-input" type="file" name="image" accept="image/*">

            <div style="margin-top:1rem;">
                <button class="btn btn-primary" type="submit">إنشاء الحساب</button>
                <a class="btn btn-secondary" href="login.php">تسجيل الدخول</a>
            </div>
        </form>
            </div>
        </section>
    </main>
    <?php include 'includes/footer.php'; ?>
</body>
</html>