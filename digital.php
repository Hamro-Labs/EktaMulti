<?php include 'functions.php'; ?>
<?php include 'header.php'; ?>
<link rel="stylesheet" href="css/digital.css">

    <!-- Page Header -->
    <section class="digital-header">
        <div class="container">
            <h1 class="digital-header-title nepali-font"><?php echo $lang === 'ne' ? 'डिजिटल बैंकिङ' : 'Digital Banking'; ?></h1>
            <p class="digital-header-desc"><?php echo $lang === 'ne' ? 'तपाईंको बैंकिङलाई सहज र सुरक्षित बनाउन आधुनिक प्रविधि' : 'Modern technology to make your banking easy and secure'; ?></p>
        </div>
    </section>

    <!-- Digital Services Overview -->
    <section class="digital-services-section">
        <div class="container">
            <div class="section-intro">
                <h2 class="section-intro-title nepali-font"><?php echo $lang === 'ne' ? 'हाम्रा डिजिटल सेवाहरू' : 'Our Digital Services'; ?></h2>
                <p class="section-intro-text"><?php echo $lang === 'ne' ? 'तपाईंको समय र प्रयास बचत गर्न डिजाइन गरिएका सेवाहरू' : 'Services designed to save your time and effort'; ?></p>
            </div>

            <div class="digital-services-grid">
                <!-- Mobile Banking -->
                <div class="digital-service-card">
                    <div class="digital-service-icon"><i class="fas fa-mobile-alt"></i></div>
                    <h3 class="digital-service-title"><?php echo $lang === 'ne' ? 'मोबाइल बैंकिङ' : 'Mobile Banking'; ?></h3>
                    <p class="digital-service-text"><?php echo $lang === 'ne' ? 'तपाईंको स्मार्टफोनबाट सबै बैंकिङ कार्यहरू गर्नुहोस्' : 'Perform all banking activities from your smartphone'; ?></p>
                    <ul class="digital-service-features">
                        <li><?php echo $lang === 'ne' ? 'ब्यालेन्स जाँच' : 'Balance check'; ?></li>
                        <li><?php echo $lang === 'ne' ? 'पैसा ट्रान्सफर' : 'Money transfer'; ?></li>
                        <li><?php echo $lang === 'ne' ? 'बिल भुक्तानी' : 'Bill payment'; ?></li>
                        <li><?php echo $lang === 'ne' ? 'मिनी स्टेटमेन्ट' : 'Mini statement'; ?></li>
                    </ul>
                </div>

                <!-- Online Banking -->
                <div class="digital-service-card">
                    <div class="digital-service-icon"><i class="fas fa-laptop"></i></div>
                    <h3 class="digital-service-title"><?php echo $lang === 'ne' ? 'अनलाइन बैंकिङ' : 'Online Banking'; ?></h3>
                    <p class="digital-service-text"><?php echo $lang === 'ne' ? 'कुनै पनि समयमा अनलाइन पहुँच' : 'Online access anytime'; ?></p>
                    <ul class="digital-service-features">
                        <li><?php echo $lang === 'ne' ? 'खाता व्यवस्थापन' : 'Account management'; ?></li>
                        <li><?php echo $lang === 'ne' ? 'फण्ड ट्रान्सफर' : 'Fund transfer'; ?></li>
                        <li><?php echo $lang === 'ne' ? 'लोन आवेदन' : 'Loan application'; ?></li>
                        <li><?php echo $lang === 'ne' ? 'विवरण डाउनलोड' : 'Download statements'; ?></li>
                    </ul>
                </div>

                <!-- ATM Services -->
                <div class="digital-service-card">
                    <div class="digital-service-icon"><i class="fas fa-credit-card"></i></div>
                    <h3 class="digital-service-title"><?php echo $lang === 'ne' ? 'एटीएम सेवाहरू' : 'ATM Services'; ?></h3>
                    <p class="digital-service-text"><?php echo $lang === 'ne' ? '२४/७ नगद निकासी र जम्मा' : '24/7 cash withdrawal and deposit'; ?></p>
                    <ul class="digital-service-features">
                        <li><?php echo $lang === 'ne' ? 'नगद निकासी' : 'Cash withdrawal'; ?></li>
                        <li><?php echo $lang === 'ne' ? 'नगद जम्मा' : 'Cash deposit'; ?></li>
                        <li><?php echo $lang === 'ne' ? 'ब्यालेन्स जाँच' : 'Balance inquiry'; ?></li>
                        <li><?php echo $lang === 'ne' ? 'पिन परिवर्तन' : 'PIN change'; ?></li>
                    </ul>
                </div>

                <!-- USSD Banking -->
                <div class="digital-service-card">
                    <div class="digital-service-icon"><i class="fas fa-phone"></i></div>
                    <h3 class="digital-service-title"><?php echo $lang === 'ne' ? 'यूएसएसडी बैंकिङ' : 'USSD Banking'; ?></h3>
                    <p class="digital-service-text"><?php echo $lang === 'ne' ? 'फोनबाट स्टार (*) कोड प्रयोग गरी बैंकिङ' : 'Banking using star (*) code from phone'; ?></p>
                    <ul class="digital-service-features">
                        <li><?php echo $lang === 'ne' ? 'ब्यालेन्स जाँच' : 'Balance check'; ?></li>
                        <li><?php echo $lang === 'ne' ? 'मिनी स्टेटमेन्ट' : 'Mini statement'; ?></li>
                        <li><?php echo $lang === 'ne' ? 'पैसा ट्रान्सफर' : 'Money transfer'; ?></li>
                        <li><?php echo $lang === 'ne' ? 'सेवा शुल्क जाँच' : 'Service charge inquiry'; ?></li>
                    </ul>
                </div>

                <!-- QR Payment -->
                <div class="digital-service-card">
                    <div class="digital-service-icon"><i class="fas fa-mobile-alt"></i></div>
                    <h3 class="digital-service-title"><?php echo $lang === 'ne' ? 'क्यूआर भुक्तानी' : 'QR Payment'; ?></h3>
                    <p class="digital-service-text"><?php echo $lang === 'ne' ? 'क्यूआर कोड स्क्यान गरी तुरुन्त भुक्तानी' : 'Instant payment by scanning QR code'; ?></p>
                    <ul class="digital-service-features">
                        <li><?php echo $lang === 'ne' ? 'मर्चेन्ट भुक्तानी' : 'Merchant payment'; ?></li>
                        <li><?php echo $lang === 'ne' ? 'बिल भुक्तानी' : 'Bill payment'; ?></li>
                        <li><?php echo $lang === 'ne' ? 'पिएसपी ट्रान्सफर' : 'PSP transfer'; ?></li>
                        <li><?php echo $lang === 'ne' ? 'सुरक्षित र छिटो' : 'Secure and fast'; ?></li>
                    </ul>
                </div>

                <!-- E-Wallet -->
                <div class="digital-service-card">
                    <div class="digital-service-icon"><i class="fas fa-wallet"></i></div>
                    <h3 class="digital-service-title"><?php echo $lang === 'ne' ? 'ई-वालेट' : 'E-Wallet'; ?></h3>
                    <p class="digital-service-text"><?php echo $lang === 'ne' ? 'डिजिटल वालेटमा पैसा स्टोर गरी प्रयोग गर्नुहोस्' : 'Store and use money in digital wallet'; ?></p>
                    <ul class="digital-service-features">
                        <li><?php echo $lang === 'ne' ? 'पैसा लोड' : 'Load money'; ?></li>
                        <li><?php echo $lang === 'ne' ? 'पैसा ट्रान्सफर' : 'Money transfer'; ?></li>
                        <li><?php echo $lang === 'ne' ? 'भुक्तानी गर्नुहोस्' : 'Make payments'; ?></li>
                        <li><?php echo $lang === 'ne' ? 'क्यासब्याक' : 'Cashback'; ?></li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Security Features -->
    <section class="security-section">
        <div class="container">
            <h2 class="section-intro-title nepali-font"><?php echo $lang === 'ne' ? 'सुरक्षा विशेषताहरू' : 'Security Features'; ?></h2>
            <div class="security-grid">
                <div class="security-item">
                    <div class="security-icon"><i class="fas fa-lock"></i></div>
                    <h4 class="security-title"><?php echo $lang === 'ne' ? 'दोहोरो प्रमाणीकरण' : 'Two-Factor Authentication'; ?></h4>
                    <p class="security-text"><?php echo $lang === 'ne' ? 'अतिरिक्त सुरक्षा लागि OTP प्रयोग' : 'OTP for additional security'; ?></p>
                </div>
                <div class="security-item">
                    <div class="security-icon"><i class="fas fa-shield-alt"></i></div>
                    <h4 class="security-title"><?php echo $lang === 'ne' ? 'एनक्रिप्शन' : 'Encryption'; ?></h4>
                    <p class="security-text"><?php echo $lang === 'ne' ? 'डेटा ट्रान्समिशन सुरक्षित' : 'Secure data transmission'; ?></p>
                </div>
                <div class="security-item">
                    <div class="security-icon"><i class="fas fa-eye"></i></div>
                    <h4 class="security-title"><?php echo $lang === 'ne' ? 'निगरानी' : 'Monitoring'; ?></h4>
                    <p class="security-text"><?php echo $lang === 'ne' ? 'संदिग्ध गतिविधि ट्र्याकिङ' : 'Suspicious activity tracking'; ?></p>
                </div>
                <div class="security-item">
                    <div class="security-icon"><i class="fas fa-fingerprint"></i></div>
                    <h4 class="security-title"><?php echo $lang === 'ne' ? 'बायोमेट्रिक्स' : 'Biometrics'; ?></h4>
                    <p class="security-text"><?php echo $lang === 'ne' ? 'फिंगरप्रिन्ट र फेस आइडी' : 'Fingerprint and face ID'; ?></p>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="cta-section">
        <div class="container">
            <h2 class="cta-title nepali-font"><?php echo $lang === 'ne' ? 'डिजिटल बैंकिङ सुरु गर्नुहोस्' : 'Start Digital Banking'; ?></h2>
            <p class="cta-text"><?php echo $lang === 'ne' ? 'हाम्रो डिजिटल सेवाहरूको लाभ उठाउन आजै सदस्य बन्नुहोस्' : 'Become a member today to benefit from our digital services'; ?></p>
            <a href="membership.php?lang=<?php echo $lang; ?>" class="cta-btn"><?php echo $lang === 'ne' ? 'सदस्य बन्नुहोस्' : 'Become a Member'; ?></a>
        </div>
    </section>

<?php include 'footer.php'; ?>