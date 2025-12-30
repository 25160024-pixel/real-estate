<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>حول الموقع</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <main class="container site-content about-page">
        <section class="about-hero">
            <h1>حول بوابة العقارات</h1>
            <p class="lead">نحن منصة تربط بين البائعين والمشترين بطريقة بسيطة وموثوقة، مع أدوات إدارة سهلة للجهات الإدارية.</p>
        </section>

        <section class="about-grid">
            <div class="about-card">
                <h3>مهمتنا</h3>
                <p>تسهيل الوصول إلى العقارات المناسبة لكل مستخدم عبر واجهة بسيطة، ورفع جودة إدارة البيانات للعقارات والمستخدمين.</p>
            </div>

            <div class="about-card">
                <h3>ما نقدمه</h3>
                <ul>
                    <li>عرض عقارات مفصّل مع صور ومواصفات</li>
                    <li>نظام تسجيل ومصادقة آمن للمستخدمين</li>
                    <li>لوحة إدارة للتحكّم بالعقارات والاستفسارات</li>
                    <li>دعم لإضافة مالك مسجل وربط العقار به</li>
                </ul>
            </div>

            <div class="about-card stats">
                <h3>أرقام سريعة</h3>
                <ul>
                    <li>العقارات: <?php $c = $pdo->query('SELECT COUNT(*) FROM properties')->fetchColumn(); echo $c; ?></li>
                    <li>الاستفسارات: <?php $q = $pdo->query('SELECT COUNT(*) FROM inquiries')->fetchColumn(); echo $q; ?></li>
                    <li>المستخدمون: <?php $u = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn(); echo $u; ?></li>
                </ul>
            </div>
        </section>

        <section class="team-section">
            <h2>فريق العمل</h2>
            <p>فريق صغير يطوّر الواجهة والميزات حسب متطلبات المستخدم، مع التزام بمعايير بسيطة وآمنة لكتابة الأكواد.</p>
        </section>

        <section class="cta">
            <h3>هل لديك مشروع أو اقتراح؟</h3>
            <p>تواصل معنا عبر نموذج <a href="contact.php">اتصل بنا</a> وسنعاود الرد بأسرع وقت.</p>
        </section>
    </main>

    <?php include 'includes/footer.php'; ?>
</body>
</html>