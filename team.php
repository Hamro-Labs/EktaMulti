<?php include 'functions.php'; ?>
<?php include 'header.php'; ?>
<link rel="stylesheet" href="css/team.css">

<?php
$all_members = get_teams();
$board_members = array_filter($all_members, function($m) { return $m['type'] === 'board'; });
$account_members = array_filter($all_members, function($m) { return $m['type'] === 'account_committee'; });
$staff_members = array_filter($all_members, function($m) { return $m['type'] === 'staff'; });

// Helper to get translated data with fallbacks
function get_team_display_data($member, $lang) {
    $name = $member['name_' . $lang] ?: '';
    $pos = $member['position_' . $lang] ?: '';
    
    // Map for common positions fallback
    $pos_map_en = [
        'अध्यक्ष' => 'Chairperson',
        'उपाध्यक्ष' => 'Vice Chairperson',
        'कोषाध्यक्ष' => 'Treasurer',
        'सचिव' => 'Secretary',
        'सह-सचिव' => 'Joint Secretary',
        'सदस्य' => 'Member',
        'प्रबन्धक' => 'Manager',
        'लेखापाल' => 'Accountant',
        'सहायक' => 'Assistant',
        'वरिष्ठ प्रबन्धक' => 'Senior Manager',
        'बजार प्रतिनिधि' => 'Market Representative',
        'कार्यालय सहयोगी' => 'Office Assistant'
    ];

    // Special fallback for Chairman using legacy content
    if ($member['position_ne'] === 'अध्यक्ष' && $member['type'] === 'board') {
         if (empty($name)) $name = get_content('about', 'chairman_name', $lang);
         if (empty($pos)) $pos = get_content('about', 'chairman_position', $lang);
    }

    // General fallback for position using map (if English requested and empty)
    if ($lang === 'en' && empty($pos)) {
        $lookup_key = $member['position_ne'];
        // Try direct match or partial match for common terms
        if (isset($pos_map_en[$lookup_key])) {
            $pos = $pos_map_en[$lookup_key];
        } else {
            // Check if key contains 'सदस्य' (Member)
            if (strpos($lookup_key, 'सदस्य') !== false) $pos = 'Member';
        }
    }

    return [
        'name' => $name ?: ($member['name_en'] ?: $member['name_ne']), 
        'position' => $pos ?: ($member['position_en'] ?: $member['position_ne'])
    ];
}
?>

    <!-- Page Header -->
    <section class="team-header">
        <div class="container team-header-container">
            <h1 class="team-header-title"><?php echo $lang === 'ne' ? 'हाम्रो नेतृत्व टोली' : 'Our Leadership Team'; ?></h1>
            <p class="team-header-desc"><?php echo $lang === 'ne' ? 'हाम्रो सहकारीलाई मार्गदर्शन गर्ने समर्पित टोली' : 'The dedicated team guiding our cooperative'; ?></p>
        </div>
    </section>

    <!-- Board of Directors -->
    <?php if (!empty($board_members)): ?>
    <section class="team-section">
        <div class="container">
            <div class="section-title text-center mb-5">
                <h2 style="color: var(--primary);"><?php echo $lang === 'ne' ? 'सञ्चालक समिति' : 'Board of Directors'; ?></h2>
                <div class="title-underline mx-auto"></div>
            </div>
            <div class="team-grid">
                <?php foreach($board_members as $member): ?>
                <div class="team-card">
                    <div class="team-image-wrapper">
                        <?php if(!empty($member['photo']) && file_exists($member['photo'])): ?>
                            <img src="<?php echo htmlspecialchars($member['photo']); ?>" alt="<?php echo htmlspecialchars($member['name_' . $lang] ?: ($member['name_en'] ?: $member['name_ne'])); ?>" class="team-photo">
                        <?php else: ?>
                            <div class="team-icon-wrapper">
                                <i class="bi bi-person"></i>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="team-info">
                        <?php $display = get_team_display_data($member, $lang); ?>
                        <span class="team-role"><?php echo htmlspecialchars($display['position']); ?></span>
                        <h4 class="team-name"><?php echo htmlspecialchars($display['name']); ?></h4>
                        <?php if(!empty($member['phone']) || !empty($member['email'])): ?>
                        <div class="team-contact">
                             <?php if(!empty($member['phone'])): ?>
                                <p class="small mb-1"><i class="bi bi-telephone-fill me-2"></i> <?php echo htmlspecialchars($member['phone']); ?></p>
                             <?php endif; ?>
                             <?php if(!empty($member['email'])): ?>
                                <p class="small mb-0"><i class="bi bi-envelope-fill me-2"></i> <?php echo htmlspecialchars($member['email']); ?></p>
                             <?php endif; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Account Committee -->
    <?php if (!empty($account_members)): ?>
    <section class="team-section" style="background: var(--bg-accent);">
        <div class="container">
            <div class="section-title text-center mb-5">
                <h2 style="color: var(--primary);"><?php echo $lang === 'ne' ? 'लेखा समिति' : 'Account Committee'; ?></h2>
                <div class="title-underline mx-auto"></div>
            </div>
            <div class="team-grid">
                <?php foreach($account_members as $member): ?>
                <div class="team-card">
                    <div class="team-image-wrapper">
                        <?php if(!empty($member['photo']) && file_exists($member['photo'])): ?>
                            <img src="<?php echo htmlspecialchars($member['photo']); ?>" alt="<?php echo htmlspecialchars($member['name_' . $lang] ?: ($member['name_en'] ?: $member['name_ne'])); ?>" class="team-photo">
                        <?php else: ?>
                            <div class="team-icon-wrapper">
                                <i class="bi bi-person"></i>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="team-info">
                        <?php $display = get_team_display_data($member, $lang); ?>
                        <span class="team-role"><?php echo htmlspecialchars($display['position']); ?></span>
                        <h4 class="team-name"><?php echo htmlspecialchars($display['name']); ?></h4>
                        <?php if(!empty($member['phone']) || !empty($member['email'])): ?>
                        <div class="team-contact">
                             <?php if(!empty($member['phone'])): ?>
                                <p class="small mb-1"><i class="bi bi-telephone-fill me-2"></i> <?php echo htmlspecialchars($member['phone']); ?></p>
                             <?php endif; ?>
                             <?php if(!empty($member['email'])): ?>
                                <p class="small mb-0"><i class="bi bi-envelope-fill me-2"></i> <?php echo htmlspecialchars($member['email']); ?></p>
                             <?php endif; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Staff Members -->
    <?php if (!empty($staff_members)): ?>
    <section class="team-section">
        <div class="container">
            <div class="section-title text-center mb-5">
                <h2 style="color: var(--primary);"><?php echo $lang === 'ne' ? 'कर्मचारी टोली' : 'Our Staff'; ?></h2>
                <div class="title-underline mx-auto"></div>
            </div>
            <div class="team-grid">
                <?php foreach($staff_members as $member): ?>
                <div class="team-card">
                    <div class="team-image-wrapper">
                        <?php if(!empty($member['photo']) && file_exists($member['photo'])): ?>
                            <img src="<?php echo htmlspecialchars($member['photo']); ?>" alt="<?php echo htmlspecialchars($member['name_' . $lang] ?: $member['name']); ?>" class="team-photo">
                        <?php else: ?>
                            <div class="team-icon-wrapper">
                                <i class="bi bi-person"></i>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="team-info">
                        <?php $display = get_team_display_data($member, $lang); ?>
                        <span class="team-role"><?php echo htmlspecialchars($display['position']); ?></span>
                        <h4 class="team-name"><?php echo htmlspecialchars($display['name']); ?></h4>
                        <?php if(!empty($member['phone']) || !empty($member['email'])): ?>
                        <div class="team-contact">
                             <?php if(!empty($member['phone'])): ?>
                                <p class="small mb-1"><i class="bi bi-telephone-fill me-2"></i> <?php echo htmlspecialchars($member['phone']); ?></p>
                             <?php endif; ?>
                             <?php if(!empty($member['email'])): ?>
                                <p class="small mb-0"><i class="bi bi-envelope-fill me-2"></i> <?php echo htmlspecialchars($member['email']); ?></p>
                             <?php endif; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

<?php include 'footer.php'; ?>
