<?php include 'functions.php'; ?>
<?php include 'header.php'; ?>
<link rel="stylesheet" href="css/loans.css">

<?php
$type = isset($_GET['type']) ? $_GET['type'] : 'personal';
$loan_types = [
    'personal' => ['title_ne' => 'व्यक्तिगत ऋण', 'title_en' => 'Personal Loan', 'desc_ne' => 'व्यक्तिगत आवश्यकताहरूका लागि ऋण', 'desc_en' => 'Loans for personal needs'],
    'business' => ['title_ne' => 'व्यापार ऋण', 'title_en' => 'Business Loan', 'desc_ne' => 'व्यापार विस्तारका लागि ऋण', 'desc_en' => 'Loans for business expansion'],
    'home' => ['title_ne' => 'गृह ऋण', 'title_en' => 'Home Loan', 'desc_ne' => 'घर खरिदका लागि ऋण', 'desc_en' => 'Loans for home purchase'],
    'agriculture' => ['title_ne' => 'कृषि ऋण', 'title_en' => 'Agriculture Loan', 'desc_ne' => 'कृषि कार्यहरूका लागि ऋण', 'desc_en' => 'Loans for agricultural activities']
];
$current_loan = isset($loan_types[$type]) ? $loan_types[$type] : $loan_types['personal'];
?>

    <!-- Page Header -->
    <section class="loans-header">
        <div class="container">
            <h1 class="loans-header-title nepali-font"><?php echo $lang === 'ne' ? 'ऋण सेवाहरू' : 'Loan Services'; ?></h1>
            <p class="loans-header-desc"><?php echo $lang === 'ne' ? 'तपाईंको आवश्यकताहरू पूरा गर्न सहयोगी ऋण विकल्पहरू' : 'Supportive loan options to meet your needs'; ?></p>
        </div>
    </section>

    <!-- Loan Types Navigation -->
    <section class="loans-nav-section">
        <div class="container">
            <div class="loans-nav">
                <?php foreach ($loan_types as $key => $loan): ?>
                <a href="loans.php?type=<?php echo $key; ?>&lang=<?php echo $lang; ?>" class="loans-nav-item <?php echo $type === $key ? 'active' : 'inactive'; ?>">
                    <?php echo $lang === 'ne' ? $loan['title_ne'] : $loan['title_en']; ?>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Current Loan Detail -->
    <section class="loan-detail-section">
        <div class="container">
            <div class="loan-detail-container">
                <div class="loan-icon-wrapper">
                    <?php
                    $icons = ['personal' => '<i class="fas fa-user"></i>', 'business' => '<i class="fas fa-briefcase"></i>', 'home' => '<i class="fas fa-home"></i>', 'agriculture' => '<i class="fas fa-seedling"></i>'];
                    echo $icons[$type] ?? '<i class="fas fa-piggy-bank"></i>';
                    ?>
                </div>
                <h2 class="loan-title nepali-font"><?php echo $lang === 'ne' ? $current_loan['title_ne'] : $current_loan['title_en']; ?></h2>
                <p class="loan-desc"><?php echo $lang === 'ne' ? $current_loan['desc_ne'] : $current_loan['desc_en']; ?></p>

                <!-- Features -->
                <div class="loan-features-grid">
                    <div class="loan-feature-card">
                        <div class="loan-feature-icon"><i class="fas fa-chart-bar"></i></div>
                        <h4 class="loan-feature-title"><?php echo $lang === 'ne' ? 'कर्जा रकम' : 'Loan Amount'; ?></h4>
                        <p class="loan-feature-text">
                            <?php
                            $amounts = [
                                'personal' => ($lang === 'ne' ? 'रु. ५०,००० - रु. ५,००,०००' : 'Rs. 50,000 - Rs. 5,00,000'),
                                'business' => ($lang === 'ne' ? 'रु. १,००,००० - रु. २०,००,०००' : 'Rs. 1,00,000 - Rs. 20,00,000'),
                                'home' => ($lang === 'ne' ? 'रु. ५,००,००० - रु. ५०,००,०००' : 'Rs. 5,00,000 - Rs. 50,00,000'),
                                'agriculture' => ($lang === 'ne' ? 'रु. २५,००० - रु. १०,००,०००' : 'Rs. 25,000 - Rs. 10,00,000')
                            ];
                            echo $amounts[$type] ?? '';
                            ?>
                        </p>
                    </div>
                    <div class="loan-feature-card">
                        <div class="loan-feature-icon"><i class="fas fa-clock"></i></div>
                        <h4 class="loan-feature-title"><?php echo $lang === 'ne' ? 'अवधि' : 'Duration'; ?></h4>
                        <p class="loan-feature-text">
                            <?php
                            $durations = [
                                'personal' => ($lang === 'ne' ? '३ - ५ वर्ष' : '3 - 5 years'),
                                'business' => ($lang === 'ne' ? '१ - ७ वर्ष' : '1 - 7 years'),
                                'home' => ($lang === 'ne' ? '५ - २० वर्ष' : '5 - 20 years'),
                                'agriculture' => ($lang === 'ne' ? '६ महिना - ३ वर्ष' : '6 months - 3 years')
                            ];
                            echo $durations[$type] ?? '';
                            ?>
                        </p>
                    </div>
                    <div class="loan-feature-card">
                        <div class="loan-feature-icon"><i class="fas fa-piggy-bank"></i></div>
                        <h4 class="loan-feature-title"><?php echo $lang === 'ne' ? 'ब्याज दर' : 'Interest Rate'; ?></h4>
                        <p class="loan-feature-text"><?php echo $lang === 'ne' ? '१२-१५% वार्षिक' : '12-15% per annum'; ?></p>
                    </div>
                </div>

                <!-- Requirements -->
                <div class="loan-requirements-card">
                    <h3 class="requirements-title nepali-font"><?php echo $lang === 'ne' ? 'आवश्यक कागजातहरू' : 'Required Documents'; ?></h3>
                    <div class="requirements-grid">
                        <ul class="requirements-list">
                            <li><i class="fas fa-check"></i><?php echo $lang === 'ne' ? 'नागरिकता प्रमाणपत्र' : 'Citizenship Certificate'; ?></li>
                            <li><i class="fas fa-check"></i><?php echo $lang === 'ne' ? 'आयको प्रमाण' : 'Income Proof'; ?></li>
                            <li><i class="fas fa-check"></i><?php echo $lang === 'ne' ? 'सदस्यता प्रमाणपत्र' : 'Membership Certificate'; ?></li>
                        </ul>
                        <ul class="requirements-list">
                            <li><i class="fas fa-check"></i><?php echo $lang === 'ne' ? 'सिफारिसपत्र' : 'Recommendation Letter'; ?></li>
                            <li><i class="fas fa-check"></i><?php echo $lang === 'ne' ? 'संपत्ति मूल्यांकन' : 'Property Valuation'; ?></li>
                            <li><i class="fas fa-check"></i><?php echo $lang === 'ne' ? 'व्यापार प्रमाणपत्र' : 'Business Certificate'; ?></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="cta-section">
        <div class="container">
            <h2 class="cta-title nepali-font"><?php echo $lang === 'ne' ? 'ऋणका लागि आवेदन दिनुहोस्' : 'Apply for Loan'; ?></h2>
            <p class="cta-text"><?php echo $lang === 'ne' ? 'हाम्रो सहज ऋण प्रक्रियाबाट लाभ उठाउनुहोस्' : 'Benefit from our easy loan process'; ?></p>
            <a href="contact.php?lang=<?php echo $lang; ?>" class="cta-btn"><?php echo $lang === 'ne' ? 'सम्पर्क गर्नुहोस्' : 'Contact Us'; ?></a>
        </div>
    </section>

<?php include 'footer.php'; ?>
