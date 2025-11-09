<?php
require_once 'config.php';

$page_title = 'My Bookmarks - ' . SITE_NAME;
require_once 'header.php';
?>

<style>
/* ========== LIGHT MODE ========== */
.bookmarks-container {
    background: #fff;
    border-radius: 15px;
    padding: 30px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    margin-bottom: 30px;
}

.bookmarks-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    flex-wrap: wrap;
    gap: 15px;
}

.bookmarks-header h1 {
    font-size: 32px;
    color: #333;
    display: flex;
    align-items: center;
    gap: 12px;
}

.bookmarks-header h1 i {
    color: #667eea;
}

.clear-all-btn {
    background: linear-gradient(135deg, #FF416C 0%, #FF4B2B 100%);
    color: #fff;
    padding: 12px 25px;
    border-radius: 25px;
    border: none;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 8px;
    font-weight: 600;
    transition: all 0.3s;
}

.clear-all-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(255,65,108,0.4);
}

.bookmarks-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
    gap: 25px;
}

.bookmark-card {
    background: #fff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    transition: all 0.3s;
    position: relative;
}

.bookmark-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.2);
}

.bookmark-poster {
    position: relative;
    padding-top: 140%;
    overflow: hidden;
}

.bookmark-poster img {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.remove-bookmark {
    position: absolute;
    top: 10px;
    right: 10px;
    width: 35px;
    height: 35px;
    background: rgba(255,65,108,0.9);
    border: none;
    border-radius: 50%;
    color: #fff;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    transition: all 0.3s;
    z-index: 2;
}

.remove-bookmark:hover {
    background: #FF416C;
    transform: scale(1.1);
}

.bookmark-info {
    padding: 15px;
}

.bookmark-title {
    font-size: 15px;
    font-weight: 600;
    color: #333;
    margin-bottom: 8px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    line-height: 1.4;
}

.bookmark-meta {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 12px;
    color: #666;
}

.bookmark-meta i {
    color: #667eea;
}

.bookmark-link {
    text-decoration: none;
    display: block;
}

.empty-bookmarks {
    text-align: center;
    padding: 60px 20px;
}

.empty-bookmarks i {
    font-size: 64px;
    color: #ccc;
    margin-bottom: 20px;
}

.empty-bookmarks h3 {
    font-size: 24px;
    color: #666;
    margin-bottom: 10px;
}

.empty-bookmarks p {
    color: #999;
    margin-bottom: 20px;
}

.browse-btn {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: #fff;
    padding: 12px 25px;
    border-radius: 25px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s;
}

.browse-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(102,126,234,0.4);
}

.bookmarks-count {
    background: #f8f9fa;
    padding: 12px 20px;
    border-radius: 10px;
    margin-bottom: 25px;
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 15px;
    color: #555;
}

.bookmarks-count i {
    color: #667eea;
    font-size: 18px;
}

/* ========== DARK MODE ========== */
body.dark-mode .bookmarks-container {
    background: linear-gradient(45deg, #1a0033, #000);
    box-shadow: 0 0 20px rgba(102,126,234,0.3);
}

body.dark-mode .bookmarks-header h1 {
    color: #fff;
}

body.dark-mode .bookmarks-header h1 i {
    color: #00ff9d;
}

body.dark-mode .bookmark-card {
    background: rgba(255,255,255,0.05);
    box-shadow: 0 5px 15px rgba(0,255,157,0.1);
}

body.dark-mode .bookmark-card:hover {
    box-shadow: 0 15px 35px rgba(0,255,157,0.3);
}

body.dark-mode .bookmark-title {
    color: #fff;
}

body.dark-mode .bookmark-meta {
    color: #bbb;
}

body.dark-mode .bookmark-meta i {
    color: #00ff9d;
}

body.dark-mode .bookmarks-count {
    background: rgba(255,255,255,0.05);
    color: #eee;
}

body.dark-mode .bookmarks-count i {
    color: #00ff9d;
}

body.dark-mode .empty-bookmarks h3 {
    color: #eee;
}

body.dark-mode .empty-bookmarks p {
    color: #999;
}

body.dark-mode .clear-all-btn {
    background: linear-gradient(135deg, #ff0066 0%, #cc0044 100%);
}

@media (max-width: 768px) {
    .bookmarks-grid {
        grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
        gap: 15px;
    }
    
    .bookmarks-header h1 {
        font-size: 24px;
    }
}
</style>

<main class="main-content">
    <div class="container">
        <div class="bookmarks-container">
            <div class="bookmarks-header">
                <h1><i class="fas fa-bookmark"></i> My Bookmarks</h1>
                <button class="clear-all-btn" onclick="clearAllBookmarks()" id="clearAllBtn" style="display: none;">
                    <i class="fas fa-trash"></i> Clear All
                </button>
            </div>
            
            <div class="bookmarks-count" id="bookmarksCount" style="display: none;">
                <i class="fas fa-heart"></i>
                <span>You have <strong id="countNumber">0</strong> bookmarked anime</span>
            </div>
            
            <div class="bookmarks-grid" id="bookmarksGrid">
                
            </div>
        </div>
    </div>
</main>

<script>
// Get bookmarks from localStorage
function getBookmarks() {
    const bookmarks = localStorage.getItem('animeBookmarks');
    return bookmarks ? JSON.parse(bookmarks) : [];
}

// Remove bookmark
function removeBookmark(animeId) {
    if(confirm('Remove this anime from bookmarks?')) {
        let bookmarks = getBookmarks();
        bookmarks = bookmarks.filter(b => b.id != animeId);
        localStorage.setItem('animeBookmarks', JSON.stringify(bookmarks));
        loadBookmarks();
    }
}

// Clear all bookmarks
function clearAllBookmarks() {
    if(confirm('Are you sure you want to clear all bookmarks?')) {
        localStorage.removeItem('animeBookmarks');
        loadBookmarks();
    }
}

// Helper function to get poster URL
function getPosterUrl(poster) {
    if(!poster) return 'uploads/default.jpg';
    // Check if it's a full URL
    if(poster.startsWith('http://') || poster.startsWith('https://')) {
        return poster;
    }
    // Otherwise it's a local file
    return 'uploads/' + poster;
}

// Load and display bookmarks
function loadBookmarks() {
    const bookmarks = getBookmarks();
    const grid = document.getElementById('bookmarksGrid');
    const countDiv = document.getElementById('bookmarksCount');
    const countNumber = document.getElementById('countNumber');
    const clearBtn = document.getElementById('clearAllBtn');
    
    if(bookmarks.length === 0) {
        grid.innerHTML = `
            <div class="empty-bookmarks">
                <i class="fas fa-bookmark"></i>
                <h3>No Bookmarks Yet</h3>
                <p>Start adding your favorite anime to bookmarks!</p>
                <a href="/" class="browse-btn">
                    <i class="fas fa-search"></i> Browse Anime
                </a>
            </div>
        `;
        countDiv.style.display = 'none';
        clearBtn.style.display = 'none';
        return;
    }
    
    countDiv.style.display = 'flex';
    clearBtn.style.display = 'flex';
    countNumber.textContent = bookmarks.length;
    
    grid.innerHTML = bookmarks.map(anime => `
        <div class="bookmark-card">
            <button class="remove-bookmark" onclick="removeBookmark(${anime.id})" title="Remove bookmark">
                <i class="fas fa-times"></i>
            </button>
            <a href="anime.php?slug=${anime.slug}" class="bookmark-link">
                <div class="bookmark-poster">
                    <img src="${getPosterUrl(anime.poster)}" 
                         alt="${anime.title}"
                         onerror="this.src='uploads/default.jpg'">
                </div>
                <div class="bookmark-info">
                    <div class="bookmark-title">${anime.title}</div>
                    <div class="bookmark-meta">
                        <i class="fas fa-calendar"></i>
                        <span>Added ${anime.bookmarkedAt}</span>
                    </div>
                </div>
            </a>
        </div>
    `).join('');
}

// Load bookmarks on page load
document.addEventListener('DOMContentLoaded', loadBookmarks);
</script>

<?php require_once 'footer.php'; ?>