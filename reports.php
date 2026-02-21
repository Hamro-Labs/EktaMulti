<?php include 'functions.php'; ?>
<?php include 'header.php'; ?>
<link rel="stylesheet" href="css/reports.css">

    <!-- Page Header -->
    <section class="reports-header">
        <div class="container">
            <h1 class="reports-header-title nepali-font"><?php echo $lang === 'ne' ? 'प्रतिवेदनहरू' : 'Reports'; ?></h1>
            <p class="reports-header-desc"><?php echo $lang === 'ne' ? 'हाम्रो वित्तीय प्रदर्शन र गतिविधिहरूका प्रतिवेदनहरू' : 'Reports on our financial performance and activities'; ?></p>
        </div>
    </section>

    <!-- Reports Overview -->
    <section class="reports-grid-section">
        <div class="container">
            <div class="section-intro">
                <h2 class="section-intro-title nepali-font"><?php echo $lang === 'ne' ? 'उपलब्ध प्रतिवेदनहरू' : 'Available Reports'; ?></h2>
                <p class="section-intro-text"><?php echo $lang === 'ne' ? 'हाम्रो पारदर्शिता र जवाफदेहिताका लागि नियमित रूपमा प्रकाशित प्रतिवेदनहरू' : 'Reports published regularly for our transparency and accountability'; ?></p>
            </div>

            <div class="reports-grid">
                <!-- Annual Report -->
                <div class="report-card">
                    <div class="report-card-icon"><i class="fas fa-chart-bar"></i></div>
                    <h3 class="report-card-title"><?php echo $lang === 'ne' ? 'वार्षिक प्रतिवेदन' : 'Annual Report'; ?></h3>
                    <p class="report-card-text"><?php echo $lang === 'ne' ? 'हाम्रो वार्षिक वित्तीय प्रदर्शन र गतिविधिहरूको समीक्षा' : 'Review of our annual financial performance and activities'; ?></p>
                    <div class="report-actions">
                        <a href="#" class="btn-report-primary"><?php echo $lang === 'ne' ? '२०८० आर्थिक वर्ष' : 'FY 2080'; ?></a>
                        <a href="#" class="btn-report-secondary"><?php echo $lang === 'ne' ? '२०७९ आर्थिक वर्ष' : 'FY 2079'; ?></a>
                    </div>
                </div>

                <!-- Financial Statements -->
                <div class="report-card">
                    <div class="report-card-icon"><i class="fas fa-piggy-bank"></i></div>
                    <h3 class="report-card-title"><?php echo $lang === 'ne' ? 'वित्तीय विवरण' : 'Financial Statements'; ?></h3>
                    <p class="report-card-text"><?php echo $lang === 'ne' ? 'ब्यालेन्स सिट, नाफा नोक्सान र नगद प्रवाह विवरण' : 'Balance sheet, profit loss and cash flow statements'; ?></p>
                    <div class="report-actions">
                        <a href="#" class="btn-report-primary"><?php echo $lang === 'ne' ? 'चौथाई प्रतिवेदन' : 'Quarterly Report'; ?></a>
                        <a href="#" class="btn-report-secondary"><?php echo $lang === 'ne' ? 'मासिक सारांश' : 'Monthly Summary'; ?></a>
                    </div>
                </div>

                <!-- Audit Report -->
                <div class="report-card">
                    <div class="report-card-icon"><i class="fas fa-search"></i></div>
                    <h3 class="report-card-title"><?php echo $lang === 'ne' ? 'अडिट प्रतिवेदन' : 'Audit Report'; ?></h3>
                    <p class="report-card-text"><?php echo $lang === 'ne' ? 'स्वतन्त्र अडिटरद्वारा गरिएको लेखापरीक्षण प्रतिवेदन' : 'Independent audit report by certified auditors'; ?></p>
                    <div class="report-actions">
                        <a href="#" class="btn-report-primary"><?php echo $lang === 'ne' ? 'बाह्य अडिट' : 'External Audit'; ?></a>
                        <a href="#" class="btn-report-secondary"><?php echo $lang === 'ne' ? 'आन्तरिक अडिट' : 'Internal Audit'; ?></a>
                    </div>
                </div>

                <!-- Performance Report -->
                <div class="report-card">
                    <div class="report-card-icon"><i class="fas fa-chart-line"></i></div>
                    <h3 class="report-card-title"><?php echo $lang === 'ne' ? 'प्रदर्शन प्रतिवेदन' : 'Performance Report'; ?></h3>
                    <p class="report-card-text"><?php echo $lang === 'ne' ? 'हाम्रो लक्ष्यहरूको प्रगति र उपलब्धिहरूको मूल्यांकन' : 'Evaluation of our goals progress and achievements'; ?></p>
                    <div class="report-actions">
                        <a href="#" class="btn-report-primary"><?php echo $lang === 'ne' ? 'वार्षिक मूल्यांकन' : 'Annual Evaluation'; ?></a>
                        <a href="#" class="btn-report-secondary"><?php echo $lang === 'ne' ? 'प्रगति प्रतिवेदन' : 'Progress Report'; ?></a>
                    </div>
                </div>

                <!-- Social Impact Report -->
                <div class="report-card">
                    <div class="report-card-icon"><i class="fas fa-globe"></i></div>
                    <h3 class="report-card-title"><?php echo $lang === 'ne' ? 'सामाजिक प्रभाव प्रतिवेदन' : 'Social Impact Report'; ?></h3>
                    <p class="report-card-text"><?php echo $lang === 'ne' ? 'समुदायमा हाम्रो योगदान र सामाजिक उत्तरदायित्व' : 'Our contribution to community and social responsibility'; ?></p>
                    <div class="report-actions">
                        <a href="#" class="btn-report-primary"><?php echo $lang === 'ne' ? 'समुदाय विकास' : 'Community Development'; ?></a>
                        <a href="#" class="btn-report-secondary"><?php echo $lang === 'ne' ? 'वातावरण संरक्षण' : 'Environmental Protection'; ?></a>
                    </div>
                </div>

                <!-- Regulatory Reports -->
                <div class="report-card">
                    <div class="report-card-icon"><i class="fas fa-clipboard"></i></div>
                    <h3 class="report-card-title"><?php echo $lang === 'ne' ? 'नियामक प्रतिवेदन' : 'Regulatory Reports'; ?></h3>
                    <p class="report-card-text"><?php echo $lang === 'ne' ? 'नेपाल राष्ट्र बैंक र सहकारी विभागलाई पेश गरिएका प्रतिवेदनहरू' : 'Reports submitted to Nepal Rastra Bank and Cooperative Department'; ?></p>
                    <div class="report-actions">
                        <a href="#" class="btn-report-primary"><?php echo $lang === 'ne' ? 'नियामक अनुपालन' : 'Regulatory Compliance'; ?></a>
                        <a href="#" class="btn-report-secondary"><?php echo $lang === 'ne' ? 'तथ्यांक प्रतिवेदन' : 'Statistical Report'; ?></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Key Statistics -->
    <section class="stats-section">
        <div class="container">
            <h2 class="section-intro-title nepali-font"><?php echo $lang === 'ne' ? 'मुख्य तथ्यांकहरू' : 'Key Statistics'; ?></h2>
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-value">10,000+</div>
                    <div class="stat-label"><?php echo $lang === 'ne' ? 'सक्रिय सदस्यहरू' : 'Active Members'; ?></div>
                </div>
                <div class="stat-item">
                    <div class="stat-value">रु. 500M+</div>
                    <div class="stat-label"><?php echo $lang === 'ne' ? 'कुल बचत' : 'Total Savings'; ?></div>
                </div>
                <div class="stat-item">
                    <div class="stat-value">रु. 200M+</div>
                    <div class="stat-label"><?php echo $lang === 'ne' ? 'कुल ऋण वितरण' : 'Total Loan Disbursement'; ?></div>
                </div>
                <div class="stat-item">
                    <div class="stat-value">24</div>
                    <div class="stat-label"><?php echo $lang === 'ne' ? 'सेवा वर्ष' : 'Years of Service'; ?></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Download Instructions -->
    <section class="download-info-section">
        <div class="container">
            <h2 class="download-info-title nepali-font"><?php echo $lang === 'ne' ? 'प्रतिवेदनहरू डाउनलोड गर्नुहोस्' : 'Download Reports'; ?></h2>
            <p class="download-info-text"><?php echo $lang === 'ne' ? 'सदस्यहरूका लागि सबै प्रतिवेदनहरू निःशुल्क उपलब्ध छन्' : 'All reports are available free of charge for members'; ?></p>
            <div class="download-box">
                <h4 class="download-box-title nepali-font"><?php echo $lang === 'ne' ? 'डाउनलोड गर्न:' : 'To Download:'; ?></h4>
                <p><?php echo $lang === 'ne' ? 'माथिका लिंकहरूमा क्लिक गर्नुहोस् र PDF ढाँचा डाउनलोड गर्नुहोस्' : 'Click on the links above and download in PDF format'; ?></p>
            </div>
        </div>
    </section>

<?php include 'footer.php'; ?>