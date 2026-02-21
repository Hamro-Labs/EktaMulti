<!DOCTYPE html>
<?php
// Determine path prefix for assets/links based on current directory depth
$in_tools = basename(dirname($_SERVER['PHP_SELF'])) == 'tools';
$path_prefix = $in_tools ? '../' : '';
?>
<html lang="<?php echo $lang; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
<?php
    // SEO & PWA Logic
    $page_name = ucfirst(str_replace('.php', '', $current_page));
    $org_name = get_setting('org_name_' . $lang);
    $tagline = get_setting('tagline_' . $lang);
    
    // Page specific titles and descriptions for better ranking
    $seo_titles = [
        'index' => $lang === 'ne' ? "सर्बोत्कृष्ट सहकारी सेवा - $org_name" : "Best Cooperative Service in Bara - $org_name",
        'about' => $lang === 'ne' ? "हाम्रो बारेमा - $org_name" : "About Us - Introduction & Journey - $org_name",
        'services' => $lang === 'ne' ? "हाम्रा सेवाहरू - बचत तथा ऋण" : "Our Services - Savings & Loans - $org_name",
        'contact' => $lang === 'ne' ? "सम्पर्क ठेगाना र फोन नम्बर" : "Contact Information & Location - $org_name",
        'kyc' => $lang === 'ne' ? "अनलाइन सदस्यता फारम" : "Online Membership KYC Form - $org_name"
    ];
    
    $current_title = isset($seo_titles[str_replace('.php', '', $current_page)]) ? $seo_titles[str_replace('.php', '', $current_page)] : "$page_name - $org_name";
    
    $meta_desc = $lang === 'ne' 
        ? "$org_name: {$tagline}। प्रसौनी-५, बारामा अवस्थित विश्वसनीय सहकारी। बचत, ऋण र डिजिटल वित्तीय सेवा प्रदान गर्दछौं।" 
        : "$org_name: {$tagline}. Trusted cooperative in Prasauni-5, Bara, Nepal providing savings, loans, and digital financial services for communities.";

    $long_tail_keywords = $lang === 'ne'
        ? "सहकारी, बचत योजना, सस्तो ब्याज दरमा ऋण, प्रसौनी बारा सहकारी, वित्तीय साक्षरता, एकता सहकारी"
        : "Cooperative in Bara Nepal, best savings plans Nepal, low interest loans Bara, Prasauni cooperative, Ekta Multipurpose Cooperative, financial services Nepal";
?>
    <title><?php echo $current_title; ?></title>
    <meta name="description" content="<?php echo $meta_desc; ?>">
    <meta name="keywords" content="<?php echo $long_tail_keywords; ?>">
    <meta name="author" content="Hamro Labs">
    <meta name="robots" content="index, follow">
    <meta name="theme-color" content="#0a8d9a">
    
    <!-- PWA Essential Meta Tags -->
    <link rel="manifest" href="<?php echo $path_prefix; ?>manifest.json">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="Ekta Coop">
    
    <!-- Apple Touch Icons (Placeholders using logo.jpg) -->
    <link rel="apple-touch-icon" href="<?php echo $path_prefix; ?>uploads/logo.jpg">
    <link rel="apple-touch-icon" sizes="152x152" href="<?php echo $path_prefix; ?>uploads/logo.jpg">
    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo $path_prefix; ?>uploads/logo.jpg">
    <link rel="apple-touch-icon" sizes="167x167" href="<?php echo $path_prefix; ?>uploads/logo.jpg">
    
    <!-- Multi-language Hreflang Tags -->
    <link rel="alternate" hreflang="ne-NP" href="https://ektamultipurposecoop.com.np/<?php echo $current_page; ?>?lang=ne">
    <link rel="alternate" hreflang="en-NP" href="https://ektamultipurposecoop.com.np/<?php echo $current_page; ?>?lang=en">
    <link rel="alternate" hreflang="x-default" href="https://ektamultipurposecoop.com.np/<?php echo $current_page; ?>">

    <!-- Open Graph / Facebook -->
    <meta property="og:title" content="<?php echo $current_title; ?>">
    <meta property="og:description" content="<?php echo $meta_desc; ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://ektamultipurposecoop.com.np/<?php echo $current_page; ?>">
    <meta property="og:image" content="https://ektamultipurposecoop.com.np/uploads/logo.jpg">
    <meta property="og:site_name" content="<?php echo $org_name; ?>">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo $current_title; ?>">
    <meta name="twitter:description" content="<?php echo $meta_desc; ?>">
    <meta name="twitter:image" content="https://ektamultipurposecoop.com.np/uploads/logo.jpg">
    <meta name="twitter:site" content="@ektacoop">
    
    <link rel="canonical" href="https://ektamultipurposecoop.com.np/<?php echo $current_page; ?>">
    <link rel="shortcut icon" href="<?php echo $path_prefix; ?>uploads/logo.jpg" type="image/x-icon">
    
    <!-- WebSite Schema for Brand Searchability -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "WebSite",
      "name": "<?php echo $org_name; ?>",
      "alternateName": ["Ekta Cooperative", "Ekta Multipurpose", "एकता सहकारी"],
      "url": "https://ektamultipurposecoop.com.np/"
    }
    </script>

    <!-- Advanced Schema Markup (JSON-LD) -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "FinancialService",
      "name": "<?php echo get_setting('org_name_en'); ?>",
      "alternateName": "<?php echo get_setting('org_name_ne'); ?>",
      "description": "<?php echo $meta_desc; ?>",
      "url": "https://ektamultipurposecoop.com.np/",
      "logo": "https://ektamultipurposecoop.com.np/uploads/logo.jpg",
      "foundingDate": "2080-07-23",
      "currenciesAccepted": "NPR",
      "paymentAccepted": "Cash, Bank Transfer, Mobile Banking",
      "priceRange": "$$",
      "contactPoint": {
        "@type": "ContactPoint",
        "telephone": "<?php echo get_setting('phone'); ?>",
        "contactType": "customer service",
        "areaServed": "NP",
        "availableLanguage": ["en", "ne"]
      },
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "Prasauni-5, Prastoka",
        "addressLocality": "Bara",
        "addressRegion": "Madhesh Province",
        "addressCountry": "NP"
      },
      "geo": {
        "@type": "GeoCoordinates",
        "latitude": "27.0336",
        "longitude": "84.9789"
      },
      "openingHoursSpecification": {
        "@type": "OpeningHoursSpecification",
        "dayOfWeek": [
          "Sunday",
          "Monday",
          "Tuesday",
          "Wednesday",
          "Thursday",
          "Friday"
        ],
        "opens": "10:00",
        "closes": "17:00"
      },
      "sameAs": [
        "https://www.facebook.com/share/1KUgtFn8z3/",
        "https://hamrolabs.com"
      ]
    }
    </script>
    
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "SiteNavigationElement",
      "name": [
        "Home", "About Us", "Team", "Vision", "Savings", "Loans", "Services", "News", "Contact"
      ],
      "url": [
        "https://ektamultipurposecoop.com.np/index.php",
        "https://ektamultipurposecoop.com.np/about.php",
        "https://ektamultipurposecoop.com.np/team.php",
        "https://ektamultipurposecoop.com.np/vision.php",
        "https://ektamultipurposecoop.com.np/savings.php",
        "https://ektamultipurposecoop.com.np/loans.php",
        "https://ektamultipurposecoop.com.np/services.php",
        "https://ektamultipurposecoop.com.np/news.php",
        "https://ektamultipurposecoop.com.np/contact.php"
      ]
    }
    </script>

    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "BreadcrumbList",
      "itemListElement": [{
        "@type": "ListItem",
        "position": 1,
        "name": "<?php echo $lang === 'ne' ? 'गृहपृष्ठ' : 'Home'; ?>",
        "item": "https://ektamultipurposecoop.com.np/index.php"
      }<?php if ($current_page !== 'index.php'): ?>,{
        "@type": "ListItem",
        "position": 2,
        "name": "<?php echo $page_name; ?>",
        "item": "https://ektamultipurposecoop.com.np/<?php echo $current_page; ?>"
      }<?php endif; ?>]
    }
    </script>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" crossorigin="anonymous">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" crossorigin="anonymous">
    
    <link rel="stylesheet" href="<?php echo $path_prefix; ?>css/header.css">
    <link rel="stylesheet" href="<?php echo $path_prefix; ?>css/footer.css">
    <!-- Bootstrap JS Bundle (includes Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>


</head>
<body>
    <!-- Premium PWA Install Prompt -->
    <div id="pwa-install-prompt" class="pwa-install-prompt" style="display: none;">
        <div class="pwa-prompt-content">
            <div class="pwa-prompt-header">
                <img src="<?php echo $path_prefix; ?>uploads/logo.jpg" alt="Ekta Logo" class="pwa-prompt-logo">
                <div class="pwa-prompt-text">
                    <h5 class="mb-0"><?php echo $lang === 'ne' ? 'एकता सहकारी एप' : 'Ekta Coop App'; ?></h5>
                    <p class="mb-0 small text-muted"><?php echo $lang === 'ne' ? 'छिटो र सुरक्षित पहुँचको लागि' : 'For faster & secure access'; ?></p>
                </div>
                <button type="button" class="btn-close pwa-prompt-close" id="pwa-close-btn"></button>
            </div>
            <div class="pwa-prompt-body">
                <p class="small mb-3"><?php echo $lang === 'ne' ? 'हाम्रो आधिकारिक एप आफ्नो मोबाइलमा इन्स्टल गर्नुहोस् र सहज बैंकिङ्गको अनुभव लिनुहोस्।' : 'Install our official app on your device for a seamless banking experience anytime, anywhere.'; ?></p>
                <div class="d-grid">
                    <button id="pwa-install-btn" class="btn btn-pwa-install">
                        <i class="bi bi-cloud-arrow-down-fill me-2"></i> <?php echo $lang === 'ne' ? 'एप इन्स्टल गर्नुहोस्' : 'Install App Now'; ?>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Bar -->
    <div class="top-bar">
        <div class="container">
            <div class="top-bar-content">
                <div class="top-bar-left">
                    <div class="top-bar-item">
                        <i class="bi bi-telephone-fill"></i>
                        <span class="top-bar-text"><?php echo get_setting('phone'); ?></span>
                    </div>
                    <div class="top-bar-item">
                        <i class="bi bi-envelope-fill"></i>
                        <span class="top-bar-text"><?php echo get_setting('email'); ?></span>
                    </div>
                    <div class="top-bar-item">
                        <i class="bi bi-geo-alt-fill"></i>
                        <span class="top-bar-text"><?php echo get_setting('address_en'); ?></span>
                    </div>
                </div>
                
                <div class="top-bar-right">
                    <div class="top-bar-tools">
                        <a href="<?php echo $path_prefix; ?>tools/emi-calculator.php" title="EMI Calculator"><i class="bi bi-calculator"></i> <span class="top-bar-text">EMI</span></a>
                        <a href="<?php echo $path_prefix; ?>tools/calendar.php" title="Calendar"><i class="bi bi-calendar-event"></i> <span class="top-bar-text">Calendar</span></a>
                        <a href="<?php echo $path_prefix; ?>tools/currency-converter.php" title="Exchange Rates"><i class="bi bi-currency-exchange"></i> <span class="top-bar-text">Rates</span></a>
                        <a href="<?php echo $path_prefix; ?>tools/tax-check.php" title="Tax Check"><i class="bi bi-file-earmark-text"></i> <span class="top-bar-text">Tax</span></a>
                        <a href="<?php echo $path_prefix; ?>tools/feedback.php" title="Feedback"><i class="bi bi-chat-right-text"></i> <span class="top-bar-text">Feedback</span></a>
                    </div>
                    <div class="top-bar-divider d-none d-lg-block"></div>
                    <div class="top-bar-social">
                        <a href="https://www.facebook.com/share/1KUgtFn8z3/" target="_blank" title="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Branding Section -->
    <div class="branding-section">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="logo-container">
                <img src="<?php echo $path_prefix; ?>uploads/logo.jpg" alt="<?php echo $org_name; ?> Logo - Ekta Multipurpose Cooperative Ltd." class="logo-img" onerror="this.src='data:image/svg+xml;charset=UTF-8,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%2270%22%20height%3D%2270%22%20viewBox%3D%220%200%2070%2070%22%3E%3Crect%20fill%3D%22%23ddd%22%20width%3D%2270%22%20height%3D%2270%22%2F%3E%3Ctext%20fill%3D%22rgba(0%2C0%2C0%2C0.5)%22%20font-family%3D%22sans-serif%22%20font-size%3D%2214%22%20dy%3D%225%22%20font-weight%3D%22bold%22%20x%3D%2250%25%22%20y%3D%2250%25%22%20text-anchor%3D%22middle%22%3EEKTA%3C%2Ftext%3E%3C%2Fsvg%3E'">
                <div class="org-info">
                    <div class="org-name-ne"><?php echo get_setting('org_name_ne'); ?></div>
                    <div class="org-name-en"><?php echo get_setting('org_name_en'); ?></div>
                    <div class="org-tagline"><?php echo get_setting($lang === 'ne' ? 'tagline_ne' : 'tagline_en'); ?></div>
                </div>
            </div>

            
            <div class="header-actions d-none d-lg-flex">
                <div class="lang-switcher me-3">
                    <?php 
                        $current_queries = $_GET;
                        $current_queries['lang'] = 'ne';
                        $ne_link = '?' . http_build_query($current_queries);
                        $current_queries['lang'] = 'en';
                        $en_link = '?' . http_build_query($current_queries);
                    ?>
                    <a href="<?php echo $ne_link; ?>" class="lang-link <?php echo $lang === 'ne' ? 'active' : ''; ?>">नेपाली</a>
                    <a href="<?php echo $en_link; ?>" class="lang-link <?php echo $lang === 'en' ? 'active' : ''; ?>">EN</a>
                </div>
                <div class="d-flex gap-2">
                    <a href="<?php echo $path_prefix; ?>admin/index.php" class="login-btn">
                        <i class="bi bi-lock-fill"></i>
                        <?php echo $lang === 'ne' ? 'लगइन' : 'Login'; ?>
                    </a>
                    <a href="<?php echo $path_prefix; ?>kyc.php?lang=<?php echo $lang; ?>" class="join-btn">
                        <i class="bi bi-person-plus-fill"></i>
                        <?php echo $lang === 'ne' ? 'सदस्य बन्नुहोस्' : 'Join Us'; ?>
                    </a>
                </div>
            </div>
       
   
    </div>
    </div>

    <!-- Navigation -->
    <nav class="main-nav" id="mainNav">
        <div class="container overflow-visible">
            <div class="nav-wrapper" id="navWrapper">
                <ul class="nav-list" id="navList" style="
                    display: flex;
                    flex-wrap: wrap;
                    list-style: none;
                    margin: 0;
                    padding: 0;
                    background: #146B74;
                    border-radius: 12px;
                    width: 100%;
                    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
                    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Noto Sans', sans-serif;
                ">
                    <li class="nav-item">
                        <a href="<?php echo $path_prefix; ?>index.php?lang=<?php echo $lang; ?>" class="nav-link <?php echo $current_page === 'index.php' ? 'active' : ''; ?>">
                            <i class="bi bi-house-door-fill"></i> <?php echo $lang === 'ne' ? 'गृहपृष्ठ' : 'Home'; ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link <?php echo in_array($current_page, ['about.php', 'team.php', 'vision.php']) ? 'active' : ''; ?>">
                            <i class="bi bi-info-circle-fill"></i> <?php echo $lang === 'ne' ? 'हाम्रो बारेमा' : 'About Us'; ?> <i class="bi bi-chevron-down ms-1 nav-chevron"></i>
                        </a>
                        <ul class="dropdown-menu-custom">
                            <li class="dropdown-item-custom"><a href="<?php echo $path_prefix; ?>about.php?lang=<?php echo $lang; ?>"><?php echo $lang === 'ne' ? 'परिचय' : 'Introduction'; ?></a></li>
                            <li class="dropdown-item-custom"><a href="<?php echo $path_prefix; ?>team.php?lang=<?php echo $lang; ?>"><?php echo $lang === 'ne' ? 'संचालक समिति' : 'Board of Directors'; ?></a></li>
                            <li class="dropdown-item-custom"><a href="<?php echo $path_prefix; ?>vision.php?lang=<?php echo $lang; ?>"><?php echo $lang === 'ne' ? 'हाम्रो दृष्टिकोण र लक्ष्य' : 'Vision & Mission'; ?></a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link <?php echo $current_page === 'savings.php' ? 'active' : ''; ?>">
                            <i class="bi bi-piggy-bank-fill"></i> <?php echo $lang === 'ne' ? 'बचत' : 'Savings'; ?> <i class="bi bi-chevron-down ms-1 nav-chevron"></i>
                        </a>
                        <ul class="dropdown-menu-custom">
                            <li class="dropdown-item-custom"><a href="<?php echo $path_prefix; ?>savings.php?type=compulsory&lang=<?php echo $lang; ?>"><?php echo $lang === 'ne' ? 'अनिवार्य बचत' : 'Compulsory Saving'; ?></a></li>
                            <li class="dropdown-item-custom"><a href="<?php echo $path_prefix; ?>savings.php?type=voluntary&lang=<?php echo $lang; ?>"><?php echo $lang === 'ne' ? 'ऐच्छिक बचत' : 'Voluntary Saving'; ?></a></li>
                            <li class="dropdown-item-custom"><a href="<?php echo $path_prefix; ?>savings.php?type=special&lang=<?php echo $lang; ?>"><?php echo $lang === 'ne' ? 'विशेष बचत' : 'Special Saving'; ?></a></li>
                            <li class="dropdown-item-custom"><a href="<?php echo $path_prefix; ?>offers.php?lang=<?php echo $lang; ?>"><span class="badge bg-warning text-dark me-1">NEW</span> <?php echo $lang === 'ne' ? 'विशेष बचत उपहार' : 'Special Schemes'; ?></a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link <?php echo $current_page === 'loans.php' ? 'active' : ''; ?>">
                            <i class="bi bi-cash-coin"></i> <?php echo $lang === 'ne' ? 'कर्जा' : 'Loans'; ?> <i class="bi bi-chevron-down ms-1 nav-chevron"></i>
                        </a>
                        <ul class="dropdown-menu-custom">
                            <li class="dropdown-item-custom"><a href="<?php echo $path_prefix; ?>loans.php?type=business&lang=<?php echo $lang; ?>"><?php echo $lang === 'ne' ? 'व्यापारिक कर्जा' : 'Business Loan'; ?></a></li>
                            <li class="dropdown-item-custom"><a href="<?php echo $path_prefix; ?>loans.php?type=agriculture&lang=<?php echo $lang; ?>"><?php echo $lang === 'ne' ? 'कृषि कर्जा' : 'Agriculture Loan'; ?></a></li>
                            <li class="dropdown-item-custom"><a href="<?php echo $path_prefix; ?>loans.php?type=personal&lang=<?php echo $lang; ?>"><?php echo $lang === 'ne' ? 'व्यक्तिगत कर्जा' : 'Personal Loan'; ?></a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a href="<?php echo $path_prefix; ?>services.php?lang=<?php echo $lang; ?>" class="nav-link <?php echo $current_page === 'services.php' ? 'active' : ''; ?>">
                            <i class="bi bi-gear-fill"></i> <?php echo $lang === 'ne' ? 'सेवाहरू' : 'Services'; ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link <?php echo in_array($current_page, ['news.php', 'gallery.php']) ? 'active' : ''; ?>">
                            <i class="bi bi-newspaper"></i> <?php echo $lang === 'ne' ? 'मिडिया' : 'Media'; ?> <i class="bi bi-chevron-down ms-1 nav-chevron"></i>
                        </a>
                        <ul class="dropdown-menu-custom">
                            <li class="dropdown-item-custom"><a href="<?php echo $path_prefix; ?>news.php?lang=<?php echo $lang; ?>"><?php echo $lang === 'ne' ? 'समाचार र सूचना' : 'News & Notices'; ?></a></li>
                            <li class="dropdown-item-custom"><a href="<?php echo $path_prefix; ?>gallery.php?lang=<?php echo $lang; ?>"><?php echo $lang === 'ne' ? 'फोटो ग्यालरी' : 'Photo Gallery'; ?></a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a href="<?php echo $path_prefix; ?>contact.php?lang=<?php echo $lang; ?>" class="nav-link <?php echo $current_page === 'contact.php' ? 'active' : ''; ?>">
                            <i class="bi bi-envelope-fill"></i> <?php echo $lang === 'ne' ? 'सम्पर्क' : 'Contact'; ?>
                        </a>
                    </li>
                    
                    <!-- Exposed Mobile Actions -->
                    <li class="nav-item d-lg-none">
                        <a href="<?php echo $path_prefix; ?>admin/index.php" class="nav-link">
                            <i class="bi bi-lock-fill"></i> <?php echo $lang === 'ne' ? 'लगइन' : 'Login'; ?>
                        </a>
                    </li>
                    <li class="nav-item d-lg-none">
                        <a href="<?php echo $path_prefix; ?>kyc.php?lang=<?php echo $lang; ?>" class="nav-link">
                            <i class="bi bi-person-plus-fill"></i> <?php echo $lang === 'ne' ? 'सदस्य बन्नुहोस्' : 'Join Us'; ?>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>


    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Add title attributes for mobile tooltips
        document.querySelectorAll('.nav-link').forEach(link => {
            const text = link.textContent.trim().replace(/[←→↑↓]/g, '').trim();
            link.setAttribute('title', text);
            
            // Add data-short attributes for abbreviated text
            if (text.includes('गृह')) link.setAttribute('data-short', 'गृह');
            else if (text.includes('बारे')) link.setAttribute('data-short', 'बारे');
            else if (text.includes('बचत')) link.setAttribute('data-short', 'बचत');
            else if (text.includes('कर्जा')) link.setAttribute('data-short', 'कर्जा');
            else if (text.includes('सेवा')) link.setAttribute('data-short', 'सेवा');
            else if (text.includes('मिडिया')) link.setAttribute('data-short', 'मिडिया');
            else if (text.includes('सम्पर्क')) link.setAttribute('data-short', 'सम्पर्क');
            else if (text.includes('लगइन')) link.setAttribute('data-short', 'लगइन');
            else if (text.includes('सदस्य')) link.setAttribute('data-short', 'सदस्य');
        });
        
        // Handle touch devices
        if ('ontouchstart' in window) {
            document.querySelectorAll('.nav-item').forEach(item => {
                item.addEventListener('click', function(e) {
                    if (e.target.closest('.nav-link') && !e.target.closest('.dropdown-item-custom')) {
                        const hasDropdown = this.querySelector('.dropdown-menu-custom');
                        if (hasDropdown) {
                            e.preventDefault();
                            this.classList.toggle('active');
                        }
                    }
                });
            });
        }
    });

    // Scroll effect
    window.addEventListener('scroll', function() {
        const nav = document.getElementById('mainNav');
        if (window.scrollY > 100) {
            nav.classList.add('scrolled');
        } else {
            nav.classList.remove('scrolled');
        }
    });
    </script>
</body>
</html>