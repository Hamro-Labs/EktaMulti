<?php include 'functions.php'; ?>
<?php include 'header.php'; ?>
<link rel="stylesheet" href="css/gallery.css">

    <!-- Page Header -->
    <section class="gallery-header">
        <div class="container gallery-header-container">
            <h1 class="gallery-header-title nepali-font"><?php echo get_content('gallery', 'title', $lang); ?></h1>
            <p class="gallery-header-desc"><?php echo $lang === 'ne' ? 'हाम्रा विभिन्न कार्यक्रम तथा गतिविधिहरुको संग्रह' : 'A collection of our various programs and activities'; ?></p>
        </div>
        <div class="gallery-header-shape"></div>
    </section>

    <!-- Gallery Section -->
    <section class="gallery-grid-section">
        <div class="container">
            <?php
            $gallery_items = get_all_gallery();
            // Fallback content only if DB is empty AND we want to show something? 
            // Better to show empty state or just rely on DB. 
            // Let's keep fallback for demo if empty, but fix structure.
            if (empty($gallery_items)) {
               // ... fallback code ...
            }
            ?>

            <div class="row g-4">
                <?php if(empty($gallery_items)): ?>
                    <p class="text-center">No images found.</p>
                <?php else: ?>
                    <?php foreach ($gallery_items as $index => $item): ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="gallery-item" onclick="openModal(<?php echo $index; ?>)">
                            <?php 
                                // Fix path issue: DB format is 'uploads/filename.jpg'
                                $imgSrc = $item['image_path'];
                                // Fallback for external images if any (from seed data)
                                if (strpos($imgSrc, 'http') === 0) {
                                    $finalSrc = $imgSrc;
                                } else {
                                    $finalSrc = $imgSrc; 
                                }
                            ?>
                            <img src="<?php echo htmlspecialchars($finalSrc); ?>" 
                                 alt="<?php echo htmlspecialchars($item['title_' . $lang]); ?>" 
                                 class="gallery-img"
                                 loading="lazy">
                            <div class="overlay">
                                 <i class="bi bi-plus-circle overlay-icon"></i>
                                 <h4 class="overlay-title"><?php echo htmlspecialchars($item['title_' . $lang]); ?></h4>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Video Gallery Section -->
    <section class="video-section py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5"><?php echo $lang === 'ne' ? 'भिडियो ग्यालरी' : 'Video Gallery'; ?></h2>
            <div class="row g-4">
                <?php 
                $videos = get_videos();
                if(empty($videos)):
                ?>
                <p class="text-center">No videos found.</p>
                <?php else: foreach($videos as $video): 
                     // Extract YouTube ID
                     preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $video['video_url'], $matches);
                     $videoId = $matches[1] ?? '';
                ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="ratio ratio-16x9">
                            <iframe src="https://www.youtube.com/embed/<?php echo $videoId; ?>" title="YouTube video" allowfullscreen></iframe>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($video['title']); ?></h5>
                            <p class="card-text small text-muted"><?php echo htmlspecialchars($video['description']); ?></p>
                        </div>
                    </div>
                </div>
                <?php endforeach; endif; ?>
            </div>
        </div>
    </section>

    <!-- Modal -->
    <div id="imageModal" class="gallery-modal">
        <div class="modal-content-wrapper">
            <img id="modalImage" src="" alt="" class="modal-img">
            <div id="modalCaption" class="modal-caption"></div>
            <button onclick="closeModal()" class="modal-close-btn"><i class="bi bi-x"></i></button>
        </div>
    </div>

    <script>
        let galleryItems = <?php echo json_encode($gallery_items); ?>;
        let currentLang = '<?php echo $lang; ?>';

        function openModal(index) {
            const item = galleryItems[index];
            const modal = document.getElementById('imageModal');
            const modalImage = document.getElementById('modalImage');
            const modalCaption = document.getElementById('modalCaption');

            // JS Logic for modal src
            let src = '';
            if(item.image_path) {
                // Check if absolute URL already (unlikely for DB, but good check)
                if(item.image_path.startsWith('http')) {
                    src = item.image_path;
                } else {
                    src = item.image_path; // DB path is already 'uploads/filename.jpg'
                }
            } else if(item.img) {
                src = item.img;
            }
            modalImage.src = src;
            modalCaption.textContent = item['title_' + currentLang];
            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            document.getElementById('imageModal').style.display = 'none';
            document.body.style.overflow = 'auto';
        }

        document.getElementById('imageModal').addEventListener('click', function(e) {
            if (e.target === this) closeModal();
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closeModal();
        });
    </script>
<?php include 'footer.php'; ?>
