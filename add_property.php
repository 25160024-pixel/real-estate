<?php
require_once 'config.php';
requireUserAuth();

$userId = getCurrentUserId();
$stmt = $pdo->prepare('SELECT name, email FROM users WHERE id = ?');
$stmt->execute([$userId]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

$errors = [];
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $errors[] = 'طلب غير صالح (CSRF).';
    }

    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = $_POST['price'] ?? 0;
    $location = trim($_POST['location'] ?? '');
    $bedrooms = $_POST['bedrooms'] ?? null;
    $bathrooms = $_POST['bathrooms'] ?? null;
    $area = $_POST['area_sqft'] ?? null;
    $type = $_POST['property_type'] ?? null;

    if ($title === '') $errors[] = 'العنوان مطلوب.';
    if ($location === '') $errors[] = 'الموقع مطلوب.';

    // Handle image
    $image_path = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $allowed = ['jpg','jpeg','png','gif'];
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed)) {
            $errors[] = 'نوع الصورة غير مدعوم.';
        } else {
            $upload_dir = 'uploads/';
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
            $filename = uniqid() . '.' . $ext;
            $target = $upload_dir . $filename;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
                $image_path = $target;
            }
        }
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare('INSERT INTO properties (title, description, price, location, owner_name, owner_contact, owner_id, image_path, bedrooms, bathrooms, area_sqft, property_type, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())');
        $stmt->execute([$title, $description, $price, $location, $user['name'], $user['email'], $userId, $image_path, $bedrooms, $bathrooms, $area, $type, 'available']);
        $success = 'تم إضافة العقار بنجاح.';
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>أضف عقارك</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    <main class="container" style="padding:2rem 0;">
        <h1>أضف عقارك</h1>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <?php foreach ($errors as $e) echo '<div>' . htmlspecialchars($e) . '</div>'; ?>
            </div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data" class="form">
            <?php echo csrf_field(); ?>
            <label class="form-label">عنوان العقار</label>
            <input class="form-input" type="text" name="title" required>

            <label class="form-label">الوصف</label>
            <textarea class="form-input" name="description" rows="4"></textarea>

            <label class="form-label">السعر</label>
            <input class="form-input" type="number" name="price" step="0.01">

            <label class="form-label">الموقع</label>
            <input class="form-input inquiry-input" type="text" name="location" required>

            <label class="form-label">نوع العقار</label>
            <select class="form-input" name="property_type">
                <option value="house">منزل</option>
                <option value="apartment">شقة</option>
                <option value="condo">كوندو</option>
                <option value="villa">فيلا</option>
            </select>

            <label class="form-label">الغرف</label>
            <input class="form-input" type="number" name="bedrooms">

            <label class="form-label">الحمامات</label>
            <input class="form-input" type="number" name="bathrooms">

            <label class="form-label">المساحة (قدم²)</label>
            <input class="form-input" type="number" name="area_sqft">

            <label class="form-label">صورة العقار (اختياري)</label>
            <input class="form-input" type="file" name="image" accept="image/*">

            <div style="margin-top:1rem;">
                <button class="btn btn-primary" type="submit">أضف العقار</button>
            </div>
        </form>
    </main>
    <?php include 'includes/footer.php'; ?>
</body>
</html>