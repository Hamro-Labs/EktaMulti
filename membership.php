<?php include 'functions.php'; ?>
<?php include 'header.php'; ?>
<link rel="stylesheet" href="css/membership.css">

    <!-- Page Header -->
    <section class="membership-header">
        <div class="container">
            <h1 class="membership-header-title nepali-font"><?php echo get_content('membership', 'title', $lang); ?></h1>
            <p class="membership-header-desc"><?php echo $lang === 'ne' ? 'हाम्रो सहकारीको सदस्य बन्नका लाभहरू र प्रक्रिया' : 'Benefits and process of becoming a member of our cooperative'; ?></p>
        </div>
    </section>

    <!-- Benefits Section -->
    <section class="benefits-section">
        <div class="container">
            <h2 class="benefits-title nepali-font"><?php echo get_content('membership', 'benefits_title', $lang); ?></h2>
            <div class="benefits-grid">
                <div class="benefit-card">
                    <div class="benefit-icon"><i class="fas fa-piggy-bank"></i></div>
                    <h3 class="benefit-card-title"><?php echo get_content('membership', 'benefit1', $lang); ?></h3>
                    <p class="benefit-card-text"><?php echo $lang === 'ne' ? 'हाम्रा बचत योजनाहरूमा प्रतिस्पर्धी ब्याज दरहरू' : 'Competitive interest rates on our savings plans'; ?></p>
                </div>
                <div class="benefit-card">
                    <div class="benefit-icon"><i class="fas fa-gift"></i></div>
                    <h3 class="benefit-card-title"><?php echo get_content('membership', 'benefit2', $lang); ?></h3>
                    <p class="benefit-card-text"><?php echo $lang === 'ne' ? 'वार्षिक लाभांश वितरण र बोनसहरू' : 'Annual dividend distribution and bonuses'; ?></p>
                </div>
                <div class="benefit-card">
                    <div class="benefit-icon"><i class="fas fa-hospital"></i></div>
                    <h3 class="benefit-card-title"><?php echo get_content('membership', 'benefit3', $lang); ?></h3>
                    <p class="benefit-card-text"><?php echo $lang === 'ne' ? 'स्वास्थ्य बीमा र चिकित्सा सहायता' : 'Health insurance and medical assistance'; ?></p>
                </div>
                <div class="benefit-card">
                    <div class="benefit-icon"><i class="fas fa-graduation-cap"></i></div>
                    <h3 class="benefit-card-title"><?php echo get_content('membership', 'benefit4', $lang); ?></h3>
                    <p class="benefit-card-text"><?php echo $lang === 'ne' ? 'शैक्षिक छात्रवृत्ति र अनुदानहरू' : 'Educational scholarships and grants'; ?></p>
                </div>
                <div class="benefit-card">
                    <div class="benefit-icon"><i class="fas fa-book"></i></div>
                    <h3 class="benefit-card-title"><?php echo get_content('membership', 'benefit5', $lang); ?></h3>
                    <p class="benefit-card-text"><?php echo $lang === 'ne' ? 'वित्तीय शिक्षा र सीप विकास कार्यक्रमहरू' : 'Financial education and skill development programs'; ?></p>
                </div>
                <div class="benefit-card">
                    <div class="benefit-icon"><i class="fas fa-bolt"></i></div>
                    <h3 class="benefit-card-title"><?php echo get_content('membership', 'benefit6', $lang); ?></h3>
                    <p class="benefit-card-text"><?php echo $lang === 'ne' ? 'छिटो र सहज ऋण स्वीकृति प्रक्रिया' : 'Fast and easy loan approval process'; ?></p>
                </div>
            </div>
        </div>
    </section>

    <!-- How to Join Section -->
    <section class="join-section">
        <div class="container">
            <h2 class="join-title nepali-font"><?php echo get_content('membership', 'how_to_join_title', $lang); ?></h2>
            <div class="join-steps-container">
                <div class="join-steps-list">
                    <div class="join-step-item">
                        <div class="join-step-number">1</div>
                        <div>
                            <h3 class="join-step-title"><?php echo get_content('membership', 'step1', $lang); ?></h3>
                            <p class="join-step-text"><?php echo $lang === 'ne' ? 'हाम्रो कार्यालयमा आएर सदस्यता फारम भर्नुहोस्' : 'Visit our office and fill the membership form'; ?></p>
                        </div>
                    </div>
                    <div class="join-step-item">
                        <div class="join-step-number">2</div>
                        <div>
                            <h3 class="join-step-title"><?php echo get_content('membership', 'step2', $lang); ?></h3>
                            <p class="join-step-text"><?php echo $lang === 'ne' ? 'न्यूनतम शेयर रकम जम्मा गर्नुहोस्' : 'Deposit the minimum share amount'; ?></p>
                        </div>
                    </div>
                    <div class="join-step-item">
                        <div class="join-step-number">3</div>
                        <div>
                            <h3 class="join-step-title"><?php echo get_content('membership', 'step3', $lang); ?></h3>
                            <p class="join-step-text"><?php echo $lang === 'ne' ? 'कार्यसमिति द्वारा आवेदनको समीक्षा र स्वीकृति' : 'Review and approval of application by the executive committee'; ?></p>
                        </div>
                    </div>
                    <div class="join-step-item">
                        <div class="join-step-number">4</div>
                        <div>
                            <h3 class="join-step-title"><?php echo get_content('membership', 'step4', $lang); ?></h3>
                            <p class="join-step-text"><?php echo $lang === 'ne' ? 'सदस्यता प्रमाणपत्र प्राप्त गरी सबै सेवाहरूको उपयोग गर्न सुरु गर्नुहोस्' : 'Receive membership certificate and start using all services'; ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Required Documents -->
    <section class="documents-section">
        <div class="container">
            <h2 class="documents-title nepali-font"><?php echo get_content('membership', 'documents_title', $lang); ?></h2>
            <div class="documents-grid-wrapper">
                <div class="documents-grid">
                    <div class="doc-card">
                        <div class="doc-icon"><i class="fas fa-clipboard"></i></div>
                        <div class="doc-label"><?php echo get_content('membership', 'doc1', $lang); ?></div>
                    </div>
                    <div class="doc-card">
                        <div class="doc-icon"><i class="fas fa-camera"></i></div>
                        <div class="doc-label"><?php echo get_content('membership', 'doc2', $lang); ?></div>
                    </div>
                    <div class="doc-card">
                        <div class="doc-icon"><i class="fas fa-piggy-bank"></i></div>
                        <div class="doc-label"><?php echo get_content('membership', 'doc3', $lang); ?></div>
                    </div>
                    <div class="doc-card">
                        <div class="doc-icon"><i class="fas fa-file-alt"></i></div>
                        <div class="doc-label"><?php echo get_content('membership', 'doc4', $lang); ?></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php include 'footer.php'; ?>
