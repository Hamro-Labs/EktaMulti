<?php include 'functions.php'; ?>
<?php include 'header.php'; ?>
<link rel="stylesheet" href="css/news.css">

    <!-- Page Header -->
    <section class="news-header">
        <div class="container news-header-container">
            <h1 class="news-header-title nepali-font"><?php echo get_content('news', 'title', $lang); ?></h1>
            <p class="news-header-desc"><?php echo $lang === 'ne' ? 'हाम्रा नयाँ गतिविधि, सूचना तथा जानकारीहरु' : 'Our recent activities, notices, and updates'; ?></p>
        </div>
        <div class="news-header-shape"></div>
    </section>

    <!-- News Section -->
    <section class="news-grid-section">
        <div class="container">
            <?php
            $news_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
            
            if ($news_id > 0) {
                // Single News View
                $stmt = $pdo->prepare("SELECT * FROM news WHERE id = ?");
                $stmt->execute([$news_id]);
                $single_news = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if ($single_news):
            ?>
                <div class="single-news-container py-5">
                    <a href="news.php" class="btn btn-outline-primary mb-4"><i class="bi bi-arrow-left"></i> <?php echo $lang === 'ne' ? 'फिर्ता जानुहोस्' : 'Back to News'; ?></a>
                    <h1 class="mb-3"><?php echo htmlspecialchars($single_news['title_' . $lang]); ?></h1>
                    <div class="text-muted mb-4"><i class="bi bi-calendar"></i> <?php echo date('M d, Y', strtotime($single_news['date_posted'])); ?></div>
                    
                    <?php if(!empty($single_news['image'])): ?>
                    <img src="<?php echo htmlspecialchars($single_news['image']); ?>" class="img-fluid rounded mb-4" style="max-height: 500px; width: 100%; object-fit: cover;">
                    <?php endif; ?>
                    
                    <div class="news-content-full" style="line-height: 1.8; font-size: 1.1rem;">
                        <?php echo nl2br(htmlspecialchars($single_news['content_' . $lang])); ?>
                    </div>
                </div>
            <?php 
                else:
                    echo "<div class='alert alert-warning'>News article not found.</div>";
                endif;
            } else {
                // List View
                $news_items = get_all_news();
            ?>
                
            <div class="row g-4">
                <?php if(empty($news_items)): ?>
                    <div class="col-12 text-center py-5">
                        <p><?php echo $lang === 'ne' ? 'कुनै समाचार भेटिएन।' : 'No news articles found.'; ?></p>
                    </div>
                <?php else: foreach ($news_items as $news): ?>
                <div class="col-lg-4 col-md-6">
                    <article class="news-card">
                        <div class="news-img-wrapper">
                             <img src="<?php echo (!empty($news['image'])) ? ((strpos($news['image'], 'http') === 0) ? $news['image'] : 'uploads/' . $news['image']) : 'https://via.placeholder.com/400x250?text=News'; ?>" 
                                  alt="News" class="news-img">
                             <div class="news-date-badge">
                                <?php echo date('M d, Y', strtotime($news['date_posted'])); ?>
                             </div>
                        </div>
                        <div class="news-content">
                            <h4 class="news-title"><?php echo htmlspecialchars($news['title_' . $lang]); ?></h4>
                            <p class="news-excerpt">
                                <?php echo htmlspecialchars(substr($news['content_' . $lang], 0, 120)) . '...'; ?>
                            </p>
                            <a href="news.php?id=<?php echo $news['id']; ?>&lang=<?php echo $lang; ?>" class="news-link">
                                <?php echo $lang === 'ne' ? 'थप पढ्नुहोस्' : 'Read More'; ?> <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </article>
                </div>
                <?php endforeach; endif; ?>
            </div>
            
            <?php } ?>
        </div>
    </section>

<?php include 'footer.php'; ?>