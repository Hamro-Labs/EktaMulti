<!-- Footer -->
<?php
// Determine path prefix for assets/links based on current directory depth
$in_tools = basename(dirname($_SERVER['PHP_SELF'])) == 'tools';
$path_prefix = $in_tools ? '../' : '';
?>

<!-- Developer Info - Enhanced Section -->
<div class="developer-info-wrapper">
    <div class="container">
        <div class="developer-grid">
            <!-- Brand -->
            <div class="dev-brand">
                <a href="https://hamrolabs.com" target="_blank" class="dev-logo-box">
                    <img src="<?php echo $path_prefix; ?>uploads/hamrolabs.png" alt="Hamro Labs" class="dev-logo" loading="lazy">
                </a>
                <div class="dev-brand-text">
                    <h6>Designed & Developed by</h6>
                    <span>Hamro Labs</span>
                </div>
            </div>

            <!-- Pitch/Promo -->
            <div class="dev-pitch">
                <div class="pitch-icon">
                    <i class="bi bi-code-slash"></i>
                </div>
                <div class="pitch-text">
                    <p>Need a premium website like this?</p>
                    <p><strong>Transform your business digitally</strong> with our expert solutions.</p>
                </div>
            </div>

            <!-- Contact Actions -->
            <div class="dev-contact">
                <a href="https://hamrolabs.com/contact" target="_blank" class="dev-btn dev-btn-primary">
                    <span>Get a Quote</span>
                    <i class="bi bi-arrow-right-short"></i>
                </a>
                <a href="tel:+9779811144402" class="dev-btn dev-btn-outline">
                    <div class="pulse-badge"></div>
                    <span>Support: 9811144402</span>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Main Footer -->
<footer class="main-footer">
    <div class="container footer-container">
        <div class="row g-5 mb-5 align-items-start">
            <!-- Org Info - Enhanced -->
            <div class="col-lg-4 col-md-6">
                <div class="logo-container">
                    <img src="<?php echo $path_prefix; ?>uploads/logo.jpg" alt="<?php echo get_setting($lang === 'ne' ? 'org_name_ne' : 'org_name_en'); ?> Logo" class="footer-logo-img" onerror="this.src='data:image/svg+xml;charset=UTF-8,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%2260%22%20height%3D%2260%22%20viewBox%3D%220%200%2060%2060%22%3E%3Crect%20fill%3D%22%23ddd%22%20width%3D%2260%22%20height%3D%2260%22%2F%3E%3Ctext%20fill%3D%22rgba(0%2C0%2C0%2C0.5)%22%20font-family%3D%22sans-serif%22%20font-size%3D%2212%22%20dy%3D%225%22%20font-weight%3D%22bold%22%20x%3D%2250%25%22%20y%3D%2250%25%22%20text-anchor%3D%22middle%22%3EEKTA%3C%2Ftext%3E%3C%2Fsvg%3E'">
                    <div class="org-info ms-3">
                        <h4 class="footer-org-name"><?php echo get_setting($lang === 'ne' ? 'org_name_ne' : 'org_name_en'); ?></h4>
                        <p class="footer-org-desc"><?php echo get_setting($lang === 'ne' ? 'tagline_ne' : 'tagline_en'); ?></p>
                    </div>
                </div>
                <p class="footer-about-text mt-4">
                    <?php echo $lang === 'ne' ? 'हामी हाम्रा सदस्यहरुको आर्थिक वृद्धिका लागि सदैव प्रतिबद्ध छौं। विश्वसनीय र आधुनिक सहकारी सेवा हाम्रो पहिचान हो।' : 'We are always committed to the economic growth of our members. Reliable and modern cooperative service is our identity.'; ?>
                </p>
                <div class="footer-social-links">
                    <a href="https://www.facebook.com/share/1KUgtFn8z3/"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#"><i class="fa-brands fa-twitter"></i></a>
                    <a href="#"><i class="fa-brands fa-linkedin-in"></i></a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="col-lg-2 col-md-6">
                <h5 class="footer-heading">
                    <?php echo $lang === 'ne' ? 'द्रुत लिंकहरू' : 'Quick Links'; ?>
                    <span class="footer-heading-line"></span>
                </h5>
                <ul class="footer-links-list">
                    <li><a href="index.php?lang=<?php echo $lang; ?>"><?php echo $lang === 'ne' ? 'गृहपृष्ठ' : 'Home'; ?></a></li>
                    <li><a href="about.php?lang=<?php echo $lang; ?>"><?php echo $lang === 'ne' ? 'हाम्रो बारेमा' : 'About Us'; ?></a></li>
                    <li><a href="services.php?lang=<?php echo $lang; ?>"><?php echo $lang === 'ne' ? 'सेवाहरू' : 'Services'; ?></a></li>
                    <li><a href="offers.php?lang=<?php echo $lang; ?>"><span class="badge bg-warning text-dark me-1" style="font-size: 0.7em;">NEW</span> <?php echo $lang === 'ne' ? 'विशेष बचत उपहार' : 'Special Schemes'; ?></a></li>
                    <li><a href="news.php?lang=<?php echo $lang; ?>"><?php echo $lang === 'ne' ? 'सूचना तथा समाचार' : 'News & Notice'; ?></a></li>
                    <li><a href="contact.php?lang=<?php echo $lang; ?>"><?php echo $lang === 'ne' ? 'सम्पर्क' : 'Contact'; ?></a></li>
                </ul>
            </div>

            <!-- Contact Info - Enhanced -->
            <div class="col-lg-3 col-md-6">
                <h5 class="footer-heading">
                    <?php echo $lang === 'ne' ? 'हामीलाई सम्पर्क गर्नुहोस्' : 'Contact Info'; ?>
                    <span class="footer-heading-line"></span>
                </h5>
                <div class="footer-contact-list">
                    <p><i class="bi bi-geo-alt-fill"></i> <?php echo get_setting($lang === 'ne' ? 'address_ne' : 'address_en'); ?></p>
                    <p><i class="bi bi-telephone-fill"></i> <?php echo get_setting('phone'); ?></p>
                    <p><i class="bi bi-envelope-fill"></i> <?php echo get_setting('email'); ?></p>
                    <p><i class="bi bi-clock-fill"></i> Sun - Fri: 10:00 AM - 5:00 PM</p>
                </div>
            </div>

            <!-- Download App / Newsletter - Enhanced -->
            <div class="col-lg-3 col-md-6">
                <h5 class="footer-heading">
                    <?php echo $lang === 'ne' ? 'हाम्रो एप डाउनलोड गर्नुहोस्' : 'Download Our App'; ?>
                    <span class="footer-heading-line"></span>
                </h5>
                <p class="footer-subtitle small">
                    <?php echo $lang === 'ne' ? 'हाम्रो मोबाइल एप प्रयोग गरेर सेवाहरू सिधै आफ्नो फोनबाट पहुँच गर्नुहोस्।' : 'Access our services directly from your phone using our mobile app.'; ?>
                </p>
                <div class="app-download-badges mb-4">
                    <a href="https://apps.apple.com/np/app/ekta-multi-ismart/id6478145615" class="app-badge">
                        <i class="bi bi-apple"></i>
                        <span>
                            <small>Download on the</small><br>
                            <strong>App Store</strong>
                        </span>
                    </a>
                    <a href="https://play.google.com/store/apps/details?id=com.devanasoft.ekataMulti&hl=en" class="app-badge">
                        <i class="bi bi-google-play"></i>
                        <span>
                            <small>Get it on</small><br>
                            <strong>Google Play</strong>
                        </span>
                    </a>
                </div>
                
                <!-- Newsletter Mini -->
                <h5 class="footer-heading mt-4">
                    <?php echo $lang === 'ne' ? 'हाम्रो समाचार' : 'Newsletter'; ?>
                    <span class="footer-heading-line"></span>
                </h5>
                <form class="newsletter-form">
                    <input type="email" placeholder="<?php echo $lang === 'ne' ? 'तपाईंको इमेल' : 'Your Email'; ?>" class="newsletter-input">
                    <button type="submit" class="newsletter-btn">
                        <i class="bi bi-send-fill"></i>
                    </button>
                </form>
            </div>
        </div>


        <!-- Developer Micro-Section -->
        <div class="developer-micro-section">
            <div class="dev-divider"></div>
            <div class="dev-flex-container">
                <div class="dev-info">
                    <a href="https://hamrolabs.com" target="_blank" rel="noopener noreferrer" class="dev-brand-link">
                        <img src="<?php echo $path_prefix; ?>uploads/hamrolabs.png" alt="Hamro Labs" class="dev-micro-logo" loading="lazy">
                        <div class="dev-text-content">
                            <span class="dev-title">Hamro Labs</span>
                            <p class="dev-tagline">Innovative Digital Solutions & Web Development</p>
                        </div>
                    </a>
                </div>
                <div class="dev-links">
                    <div class="dev-contact-info">
                        <a href="mailto:mind59024@gmail.com" class="dev-contact-link"><i class="bi bi-envelope"></i> mind59024@gmail.com</a>
                        <a href="tel:+9779811144402" class="dev-contact-link"><i class="bi bi-telephone"></i> +977 9811144402</a>
                    </div>
                    <div class="dev-socials">
                        <a href="https://hamrolabs.com" target="_blank" rel="noopener noreferrer" title="Website"><i class="bi bi-globe"></i></a>
                        <a href="https://www.facebook.com/dewbrath.patel.94" target="_blank" rel="noopener noreferrer" title="Facebook"><i class="bi bi-facebook"></i></a>
                        <a href="https://www.linkedin.com/in/dewbrath-patel-1b6b0b22b/" target="_blank" rel="noopener noreferrer" title="LinkedIn"><i class="bi bi-linkedin"></i></a>
                   
                    
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Copyright - Enhanced -->
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> <?php echo get_setting('org_name_en'); ?>. <?php echo $lang === 'ne' ? 'सर्वाधिकार सुरक्षित' : 'All rights reserved'; ?>. | Website Developed by <a href="https://hamrolabs.com" target="_blank" style="color: inherit; text-decoration: underline;">Hamro Labs</a></p>
            <div class="d-flex gap-4">
                <a href="privacy.php?lang=<?php echo $lang; ?>"><?php echo $lang === 'ne' ? 'गोपनीयता नीति' : 'Privacy Policy'; ?></a>
                <a href="terms.php?lang=<?php echo $lang; ?>"><?php echo $lang === 'ne' ? 'प्रयोगका सर्तहरू' : 'Terms of Use'; ?></a>
                <a href="admin/"><i class="bi bi-shield-lock-fill"></i> <?php echo $lang === 'ne' ? 'व्यवस्थापक' : 'Admin'; ?></a>
            </div>
        </div>
    </div>
    
    <!-- Decorative Elements -->
    <div class="footer-decoration"></div>
</footer>

<!-- Scroll Top Button - Enhanced -->
<a href="#" id="scrollTop" class="scroll-top-btn">
    <i class="bi bi-arrow-up"></i>
</a>

<!-- Popup Notice Modal -->
<?php
$active_notices = get_active_notices();
if (!empty($active_notices)):
?>
<div class="modal fade" id="noticeModal" tabindex="-1" aria-hidden="true" style="z-index: 9999;">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 bg-transparent">
            <div class="modal-body p-0 position-relative">
                <button type="button" class="notice-close-btn position-absolute top-0 end-0 m-3 m-md-4 z-3" data-bs-dismiss="modal" aria-label="Close">
                    <i class="bi bi-x-lg"></i>
                </button>
                
                <div class="notice-image-container shadow-lg rounded overflow-hidden">
                    <?php if (count($active_notices) > 1): ?>
                        <div id="noticeCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
                            <div class="carousel-indicators">
                                <?php foreach ($active_notices as $index => $notice): ?>
                                    <button type="button" data-bs-target="#noticeCarousel" data-bs-slide-to="<?php echo $index; ?>" class="<?php echo $index === 0 ? 'active' : ''; ?>" aria-current="true"></button>
                                <?php endforeach; ?>
                            </div>
                            <div class="carousel-inner">
                                <?php foreach ($active_notices as $index => $notice): ?>
                                    <div class="carousel-item <?php echo $index === 0 ? 'active' : ''; ?>" data-bs-interval="5000">
                                        <img src="<?php echo $path_prefix; ?><?php echo $notice['image_path']; ?>" class="d-block w-100" style="max-height: 85vh; object-fit: contain; background: white;">
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <button class="carousel-control-prev" type="button" data-bs-target="#noticeCarousel" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true" style="filter: invert(1) grayscale(100) brightness(0.5);"></span>
                                <span class="visually-hidden">Previous</span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#noticeCarousel" data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true" style="filter: invert(1) grayscale(100) brightness(0.5);"></span>
                                <span class="visually-hidden">Next</span>
                            </button>
                        </div>
                    <?php else: ?>
                        <img src="<?php echo $path_prefix; ?><?php echo $active_notices[0]['image_path']; ?>" class="img-fluid w-100" style="max-height: 85vh; object-fit: contain; background: white; transition: transform 0.5s ease;" onmouseover="this.style.transform='scale(1.02)'" onmouseout="this.style.transform='scale(1)'">
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Check if notice has been shown in this session
    if (!sessionStorage.getItem('noticeShown')) {
        const noticeModalElement = document.getElementById('noticeModal');
        if (noticeModalElement) {
            const noticeModal = new bootstrap.Modal(noticeModalElement);
            // Small delay for better UX
            setTimeout(() => {
                noticeModal.show();
                sessionStorage.setItem('noticeShown', 'true');
            }, 1000);
        }
    }
});
</script>
<style>
.notice-image-container {
    animation: modalFadeIn 0.5s ease-out;
    border-radius: 20px !important;
    box-shadow: 0 30px 60px -15px rgba(0,0,0,0.5) !important;
}
@keyframes modalFadeIn {
    from { opacity: 0; transform: scale(0.9); }
    to { opacity: 1; transform: scale(1); }
}

/* Enhanced Close Button with Red Background */
.notice-close-btn {
    background: linear-gradient(135deg, #dc2626 0%, #ef4444 100%);
    color: white;
    border: 3px solid white;
    border-radius: 50%;
    width: 45px;
    height: 45px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(220, 38, 38, 0.5),
                0 0 0 0 rgba(220, 38, 38, 0);
    z-index: 10000;
    font-size: 20px;
    opacity: 1;
}

.notice-close-btn:hover {
    background: linear-gradient(135deg, #b91c1c 0%, #dc2626 100%);
    transform: scale(1.15) rotate(90deg);
    box-shadow: 0 6px 25px rgba(220, 38, 38, 0.7),
                0 0 0 8px rgba(220, 38, 38, 0.2);
}

.notice-close-btn:active {
    transform: scale(1.05) rotate(90deg);
}

.notice-close-btn i {
    font-size: 18px;
    font-weight: bold;
}

@media (max-width: 768px) {
    .notice-close-btn {
        width: 40px;
        height: 40px;
        font-size: 18px;
    }
    
    .notice-close-btn i {
        font-size: 16px;
    }
}
</style>
<?php endif; ?>

<script>
// Scroll to Top functionality with smooth behavior
window.addEventListener('scroll', function() {
    const btn = document.getElementById('scrollTop');
    if (window.scrollY > 400) {
        btn.classList.add('show');
    } else {
        btn.classList.remove('show');
    }
});

// Smooth scrolling for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// Scroll Top Button click handler with smooth animation
document.getElementById('scrollTop').addEventListener('click', function(e) {
    e.preventDefault();
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
});

// Newsletter form submission (prevent default)
document.querySelectorAll('.newsletter-form').forEach(form => {
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        const input = this.querySelector('input[type="email"]');
        if (input.value) {
            // Add your newsletter subscription logic here
            alert('Thank you for subscribing!');
            input.value = '';
        } else {
            alert('Please enter your email address');
        }
    });
});

// Add floating animation to developer badge on hover
document.querySelector('.developer-badge')?.addEventListener('mouseenter', function() {
    this.style.animation = 'float 3s ease-in-out infinite';
});

document.querySelector('.developer-badge')?.addEventListener('mouseleave', function() {
    this.style.animation = 'none';
});

// Dynamic copyright year update
document.addEventListener('DOMContentLoaded', function() {
    const yearElement = document.querySelector('.footer-bottom p');
    if (yearElement) {
        const currentYear = new Date().getFullYear();
        yearElement.innerHTML = yearElement.innerHTML.replace(/\d{4}/, currentYear);
    }
});
</script>
<script>
    window.SW_PATH = "<?php echo $path_prefix; ?>sw.js";
</script>
<script src="<?php echo $path_prefix; ?>js/pwa.js"></script>

</body>
</html>