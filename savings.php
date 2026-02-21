<?php include 'functions.php'; ?>
<?php include 'header.php'; ?>
<link rel="stylesheet" href="css/savings.css">

<?php
$type = isset($_GET['type']) ? $_GET['type'] : 'compulsory';
$savings_types = [
    'compulsory' => ['title_ne' => 'अनिवार्य बचत', 'title_en' => 'Compulsory Saving', 'desc_ne' => 'सदस्यहरूले अनिवार्य रूपमा गर्नुपर्ने बचत', 'desc_en' => 'Mandatory savings required for members'],
    'voluntary' => ['title_ne' => 'ऐच्छिक बचत', 'title_en' => 'Voluntary Saving', 'desc_ne' => 'सदस्यहरूको इच्छामा गरिने बचत', 'desc_en' => 'Savings made at member\'s discretion'],
    'special' => ['title_ne' => 'विशेष बचत', 'title_en' => 'Special Saving', 'desc_ne' => 'विशेष अवसरहरूमा गरिने बचत', 'desc_en' => 'Savings for special occasions'],
    'fixed' => ['title_ne' => 'नियतकालीन बचत', 'title_en' => 'Fixed Saving', 'desc_ne' => 'निश्चित अवधिका लागि गरिने बचत', 'desc_en' => 'Savings for fixed duration']
];
$current_saving = isset($savings_types[$type]) ? $savings_types[$type] : $savings_types['compulsory'];
?>

    <!-- Page Header -->
    <section class="savings-header">
        <div class="container">
            <h1 class="savings-header-title nepali-font"><?php echo $lang === 'ne' ? 'बचत सेवाहरू' : 'Savings Services'; ?></h1>
            <p class="savings-header-desc"><?php echo $lang === 'ne' ? 'तपाईंको भविष्यका लागि सुरक्षित बचत विकल्पहरू' : 'Secure savings options for your future'; ?></p>
        </div>
    </section>

    <!-- Savings Types Navigation -->
    <section class="savings-nav-section">
        <div class="container">
            <div class="savings-nav">
                <?php foreach ($savings_types as $key => $saving): ?>
                <a href="savings.php?type=<?php echo $key; ?>&lang=<?php echo $lang; ?>" class="savings-nav-item <?php echo $type === $key ? 'active' : 'inactive'; ?>">
                    <?php echo $lang === 'ne' ? $saving['title_ne'] : $saving['title_en']; ?>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Current Savings Detail -->
    <section class="savings-detail-section">
        <div class="container">
            <div class="savings-detail-container">
                <div class="savings-icon-wrapper">
                    <?php
                    $icons = ['compulsory' => '💰', 'voluntary' => '🙌', 'special' => '🌟', 'fixed' => '🔒'];
                    echo $icons[$type] ?? '💰';
                    ?>
                </div>
                <h2 class="savings-title nepali-font"><?php echo $lang === 'ne' ? $current_saving['title_ne'] : $current_saving['title_en']; ?></h2>
                <p class="savings-desc"><?php echo $lang === 'ne' ? $current_saving['desc_ne'] : $current_saving['desc_en']; ?></p>

                <!-- Features -->
                <div class="savings-features-grid">
                    <div class="savings-feature-card">
                        <div class="savings-feature-icon">📈</div>
                        <h4 class="savings-feature-title"><?php echo $lang === 'ne' ? 'आकर्षक ब्याज दर' : 'Attractive Interest Rate'; ?></h4>
                        <p class="savings-feature-text"><?php echo $type === 'fixed' ? ($lang === 'ne' ? '१२% सम्म' : 'Up to 12%') : ($lang === 'ne' ? '८-१०%' : '8-10%'); ?></p>
                    </div>
                    <div class="savings-feature-card">
                        <div class="savings-feature-icon">🛡️</div>
                        <h4 class="savings-feature-title"><?php echo $lang === 'ne' ? 'पूर्ण सुरक्षा' : 'Complete Security'; ?></h4>
                        <p class="savings-feature-text"><?php echo $lang === 'ne' ? 'तपाईंको बचत पूर्ण सुरक्षित छ' : 'Your savings are completely secure'; ?></p>
                    </div>
                    <div class="savings-feature-card">
                        <div class="savings-feature-icon">⚡</div>
                        <h4 class="savings-feature-title"><?php echo $lang === 'ne' ? 'सहज पहुँच' : 'Easy Access'; ?></h4>
                        <p class="savings-feature-text"><?php echo $lang === 'ne' ? 'जुनसुकै समय निकासी गर्न सकिन्छ' : 'Withdraw anytime you need'; ?></p>
                    </div>
                </div>

                <!-- Benefits -->
                <div class="savings-benefits-card">
                    <h3 class="benefits-title nepali-font"><?php echo $lang === 'ne' ? 'प्रमुख लाभहरू' : 'Key Benefits'; ?></h3>
                    <div class="benefits-grid">
                        <ul class="benefits-list">
                            <li><i class="fas fa-check"></i><?php echo $lang === 'ne' ? 'उच्च ब्याज दर' : 'High interest rates'; ?></li>
                            <li><i class="fas fa-check"></i><?php echo $lang === 'ne' ? 'सुरक्षित र विश्वसनीय' : 'Safe and reliable'; ?></li>
                            <li><i class="fas fa-check"></i><?php echo $lang === 'ne' ? 'सहज पहुँच' : 'Easy access'; ?></li>
                        </ul>
                        <ul class="benefits-list">
                            <li><i class="fas fa-check"></i><?php echo $lang === 'ne' ? 'लचिलो योजना' : 'Flexible plans'; ?></li>
                            <li><i class="fas fa-check"></i><?php echo $lang === 'ne' ? 'वित्तीय अनुशासन' : 'Financial discipline'; ?></li>
                            <li><i class="fas fa-check"></i><?php echo $lang === 'ne' ? 'समुदाय समर्थन' : 'Community support'; ?></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="cta-section">
        <div class="container">
            <h2 class="cta-title nepali-font"><?php echo $lang === 'ne' ? 'आजै सुरु गर्नुहोस्' : 'Start Today'; ?></h2>
            <p class="cta-text"><?php echo $lang === 'ne' ? 'हाम्रो बचत सेवाहरूको लाभ उठाउन आजै सदस्य बन्नुहोस्' : 'Become a member today to benefit from our savings services'; ?></p>
            <a href="membership.php?lang=<?php echo $lang; ?>" class="cta-btn"><?php echo $lang === 'ne' ? 'सदस्य बन्नुहोस्' : 'Become a Member'; ?></a>
        </div>
    </section>

<?php include 'footer.php'; ?>
