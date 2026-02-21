<?php include 'functions.php'; ?>
<?php include 'header.php'; ?>
<link rel="stylesheet" href="css/offers.css">

<!-- Hero Section with Crop Effect -->
<section class="offers-hero">
    <div class="offers-hero-content container">
        <h1 class="offers-hero-title nepali-font">
            <?php echo $lang === 'ne' ? 'विशेष बचत उपहार र योजनाहरू' : 'Special Savings Offers & Schemes'; ?>
        </h1>
        <p class="offers-hero-subtitle">
            <?php echo $lang === 'ne' ? 'तपाईंको समृद्धिको लागि हाम्रा विशेष मासिक बचत योजनाहरू' : 'Exclusive monthly savings schemes designed for your financial growth and prosperity.'; ?>
        </p>
        <a href="#schemes" class="join-btn hero-btn-primary">
            <?php echo $lang === 'ne' ? 'योजनाहरू हेर्नुहोस्' : 'View Schemes'; ?>
        </a>
    </div>
    <div class="hero-crop-overlay"></div>
</section>

<section class="scheme-section" id="schemes">
    <div class="container">
        
        <!-- Scheme 1: 60 Month Saving Scheme -->
        <div class="scheme-container">
            <div class="scheme-header">
                <div class="scheme-icon"><i class="bi bi-graph-up-arrow"></i></div>
                <h2 class="scheme-title nepali-font">
                    <?php echo $lang === 'ne' ? 'धनबर्षा मासिक बचत खाता योजना (६० महिना)' : 'Dhanbarsha Monthly Saving Scheme (60 Months)'; ?>
                    <span class="badge bg-success ms-2" style="font-size: 0.5em; vertical-align: middle;">१०%</span>
                </h2>
            </div>
            
            <div class="custom-table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th><?php echo $lang === 'ne' ? 'मासिक किस्ता' : 'Monthly Installment'; ?> (Rs.)</th>
                            <th><?php echo $lang === 'ne' ? 'जम्मा बचत' : 'Total Savings'; ?> (Rs.)</th>
                            <th><?php echo $lang === 'ne' ? 'एकमुष्ट भुक्तानी' : 'Lump Sum Payment'; ?> (Rs.)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>५००</td>
                            <td>३०,०००</td>
                            <td class="amount-nepali">३८,५००/-</td>
                        </tr>
                        <tr>
                            <td>१,०००</td>
                            <td>६०,०००</td>
                            <td class="amount-nepali">७७,०००/-</td>
                        </tr>
                        <tr>
                            <td>२,०००</td>
                            <td>१,२०,०००</td>
                            <td class="amount-nepali">१,५४,०००/-</td>
                        </tr>
                        <tr>
                            <td>३,०००</td>
                            <td>१,८०,०००</td>
                            <td class="amount-nepali">२,३१,०००/-</td>
                        </tr>
                        <tr>
                            <td>४,०००</td>
                            <td>२,४०,०००</td>
                            <td class="amount-nepali">३,०८,०००/-</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="terms-box">
                <h4 class="terms-title"><i class="bi bi-info-circle-fill"></i> <?php echo $lang === 'ne' ? 'शर्तहरु लागू हुनेछ' : 'Terms & Conditions Apply'; ?></h4>
                <ul class="terms-list nepali-font">
                    <li><i class="bi bi-check2-circle"></i> <?php echo $lang === 'ne' ? 'यस बचत योजनाको अवधि ६० महिनाको हुनेछ।' : 'The duration of this saving scheme is 60 months.'; ?></li>
                    <li><i class="bi bi-check2-circle"></i> <?php echo $lang === 'ne' ? 'यसमा मासिक रुपमा नियमित रकम जम्मा गर्नुपर्नेछ।' : 'Regular monthly deposits are mandatory.'; ?></li>
                    <li><i class="bi bi-check2-circle"></i> <?php echo $lang === 'ne' ? 'बचत खातामा समय अवधि पुरा भएपछि एकमुष्ट रकम भुक्तानी दिइनेछ।' : 'Lump sum payment will be made after completion of the term.'; ?></li>
                    <li><i class="bi bi-check2-circle"></i> <?php echo $lang === 'ne' ? 'यो खाता समय अवधि अगाडी भुक्तानी तथा बन्द हुनेछैन।' : 'Account cannot be closed or withdrawn before the completion of the term.'; ?></li>
                    <li><i class="bi bi-check2-circle"></i> <?php echo $lang === 'ne' ? 'किस्ता नियमित नभएमा भुक्तानी समय थप गरिनेछ।' : 'Payment period will be extended if installments are not regular.'; ?></li>
                    <li><i class="bi bi-check2-circle"></i> <?php echo $lang === 'ne' ? 'न्युनतम शेयर संख्या : १ कित्ता' : 'Minimum share requirement: 1 unit.'; ?></li>
                </ul>
            </div>
        </div>

        <!-- Scheme 2: 110 Month Double Saving Scheme -->
        <div class="scheme-container" style="border-top: 5px solid #e74c3c;">
            <div class="scheme-header">
                <div class="scheme-icon" style="color: #e74c3c;"><i class="bi bi-star-fill"></i></div>
                <h2 class="scheme-title nepali-font">
                    <?php echo $lang === 'ne' ? 'श्रमजीवी सुनौलो डबल मासिक बचत खाता (११० महिना)' : 'Shramjewi Sunalo Double Monthly Saving (110 Months)'; ?>
                    <span class="badge bg-danger ms-2" style="font-size: 0.5em; vertical-align: middle;">१३%</span>
                </h2>
            </div>
            
            <div class="custom-table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th style="background: #e74c3c;"><?php echo $lang === 'ne' ? 'मासिक किस्ता' : 'Monthly Installment'; ?> (Rs.)</th>
                            <th style="background: #e74c3c;"><?php echo $lang === 'ne' ? 'जम्मा बचत' : 'Total Savings'; ?> (Rs.)</th>
                            <th style="background: #e74c3c;"><?php echo $lang === 'ne' ? 'एकमुष्ट भुक्तानी' : 'Lump Sum Payment'; ?> (Rs.)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>५००</td>
                            <td>५५,०००</td>
                            <td class="amount-nepali" style="color: #e74c3c;">१,००,०००/-</td>
                        </tr>
                        <tr>
                            <td>१,०००</td>
                            <td>१,१०,०००</td>
                            <td class="amount-nepali" style="color: #e74c3c;">२,००,०००/-</td>
                        </tr>
                        <tr>
                            <td>२,०००</td>
                            <td>२,२०,०००</td>
                            <td class="amount-nepali" style="color: #e74c3c;">४,००,०००/-</td>
                        </tr>
                        <tr>
                            <td>३,०००</td>
                            <td>३,३०,०००</td>
                            <td class="amount-nepali" style="color: #e74c3c;">६,००,०००/-</td>
                        </tr>
                        <tr>
                            <td>४,०००</td>
                            <td>४,४०,०००</td>
                            <td class="amount-nepali" style="color: #e74c3c;">८,००,०००/-</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="terms-box" style="border-left-color: #e74c3c; background: #fff5f5;">
                <h4 class="terms-title" style="color: #c0392b;"><i class="bi bi-info-circle-fill"></i> <?php echo $lang === 'ne' ? 'शर्तहरु लागू हुनेछ' : 'Terms & Conditions Apply'; ?></h4>
                <ul class="terms-list nepali-font">
                    <li><i class="bi bi-check2-circle" style="color: #e74c3c;"></i> <?php echo $lang === 'ne' ? 'यस बचत योजनाको अवधि ११० महिनाको हुनेछ।' : 'The duration of this saving scheme is 110 months.'; ?></li>
                    <li><i class="bi bi-check2-circle" style="color: #e74c3c;"></i> <?php echo $lang === 'ne' ? 'यसमा मासिक रुपमा नियमित रकम जम्मा गर्नुपर्नेछ।' : 'Regular monthly deposits are mandatory.'; ?></li>
                    <li><i class="bi bi-check2-circle" style="color: #e74c3c;"></i> <?php echo $lang === 'ne' ? 'अवधि पुगेपछि जम्मा रकमको डबल थप सहित भुक्तानी दिइनेछ।' : 'Double of total savings will be paid after completion of the term.'; ?></li>
                    <li><i class="bi bi-check2-circle" style="color: #e74c3c;"></i> <?php echo $lang === 'ne' ? 'न्युनतम शेयर संख्या : १ कित्ता' : 'Minimum share requirement: 1 unit.'; ?></li>
                </ul>
            </div>
        </div>

    </div>
</section>

<!-- Bottom CTA / Service Link -->
<section class="cta-section py-5" style="background: white;">
    <div class="container text-center">
        <h2 class="nepali-font mb-4"><?php echo $lang === 'ne' ? 'अरु थप सेवाहरू आवश्यक छ?' : 'Need More Information?'; ?></h2>
        <div class="d-flex justify-content-center gap-3">
            <a href="services.php?lang=<?php echo $lang; ?>" class="hero-btn-secondary">
                <i class="bi bi-gear-fill"></i> <?php echo $lang === 'ne' ? 'हाम्रा सबै सेवाहरू' : 'All Our Services'; ?>
            </a>
            <a href="contact.php?lang=<?php echo $lang; ?>" class="join-btn hero-btn-primary">
                <i class="bi bi-telephone-fill"></i> <?php echo $lang === 'ne' ? 'सम्पर्क गर्नुहोस्' : 'Contact Us'; ?>
            </a>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
