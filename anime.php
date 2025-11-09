<?php
require_once 'config.php';

$slug = $_GET['slug'] ?? '';

if(empty($slug)) {
    header('Location: index.php');
    exit;
}

// Get anime details
$stmt = $pdo->prepare("SELECT * FROM anime WHERE slug = ?");
$stmt->execute([$slug]);
$anime = $stmt->fetch();

if(!$anime) {
    header('Location: index.php');
    exit;
}

// Get episodes
$stmt = $pdo->prepare("SELECT * FROM episodes WHERE anime_id = ? ORDER BY episode_number ASC");
$stmt->execute([$anime['id']]);
$episodes = $stmt->fetchAll();

// Helper function to get poster URL
function getPosterUrl($poster) {
    if(empty($poster)) {
        return 'uploads/default.jpg';
    }
    if(filter_var($poster, FILTER_VALIDATE_URL)) {
        return $poster;
    }
    return 'uploads/' . $poster;
}

$page_title = $anime['title'];
require_once 'header.php';
?>

<style>
/* Hero Banner Section - Hidden */
.hero-banner {
    display: none;
}

/* Main Content Area */
.anime-detail-container {
    position: relative;
    z-index: 2;
    padding-top: 30px;
    overflow-x: hidden;
}

/* Poster Card */
.poster-card {
    position: relative;
    text-align: center;
    overflow: visible !important; /* show poster fully */
    margin-bottom: 100px; /* give room below for floating poster */
}

/* Background Image Under Poster */
.poster-card::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 110%;
    height: 110%;
    background-image: inherit;
    background-size: cover;
    background-position: center;
    filter: blur(40px);
    opacity: 0.6;
    z-index: -1;
}

.anime-detail-content {
    display: grid;
    grid-template-columns: 250px 1fr;
    gap: 30px;
    margin-bottom: 40px;
}

/* Poster Card */
.poster-card {
    position: relative;
    z-index: 2;
    width: 100%;
}

.poster-image {
    width: 35%;
    border-radius: 12px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.5);
    transition: transform 0.3s;
    position: relative;
    z-index: 2;
    display: block;
    margin: 0 auto; /* Centers horizontally */
    bottom: -90px; /* Adjust this value as needed */
}


.poster-image:hover {
    transform: scale(1.02);
}

.poster-badge {
    position: absolute;
    top: 10px;
    right: 10px;
    background: linear-gradient(135deg, #FF416C, #FF4B2B);
    color: #fff;
    padding: 8px 15px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    box-shadow: 0 4px 15px rgba(255,65,108,0.4);
    display: flex;
    align-items: center;
    gap: 5px;
}

/* Anime Info Section */
.anime-info {
    color: #fff;
    overflow-x: hidden;
}

.anime-title {
    font-size: 36px;
    font-weight: 700;
    margin-top: 90px; /* pushes title below the poster */
    margin-bottom: 10px; /* normal spacing after title */
    line-height: 1.2;
    word-wrap: break-word;
    overflow-wrap: break-word;
    position: relative;
    z-index: 3; /* keeps title above the blurred layer */
    text-align: center; /* centers title under poster */
}

.anime-subtitle {
    font-size: 16px;
    color: #aaa;
    margin-bottom: 10px;
    display: flex;
    align-items: center;
    gap: 5px;
    flex-wrap: wrap;
}

/* Action Buttons */
.action-buttons {
    display: flex;
    gap: 15px;
    margin-bottom: 30px;
    flex-wrap: wrap;
}

.btn-play {
    background: linear-gradient(135deg, #FF416C, #FF4B2B);
    color: #fff;
    padding: 12px 30px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s;
    box-shadow: 0 5px 20px rgba(255,65,108,0.4);
    border: none;
    cursor: pointer;
    font-size: 15px;
}

.btn-play:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(255,65,108,0.6);
}

.btn-play i {
    font-size: 14px;
}

.btn-bookmark {
    background: rgba(255,255,255,0.1);
    color: #fff;
    padding: 12px 25px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s;
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255,255,255,0.2);
    cursor: pointer;
    font-size: 15px;
}

.btn-bookmark:hover {
    background: rgba(255,255,255,0.2);
}

.btn-bookmark.bookmarked {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-color: transparent;
}

.btn-bookmark.bookmarked i {
    animation: bookmarkPulse 0.5s ease;
}

@keyframes bookmarkPulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.3); }
}

/* Meta Info Grid */
.meta-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 15px;
    margin-bottom: 30px;
}

.meta-item {
    display: flex;
    align-items: center;
    gap: 10px;
}

.meta-label {
    color: #888;
    font-size: 14px;
    min-width: 100px;
}

.meta-value {
    color: #fff;
    font-weight: 500;
}

.status-badge {
    background: linear-gradient(45deg, #00ff42, #000);
    padding: 4px 12px;
    border-radius: 15px;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
}

.status-badge.completed {
    background: linear-gradient(45deg, #4100cd, #0e002d);
}

/* Tags */
.tags-section {
    margin-bottom: 30px;
}

.tags-list {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.tag {
    background: rgba(255,255,255,0.1);
    color: #fff;
    padding: 6px 15px;
    border-radius: 20px;
    font-size: 13px;
    border: 1px solid rgba(255,255,255,0.2);
}

/* Synopsis Section */
.synopsis-section {
    background: rgba(255,255,255,0.05);
    padding: 25px;
    border-radius: 12px;
    backdrop-filter: blur(10px);
    margin-bottom: 40px;
}

.synopsis-section h3 {
    color: #fff;
    font-size: 20px;
    margin-bottom: 15px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.synopsis-section p {
    color: #ccc;
    line-height: 1.8;
    font-size: 15px;
}

/* Episodes Section */
.episodes-section {
    background: rgba(255,255,255,0.05);
    padding: 30px;
    border-radius: 12px;
    backdrop-filter: blur(10px);
}

.episodes-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
    flex-wrap: wrap;
    gap: 15px;
}

.episodes-header h3 {
    color: #fff;
    font-size: 22px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.sort-btn {
    background: rgba(255,255,255,0.1);
    color: #fff;
    padding: 10px 20px;
    border-radius: 8px;
    border: 1px solid rgba(255,255,255,0.2);
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 14px;
    transition: all 0.3s;
}

.sort-btn:hover {
    background: rgba(255,255,255,0.2);
}

.episodes-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(80px, 1fr));
    gap: 12px;
}

.episode-btn {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: #fff;
    padding: 12px;
    border-radius: 8px;
    text-decoration: none;
    text-align: center;
    font-weight: 600;
    transition: all 0.3s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    font-size: 14px;
}

.episode-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(102,126,234,0.5);
}

/* Social Share */
.social-share {
    margin-top: 30px;
    padding-top: 20px;
    border-top: 1px solid rgba(255,255,255,0.1);
}

.social-share h4 {
    color: #fff;
    font-size: 16px;
    margin-bottom: 15px;
}

.social-buttons {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.social-btn {
    width: 45px;
    height: 45px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 18px;
    transition: all 0.3s;
    text-decoration: none;
}

.social-btn.facebook { background: #1877F2; }
.social-btn.twitter { background: #1DA1F2; }
.social-btn.telegram { background: #0088cc; }
.social-btn.discord { background: #5865F2; }

.social-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.3);
}

/* Breadcrumb */
.breadcrumb {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 30px;
    font-size: 14px;
    flex-wrap: wrap;
    background: rgba(255, 255, 255, 0.95);
    padding: 12px 20px;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    max-width: 100%;
    overflow-x: hidden;
}

.breadcrumb a {
    color: #555;
    text-decoration: none;
    transition: color 0.3s;
    font-weight: 500;
    white-space: nowrap;
}

.breadcrumb a:hover {
    color: #667eea;
}

.breadcrumb span {
    color: #222;
    font-weight: 600;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.breadcrumb i {
    color: #555;
}

body:not(.dark-mode) .breadcrumb {
    background: rgba(255, 255, 255, 0.95);
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

body:not(.dark-mode) .breadcrumb a {
    color: #555 !important;
}

body:not(.dark-mode) .breadcrumb a:hover {
    color: #667eea !important;
}

body:not(.dark-mode) .breadcrumb span {
    color: #222 !important;
}

body:not(.dark-mode) .breadcrumb i {
    color: #555 !important;
}

body.dark-mode .breadcrumb {
    background: rgba(0, 0, 0, 0.5);
    box-shadow: 0 2px 10px rgba(0,0,0,0.3);
}

body.dark-mode .breadcrumb a {
    color: #aaa;
}

body.dark-mode .breadcrumb a:hover {
    color: #fff;
}

body.dark-mode .breadcrumb span {
    color: #fff;
}

body.dark-mode .breadcrumb i {
    color: #aaa;
}

/* Rating Section */
.rating-section {
    background: linear-gradient(135deg, #FF416C, #FF4B2B);
    padding: 15px 15px;
    border-radius: 12px;
    text-align: center;
    box-shadow: 0 5px 20px rgba(255,65,108,0.4);
    display: inline-block;
    margin: 0 auto;
}

.rating-score {
    font-size: 32px;
    font-weight: 700;
    color: #fff;
    margin-bottom: 0px;
    line-height: 1;
}

.rating-stars {
    font-size: 16px;
    color: #FFD700;
    margin-bottom: 5px;
}

.rating-label {
    font-size: 12px;
    color: rgba(255,255,255,0.9);
}

.rating-container {
    display: flex;
    justify-content: center;
    margin-bottom: 30px;
}

/* Toast Notification */
.toast {
    position: fixed;
    bottom: 30px;
    right: 30px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: #fff;
    padding: 15px 25px;
    border-radius: 10px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.3);
    display: flex;
    align-items: center;
    gap: 10px;
    z-index: 9999;
    animation: slideIn 0.3s ease;
    max-width: 300px;
}

.toast.error {
    background: linear-gradient(135deg, #FF416C, #FF4B2B);
}

@keyframes slideIn {
    from {
        transform: translateX(400px);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}

/* Dark Mode Support */
body:not(.dark-mode) .anime-detail-container {
    background: #f5f5f5;
}

body:not(.dark-mode) .anime-info,
body:not(.dark-mode) .synopsis-section,
body:not(.dark-mode) .episodes-section {
    background: #fff;
    color: #333;
}

body:not(.dark-mode) .anime-title,
body:not(.dark-mode) .episodes-header h3,
body:not(.dark-mode) .synopsis-section h3 {
    color: #333 !important;
}

body:not(.dark-mode) .meta-value,
body:not(.dark-mode) .meta-label {
    color: #333;
}

body:not(.dark-mode) .meta-label {
    color: #666;
}

body:not(.dark-mode) .synopsis-section p {
    color: #555;
}

body:not(.dark-mode) .hero-overlay {
    background: linear-gradient(to bottom, rgba(0,0,0,0.3) 0%, rgba(245,245,245,0.9) 80%, #f5f5f5 100%);
}

body:not(.dark-mode) .anime-subtitle {
    color: #666;
}

body:not(.dark-mode) .anime-subtitle i {
    color: #667eea;
}

body:not(.dark-mode) .tag {
    background: #f0f0f0;
    color: #333;
    border-color: #ddd;
}

body:not(.dark-mode) .tag i {
    color: #667eea;
}

body:not(.dark-mode) .sort-btn {
    background: #f0f0f0;
    color: #333;
    border-color: #ddd;
}

body:not(.dark-mode) .sort-btn:hover {
    background: #e0e0e0;
}

body:not(.dark-mode) .sort-btn i {
    color: #667eea;
}

body:not(.dark-mode) .social-share h4 {
    color: #333 !important;
}

body:not(.dark-mode) .social-share h4 i {
    color: #667eea;
}

body:not(.dark-mode) .episodes-section {
    border: 1px solid #e0e0e0;
}

body:not(.dark-mode) .synopsis-section {
    border: 1px solid #e0e0e0;
}

body:not(.dark-mode) .synopsis-section h3 i {
    color: #667eea;
}

body:not(.dark-mode) .episodes-header h3 i {
    color: #667eea;
}

body:not(.dark-mode) .breadcrumb a {
    color: #666 !important;
}

body:not(.dark-mode) .breadcrumb a:hover {
    color: #333 !important;
}

body:not(.dark-mode) .breadcrumb span {
    color: #333 !important;
}

body:not(.dark-mode) .breadcrumb i {
    color: #555 !important;
}

body:not(.dark-mode) .btn-bookmark {
    background: #f0f0f0;
    color: #333;
    border: 1px solid #ddd;
}

body:not(.dark-mode) .btn-bookmark:hover {
    background: #e0e0e0;
}

body:not(.dark-mode) .btn-bookmark.bookmarked {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: #fff;
    border-color: transparent;
}

body:not(.dark-mode) .meta-item i {
    color: #667eea;
}

/* Dark Mode Styles */
body.dark-mode .anime-info {
    color: #fff;
}

body.dark-mode .anime-title {
    color: #fff;
}

body.dark-mode .anime-subtitle {
    color: #aaa;
}

body.dark-mode .meta-label {
    color: #888;
}

body.dark-mode .meta-value {
    color: #fff;
}

body.dark-mode .tag {
    background: rgba(255,255,255,0.1);
    color: #fff;
    border: 1px solid rgba(255,255,255,0.2);
}

body.dark-mode .synopsis-section {
    background: rgba(255,255,255,0.05);
}

body.dark-mode .synopsis-section h3 {
    color: #fff;
}

body.dark-mode .synopsis-section p {
    color: #ccc;
}

body.dark-mode .episodes-section {
    background: rgba(255,255,255,0.05);
}

body.dark-mode .episodes-header h3 {
    color: #fff;
}

body.dark-mode .sort-btn {
    background: rgba(255,255,255,0.1);
    color: #fff;
    border: 1px solid rgba(255,255,255,0.2);
}

body.dark-mode .sort-btn:hover {
    background: rgba(255,255,255,0.2);
}

body.dark-mode .social-share h4 {
    color: #fff;
}

body.dark-mode .breadcrumb {
    background: rgba(0, 0, 0, 0.5);
}

body.dark-mode .breadcrumb a {
    color: #aaa;
}

body.dark-mode .breadcrumb a:hover {
    color: #fff;
}

body.dark-mode .breadcrumb span {
    color: #fff;
}

body.dark-mode .breadcrumb i {
    color: #aaa;
}

/* Responsive Styles */
@media (max-width: 992px) {
    .anime-detail-content {
        grid-template-columns: 200px 1fr;
        gap: 20px;
    }
    
    .poster-card {
        width: 100%;
    }
    
    .poster-card::before {
        width: 110%;
        height: 110%;
    }
    
    .anime-title {
        font-size: 28px;
    }
    
    .episodes-grid {
        grid-template-columns: repeat(auto-fill, minmax(70px, 1fr));
    }
}

@media (max-width: 768px) {
    .anime-detail-container {
        padding-top: 30px;
        padding-left: 15px;
        padding-right: 15px;
    }
    
    .anime-detail-content {
        grid-template-columns: 1fr;
        gap: 20px;
        max-width: 100%;
    }
    
    .poster-card {
        max-width: 100%;
        width: 100%;
        margin: 0 auto;
        position: relative;
    }
    
    .poster-card::before {
        width: 100%;
        height: 100%;
        filter: blur(50px);
        opacity: 0.7;
    }
    
    .anime-title {
        font-size: 24px;
        text-align: center;
    }
    
    .anime-subtitle {
        justify-content: center;
    }
    
    .action-buttons {
        justify-content: center;
        flex-direction: row;
        max-width: 100%;
    }
    
    .btn-play,
    .btn-bookmark {
        flex: 1;
        max-width: 48%;
        justify-content: center;
        padding: 12px 20px;
        font-size: 14px;
    }
    
    .rating-section {
        padding: 12px 12px;
    }
    
    .rating-score {
        font-size: 28px;
    }
    
    .rating-stars {
        font-size: 14px;
    }
    
    .meta-grid {
        grid-template-columns: 1fr;
    }
    
    .episodes-grid {
        grid-template-columns: repeat(auto-fill, minmax(60px, 1fr));
        gap: 10px;
    }
    
    .episodes-section,
    .synopsis-section {
        padding: 20px;
        max-width: 100%;
        overflow-x: hidden;
    }
    
    .social-buttons {
        justify-content: center;
    }
    
    .toast {
        bottom: 20px;
        right: 20px;
        left: 20px;
        max-width: none;
    }
    
    .breadcrumb {
        padding: 10px 15px;
        font-size: 13px;
    }
}

@media (max-width: 480px) {
    
    
 .anime-detail-container {
        padding-left: 10px;
        padding-right: 10px;
    }
    .poster-card {
        max-width: 100%;
        width: 100%;
    }
    
    .poster-card::before {
        width: 100%;
        height: 100%;
        filter: blur(45px);
        opacity: 0.65;
    }
    
    .anime-title {
        font-size: 20px;
    }
    
    .btn-play,
    .btn-bookmark {
        flex: 1;
        min-width: 45%;
        justify-content: center;
        font-size: 13px;
        padding: 10px 15px;
    }
    
    .btn-play i,
    .btn-bookmark i {
        font-size: 12px;
    }
    
    .action-buttons {
        width: 100%;
        gap: 10px;
    }
    
    .rating-section {
        padding: 10px 15px;
    }
    
    .rating-score {
        font-size: 24px;
    }
    
    .rating-stars {
        font-size: 12px;
    }
    
    .rating-label {
        font-size: 11px;
    }
    
    .episodes-grid {
        grid-template-columns: repeat(auto-fill, minmax(50px, 1fr));
    }
    
    .episode-btn {
        padding: 10px 5px;
        font-size: 12px;
    }
    
    .meta-label {
        min-width: 80px;
        font-size: 13px;
    }
    
    .breadcrumb {
        font-size: 12px;
        padding: 8px 12px;
    }
}

</style>

<div class="hero-banner" style="background-image: url('<?php echo getPosterUrl($anime['poster']); ?>');">
    <div class="hero-overlay"></div>
</div>

<!-- <div class="anime-detail-container"> ... </div> -->
    <div class="container">
        <div class="breadcrumb">
            <a href="/"><i class="fas fa-home"></i> Home</a>
            <i class="fas fa-chevron-right"></i>
            <span><?php echo htmlspecialchars($anime['title']); ?></span>
        </div>
        
        <div class="anime-detail-content">
            <div class="poster-card" style="background-image: url('<?php echo getPosterUrl($anime['poster']); ?>');">
                <img src="<?php echo getPosterUrl($anime['poster']); ?>" 
                     alt="<?php echo htmlspecialchars($anime['title']); ?>"
                     class="poster-image"
                     onerror="this.src='uploads/default.jpg'">
                <?php if($anime['is_hot']): ?>
                    <div class="poster-badge">
                        <i class="fas fa-fire"></i> POPULAR
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- <div class="anime-info">
</div> -->
                <h1 class="anime-title"><?php echo htmlspecialchars($anime['title']); ?></h1>
                <?php if($anime['zh_name']): ?>
                    <div class="anime-subtitle">
                        <i class="fas fa-language"></i>
                        <?php echo htmlspecialchars($anime['zh_name']); ?>
                    </div>
                <?php endif; ?>
                
                <div class="action-buttons">
                    <?php if(count($episodes) > 0): ?>
                        <a href="https://www.novadonghua.top/watch.php?slug=<?php echo $episodes[0]['slug']; ?>" class="btn-play">
                            <i class="fas fa-play"></i> Play Now
                        </a>
                    <?php endif; ?>
                    <button class="btn-bookmark" id="bookmarkBtn" onclick="toggleBookmark()">
                        <i class="fas fa-bookmark"></i> <span id="bookmarkText">Bookmark</span>
                    </button>
                </div>
                
                <div class="rating-container">
                    <div class="rating-section">
                     
                        <div class="rating-stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                        </div>
                        <div class="rating-label">Rating 9.2</div>
                    </div>
                </div>
                
                <div class="meta-grid">
                    <div class="meta-item">
                        <span class="meta-label"><i class="fas fa-tv"></i> Network:</span>
                        <span class="meta-value">Tencent Video, Youku</span>
                    </div>
                    <div class="meta-item">
                        <span class="meta-label"><i class="fas fa-film"></i> Episodes:</span>
                        <span class="meta-value"><?php echo count($episodes); ?></span>
                    </div>
                    <div class="meta-item">
                        <span class="meta-label"><i class="fas fa-info-circle"></i> Status:</span>
                        <span class="meta-value">
                            <span class="status-badge <?php echo $anime['status']; ?>">
                                <?php echo ucfirst($anime['status']); ?>
                            </span>
                        </span>
                    </div>
                    <div class="meta-item">
                        <span class="meta-label"><i class="fas fa-calendar"></i> Released:</span>
                        <span class="meta-value">
                            <?php echo date('M d, Y', strtotime($anime['update_date'])); ?>
                        </span>
                    </div>
                    <div class="meta-item">
                        <span class="meta-label"><i class="fas fa-clock"></i> Duration:</span>
                        <span class="meta-value">20 min per ep</span>
                    </div>
                    <div class="meta-item">
                        <span class="meta-label"><i class="fas fa-globe"></i> Country:</span>
                        <span class="meta-value">China</span>
                    </div>
                    <?php if($anime['type']): ?>
                    <div class="meta-item">
                        <span class="meta-label"><i class="fas fa-tag"></i> Type:</span>
                        <span class="meta-value"><?php echo htmlspecialchars($anime['type']); ?></span>
                    </div>
                    <?php endif; ?>
                    <div class="meta-item">
                        <span class="meta-label"><i class="fas fa-user"></i> Studio:</span>
                        <span class="meta-value">Motion Magic</span>
                    </div>
                </div>
                
                <div class="tags-section">
                    <div class="tags-list">
                        <span class="tag"><i class="fas fa-tag"></i> Action</span>
                        <span class="tag"><i class="fas fa-tag"></i> Adventure</span>
                        <span class="tag"><i class="fas fa-tag"></i> Fantasy</span>
                        <span class="tag"><i class="fas fa-tag"></i> Martial Art</span>
                        <span class="tag"><i class="fas fa-tag"></i> Romance</span>
                    </div>
                </div>
                
                
                <div class="social-share">
                    <h4><i class="fas fa-share-alt"></i> Share This:</h4>
                    <div class="social-buttons">
                        <a href="https://www.facebook.com/novadonghua" class="social-btn facebook" target="_blank">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="https://x.com/donghivenews" class="social-btn twitter" target="_blank">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="https://t.me/novadonghua" class="social-btn telegram" target="_blank">
                            <i class="fab fa-telegram"></i>
                        </a>
                        <a href="https://discord.gg/HYzb5uJBYg" class="social-btn discord" target="_blank">
                            <i class="fab fa-discord"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <?php if($anime['synopsis']): ?>
        <div class="synopsis-section">
            <h3><i class="fas fa-align-left"></i> Synopsis</h3>
            <p><?php echo nl2br(htmlspecialchars($anime['synopsis'])); ?></p>
        </div>
        <?php endif; ?>
        
        <?php if(count($episodes) > 0): ?>
        <div class="episodes-section">
            <div class="episodes-header">
                <h3><i class="fas fa-list"></i> Episodes</h3>
                <button class="sort-btn" onclick="toggleOrder()">
                    <i class="fas fa-sort"></i> <span id="orderText">Reverse Order</span>
                </button>
            </div>
            <div class="episodes-grid" id="episodesGrid">
                <?php foreach($episodes as $episode): ?>
                    <a href="https://www.novadonghua.top/watch.php?slug=<?php echo $episode['slug']; ?>" class="episode-btn">
                        <i class="fas fa-play"></i> <?php echo $episode['episode_number']; ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</main>

<script>
// Anime data for bookmarking
const animeData = {
    id: <?php echo $anime['id']; ?>,
    title: <?php echo json_encode($anime['title']); ?>,
    slug: <?php echo json_encode($anime['slug']); ?>,
    poster: <?php echo json_encode($anime['poster']); ?>
};

// Get bookmarks from localStorage
function getBookmarks() {
    const bookmarks = localStorage.getItem('animeBookmarks');
    return bookmarks ? JSON.parse(bookmarks) : [];
}

// Check if current anime is bookmarked
function isBookmarked() {
    const bookmarks = getBookmarks();
    return bookmarks.some(b => b.id == animeData.id);
}

// Update bookmark button UI
function updateBookmarkButton() {
    const btn = document.getElementById('bookmarkBtn');
    const text = document.getElementById('bookmarkText');
    
    if(isBookmarked()) {
        btn.classList.add('bookmarked');
        text.textContent = 'Bookmarked';
    } else {
        btn.classList.remove('bookmarked');
        text.textContent = 'Bookmark';
    }
}

// Show toast notification
function showToast(message, isError = false) {
    // Remove existing toast if any
    const existingToast = document.querySelector('.toast');
    if(existingToast) {
        existingToast.remove();
    }
    
    const toast = document.createElement('div');
    toast.className = 'toast' + (isError ? ' error' : '');
    toast.innerHTML = `
        <i class="fas fa-${isError ? 'exclamation-circle' : 'check-circle'}"></i>
        <span>${message}</span>
    `;
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.style.animation = 'slideIn 0.3s ease reverse';
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

// Toggle bookmark
function toggleBookmark() {
    let bookmarks = getBookmarks();
    
    if(isBookmarked()) {
        // Remove bookmark
        bookmarks = bookmarks.filter(b => b.id != animeData.id);
        localStorage.setItem('animeBookmarks', JSON.stringify(bookmarks));
        updateBookmarkButton();
        showToast('Removed from bookmarks');
    } else {
        // Add bookmark
        const newBookmark = {
            ...animeData,
            bookmarkedAt: new Date().toLocaleDateString('en-US', { 
                month: 'short', 
                day: 'numeric', 
                year: 'numeric' 
            })
        };
        bookmarks.push(newBookmark);
        localStorage.setItem('animeBookmarks', JSON.stringify(bookmarks));
        updateBookmarkButton();
        showToast('Added to bookmarks!');
    }
}

// Toggle episode order
function toggleOrder() {
    const grid = document.getElementById('episodesGrid');
    const items = Array.from(grid.children);
    items.reverse();
    grid.innerHTML = '';
    items.forEach(item => grid.appendChild(item));
    
    const orderText = document.getElementById('orderText');
    orderText.textContent = orderText.textContent === 'Reverse Order' ? 'Normal Order' : 'Reverse Order';
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    updateBookmarkButton();
});
</script>

<?php require_once 'footer.php'; ?>