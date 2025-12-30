<?php
require_once 'config.php';

if (isset($_SESSION['user_id'])) {
    header('Location: profile.php');
    exit;
}

$redirect = $_GET['redirect'] ?? $_POST['redirect'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF check
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $errors[] = 'طلب غير صالح (CSRF).';
    }

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $remember = isset($_POST['remember']);

    $errors = $errors ?? [];
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'بريد إلكتروني غير صالح.';
    if ($password === '') $errors[] = 'كلمة المرور مطلوبة.';

    if (empty($errors)) {
        $stmt = $pdo->prepare('SELECT id, name, password, is_active FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($user && password_verify($password, $user['password'])) {
            if (isset($user['is_active']) && $user['is_active'] == 0) {
                $errors[] = 'حسابك لم يتم تفعيله بعد من قبل الإدارة.';
            } else {
                // Prevent session fixation
                session_regenerate_id(true);
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                if ($remember) {
                    set_secure_cookie('user_id', $user['id'], time() + (86400 * 30));
                }
                // safe redirect (prevent open redirect)
                if ($redirect && strpos($redirect, 'http://') === false && strpos($redirect, 'https://') === false) {
                    header('Location: ' . $redirect);
                } else {
                    header('Location: profile.php');
                }
                exit;
            }
        } else {
            $errors[] = 'البريد الإلكتروني أو كلمة المرور غير صحيحة.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

    <div class="container centered-form">
        <h2>تسجيل الدخول</h2>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <?php foreach ($errors as $e) echo '<div>' . htmlspecialchars($e) . '</div>'; ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="form">
            <?php echo csrf_field(); ?>
            <label class="form-label">البريد الإلكتروني</label>
            <input class="form-input" type="email" name="email" required>

            <label class="form-label">كلمة المرور</label>
            <input class="form-input" type="password" name="password" required>

            <label style="display:flex; align-items:center; gap:0.5rem;"><input type="checkbox" name="remember"> تذكرني</label>

            <div style="margin-top:1rem;">
                <button class="btn btn-primary" type="submit">دخول</button>
                <a class="btn btn-secondary" href="register.php">إنشاء حساب</a>
            </div>
        </form>
        <div class="text-center mt-2"><a href="index.php">الصفحة الرئيسية</a></div>
    </div>
    <?php include 'includes/footer.php'; ?>
</body>
</html>