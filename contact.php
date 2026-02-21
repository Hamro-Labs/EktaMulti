<?php include 'functions.php'; ?>
<?php
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize_input($_POST['name'] ?? '');
    $email = sanitize_input($_POST['email'] ?? '');
    $phone = sanitize_input($_POST['phone'] ?? '');
    $subject = sanitize_input($_POST['subject'] ?? '');
    $message_text = sanitize_input($_POST['message'] ?? '');
    $csrf_token = $_POST['csrf_token'] ?? '';

    if (!verify_csrf_token($csrf_token)) {
        $message = $lang === 'ne' ? 'सुरक्षा टोकन मिलेन। कृपया पुन: प्रयास गर्नुहोस्।' : 'Security token mismatch. Please try again.';
    } elseif ($name && $email && $message_text) {
        if (save_contact($name, $email, $phone, $subject, $message_text)) {
            $message = $lang === 'ne' ? 'तपाईको सन्देश सफलतापूर्वक पठाइएको छ। हामी छिट्टै सम्पर्क गर्नेछौं।' : 'Your message has been sent successfully. We will contact you soon.';
        } else {
            $message = $lang === 'ne' ? 'सन्देश पठाउन असफल भयो। कृपया पुनः प्रयास गर्नुहोस्। ' : 'Failed to send message. Please try again.';
        }
    } else {
        $message = $lang === 'ne' ? 'कृपया सबै आवश्यक फिल्डहरू भर्नुहोस्।' : 'Please fill all required fields.';
    }
}
?>

<?php include 'header.php'; ?>
<link rel="stylesheet" href="css/contact.css">

    <!-- Page Header -->
    <section class="contact-header">
        <div class="container">
            <h1 class="contact-header-title nepali-font"><?php echo get_content('contact', 'title', $lang); ?></h1>
            <p class="contact-header-desc"><?php echo $lang === 'ne' ? 'हामीलाई सम्पर्क गर्नका लागि तलका विवरणहरू प्रयोग गर्नुहोस्' : 'Use the details below to contact us'; ?></p>
        </div>
    </section>

    <!-- Contact Info & Form -->
    <section class="contact-section">
        <div class="container">
            <div class="contact-grid">
                <!-- Contact Information -->
                <div>
                    <h2 class="contact-info-title nepali-font"><?php echo $lang === 'ne' ? 'सम्पर्क जानकारी' : 'Contact Information'; ?></h2>

                    <div class="contact-info-list">
                        <div class="contact-info-item">
                            <div class="contact-info-icon"><i class="fas fa-map-marker-alt"></i></div>
                            <div>
                                <h3 class="contact-info-label"><?php echo $lang === 'ne' ? 'प्रधान कार्यालय' : 'Head Office'; ?></h3>
                                <p class="contact-info-text"><?php echo get_setting('address_' . $lang); ?></p>
                            </div>
                        </div>

                        <div class="contact-info-item">
                            <div class="contact-info-icon"><i class="fas fa-phone"></i></div>
                            <div>
                                <h3 class="contact-info-label"><?php echo $lang === 'ne' ? 'फोन' : 'Phone'; ?></h3>
                                <p class="contact-info-text"><?php echo get_setting('phone'); ?></p>
                            </div>
                        </div>

                        <div class="contact-info-item">
                            <div class="contact-info-icon"><i class="fas fa-envelope"></i></div>
                            <div>
                                <h3 class="contact-info-label"><?php echo $lang === 'ne' ? 'इमेल' : 'Email'; ?></h3>
                                <p class="contact-info-text"><?php echo get_setting('email'); ?></p>
                            </div>
                        </div>

                        <div class="contact-info-item">
                            <div class="contact-info-icon"><i class="fas fa-clock"></i></div>
                            <div>
                                <h3 class="contact-info-label"><?php echo get_content('contact', 'office_hours_title', $lang); ?></h3>
                                <div class="contact-info-text"><?php echo get_content('contact', 'office_hours', $lang); ?></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contact Form -->
                <div>
                    <h2 class="contact-form-title nepali-font"><?php echo get_content('contact', 'form_title', $lang); ?></h2>

                    <?php if ($message): ?>
                    <div class="alert <?php echo (strpos($message, 'सफलतापूर्वक') !== false || strpos($message, 'successfully') !== false) ? 'alert-success' : 'alert-error'; ?>">
                        <?php echo $message; ?>
                    </div>
                    <?php endif; ?>

                    <form method="POST" class="contact-form">
                        <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                        <div class="form-group">
                            <label for="name"><?php echo get_content('contact', 'name_label', $lang); ?> *</label>
                            <input type="text" id="name" name="name" required class="form-control">
                        </div>

                        <div class="form-group">
                            <label for="email"><?php echo get_content('contact', 'email_label', $lang); ?> *</label>
                            <input type="email" id="email" name="email" required class="form-control">
                        </div>

                        <div class="form-group">
                            <label for="phone"><?php echo get_content('contact', 'phone_label', $lang); ?></label>
                            <input type="tel" id="phone" name="phone" class="form-control">
                        </div>

                        <div class="form-group">
                            <label for="subject"><?php echo get_content('contact', 'subject_label', $lang); ?></label>
                            <input type="text" id="subject" name="subject" class="form-control">
                        </div>

                        <div class="form-group">
                            <label for="message"><?php echo get_content('contact', 'message_label', $lang); ?> *</label>
                            <textarea id="message" name="message" required rows="5" class="form-control"></textarea>
                        </div>

                        <button type="submit" class="submit-btn"><?php echo get_content('contact', 'submit', $lang); ?></button>
                    </form>
                </div>
            </div>
        </div>
    </section>

<?php include 'footer.php'; ?>