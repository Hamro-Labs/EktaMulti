<?php include 'functions.php'; ?>
<?php include 'header.php'; ?>
<link rel="stylesheet" href="css/about.css">
<link rel="stylesheet" href="css/features.css">

    <!-- Page Header -->
    <section class="page-header">
        <div class="container page-header-container">
            <h1 class="page-header-title"><?php echo get_content('about', 'page_title', $lang); ?></h1>
            <p class="page-header-subtitle"><?php echo get_content('about', 'page_subtitle', $lang); ?></p>
            <p class="page-header-desc"><?php echo get_content('about', 'established_info', $lang); ?></p>
        </div>
        <div class="page-header-shapes">
            <div class="shape shape-1"></div>
            <div class="shape shape-2"></div>
            <div class="shape shape-3"></div>
        </div>
    </section>

    <!-- Introduction Section -->
    <section class="intro-section">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <div class="intro-image-wrapper">
                        <img src="https://images.unsplash.com/photo-1556761175-b413da4baf72?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80" alt="Cooperative Building" class="intro-image" loading="lazy">
                        <div class="intro-badge">
                            <i class="bi bi-award-fill"></i>
                            <div>
                                <div class="badge-title"><?php echo $lang === 'ne' ? 'CBS सक्षम' : 'CBS Enabled'; ?></div>
                                <div class="badge-subtitle"><?php echo $lang === 'ne' ? 'स्थापनादेखि नै' : 'Since Establishment'; ?></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <h6 class="section-label"><?php echo get_content('about', 'intro_label', $lang); ?></h6>
                    <h2 class="section-title"><?php echo get_content('about', 'intro_title', $lang); ?></h2>
                    <p class="section-text"><?php echo get_content('about', 'intro_text1', $lang); ?></p>
                    <p class="section-text"><?php echo get_content('about', 'intro_text2', $lang); ?></p>
                    <div class="intro-features">
                        <div class="feature-item">
                            <i class="bi bi-shield-check"></i>
                            <span><?php echo $lang === 'ne' ? 'सुरक्षित लेनदेन' : 'Secure Transactions'; ?></span>
                        </div>
                        <div class="feature-item">
                            <i class="bi bi-cpu"></i>
                            <span><?php echo $lang === 'ne' ? 'CBS प्रविधि' : 'CBS Technology'; ?></span>
                        </div>
                        <div class="feature-item">
                            <i class="bi bi-people"></i>
                            <span><?php echo $lang === 'ne' ? 'सदस्य-केन्द्रित' : 'Member-Focused'; ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Who We Are Section -->
    <section class="who-we-are-section">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6 order-lg-2">
                    <div class="who-image-wrapper">
                        <img src="https://images.unsplash.com/photo-1600880292203-757bb62b4baf?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80" alt="Team Meeting" class="who-image" loading="lazy">
                    </div>
                </div>
                <div class="col-lg-6 order-lg-1">
                    <h6 class="section-label"><?php echo get_content('about', 'who_label', $lang); ?></h6>
                    <h2 class="section-title"><?php echo get_content('about', 'who_title', $lang); ?></h2>
                    <p class="section-text"><?php echo get_content('about', 'who_text1', $lang); ?></p>
                    <p class="section-text"><?php echo get_content('about', 'who_text2', $lang); ?></p>
                    <div class="stats-grid">
                        <div class="stat-card">
                            <div class="stat-icon">
                                <i class="bi bi-building"></i>
                            </div>
                            <div class="stat-number">2080</div>
                            <div class="stat-label"><?php echo $lang === 'ne' ? 'स्थापना वर्ष (वि.सं.)' : 'Established Year (BS)'; ?></div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon">
                                <i class="bi bi-geo-alt"></i>
                            </div>
                            <div class="stat-number"><?php echo $lang === 'ne' ? 'बारा' : 'Bara'; ?></div>
                            <div class="stat-label"><?php echo $lang === 'ne' ? 'प्रसौनी-०५, प्रस्तोका' : 'Prasauni-05, Prastoka'; ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Objectives Section -->
    <section class="objectives-section">
        <div class="container">
            <div class="text-center mb-5">
                <h6 class="section-label"><?php echo get_content('about', 'objectives_label', $lang); ?></h6>
                <h2 class="section-title"><?php echo get_content('about', 'objectives_title', $lang); ?></h2>
                <p class="section-subtitle"><?php echo get_content('about', 'objectives_subtitle', $lang); ?></p>
            </div>
            <div class="row g-4">
                <!-- Objective 1 -->
                <div class="col-lg-4">
                    <div class="objective-card">
                        <div class="objective-icon-wrapper">
                            <i class="bi bi-trophy-fill"></i>
                        </div>
                        <h3 class="objective-title"><?php echo get_content('about', 'obj1_title', $lang); ?></h3>
                        <p class="objective-text"><?php echo get_content('about', 'obj1_text', $lang); ?></p>
                    </div>
                </div>

                <!-- Objective 2 -->
                <div class="col-lg-4">
                    <div class="objective-card">
                        <div class="objective-icon-wrapper">
                            <i class="bi bi-graph-up-arrow"></i>
                        </div>
                        <h3 class="objective-title"><?php echo get_content('about', 'obj2_title', $lang); ?></h3>
                        <p class="objective-text"><?php echo get_content('about', 'obj2_text', $lang); ?></p>
                    </div>
                </div>

                <!-- Objective 3 -->
                <div class="col-lg-4">
                    <div class="objective-card">
                        <div class="objective-icon-wrapper">
                            <i class="bi bi-heart-fill"></i>
                        </div>
                        <h3 class="objective-title"><?php echo get_content('about', 'obj3_title', $lang); ?></h3>
                        <p class="objective-text"><?php echo get_content('about', 'obj3_text', $lang); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Commitment Section -->
    <section class="commitment-section">
        <div class="container">
            <div class="commitment-content">
                <h6 class="section-label light"><?php echo get_content('about', 'commitment_label', $lang); ?></h6>
                <h2 class="section-title light"><?php echo get_content('about', 'commitment_title', $lang); ?></h2>
                <p class="commitment-text"><?php echo get_content('about', 'commitment_text1', $lang); ?></p>
                <div class="commitment-highlight">
                    <i class="bi bi-quote"></i>
                    <h3><?php echo get_content('about', 'commitment_highlight', $lang); ?></h3>
                </div>
                <p class="commitment-text"><?php echo get_content('about', 'commitment_text2', $lang); ?></p>
                <div class="commitment-features">
                    <div class="commitment-feature">
                        <i class="bi bi-lightning-charge-fill"></i>
                        <div>
                            <h4><?php echo get_content('about', 'feature1_title', $lang); ?></h4>
                            <p><?php echo get_content('about', 'feature1_text', $lang); ?></p>
                        </div>
                    </div>
                    <div class="commitment-feature">
                        <i class="bi bi-receipt"></i>
                        <div>
                            <h4><?php echo get_content('about', 'feature2_title', $lang); ?></h4>
                            <p><?php echo get_content('about', 'feature2_text', $lang); ?></p>
                        </div>
                    </div>
                    <div class="commitment-feature">
                        <i class="bi bi-phone"></i>
                        <div>
                            <h4><?php echo get_content('about', 'feature3_title', $lang); ?></h4>
                            <p><?php echo get_content('about', 'feature3_text', $lang); ?></p>
                        </div>
                    </div>
                    <div class="commitment-feature">
                        <i class="bi bi-shield-check"></i>
                        <div>
                            <h4><?php echo get_content('about', 'feature4_title', $lang); ?></h4>
                            <p><?php echo get_content('about', 'feature4_text', $lang); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- Special Features Section -->
    <section class="features-section">
        <div class="container">
            <div class="text-center mb-5">
                <h6 class="section-label"><?php echo $lang === 'ne' ? 'हाम्रा विशेषताहरू' : 'Our Special Features'; ?></h6>
                <h2 class="section-title"><?php echo $lang === 'ne' ? 'किन एकता सहकारी रोज्ने?' : 'Why Choose Ekta Cooperative?'; ?></h2>
                <p class="section-subtitle"><?php echo $lang === 'ne' ? 'आधुनिक प्रविधि र सेवामा आधारित विश्वसनीय सहकारी' : 'A reliable cooperative based on modern technology and services'; ?></p>
            </div>

            <div class="row g-4">
                <!-- Feature 1: CBS System -->
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="feature-item" data-aos="fade-up" data-aos-delay="50">
                        <div class="feature-icon">
                            <i class="bi bi-laptop"></i>
                        </div>
                        <h4 class="feature-title"><?php echo $lang === 'ne' ? 'CBS प्रणाली' : 'CBS System'; ?></h4>
                        <p class="feature-text"><?php echo $lang === 'ne' ? 'पारदर्शिता र विश्वासको लागि स्थापनादेखि नै लागू गरिएको कोर बैंकिङ प्रणाली' : 'Core Banking System implemented since establishment for transparency and trust'; ?></p>
                    </div>
                </div>

                <!-- Feature 2: Digital Banking -->
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="feature-item" data-aos="fade-up" data-aos-delay="100">
                        <div class="feature-icon">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <h4 class="feature-title"><?php echo $lang === 'ne' ? 'पूर्ण डिजिटल' : 'Fully Digital'; ?></h4>
                        <p class="feature-text"><?php echo $lang === 'ne' ? 'पूर्ण रूपमा डिजिटलाइज्ड र सुरक्षित बैंकिङ प्रणाली' : 'Fully digitalized and secure banking system'; ?></p>
                    </div>
                </div>

                <!-- Feature 3: Mobile Banking -->
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="feature-item" data-aos="fade-up" data-aos-delay="150">
                        <div class="feature-icon">
                            <i class="bi bi-phone-vibrate"></i>
                        </div>
                        <h4 class="feature-title"><?php echo $lang === 'ne' ? 'मोबाइल बैंकिङ' : 'Mobile Banking'; ?></h4>
                        <p class="feature-text"><?php echo $lang === 'ne' ? 'सदस्यहरूको लागि मोबाइल बैंकिङ सुविधा' : 'Mobile banking facilities for members'; ?></p>
                    </div>
                </div>

                <!-- Feature 4: Remittance Services -->
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="feature-item" data-aos="fade-up" data-aos-delay="200">
                        <div class="feature-icon">
                            <i class="bi bi-globe2"></i>
                        </div>
                        <h4 class="feature-title"><?php echo $lang === 'ne' ? 'रेमिट्यान्स सेवा' : 'Remittance Service'; ?></h4>
                        <p class="feature-text"><?php echo $lang === 'ne' ? 'सबै प्रकारका स्वदेशी र अन्तर्राष्ट्रिय रेमिट्यान्स सेवा' : 'All types of domestic and international remittance services'; ?></p>
                    </div>
                </div>

                <!-- Feature 5: Instant Transfer -->
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="feature-item" data-aos="fade-up" data-aos-delay="250">
                        <div class="feature-icon">
                            <i class="bi bi-lightning-charge-fill"></i>
                        </div>
                        <h4 class="feature-title"><?php echo $lang === 'ne' ? 'तुरुन्त स्थानान्तरण' : 'Instant Transfer'; ?></h4>
                        <p class="feature-text"><?php echo $lang === 'ne' ? 'नेपालभरिको कुनै पनि बैंक वा वित्तीय संस्थामा एक मिनेटमा पैसा पठाउनुहोस्' : 'Transfer money to any bank or financial institution in Nepal within a minute'; ?></p>
                    </div>
                </div>

                <!-- Feature 6: Electricity Bill -->
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="feature-item" data-aos="fade-up" data-aos-delay="300">
                        <div class="feature-icon">
                            <i class="bi bi-lightning-fill"></i>
                        </div>
                        <h4 class="feature-title"><?php echo $lang === 'ne' ? 'बिजुली बिल' : 'Electricity Bill'; ?></h4>
                        <p class="feature-text"><?php echo $lang === 'ne' ? 'बिजुली बिल भुक्तानी सेवा' : 'Electricity bill payment service'; ?></p>
                    </div>
                </div>

                <!-- Feature 7: Water Bill -->
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="feature-item" data-aos="fade-up" data-aos-delay="350">
                        <div class="feature-icon">
                            <i class="bi bi-droplet-fill"></i>
                        </div>
                        <h4 class="feature-title"><?php echo $lang === 'ne' ? 'खानेपानी बिल' : 'Water Bill'; ?></h4>
                        <p class="feature-text"><?php echo $lang === 'ne' ? 'खानेपानी बिल भुक्तानी सेवा' : 'Drinking water bill payment service'; ?></p>
                    </div>
                </div>

                <!-- Feature 8: Insurance -->
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="feature-item" data-aos="fade-up" data-aos-delay="400">
                        <div class="feature-icon">
                            <i class="bi bi-shield-fill-check"></i>
                        </div>
                        <h4 class="feature-title"><?php echo $lang === 'ne' ? 'बीमा प्रिमियम' : 'Insurance Premium'; ?></h4>
                        <p class="feature-text"><?php echo $lang === 'ne' ? 'बीमा प्रिमियम भुक्तानी सेवा' : 'Insurance premium payment service'; ?></p>
                    </div>
                </div>

                <!-- Feature 9: Travel Services -->
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="feature-item" data-aos="fade-up" data-aos-delay="450">
                        <div class="feature-icon">
                            <i class="bi bi-airplane-fill"></i>
                        </div>
                        <h4 class="feature-title"><?php echo $lang === 'ne' ? 'यात्रा सेवा' : 'Travel Services'; ?></h4>
                        <p class="feature-text"><?php echo $lang === 'ne' ? 'हवाई टिकट र यात्रा सम्बन्धी भुक्तानी' : 'Air ticket and travel-related payments'; ?></p>
                    </div>
                </div>

                <!-- Feature 10: One-Stop Solution -->
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="feature-item featured" data-aos="fade-up" data-aos-delay="500">
                        <div class="feature-icon">
                            <i class="bi bi-check-circle-fill"></i>
                        </div>
                        <h4 class="feature-title"><?php echo $lang === 'ne' ? 'एकै ठाउँमा सबै सेवा' : 'One-Stop Solution'; ?></h4>
                        <p class="feature-text"><?php echo $lang === 'ne' ? 'लगभग सबै वित्तीय लेनदेनको लागि एकै ठाउँमा समाधान' : 'One-stop solution for almost all financial transactions'; ?></p>
                    </div>
                </div>

                <!-- Feature 11: Convenience -->
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="feature-item featured" data-aos="fade-up" data-aos-delay="550">
                        <div class="feature-icon">
                            <i class="bi bi-house-check-fill"></i>
                        </div>
                    <h4 class="feature-title"><?php echo $lang === 'ne' ? 'दैनिक सुविधा' : 'Daily Convenience'; ?></h4>
                    <p class="feature-text"><?php echo $lang === 'ne' ? 'दैनिक वित्तीय कामको लागि अरू कतै जानु पर्दैन' : 'No need to go anywhere else for day-to-day financial work'; ?></p>
                </div>
            </div>
        </div>
    </section>

    <!-- Chairman Message Section -->
    <section class="chairman-section">
        <div class="container">
            <div class="chairman-card">
                <?php 
                    $chairman = get_member_by_position('अध्यक्ष', 'board');
                    
                    // Use translated name from DB if available, fallback to fixed content
                    $chairman_name = !empty($chairman['name_' . $lang]) 
                        ? $chairman['name_' . $lang] 
                        : (get_content('about', 'chairman_name', $lang) ?: ($chairman['name_en'] ?? $chairman['name_ne'] ?? ''));
                    
                    // Use translated position from DB if available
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

    <!-- Call to Action -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-content">
                <h2><?php echo get_content('about', 'cta_title', $lang); ?></h2>
                <p><?php echo get_content('about', 'cta_subtitle', $lang); ?></p>
                <a href="membership.php?lang=<?php echo $lang; ?>" class="cta-btn">
                    <i class="bi bi-person-plus-fill"></i>
                    <?php echo get_content('about', 'cta_button', $lang); ?>
                </a>
            </div>
        </div>
    </section>

<?php include 'footer.php'; ?>