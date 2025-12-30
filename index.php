<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>بوابة العقارات - ابحث عن منزل أحلامك</title>
    <link rel="stylesheet" href="assets/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content container">
            <h1>ابحث عن منزل أحلامك</h1>
            <p>اكتشف العقار المناسب من مجموعتنا المختارة</p>
            <form class="hero-search" onsubmit="return false;">
                <input type="text" class="form-input inquiry-input" placeholder="ابحث عن عقارات، موقع أو كلمة مفتاحية...">
                <input type="text" class="form-input inquiry-input" placeholder="الموقع...">
                <button class="btn btn-primary inquiry-btn" type="submit">ابحث الآن</button>
            </form>
        </div>
    </section>

    <!-- Filter Section -->
    <div class="container">
        <div class="filter-section">
            <h3 style="margin-bottom: 1rem;">تصفية العقارات</h3>
            <div class="filter-grid">
                <div class="form-group">
                    <input type="text" id="search" class="form-input inquiry-input" placeholder="ابحث عن عقارات...">
                </div>
                <div class="form-group">
                    <input type="text" id="location" class="form-input inquiry-input" placeholder="الموقع...">
                </div>
                <div class="form-group">
                    <select id="price" class="form-input">
                        <option value="">أي سعر</option>
                        <option value="0-100000">أقل من $100,000</option>
                        <option value="100000-300000">$100,000 - $300,000</option>
                        <option value="300000-500000">$300,000 - $500,000</option>
                        <option value="500000-1000000">$500,000 - $1,000,000</option>
                        <option value="1000000-0">أكثر من $1,000,000</option>
                    </select>
                </div>
                <div class="form-group">
                    <select id="type" class="form-input">
                        <option value="">أي نوع</option>
                        <option value="house">منزل</option>
                        <option value="apartment">شقة</option>
                        <option value="condo">كوندو</option>
                        <option value="villa">فيلا</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Properties Grid -->
        <div class="properties-grid">
            <?php
            $stmt = $pdo->query("SELECT * FROM properties WHERE status = 'available' ORDER BY created_at DESC");
            while ($property = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $image_path = $property['image_path'] ?: 'assets/default-property.jpg';
                ?>
                <div class="property-card" data-id="<?php echo $property['id']; ?>" data-type="<?php echo $property['property_type']; ?>">
                    <img src="<?php echo $image_path; ?>" alt="<?php echo $property['title']; ?>" class="property-image">
                    <div class="property-content">
                        <div class="property-price">$<?php echo number_format($property['price']); ?></div>
                        <h3 class="property-title"><?php echo htmlspecialchars($property['title']); ?></h3>
                        <div class="property-location">
                            <i class="fas fa-map-marker-alt"></i>
                            <?php echo htmlspecialchars($property['location']); ?>
                        </div>
                        <div class="property-details">
                            <?php if ($property['bedrooms']): ?>
                                <div class="detail">
                                    <i class="fas fa-bed"></i>
                                    <?php echo $property['bedrooms']; ?> غرف
                                </div>
                            <?php endif; ?>
                            <?php if ($property['bathrooms']): ?>
                                <div class="detail">
                                    <i class="fas fa-bath"></i>
                                    <?php echo $property['bathrooms']; ?> حمامات
                                </div>
                            <?php endif; ?>
                            <?php if ($property['area_sqft']): ?>
                                <div class="detail">
                                    <i class="fas fa-ruler-combined"></i>
                                    <?php echo number_format($property['area_sqft']); ?> قدم²
                                </div>
                            <?php endif; ?>
                        </div>
                        <p class="property-description"><?php echo substr(htmlspecialchars($property['description']), 0, 100); ?>...</p>
                        
                        <div class="owner-info">
                            <div class="owner-name">
                                <i class="fas fa-user"></i>
                                <?php echo htmlspecialchars($property['owner_name']); ?>
                            </div>
                            <div class="owner-contact">
                                <i class="fas fa-phone"></i>
                                <?php echo htmlspecialchars($property['owner_contact']); ?>
                            </div>
                        </div>
                        
                        <?php if (isUserLoggedIn()): ?>
                            <button class="btn btn-primary btn-block mt-2" 
                                    onclick="openInquiryModal(<?php echo $property['id']; ?>, '<?php echo addslashes($property['title']); ?>')">
                                <i class="fas fa-envelope"></i> استفسر عن هذا العقار
                            </button>
                        <?php else: ?>
                            <?php $propRedirect = 'index.php?open_inquiry=' . urlencode($property['id']); ?>
                            <a class="btn btn-secondary btn-block mt-2" href="login.php?redirect=<?php echo urlencode($propRedirect); ?>">تسجيل الدخول للاستفسار</a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php
            }
            
            if ($stmt->rowCount() === 0) {
                echo '<div class="text-center" style="grid-column: 1 / -1; padding: 3rem; color: var(--secondary);">لا توجد عقارات متاحة حالياً.</div>';
            }
            ?>
        </div>
    </div>

    <!-- CTA -->
    <section class="container">
        <div class="cta">
            <h3>هل ترغب في إدراج عقارك؟</h3>
            <p class="lead">سجّل الآن وأضف عقارك بسهولة، وابدأ باستقبال الاستفسارات من المهتمين.</p>
            <?php if (isUserLoggedIn()): ?>
                <div style="margin-top:0.75rem"><a href="add_property.php" class="btn btn-primary">أضف عقارك</a></div>
            <?php else: ?>
                <div style="margin-top:0.75rem"><a href="login.php?redirect=add_property.php" class="btn btn-primary">سجّل للدخول وإضافة عقارك</a></div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Inquiry Modal -->
    <div id="inquiryModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">استفسار عن: <span id="modalPropertyTitle"></span></h3>
                <button class="close-btn" onclick="closeInquiryModal()">&times;</button>
            </div>
            <form id="inquiryForm">
                <?php echo csrf_field(); ?>
                <input type="hidden" id="inquiryPropertyId" name="property_id">
                
                <div class="form-group">
                    <label class="form-label">الاسم *</label>
                    <input type="text" name="customer_name" class="form-input" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">البريد الإلكتروني *</label>
                    <input type="email" name="customer_email" class="form-input" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">رقم الهاتف</label>
                    <input type="tel" name="customer_phone" class="form-input">
                </div>
                
                <div class="form-group">
                    <label class="form-label">الرسالة *</label>
                    <textarea name="message" class="form-input" rows="4" required placeholder="اكتب المزيد عن اهتمامك بهذا العقار..."></textarea>
                </div>
                
                <button type="submit" class="btn btn-primary btn-block">
                    <i class="fas fa-paper-plane"></i> إرسال الاستفسار
                </button>
            </form> 
        </div>
    </div>

    <?php if (isUserLoggedIn()): 
        $uid = getCurrentUserId();
        $s = $pdo->prepare('SELECT name, email FROM users WHERE id = ?');
        $s->execute([$uid]);
        $u = $s->fetch(PDO::FETCH_ASSOC);
    ?>
    <script>
        window.currentUser = { name: '<?php echo addslashes($u['name'] ?? ''); ?>', email: '<?php echo addslashes($u['email'] ?? ''); ?>' };
        // Auto-open inquiry modal if redirected with open_inquiry param
        (function(){
            try {
                const params = new URLSearchParams(window.location.search);
                const pid = params.get('open_inquiry');
                if (pid && window.currentUser) {
                    // find property card and title
                    const card = document.querySelector('.property-card[data-id="' + pid + '"]');
                    const title = card ? card.querySelector('.property-title').textContent.trim() : '';
                    if (card) {
                        openInquiryModal(pid, title);
                    }
                }
            } catch (e) { console.error(e); }
        })();
    </script>
    <?php else: ?>
    <script>window.currentUser = null;</script>
    <?php endif; ?>

    <script src="assets/script.js"></script>
</body>
</html>