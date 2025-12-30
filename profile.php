<?php
require_once 'config.php';
requireUserAuth();

$userId = getCurrentUserId();
$stmt = $pdo->prepare('SELECT * FROM users WHERE id = ?');
$stmt->execute([$userId]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

$errors = [];
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF validation
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $errors[] = 'طلب غير صالح (CSRF).';
    }

    $name = trim($_POST['name'] ?? '');
    $dob = $_POST['dob'] ?? null;

    if ($name === '') $errors[] = 'الاسم مطلوب.';

    // Image upload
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

    // Password change
    if (!empty($_POST['password'])) {
        if (strlen($_POST['password']) < 6) $errors[] = 'كلمة المرور يجب أن تكون 6 أحرف على الأقل.';
        elseif ($_POST['password'] !== $_POST['confirm_password']) $errors[] = 'كلمتا المرور غير متطابقتين.';
        else $newHash = password_hash($_POST['password'], PASSWORD_DEFAULT);
    }

    if (empty($errors)) {
        $sql = 'UPDATE users SET name = ?, dob = ?';
        $params = [$name, $dob];
        if (!empty($imagePath)) { $sql .= ', image = ?'; $params[] = $imagePath; }
        if (!empty($newHash)) { $sql .= ', password = ?'; $params[] = $newHash; }
        $sql .= ' WHERE id = ?';
        $params[] = $userId;
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $success = 'تم تحديث الملف الشخصي.';
        // Refresh
        $stmt = $pdo->prepare('SELECT * FROM users WHERE id = ?');
        $stmt->execute([$userId]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
    }
}

// Load user's inquiries (if any)
$iStmt = $pdo->prepare('SELECT i.*, p.title FROM inquiries i LEFT JOIN properties p ON i.property_id = p.id WHERE i.customer_email = ? ORDER BY i.inquiry_date DESC');
$iStmt->execute([$user['email']]);
$inquiries = $iStmt->fetchAll(PDO::FETCH_ASSOC);

// Load user's properties (if any)
$pStmt = $pdo->prepare('SELECT * FROM properties WHERE owner_id = ? ORDER BY created_at DESC');
$pStmt->execute([$userId]);
$myProperties = $pStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الملف الشخصي</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    <div class="container centered-form">
        <h2>الملف الشخصي</h2>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <?php foreach ($errors as $e) echo '<div>' . htmlspecialchars($e) . '</div>'; ?>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data" class="form">
            <?php echo csrf_field(); ?>
            <label class="form-label">الاسم</label>
            <input class="form-input" type="text" name="name" value="<?php echo htmlspecialchars($user['name'] ?? ''); ?>" required>

            <label class="form-label">البريد الإلكتروني</label>
            <input class="form-input" type="email" value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" disabled>

            <label class="form-label">تاريخ الميلاد</label>
            <input class="form-input" type="date" name="dob" value="<?php echo htmlspecialchars($user['dob'] ?? ''); ?>">

            <label class="form-label">تغيير الصورة (اختياري)</label>
            <input class="form-input" type="file" name="image" accept="image/*">

            <hr>
            <h4>تغيير كلمة المرور</h4>
            <label class="form-label">كلمة المرور الجديدة</label>
            <input class="form-input" type="password" name="password">
            <label class="form-label">تأكيد كلمة المرور</label>
            <input class="form-input" type="password" name="confirm_password">

            <div style="margin-top:1rem;">
                <button class="btn btn-primary" type="submit">حفظ التغييرات</button>
                <a class="btn btn-secondary" href="logout.php">تسجيل الخروج</a>
            </div>
        </form>

        <section class="my-inquiries">
            <h3 class="mt-2">استفساراتي</h3>
            <?php if (empty($inquiries)): ?>
                <div class="alert alert-info">لا توجد استفسارات حتى الآن.</div>
            <?php else: ?>
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr><th>العقار</th><th>الرسالة</th><th>تاريخ</th><th>الحالة</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($inquiries as $inq): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($inq['title'] ?? '-'); ?></td>
                                    <td><?php echo htmlspecialchars($inq['message']); ?></td>
                                    <td><?php echo $inq['inquiry_date']; ?></td>
                                    <td><?php echo ($inq['status'] === 'new') ? 'جديد' : (($inq['status'] === 'contacted') ? 'تم الاتصال' : 'مغلق'); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>

        <section class="my-inquiries">
            <h3 class="mt-2">عقاراتي</h3>
            <?php if (empty($myProperties)): ?>
                <div class="alert alert-info">لم تقم بإضافة أي عقار بعد.</div>
            <?php else: ?>
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr><th>صورة</th><th>العنوان</th><th>السعر</th><th>الحالة</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($myProperties as $mp): ?>
                                <tr>
                                    <td><img src="<?php echo htmlspecialchars($mp['image_path'] ?: 'assets/default-property.jpg'); ?>" alt="" style="width:60px;height:60px;object-fit:cover;border-radius:6px;"></td>
                                    <td><?php echo htmlspecialchars($mp['title']); ?></td>
                                    <td><?php echo number_format($mp['price']); ?> دولار</td>
                                    <td><?php echo ($mp['status'] === 'available') ? 'متاح' : (($mp['status'] === 'sold') ? 'مباع' : 'مؤجر'); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
    </div>
    <?php include 'includes/footer.php'; ?>
</body>
</html>