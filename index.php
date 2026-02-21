<?php include 'functions.php'; ?>
<?php include 'header.php'; ?>
<link rel="stylesheet" href="css/index.css">

<!-- Hero Section updated code -->
<section class="hero-section">
    <div class="container hero-container">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <h1 class="hero-title calligraphic">
                    <?php 
                        $heroTitle = get_content('index', 'hero_title', $lang);
                        echo !empty($heroTitle) ? $heroTitle : ($lang === 'ne' ? 'सबैको उन्नति, समृद्धिको लागि <span>एकता</span>' : 'Unity for <span>Prosperity</span> and Growth for All'); 
                    ?>
                </h1>
                <p class="hero-subtitle">
                    <?php 
                        $heroSubtitle = get_content('index', 'hero_subtitle', $lang);
                        echo !empty($heroSubtitle) ? $heroSubtitle : ($lang === 'ne' ? 'हामी तपाईको आर्थिक लक्ष्य प्राप्त गर्न विश्वसनीय र आधुनिक सहकारी सेवा प्रदान गर्दछौं।' : 'We provide reliable and modern cooperative services to help you achieve your financial goals.'); 
                    ?>
                </p>
                <div class="hero-btns">
                    <a href="kyc.php?lang=<?php echo $lang; ?>" class="join-btn hero-btn-primary">
                        <?php echo $lang === 'ne' ? 'अहिले नै खाता खोल्नुहोस्' : 'Open Account Now'; ?>
                    </a>
                    <a href="services.php?lang=<?php echo $lang; ?>" class="hero-btn-secondary">
                         <?php echo $lang === 'ne' ? 'हाम्रा सुविधाहरू' : 'Our Features'; ?> <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-block">
                <div class="hero-image-wrapper">
                     <img src="https://images.unsplash.com/photo-1542744173-8e7e53415bb0?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Modern Cooperative Team" class="hero-image" loading="lazy">
                     <div class="hero-badge">
                        <div class="hero-badge-number">10+</div>
                        <div class="hero-badge-text"><?php echo $lang === 'ne' ? 'वर्षको बिश्वास' : 'Years of Trust'; ?></div>
                     </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Decorative Shapes -->
    <div class="hero-shape-1"></div>
    <div class="hero-shape-2"></div>
</section>
<section class="chairman-section">
    <div class="container">
        <div class="chairman-card">
            <?php 
                $chairman = get_member_by_position('अध्यक्ष', 'board');
                
                // Use translated name from DB if available, else try content table, else fallback to default name
                $chairman_name = !empty($chairman['name_' . $lang]) 
                    ? $chairman['name_' . $lang] 
                    : (get_content('about', 'chairman_name', $lang) ?: ($chairman['name_en'] ?? $chairman['name_ne'] ?? ''));
                
                // Use translated position from DB if available, else try content table, else fallback to default position
                $chairman_pos_val = !empty($chairman['position_' . $lang]) 
                    ? $chairman['position_' . $lang] 
                    : (get_content('about', 'chairman_position', $lang) ?: ($chairman['position_en'] ?? $chairman['position_ne'] ?? ''));

                // Directly check file exists, consistent with team.php
                $has_photo = ($chairman && !empty($chairman['photo']) && file_exists($chairman['photo']));
                $chairman_photo = $has_photo ? $chairman['photo'] : '';
            ?>
            <div class="row g-0">
                <div class="col-lg-4">
                    <div class="chairman-image-wrapper">
                        <?php if ($has_photo): ?>
                            <img src="<?php echo htmlspecialchars($chairman_photo); ?>" alt="<?php echo htmlspecialchars($chairman_name); ?>" class="chairman-image" loading="lazy">
                        <?php else: ?>
                            <div class="chairman-icon-fallback">
                                <i class="bi bi-person"></i>
                            </div>
                        <?php endif; ?>
                        <div class="chairman-badge">
                            <i class="bi bi-person-badge"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="chairman-content">
                        <h6 class="section-label"><?php echo get_content('about', 'chairman_label', $lang); ?></h6>
                        <h2 class="section-title"><?php echo get_content('about', 'chairman_heading', $lang); ?></h2>
                        <div class="message-text">
                            <?php echo nl2br(get_content('about', 'chairman_message', $lang)); ?>
                        </div>
                        <div class="chairman-signature">
                            <div class="signature-name"><?php echo htmlspecialchars($chairman_name); ?></div>
                            <div class="signature-title"><?php echo htmlspecialchars($chairman_pos_val); ?></div>
                            <div class="signature-org"><?php echo get_content('about', 'chairman_org', $lang); ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Special Monthly Schemes Section -->
<section class="special-offers-section py-5" style="background: #f0f7f8;">
    <div class="container">
        <div class="row align-items-center mb-5">
            <div class="col-lg-8">
                <h6 class="section-label"><?php echo $lang === 'ne' ? 'हाम्रा विशेष बचत योजनाहरू' : 'Our Special Monthly Schemes'; ?></h6>
                <h2 class="section-title nepali-font"><?php echo $lang === 'ne' ? 'निश्चित आय र सुरक्षित भविष्यको लागि' : 'For Guaranteed Income & Secure Future'; ?></h2>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="offers.php?lang=<?php echo $lang; ?>" class="join-btn hero-btn-primary">
                    <?php echo $lang === 'ne' ? 'सबै योजनाहरू हेर्नुहोस्' : 'View All Schemes'; ?>
                </a>
            </div>
        </div>
        
        <div class="row g-4">
            <div class="col-md-6">
                <div class="offer-card-mini" style="background: white; border-radius: 15px; padding: 2rem; border-left: 5px solid #0a8d9a; box-shadow: 0 10px 25px rgba(0,0,0,0.05);">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="badge bg-success"><?php echo $lang === 'ne' ? '६० महिना' : '60 Months'; ?></span>
                        <h4 class="m-0 nepali-font" style="font-weight:700; color: #0a8d9a;">१०%</h4>
                    </div>
                    <h3 class="nepali-font mb-3"><?php echo $lang === 'ne' ? 'धनबर्षा मासिक बचत' : 'Dhanbarsha Monthly Saving'; ?></h3>
                    <p class="text-muted mb-4"><?php echo $lang === 'ne' ? 'नियमित बचत गरौं, भविष्य उज्ज्वल बनाऔं।' : 'Save regularly and make your future bright.'; ?></p>
                    <a href="offers.php?lang=<?php echo $lang; ?>" class="read-more-link">
                        <?php echo $lang === 'ne' ? 'थप विवरण' : 'More Details'; ?> <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
            <div class="col-md-6">
                <div class="offer-card-mini" style="background: white; border-radius: 15px; padding: 2rem; border-left: 5px solid #e74c3c; box-shadow: 0 10px 25px rgba(0,0,0,0.05);">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="badge bg-danger"><?php echo $lang === 'ne' ? '११० महिना' : '110 Months'; ?></span>
                        <h4 class="m-0 nepali-font" style="font-weight:700; color: #e74c3c;">१३%</h4>
                    </div>
                    <h3 class="nepali-font mb-3"><?php echo $lang === 'ne' ? 'श्रमजीवी सुनौलो डबल बचत' : 'Double Saving Scheme'; ?></h3>
                    <p class="text-muted mb-4"><?php echo $lang === 'ne' ? 'जम्मा गरेको रकम डबल हुने सुनौलो अवसर।' : 'Golden opportunity to double your savings.'; ?></p>
                    <a href="offers.php?lang=<?php echo $lang; ?>" class="read-more-link" style="color: #e74c3c;">
                        <?php echo $lang === 'ne' ? 'थप विवरण' : 'More Details'; ?> <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Services Information Section -->
<section class="services-info-section">
    <div class="container">
        <!-- Branding & Header Integration -->
        <div class="services-branding-header text-center mb-5">
            <div class="branding-group mb-4">
                <img src="<?php echo $path_prefix; ?>uploads/logo.jpg" alt="Ekta Logo" class="services-inline-logo" loading="lazy">
                <div class="branding-text">
                    <h6 class="section-label mb-1"><?php echo $lang === 'ne' ? 'हाम्रा सेवा र सुविधाहरू' : 'Our Services'; ?></h6>
                    <p class="branding-tagline"><?php echo $lang === 'ne' ? 'तपाईको समृद्धिको सारथी' : 'Your partner for prosperity'; ?></p>
                </div>
            </div>
            <h2 class="section-title nepali-font">
                <?php echo $lang === 'ne' ? 'तपाईको आवश्यकता अनुसारका उत्कृष्ट योजनाहरु' : 'Excellent Plans Tailored to Your Needs'; ?>
            </h2>
            <div class="section-title-divider mx-auto"></div>
        </div>
        
        <!-- Services Grid -->
        <div class="row g-4 mb-5">
            <?php
            $services_data = [
                [
                    'type' => 'saving',
                    'icon' => 'bi-safe-fill',
                    'title_en' => 'Saving Schemes',
                    'title_ne' => 'बचत योजनाहरु',
                    'desc_en' => 'Secure your future with our flexible and rewarding saving options tailored for every life stage.',
                    'desc_ne' => 'अनिवार्य, ऐच्छिक, विशेष र बाल बचत जस्ता विभिन्न आकर्षक बचत योजनाहरु।',
                    'link' => 'savings.php'
                ],
                [
                    'type' => 'loan',
                    'icon' => 'bi-coin',
                    'title_en' => 'Loan Products',
                    'title_ne' => 'कर्जा सुविधाहरु',
                    'desc_en' => 'Empower your dreams with affordable loan options for business, agriculture, and personal needs.',
                    'desc_ne' => 'व्यापार, कृषि तथा व्यक्तिगत कर्जा सुलभ ब्याजदरमा प्रदान गरिनेछ।',
                    'link' => 'loans.php'
                ],
                [
                    'type' => 'digital',
                    'icon' => 'bi-phone-vibrate',
                    'title_en' => 'Digital Services',
                    'title_ne' => 'डिजिटल सेवा',
                    'desc_en' => 'Experience seamless banking 24/7 with our modern mobile and SMS notification services.',
                    'desc_ne' => 'मोबाइल बैंकिङ र एसएमएस अलर्ट मार्फत घरमै बसी कारोबारको जानकारी पाउनुहोस्।',
                    'link' => 'digital.php'
                ]
            ];

            foreach ($services_data as $service):
            ?>
            <div class="col-lg-4 col-md-6">
                <div class="service-card-enhanced <?php echo $service['type']; ?>">
                    <div class="service-card-inner">
                        <div class="service-icon-box <?php echo $service['type']; ?>">
                            <i class="bi <?php echo $service['icon']; ?>"></i>
                        </div>
                        <h3 class="service-title-text"><?php echo $lang === 'ne' ? $service['title_ne'] : $service['title_en']; ?></h3>
                        <p class="service-description">
                            <?php echo $lang === 'ne' ? $service['desc_ne'] : $service['desc_en']; ?>
                        </p>
                        <a href="<?php echo $service['link']; ?>?lang=<?php echo $lang; ?>" class="service-cta-btn">
                            <?php echo $lang === 'ne' ? 'थप जानकारी' : 'Learn More'; ?> 
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Trust-Building Micro-Section -->
        <div class="trust-building-wrapper">
            <div class="row g-4 py-4 justify-content-center">
                <div class="col-6 col-lg-3">
                    <div class="trust-item">
                        <div class="trust-icon-mini"><i class="bi bi-shield-check"></i></div>
                        <div class="trust-content">
                            <h6><?php echo $lang === 'ne' ? 'सुरक्षित व्यवस्थापन' : 'Secure Data Handling'; ?></h6>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="trust-item">
                        <div class="trust-icon-mini"><i class="bi bi-headset"></i></div>
                        <div class="trust-content">
                            <h6><?php echo $lang === 'ne' ? 'व्यावसायिक सहयोग' : 'Professional Support'; ?></h6>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="trust-item">
                        <div class="trust-icon-mini"><i class="bi bi-tag"></i></div>
                        <div class="trust-content">
                            <h6><?php echo $lang === 'ne' ? 'सुलभ सेवा' : 'Affordable Pricing'; ?></h6>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="trust-item">
                        <div class="trust-icon-mini"><i class="bi bi-lightning-charge"></i></div>
                        <div class="trust-content">
                            <h6><?php echo $lang === 'ne' ? 'छिटो सेवा' : 'Quick Turnaround'; ?></h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- News & Updates -->
<section class="news-section">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-5">
            <div>
                <h6 class="section-label">
                    <?php echo $lang === 'ne' ? 'ताजा सूचना तथा जानकारी' : 'News & Announcements'; ?>
                </h6>
                <h2 class="section-title nepali-font">
                    <?php echo $lang === 'ne' ? 'हाम्रा नयाँ गतिविधिहरु' : 'Our Recent Activities'; ?>
                </h2>
            </div>
            <a href="news.php?lang=<?php echo $lang; ?>" class="join-btn hero-btn-primary news-header-btn"><?php echo $lang === 'ne' ? 'सबै हेर्नुहोस्' : 'View All'; ?></a>
        </div>
        
        <div class="row g-4">
            <?php
            $news = array_slice(get_all_news(), 0, 3);
            if(empty($news)):
            ?>
            <div class="col-12 text-center text-muted">No recent news.</div>
            <?php
            else:
            foreach ($news as $item):
            ?>
            <div class="col-lg-4">
                <article class="news-card">
                    <div class="news-image-wrapper">
                         <img src="<?php echo (!empty($item['image'])) ? ((strpos($item['image'], 'http') === 0) ? $item['image'] : 'uploads/' . $item['image']) : 'data:image/svg+xml;charset=UTF-8,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%22400%22%20height%3D%22200%22%20viewBox%3D%220%200%20400%20200%22%3E%3Crect%20fill%3D%22%23eee%22%20width%3D%22400%22%20height%3D%22200%22%2F%3E%3Ctext%20fill%3D%22%23aaa%22%20font-family%3D%22sans-serif%22%20font-size%3D%2220%22%20dy%3D%227%22%20font-weight%3D%22bold%22%20x%3D%2250%25%22%20y%3D%2250%25%22%20text-anchor%3D%22middle%22%3ENews%3C%2Ftext%3E%3C%2Fsvg%3E'; ?>" 
                              alt="<?php echo htmlspecialchars($item['title_' . $lang]); ?>" class="news-image" loading="lazy">
                         <div class="news-date">
                            <?php echo date('M d, Y', strtotime($item['date_posted'])); ?>
                         </div>
                    </div>
                    <div class="news-body">
                        <h4 class="news-card-title"><?php echo htmlspecialchars($item['title_' . $lang]); ?></h4>
                        <p class="news-card-text">
                            <?php echo htmlspecialchars(substr($item['content_' . $lang], 0, 100)) . '...'; ?>
                        </p>
                        <a href="news.php?id=<?php echo $item['id']; ?>&lang=<?php echo $lang; ?>" class="read-more-link">
                            <?php echo $lang === 'ne' ? 'थप पढ्नुहोस्' : 'Read More'; ?> <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </article>
            </div>
            <?php endforeach; endif; ?>
        </div>
    </div>
</section>

<!-- Gallery Section -->
<section class="gallery-section">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-5">
            <div>
                <h6 class="section-label">
                    <?php echo $lang === 'ne' ? 'फोटो ग्यालरी' : 'Photo Gallery'; ?>
                </h6>
                <h2 class="section-title nepali-font">
                    <?php echo $lang === 'ne' ? 'केही झलकहरु' : 'Some Glimpses'; ?>
                </h2>
            </div>
            <a href="gallery.php?lang=<?php echo $lang; ?>" class="join-btn hero-btn-primary news-header-btn"><?php echo $lang === 'ne' ? 'सबै हेर्नुहोस्' : 'View All'; ?></a>
        </div>

        <div class="gallery-grid">
            <?php
            $gallery = array_slice(get_all_gallery(6), 0, 6);
            if(empty($gallery)):
            ?>
            <div class="col-12 text-center text-muted">No images found.</div>
            <?php
            else:
            foreach ($gallery as $img):
                $imagePath = $img['image_path'];
                if (strpos($imagePath, 'http') !== 0) {
                    // Check if path already starts with uploads/
                    if (strpos($imagePath, 'uploads/') !== 0) {
                        $imagePath = 'uploads/' . $imagePath;
                    }
                    // If path starts with ../uploads/, remove ../
                    if (strpos($imagePath, '../') === 0) {
                        $imagePath = str_replace('../', '', $imagePath);
                    }
                }
                
                // Fallback if empty
                if (empty($img['image_path'])) {
                     $imagePath = 'data:image/svg+xml;charset=UTF-8,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%22400%22%20height%3D%22300%22%20viewBox%3D%220%200%20400%20300%22%3E%3Crect%20fill%3D%22%23ddd%22%20width%3D%22400%22%20height%3D%22300%22%20x%3D%220%22%20y%3D%220%22%2F%3E%3Ctext%20fill%3D%22rgba(0%2C0%2C0%2C0.5)%22%20font-family%3D%22sans-serif%22%20font-size%3D%2224%22%20dy%3D%228%22%20font-weight%3D%22bold%22%20x%3D%2250%25%22%20y%3D%2250%25%22%20text-anchor%3D%22middle%22%3EGallery%3C%2Ftext%3E%3C%2Fsvg%3E';
                }
            ?>
            <div class="gallery-item">
                <img src="<?php echo $imagePath; ?>" alt="<?php echo htmlspecialchars($img['title_' . $lang]); ?>" class="gallery-image" loading="lazy">
                <div class="gallery-overlay">
                    <h5 class="gallery-title"><?php echo htmlspecialchars($img['title_' . $lang]); ?></h5>
                </div>
            </div>
            <?php endforeach; endif; ?>
        </div>
    </div>

<!-- Call to Action -->
<section class="cta-section">
    <div class="container text-center">
        <h2 class="cta-title nepali-font text-center" style="text-align: center;">
            <?php echo $lang === 'ne' ? 'आजै हाम्रो सदस्य बन्नुहोस् !' : 'Join Our Community Today!'; ?>
        </h2>
        <p class="cta-text">
            <?php echo $lang === 'ne' ? 'सुरक्षित बचत र सुलभ ऋणको लागि एकता सहकारीलाई रोज्नुहोस् र आर्थिक समृद्धिको बाटोमा अगाडी बढ्नुहोस्।' : 'Choose Ekta Co-operative for secure savings and affordable loans and move forward on the path of economic prosperity.'; ?>
        </p>
        <div class="container" style="display:flex; justify-content:center;">

            <a href="kyc.php?lang=<?php echo $lang; ?>" class="cta-btn" >
                <?php echo $lang === 'ne' ? 'सदस्यता फारम भर्नुहोस्' : 'Fill Membership Form'; ?>
            </a>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
</body>
</html>
