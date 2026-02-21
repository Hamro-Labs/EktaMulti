<?php include 'functions.php'; ?>
<?php 
$page_title = $lang === 'ne' ? 'प्रयोगका सर्तहरू' : 'Terms of Use';
$page_subtitle = $lang === 'ne' ? 'सेवाहरू प्रयोग गर्दा पालना गर्नुपर्ने नियमहरू' : 'Rules for Using Our Services';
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
                <h3>१. स्वीकृति</h3>
                <p>ekta सहकारी वेबसाइटमा स्वागत छ। हाम्रो वेबसाइट र सेवाहरू प्रयोग गरेर, तपाईं यी प्रयोगका सर्तहरूसँग सहमत हुनुहुन्छ। यदि तपाईं यी सर्तहरूसँग सहमत हुनुहुन्न भने, कृपया हाम्रो सेवाहरू प्रयोग नगर्नुहोला।</p>

                <h3>२. प्रयोगकर्ताको जिम्मेवारी</h3>
                <p>तपाईं निम्न कुराहरू गर्न सहमत हुनुहुन्छ:</p>
                <ul>
                    <li>सही र अद्यावधिक जानकारी मात्र प्रदान गर्नुहुनेछ।</li>
                    <li>आफ्नो लगइन विवरण र पासवर्ड सुरक्षित राख्नुहुनेछ।</li>
                    <li>कुनै पनि गैरकानूनी वा अनधिकृत गतिविधिमा संलग्न हुनुहुनेछैन।</li>
                    <li>अन्य प्रयोगकर्ताहरूको गोपनीयता र अधिकारको सम्मान गर्नुहुनेछ।</li>
                </ul>

                <h3>३. बौद्धिक सम्पत्ति</h3>
                <p>यो वेबसाइटमा उपलब्ध सबै सामग्री (टेक्स्ट, ग्राफिक्स, लोगो, आइकन, र सफ्टवेयर) Ekta सहकारीको सम्पत्ति हो। यसको अनधिकृत प्रयोग, प्रतिलिपि वा वितरण निषेधित छ।</p>

                <h3>४. दायित्वको सीमा</h3>
                <p>हामी सेवाहरूको निरन्तरता र त्रुटिरहित हुने ग्यारेन्टी दिँदैनौं। कुनै पनि प्रत्यक्ष वा अप्रत्यक्ष क्षतिको लागि हामी जिम्मेवार हुनेछैनौं जुन हाम्रो सेवाहरूको प्रयोगबाट उत्पन्न हुन्छ।</p>

                <h3>५. नियम र शर्तमा परिवर्तन</h3>
                <p>हामी कुनै पनि समयमा सर्तहरू परिवर्तन गर्ने अधिकार सुरक्षित राख्छौं। परिमार्जित सर्तहरू वेबसाइटमा प्रकाशित भएपछि लागू हुनेछन्।</p>

                <h3>६. सम्पर्क</h3>
                <div class="legal-contact-box">
                    <p>सर्तहरूको बारेमा थप जानकारीको लागि सम्पर्क गर्नुहोस्:</p>
                    <p><strong><?php echo get_setting('org_name_ne'); ?></strong></p>
                    <p><i class="bi bi-geo-alt-fill"></i> <?php echo get_setting('address_ne'); ?></p>
                    <p><i class="bi bi-telephone-fill"></i> <?php echo get_setting('phone'); ?></p>
                </div>

            <?php else: ?>
                <!-- English Content -->
                <h3>1. Acceptance of Terms</h3>
                <p>Welcome to Ekta Cooperative website ("Organization", "we", "us"). By accessing or using our website and services, you agree to be bound by these Terms of Use. If you do not agree to these terms, please do not use our services.</p>

                <h3>2. User Responsibilities</h3>
                <p>You agree to comply with the following responsibilities while using our services:</p>
                <ul>
                    <li>Provide accurate, current, and complete information.</li>
                    <li>Maintain the confidentiality of your account credentials.</li>
                    <li>Do not engage in any illegal or unauthorized activities.</li>
                    <li>Respect the privacy and rights of other users.</li>
                </ul>

                <h3>3. Intellectual Property</h3>
                <p>All content on this website, including but not limited to text, graphics, logos, icons, and software, is the property of Ekta Cooperative and is protected by intellectual property laws. Unauthorized use, reproduction, or distribution is strictly prohibited.</p>

                <h3>4. Limitation of Liability</h3>
                <p>We do not guarantee that our services will be uninterrupted or error-free. To the fullest extent permitted by law, Ekta Cooperative shall not be liable for any direct, indirect, incidental, or consequential damages arising from the use or inability to use our services.</p>

                <h3>5. Modifications to Terms</h3>
                <p>We reserve the right to modify these Terms of Use at any time. Changes will be effective immediately upon posting on the website. Your continued use of the website constitutes your acceptance of the modified terms.</p>

                <h3>6. Governing Law</h3>
                <p>These Terms shall be governed by and construed in accordance with the laws of Nepal. Any disputes arising under these Terms shall be subject to the exclusive jurisdiction of the courts in Nepal.</p>

                <h3>7. Contact Us</h3>
                <div class="legal-contact-box">
                    <p>For any questions regarding these Terms, please contact us at:</p>
                    <p><strong><?php echo get_setting('org_name_en'); ?></strong></p>
                    <p><i class="bi bi-geo-alt-fill"></i> <?php echo get_setting('address_en'); ?></p>
                    <p><i class="bi bi-telephone-fill"></i> <?php echo get_setting('phone'); ?></p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
