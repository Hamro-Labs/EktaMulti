<?php include 'functions.php'; ?>
<?php include 'header.php'; ?>
<link rel="stylesheet" href="css/services.css">

    <!-- Page Header -->
    <section class="services-header">
        <div class="container services-header-container">
            <h1 class="services-header-title nepali-font"><?php echo get_content('services', 'title', $lang); ?></h1>
            <p class="services-header-desc"><?php echo $lang === 'ne' ? 'हाम्रा बचत, कर्जा तथा डिजिटल सेवाहरूको विस्तृत विवरण' : 'Detailed breakdown of our savings, loans, and digital services'; ?></p>
        </div>
        <div class="services-header-shape"></div>
    </section>

    <!-- Savings Services -->
    <section class="services-section">
        <div class="container">
            <div class="text-center mb-5">
                <h6 class="section-subtitle">
                    <?php echo $lang === 'ne' ? 'निक्षेप योजनाहरू' : 'Deposit Schemes'; ?>
                </h6>
                <h2 class="section-title-white nepali-font"><?php echo get_content('services', 'savings_title', $lang); ?></h2>
            </div>
            
            <div class="row g-4">
                <?php
                $savings = [
                    ['icon' => 'bi-piggy-bank', 'title' => 'regular_savings', 'desc' => 'सबै सदस्यका लागि नियमित बचत'],
                    ['icon' => 'bi-pencil-square', 'title' => 'child_savings', 'desc' => 'उज्ज्वल भविष्यका लागि बाल बचत'],
                    ['icon' => 'bi-person-heart', 'title' => 'senior_savings', 'desc' => 'ज्येष्ठ नागरिक सम्मान बचत'],
                    ['icon' => 'bi-house-heart', 'title' => 'homemaker_savings', 'desc' => 'गृहिणी आत्मनिर्भर बचत'],
                    ['icon' => 'bi-briefcase', 'title' => 'business_savings', 'desc' => 'व्यवसाय विस्तारका लागि बचत'],
                    ['icon' => 'bi-calendar-check', 'title' => 'business_savings', 'desc' => 'निश्चित अवधिका लागि म्यादी बचत']
                ];
                foreach ($savings as $s):
                ?>
                <div class="col-lg-4 col-md-6">
                    <div class="savings-card">
                        <div class="savings-icon-box">
                            <i class="bi <?php echo $s['icon']; ?>"></i>
                        </div>
                        <h4 class="savings-card-title nepali-font"><?php echo get_content('services', $s['title'], $lang); ?></h4>
                        <p class="savings-card-text"><?php echo $lang === 'ne' ? $s['desc'] : 'Modern financial solution tailored for your specific needs.'; ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Special Offers Promotional Banner -->
            <div class="mt-5 p-4 bg-light rounded-4 shadow-sm border-start border-4 border-primary">
                <div class="row align-items-center">
                    <div class="col-md-9">
                        <h4 class="nepali-font text-primary mb-2"><?php echo $lang === 'ne' ? 'हाम्रा विशेष बचत उपहार तथा मुद्दती योजनाहरू' : 'Our Special Savings Offers & Fixed Schemes'; ?></h4>
                        <p class="mb-md-0"><?php echo $lang === 'ne' ? 'धनबर्षा र डबल मुद्दती जस्ता आकर्षक योजनाहरूका लागि हाम्रा विशेष अफरहरू हेर्नुहोस्।' : 'Check out our special offers for attractive schemes like Dhanbarsha and Double Fixed Deposits.'; ?></p>
                    </div>
                    <div class="col-md-3 text-md-end">
                        <a href="offers.php?lang=<?php echo $lang; ?>" class="btn btn-primary rounded-pill px-4">
                            <?php echo $lang === 'ne' ? 'अफरहरू हेर्नुहोस्' : 'View Offers'; ?>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Loan Services -->
    <section class="loans-section">
        <div class="container">
            <div class="text-center mb-5">
                <h6 class="section-subtitle">
                    <?php echo $lang === 'ne' ? 'कर्जा सुविधाहरू' : 'Loan Facilities'; ?>
                </h6>
                <h2 class="section-title-white nepali-font"><?php echo get_content('services', 'loans_title', $lang); ?></h2>
            </div>

            <div class="row g-4">
                <?php
                $loans = [
                    ['icon' => 'bi-house', 'title' => 'home_loan', 'color_class' => 'loan-color-primary'],
                    ['icon' => 'bi-book', 'title' => 'education_loan', 'color_class' => 'loan-color-secondary'],
                    ['icon' => 'bi-shop', 'title' => 'business_loan', 'color_class' => 'loan-color-accent'],
                    ['icon' => 'bi-tree', 'title' => 'agriculture_loan', 'color_class' => 'loan-color-green'],
                    ['icon' => 'bi-lightning', 'title' => 'easy_loan', 'color_class' => 'loan-color-red']
                ];
                foreach ($loans as $l):
                ?>
                <div class="col-lg-4 col-md-6">
                    <div class="loan-card">
                        <div class="loan-icon-large <?php echo $l['color_class']; ?>"><i class="bi <?php echo $l['icon']; ?>"></i></div>
                        <h4 class="loan-card-title nepali-font"><?php echo get_content('services', $l['title'], $lang); ?></h4>
                        <p class="loan-card-text">
                            <?php echo $lang === 'ne' ? 'हामी अत्यन्त न्यून ब्याजदर र सरल प्रक्रियामा कर्जा उपलब्ध गराउँदछौं।' : 'We provide loans at very low interest rates and with a simple process.'; ?>
                        </p>
                        <a href="contact.php?lang=<?php echo $lang; ?>" class="loan-card-link"><?php echo $lang === 'ne' ? 'थप जान्नुहोस्' : 'Inquire Now'; ?> <i class="bi bi-arrow-right ms-2"></i></a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Digital Services -->
    <section class="digital-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-5 mb-5 mb-lg-0">
                    <h6 class="section-subtitle">
                        <?php echo $lang === 'ne' ? 'प्रविधि र पहुँच' : 'Technology & Access'; ?>
                    </h6>
                    <h2 class="section-title-white nepali-font"><?php echo $lang === 'ne' ? 'डिजिटल बैंकिङ सेवा' : 'Digital Banking Experience'; ?></h2>
                    <p class="digital-desc">
                        <?php echo $lang === 'ne' ? 'अब घरमै बसी आफ्नो खाताको जानकारी लिनुहोस्। हाम्रा आधुनिक डिजिटल माध्यमहरूले तपाईको समयको वचत गर्दछ।' : 'Now get your account information from the comfort of your home. Our modern digital platforms save your time.'; ?>
                    </p>
                    <ul class="list-unstyled">
                        <li class="mb-3 d-flex align-items-center gap-3"><i class="bi bi-check-circle-fill text-success"></i> <?php echo $lang === 'ne' ? 'मोबाइल बैंकिङ एप्लिकेसन' : 'Mobile Banking App'; ?></li>
                        <li class="mb-3 d-flex align-items-center gap-3"><i class="bi bi-check-circle-fill text-success"></i> <?php echo $lang === 'ne' ? 'एसएमएस अलर्ट र नोटिफिकेशन' : 'SMS Alert & Notifications'; ?></li>
                        <li class="mb-3 d-flex align-items-center gap-3"><i class="bi bi-check-circle-fill text-success"></i> <?php echo $lang === 'ne' ? 'क्यूआर पेमेन्ट सुविधा' : 'QR Payment Facility'; ?></li>
                    </ul>
                </div>
                <div class="col-lg-7">
                    <div class="digital-img-wrapper">
                        <img src="https://images.unsplash.com/photo-1563986768609-322da13575f3?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Digital Banking" class="digital-img" loading="lazy">
                        <div class="digital-accent-box"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php include 'footer.php'; ?>
