<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF validation
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        echo json_encode(['success' => false, 'message' => 'طلب غير صالح (CSRF).']);
        exit;
    }

    // Require login to submit inquiries
    if (!isUserLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'يجب تسجيل الدخول لإرسال استفسار.']);
        exit;
    }

    $property_id = $_POST['property_id'] ?? '';
    $customer_name = trim($_POST['customer_name'] ?? '');
    $customer_email = trim($_POST['customer_email'] ?? '');
    $customer_phone = trim($_POST['customer_phone'] ?? '');
    $message = trim($_POST['message'] ?? '');

    // If user logged in, prefer stored name/email
    $uid = getCurrentUserId();
    $s = $pdo->prepare('SELECT name, email FROM users WHERE id = ?');
    $s->execute([$uid]);
    $u = $s->fetch(PDO::FETCH_ASSOC);
    if ($u) {
        if (empty($customer_name)) $customer_name = $u['name'];
        if (empty($customer_email)) $customer_email = $u['email'];
    }

    // Validate required fields
    if (empty($property_id) || empty($customer_name) || empty($customer_email) || empty($message)) {
        echo json_encode(['success' => false, 'message' => 'الرجاء ملء جميع الحقول المطلوبة.']);
        exit;
    }

    // Validate email
    if (!filter_var($customer_email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'الرجاء إدخال بريد إلكتروني صالح.']);
        exit;
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO inquiries (property_id, customer_name, customer_email, customer_phone, message) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$property_id, $customer_name, $customer_email, $customer_phone, $message]);

        echo json_encode(['success' => true, 'message' => 'تم إرسال الاستفسار بنجاح!']);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'خطأ في قاعدة البيانات: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'طريقة الطلب غير صالحة.']);
}
?>