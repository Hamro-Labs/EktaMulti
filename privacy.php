<?php include 'functions.php'; ?>
<?php 
$page_title = $lang === 'ne' ? 'गोपनीयता नीति' : 'Privacy Policy';
$page_subtitle = $lang === 'ne' ? 'तपाईंको गोपनीयता हाम्रो प्राथमिकता हो' : 'Your Privacy is Our Priority';
?>
<?php include 'header.php'; ?>
<link rel="stylesheet" href="css/legal.css">

<!-- Legal Page Header -->
<section class="page-header">
    <div class="container page-header-container">
        <h2 class="page-header-title"><?php echo $page_title; ?></h2>
        <p class="page-header-desc"><?php echo $page_subtitle; ?></p>
    </div>
    <div class="page-header-shapes">
        <div class="shape shape-1"></div>
        <div class="shape shape-2"></div>
        <div class="shape shape-3"></div>
    </div>
</section>

<!-- Legal Content Section -->
<section class="legal-section">
    <div class="container">
        <div class="legal-content">
            <div class="legal-update-date">
                <i class="bi bi-clock-history"></i> <?php echo $lang === 'ne' ? 'पछिल्लो अपडेट: फागुन ७, २०८०' : 'Last Updated: February 18, 2024'; ?>
            </div>

            <?php if ($lang === 'ne'): ?>
                <!-- Nepali Content -->
                <h3>परिचय</h3>
                <p>ekta सहकारी संस्था लिमिटेड ("हामी", "हाम्रो", वा "हामीलाई") ले तपाईको गोपनीयताको सम्मान गर्दछ। यो गोपनीयता नीतिले हामीले तपाईको व्यक्तिगत जानकारी संकलन, प्रयोग, र सुरक्षा गर्ने तरिका बताउँछ।</p>

                <h3>हामीले संकलन गर्ने जानकारी</h3>
                <p>हामी निम्न प्रकारका जानकारी संकलन गर्न सक्छौं:</p>
                <ul>
                    <li><strong>व्यक्तिगत पहिचान जानकारी:</strong> नाम, ठेगाना, फोन नम्बर, इमेल, नागरिकता विवरण, आदि।</li>
                    <li><strong>आर्थिक जानकारी:</strong> खाता नम्बर, कारोबार विवरण, र भुक्तानी इतिहास।</li>
                    <li><strong>टेक्निकल डेटा:</strong> IP ठेगाना, ब्राउजर प्रकार, र हाम्रो वेबसाइट प्रयोग गर्दाको लगहरू।</li>
                </ul>

                <h3>जानकारीको प्रयोग</h3>
                <p>हामी तपाईको जानकारी निम्न उद्देश्यका लागि प्रयोग गर्छौं:</p>
                <ul>
                    <li>सहकारी सेवाहरू प्रदान गर्न र सुधार गर्न।</li>
                    <li>तपाईको खाता व्यवस्थापन गर्न र कारोबारहरू सुरक्षित गर्न।</li>
                    <li>कानूनी र नियमन आवश्यकताहरूको पालना गर्न।</li>
                    <li>तपाईलाई महत्त्वपूर्ण सूचना र प्रस्तावहरू पठाउन।</li>
                </ul>

                <h3>जानकारीको सुरक्षा</h3>
                <p>हामीले तपाईको जानकारीलाई अनाधिकृत पहुँच, परिवर्तन, वा खुलासाबाट जोगाउन उचित सुरक्षा उपायहरू अपनाएका छौं। हामी उच्च स्तरको ईन्क्रिप्शन र सुरक्षा प्रोटोकलहरू प्रयोग गर्छौं।</p>

                <h3>कुकीज (Cookies)</h3>
                <p>हामी हाम्रो सेवा सुधार गर्न र प्रयोगकर्ता अनुभव बढाउन कुकीज प्रयोग गर्न सक्छौं। तपाई आफ्नो ब्राउजर सेटिंग्स मार्फत कुकीजलाई नियन्त्रण वा अस्वीकार गर्न सक्नुहुन्छ।</p>

                <h3>तेस्रो पक्षसँग साझेदारी</h3>
                <p>हामी तपाईको सहमतिबिना तपाईको व्यक्तिगत जानकारी तेस्रो पक्षसँग बिक्री वा साझेदारी गर्दैनौं, जबसम्म कानूनी रूपमा आवश्यक हुँदैन वा सेवा प्रदायकहरूसँग काम गर्दा आवश्यक पर्दैन।</p>

                <h3>हामीलाई सम्पर्क गर्नुहोस्</h3>
                <div class="legal-contact-box">
                    <p>यदि तपाईसँग यस गोपनीयता नीतिको बारेमा कुनै प्रश्न छन् भने, कृपया हामीलाई सम्पर्क गर्नुहोस्:</p>
                    <p><strong><?php echo get_setting('org_name_ne'); ?></strong></p>
                    <p><i class="bi bi-geo-alt-fill"></i> <?php echo get_setting('address_ne'); ?></p>
                    <p><i class="bi bi-telephone-fill"></i> <?php echo get_setting('phone'); ?></p>
                    <p><i class="bi bi-envelope-fill"></i> <?php echo get_setting('email'); ?></p>
                </div>

            <?php else: ?>
                <!-- English Content -->
                <h3>Introduction</h3>
                <p>Ekta Cooperative Ltd. ("we", "our", or "us") respects your privacy. This Privacy Policy explains how we collect, use, and protect your personal information when you use our website and services.</p>

                <h3>Information We Collect</h3>
                <p>We may collect the following types of information:</p>
                <ul>
                    <li><strong>Personal Identification Information:</strong> Name, address, phone number, email address, citizenship details, etc.</li>
                    <li><strong>Financial Information:</strong> Account numbers, transaction details, and payment history.</li>
                    <li><strong>Technical Data:</strong> IP address, browser type, and usage logs when you visit our website.</li>
                </ul>

                <h3>How We Use Your Information</h3>
                <p>We use your information for the following purposes:</p>
                <ul>
                    <li>To provide and improve our cooperative banking services.</li>
                    <li>To manage your account and secure your transactions.</li>
                    <li>To comply with legal and regulatory requirements.</li>
                    <li>To send you important notifications and updates regarding our services.</li>
                </ul>

                <h3>Data Security</h3>
                <p>We implement appropriate security measures to protect your personal information from unauthorized access, alteration, or disclosure. We use industry-standard encryption and security protocols.</p>

                <h3>Cookies</h3>
                <p>We use cookies to enhance your experience and improve our services. You can choose to disable cookies through your browser settings, though this may affect some website functionalities.</p>

                <h3>Sharing with Third Parties</h3>
                <p>We do not sell or rent your personal information to third parties. We may share information with trusted service providers who assist us in operating our website and conducting our business, provided they agree to keep this information confidential.</p>

                <h3>Contact Us</h3>
                <div class="legal-contact-box">
                    <p>If you have any questions about this Privacy Policy, please contact us:</p>
                    <p><strong><?php echo get_setting('org_name_en'); ?></strong></p>
                    <p><i class="bi bi-geo-alt-fill"></i> <?php echo get_setting('address_en'); ?></p>
                    <p><i class="bi bi-telephone-fill"></i> <?php echo get_setting('phone'); ?></p>
                    <p><i class="bi bi-envelope-fill"></i> <?php echo get_setting('email'); ?></p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
