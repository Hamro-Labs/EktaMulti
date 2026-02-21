<?php include 'functions.php'; ?>
<?php include 'header.php'; ?>

<style>
    .error-page {
        padding: 100px 0;
        text-align: center;
        background: #f8f9fa;
        min-height: 60vh;
        display: flex;
        align-items: center;
    }
    .error-code {
        font-size: 150px;
        font-weight: 900;
        color: var(--primary);
        line-height: 1;
        margin-bottom: 20px;
        background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    .error-title {
        font-size: 32px;
        font-weight: 700;
        color: #333;
        margin-bottom: 20px;
    }
    .error-text {
        font-size: 18px;
        color: #666;
        margin-bottom: 40px;
        max-width: 600px;
        margin-left: auto;
        margin-right: auto;
    }
    .back-home-btn {
        background: var(--primary);
        color: white;
        padding: 15px 40px;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 700;
        transition: all 0.3s ease;
        display: inline-block;
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
    .back-home-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.15);
        color: white;
    }
</style>

<section class="error-page">
    <div class="container">
        <div class="error-code">404</div>
        <h1 class="error-title">
            <?php echo $lang === 'ne' ? 'पृष्ठ फेला परेन' : 'Page Not Found'; ?>
        </h1>
        <p class="error-text">
            <?php echo $lang === 'ne' ? 
                'तपाईँले खोज्नुभएको पृष्ठ उपलब्ध छैन वा नाम परिवर्तन गरिएको हुन सक्छ।' : 
                'The page you are looking for might have been removed, had its name changed, or is temporarily unavailable.'; ?>
        </p>
        <a href="index.php?lang=<?php echo $lang; ?>" class="back-home-btn">
            <i class="bi bi-house-door-fill me-2"></i>
            <?php echo $lang === 'ne' ? 'गृहपृष्ठमा जानुहोस्' : 'Back to Home'; ?>
        </a>
    </div>
</section>

<?php include 'footer.php'; ?>
