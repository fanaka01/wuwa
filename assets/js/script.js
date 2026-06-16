// ========================================
// WUTHERING WAVES - MAIN JAVASCRIPT
// ========================================

// ===== CEK STATUS LOGIN =====
async function checkLoginStatus() {
    try {
        const response = await fetch('auth/check_login.php');
        const data = await response.json();

        const authButtons = document.getElementById('authButtons');

        if (!authButtons) return;

        if (data.logged_in) {
            authButtons.innerHTML = `
                <div class="dropdown">
                    <button class="btn btn-outline-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user-circle"></i> ${data.username}
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="auth/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                    </ul>
                </div>
            `;
        } else {
            authButtons.innerHTML = `
                <a href="auth/login.php" class="btn btn-outline-light btn-sm me-2">Login</a>
                <a href="auth/register.php" class="btn btn-primary btn-sm">Daftar</a>
            `;
        }
    } catch (error) {
        console.error('Error checking login status:', error);
        const authButtons = document.getElementById('authButtons');
        if (authButtons) {
            authButtons.innerHTML = `
                <a href="auth/login.php" class="btn btn-outline-light btn-sm me-2">Login</a>
                <a href="auth/register.php" class="btn btn-primary btn-sm">Daftar</a>
            `;
        }
    }
}

// ===== SCROLL TO TOP BUTTON =====
function initScrollTop() {
    const scrollTop = document.getElementById('scrollTop');
    if (!scrollTop) return;

    window.addEventListener('scroll', function () {
        if (window.scrollY > 300) {
            scrollTop.style.display = 'block';
        } else {
            scrollTop.style.display = 'none';
        }
    });

    scrollTop.addEventListener('click', function () {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
}

// ===== DARK MODE TOGGLE =====
function initDarkMode() {
    const darkModeToggle = document.getElementById('darkModeToggle');
    if (!darkModeToggle) return;

    let darkMode = false;
    darkModeToggle.addEventListener('click', function () {
        darkMode = !darkMode;
        if (darkMode) {
            document.body.style.background = '#0a0a1a';
            document.body.style.color = 'white';
            darkModeToggle.innerHTML = '<i class="fas fa-sun"></i>';
        } else {
            document.body.style.background = '';
            document.body.style.color = '';
            darkModeToggle.innerHTML = '<i class="fas fa-moon"></i>';
        }
    });
}

// ===== COMMENT SYSTEM (Local Storage) =====
function initCommentSystem() {
    const commentForm = document.getElementById('commentForm');
    const commentList = document.getElementById('commentList');
    const commentName = document.getElementById('commentName');
    const commentText = document.getElementById('commentText');

    if (!commentForm || !commentList) return;

    function loadComments() {
        const comments = JSON.parse(localStorage.getItem('wuwa_comments') || '[]');
        commentList.innerHTML = comments.map(comment => `
            <div class="comment-card">
                <div class="comment-author">${escapeHtml(comment.name)}</div>
                <div class="comment-date">${comment.date}</div>
                <div class="comment-text">${escapeHtml(comment.text)}</div>
            </div>
        `).join('');
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    commentForm.addEventListener('submit', function (e) {
        e.preventDefault();
        if (!commentName.value || !commentText.value) return;

        const comments = JSON.parse(localStorage.getItem('wuwa_comments') || '[]');
        comments.unshift({
            name: commentName.value,
            text: commentText.value,
            date: new Date().toLocaleDateString('id-ID')
        });
        localStorage.setItem('wuwa_comments', JSON.stringify(comments));
        commentName.value = '';
        commentText.value = '';
        loadComments();
    });

    loadComments();
}

// ===== FILTER KARAKTER =====
function initCharacterFilter() {
    const filterBtns = document.querySelectorAll('.filter-btn');
    const searchInput = document.getElementById('searchCharacter');
    const karakterCards = document.querySelectorAll('.karakter-card');

    if (!filterBtns.length) return;

    function filterCharacters() {
        const activeFilter = document.querySelector('.filter-btn.active')?.dataset.filter || 'all';
        const searchTerm = searchInput ? searchInput.value.toLowerCase() : '';

        karakterCards.forEach(card => {
            const element = card.dataset.element;
            const rarity = card.dataset.rarity;
            const nama = card.querySelector('.karakter-info h3')?.innerText.toLowerCase() || '';

            let matchFilter = false;
            if (activeFilter === 'all') {
                matchFilter = true;
            } else if (activeFilter === '5star' || activeFilter === '4star') {
                matchFilter = rarity === activeFilter;
            } else {
                matchFilter = element === activeFilter;
            }

            const matchSearch = nama.includes(searchTerm);

            if (matchFilter && matchSearch) {
                card.classList.remove('hide');
            } else {
                card.classList.add('hide');
            }
        });
    }

    filterBtns.forEach(btn => {
        btn.addEventListener('click', function () {
            filterBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            filterCharacters();
        });
    });

    if (searchInput) {
        searchInput.addEventListener('keyup', filterCharacters);
    }
}

// ===== MODAL KOMENTAR KARAKTER =====
function initCharCommentModal() {
    const modal = document.getElementById('charCommentModal');
    if (!modal) return;

    let currentKarakter = '';

    window.openCommentModal = function (karakterName) {
        currentKarakter = karakterName;
        document.getElementById('modalKarakterName').innerText = karakterName;
        const ratingStars = document.querySelectorAll('.rating-star');
        ratingStars.forEach(star => {
            star.classList.remove('active');
            star.style.color = '#555';
        });
        document.getElementById('modalCommentText').value = '';
        document.getElementById('modalRating').value = '0';
        new bootstrap.Modal(modal).show();
    };

    const ratingStars = document.querySelectorAll('.rating-star');
    ratingStars.forEach(star => {
        star.addEventListener('click', function () {
            const value = parseInt(this.dataset.value);
            document.getElementById('modalRating').value = value;
            ratingStars.forEach((s, i) => {
                if (i < value) {
                    s.classList.add('active');
                    s.style.color = '#ffd700';
                } else {
                    s.classList.remove('active');
                    s.style.color = '#555';
                }
            });
        });
    });

    const saveCommentBtn = document.getElementById('saveCommentBtn');
    if (saveCommentBtn) {
        saveCommentBtn.addEventListener('click', function () {
            const rating = document.getElementById('modalRating').value;
            const comment = document.getElementById('modalCommentText').value;

            if (!rating || rating === '0') {
                alert('Silakan beri rating bintang terlebih dahulu!');
                return;
            }
            if (!comment.trim()) {
                alert('Silakan tulis komentar!');
                return;
            }

            // Simpan ke localStorage
            const comments = JSON.parse(localStorage.getItem('wuwa_char_comments') || '{}');
            if (!comments[currentKarakter]) {
                comments[currentKarakter] = [];
            }
            comments[currentKarakter].unshift({
                rating: parseInt(rating),
                comment: comment,
                date: new Date().toLocaleDateString('id-ID'),
                user: 'Pengunjung'
            });
            localStorage.setItem('wuwa_char_comments', JSON.stringify(comments));

            alert('Komentar berhasil disimpan!');
            bootstrap.Modal.getInstance(modal).hide();
        });
    }
}

// ===== FAVORITE KARAKTER =====
function initFavoriteButtons() {
    const favBtns = document.querySelectorAll('.btn-fav');
    
    // Load favorites from localStorage
    let favorites = JSON.parse(localStorage.getItem('wuwa_favorites') || '[]');
    
    function updateFavoriteButtons() {
        favBtns.forEach(btn => {
            const karakterName = btn.dataset.karakter;
            if (favorites.includes(karakterName)) {
                btn.classList.add('active');
                btn.innerHTML = '<i class="fas fa-heart"></i>';
            } else {
                btn.classList.remove('active');
                btn.innerHTML = '<i class="far fa-heart"></i>';
            }
        });
    }
    
    favBtns.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.stopPropagation();
            const karakterName = this.dataset.karakter;
            const index = favorites.indexOf(karakterName);
            
            if (index === -1) {
                favorites.push(karakterName);
                this.classList.add('active');
                this.innerHTML = '<i class="fas fa-heart"></i>';
            } else {
                favorites.splice(index, 1);
                this.classList.remove('active');
                this.innerHTML = '<i class="far fa-heart"></i>';
            }
            
            localStorage.setItem('wuwa_favorites', JSON.stringify(favorites));
        });
    });
    
    updateFavoriteButtons();
}

// ===== INIT ALL =====
document.addEventListener('DOMContentLoaded', function () {
    checkLoginStatus();
    initScrollTop();
    initDarkMode();
    initCommentSystem();
    initCharacterFilter();
    initCharCommentModal();
    initFavoriteButtons();
});