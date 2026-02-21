<?php include 'functions.php'; ?>

<?php include 'header.php'; ?>
<link rel="stylesheet" href="css/vision.css">

    <!-- Page Header -->
    <section class="vision-header">
        <div class="container">
            <h1 class="vision-header-title"><?php echo $lang === 'ne' ? 'हाम्रो दृष्टिकोण' : 'Our Vision'; ?></h1>
            <p class="vision-header-desc"><?php echo $lang === 'ne' ? 'हाम्रो भविष्यको लक्ष्य र उद्देश्यहरू' : 'Our future goals and objectives'; ?></p>
        </div>
    </section>

    <!-- Vision Statement -->
    <section class="vision-statement-section">
        <div class="container">
            <div class="vision-content-wrapper">
                <div class="vision-icon-main"><i class="fas fa-eye"></i></div>
                <h2 class="vision-title"><?php echo $lang === 'ne' ? 'दृष्टिकोण कथन' : 'Vision Statement'; ?></h2>
                <p class="vision-quote">"<?php echo get_content('about', 'vision', $lang); ?>"</p>
            </div>
        </div>
    </section>

    <!-- Vision Components -->
    <section class="vision-components-section">
        <div class="container">
            <h2 class="section-title-center"><?php echo $lang === 'ne' ? 'दृष्टिकोणका मुख्य घटकहरू' : 'Key Components of Our Vision'; ?></h2>
            <div class="vision-component-grid">
                <!-- Financial Inclusion -->
                <div class="vision-card">
                    <div class="vision-card-icon"><i class="fas fa-piggy-bank"></i></div>
                    <h3 class="vision-card-title"><?php echo $lang === 'ne' ? 'आर्थिक समावेशीकरण' : 'Financial Inclusion'; ?></h3>
                    <p class="vision-card-text"><?php echo $lang === 'ne' ? 'सबै सदस्यहरूका लागि पहुँचयोग्य र समावेशी वित्तीय सेवाहरू प्रदान गर्ने।' : 'Providing accessible and inclusive financial services for all members.'; ?></p>
                </div>

                <!-- Community Development -->
                <div class="vision-card">
                    <div class="vision-card-icon"><i class="fas fa-city"></i></div>
                    <h3 class="vision-card-title"><?php echo $lang === 'ne' ? 'समुदाय विकास' : 'Community Development'; ?></h3>
                    <p class="vision-card-text"><?php echo $lang === 'ne' ? 'स्थानीय समुदायको समग्र विकासमा योगदान गर्ने।' : 'Contributing to the overall development of the local community.'; ?></p>
                </div>

                <!-- Sustainable Growth -->
                <div class="vision-card">
                    <div class="vision-card-icon"><i class="fas fa-seedling"></i></div>
                    <h3 class="vision-card-title"><?php echo $lang === 'ne' ? 'दिगो वृद्धि' : 'Sustainable Growth'; ?></h3>
                    <p class="vision-card-text"><?php echo $lang === 'ne' ? 'दीर्घकालीन आर्थिक स्थिरता सुनिश्चित गर्ने।' : 'Ensuring long-term economic stability.'; ?></p>
                </div>

                <!-- Innovation -->
                <div class="vision-card">
                    <div class="vision-card-icon"><i class="fas fa-lightbulb"></i></div>
                    <h3 class="vision-card-title"><?php echo $lang === 'ne' ? 'नवप्रवर्तन' : 'Innovation'; ?></h3>
                    <p class="vision-card-text"><?php echo $lang === 'ne' ? 'आधुनिक प्रविधि र सेवाहरू अपनाउने।' : 'Adopting modern technology and services.'; ?></p>
                </div>
            </div>
        </div>
    </section>

    <!-- Future Goals -->
    <section class="future-goals-section">
        <div class="container">
            <h2 class="section-title-center"><?php echo $lang === 'ne' ? 'भविष्यका लक्ष्यहरू' : 'Future Goals'; ?></h2>
            <div class="goals-wrapper">
                <div class="goals-grid">
                    <div class="goal-card">
                        <h4 class="goal-title"><?php echo $lang === 'ne' ? '२०३० सम्म' : 'By 2030'; ?></h4>
                        <p class="goal-desc"><?php echo $lang === 'ne' ? '१०,०००+ सक्रिय सदस्यहरू' : '10,000+ active members'; ?></p>
                    </div>
                    <div class="goal-card">
                        <h4 class="goal-title"><?php echo $lang === 'ne' ? '२०३५ सम्म' : 'By 2035'; ?></h4>
                        <p class="goal-desc"><?php echo $lang === 'ne' ? 'पूर्ण डिजिटल बैंकिङ' : 'Complete digital banking'; ?></p>
                    </div>
                    <div class="goal-card">
                        <h4 class="goal-title"><?php echo $lang === 'ne' ? '२०४० सम्म' : 'By 2040'; ?></h4>
                        <p class="goal-desc"><?php echo $lang === 'ne' ? 'क्षेत्रीय विस्तार' : 'Regional expansion'; ?></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php include 'footer.php'; ?>