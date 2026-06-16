<?php
require_once 'includes/config.php';
redirectIfNotLoggedIn();

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

$stmt = $pdo->prepare("SELECT karakter_name FROM user_favorites WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$favorites = $stmt->fetchAll(PDO::FETCH_COLUMN);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Wuthering Waves</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: linear-gradient(135deg, #0a0a2a, #1a1a4a); font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; min-height: 100vh; }
        .navbar { background: rgba(0,0,0,0.9); padding: 15px 0; }
        .navbar-brand { color: white !important; font-weight: bold; }
        .navbar-brand i { color: #00d4ff; }
        .dashboard-container { padding: 40px 0; }
        .welcome-card { background: rgba(255,255,255,0.1); backdrop-filter: blur(10px); border-radius: 20px; padding: 40px; margin-bottom: 30px; text-align: center; }
        .welcome-card h1 { color: white; margin-bottom: 10px; }
        .welcome-card p { color: #aaa; }
        .stats-card { background: rgba(255,255,255,0.05); border-radius: 15px; padding: 25px; text-align: center; transition: 0.3s; height: 100%; }
        .stats-card:hover { transform: translateY(-5px); background: rgba(255,255,255,0.1); }
        .stats-card i { font-size: 3rem; color: #00d4ff; margin-bottom: 15px; }
        .stats-card h3 { color: white; font-size: 2rem; margin-bottom: 5px; }
        .stats-card p { color: #aaa; margin-bottom: 0; }
        .favorites-section { background: rgba(255,255,255,0.05); border-radius: 20px; padding: 30px; margin-top: 30px; }
        .favorites-section h3 { color: white; margin-bottom: 20px; }
        .favorite-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 15px; }
        .favorite-item { background: rgba(255,255,255,0.1); border-radius: 10px; padding: 10px; text-align: center; transition: 0.3s; }
        .favorite-item:hover { transform: translateY(-3px); background: rgba(255,255,255,0.15); }
        .favorite-item img { width: 100%; height: 120px; object-fit: cover; border-radius: 10px; margin-bottom: 10px; }
        .favorite-item p { color: white; margin: 0; font-size: 0.9rem; }
        .empty-fav { text-align: center; padding: 40px; color: #aaa; }
        .btn-logout { background: #ff4757; border: none; padding: 8px 20px; border-radius: 25px; color: white; text-decoration: none; }
        .btn-logout:hover { background: #ff3344; color: white; }
        .btn-primary-custom { background: linear-gradient(135deg, #00d4ff, #0066ff); border: none; padding: 10px 25px; border-radius: 25px; color: white; text-decoration: none; }
        .btn-primary-custom:hover { transform: translateY(-2px); color: white; }
        .btn-success-custom { background: linear-gradient(135deg, #00b894, #55efc4); border: none; padding: 10px 25px; border-radius: 25px; color: white; text-decoration: none; }
        .btn-success-custom:hover { transform: translateY(-2px); color: white; }
        .footer { background: rgba(0,0,0,0.5); padding: 30px 0; text-align: center; color: #888; margin-top: 40px; }
        .admin-section { background: rgba(255,255,255,0.05); border-radius: 20px; padding: 30px; margin-top: 30px; }
        .admin-section h3 { color: white; margin-bottom: 20px; }
        .table-custom { color: white; background: rgba(255,255,255,0.05); border-radius: 15px; overflow: hidden; }
        .table-custom th, .table-custom td { padding: 15px; border-color: rgba(255,255,255,0.1); }
        .btn-edit { background: #f39c12; color: white; padding: 5px 12px; border-radius: 20px; text-decoration: none; font-size: 0.8rem; }
        .btn-edit:hover { background: #e67e22; color: white; }
        .btn-delete { background: #e74c3c; color: white; padding: 5px 12px; border-radius: 20px; text-decoration: none; font-size: 0.8rem; }
        .btn-delete:hover { background: #c0392b; color: white; }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="container">
        <a class="navbar-brand" href="index.html">
            <i class="fas fa-waveform"></i> Wuthering Waves
        </a>
        <div>
            <a href="karakter.html" class="btn-primary-custom me-2">⭐ Lihat Karakter</a>
            <a href="auth/logout.php" class="btn-logout">🚪 Logout</a>
        </div>
    </div>
</nav>

<div class="container dashboard-container">
    <!-- WELCOME CARD -->
    <div class="welcome-card">
        <i class="fas fa-user-circle" style="font-size: 4rem; color: #00d4ff; margin-bottom: 15px;"></i>
        <h1>Selamat Datang, <?= htmlspecialchars($_SESSION['username']) ?>! 🌊</h1>
        <p>Ini adalah dashboard pribadi Anda untuk mengelola favorit dan konten website</p>
    </div>
    
    <!-- STATS -->
    <div class="row g-4">
        <div class="col-md-4">
            <div class="stats-card">
                <i class="fas fa-users"></i>
                <h3><?= count($favorites) ?></h3>
                <p>Karakter Favorit</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stats-card">
                <i class="fas fa-calendar-alt"></i>
                <h3><?= date('d/m/Y', strtotime($user['created_at'])) ?></h3>
                <p>Member Sejak</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stats-card">
                <i class="fas fa-star"></i>
                <h3>49+</h3>
                <p>Total Karakter</p>
            </div>
        </div>
    </div>
    
    <!-- KELOLA BERITA -->
    <div class="admin-section">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3><i class="fas fa-newspaper"></i> 📰 Kelola Berita</h3>
            <a href="admin/news_add.php" class="btn-success-custom">
                <i class="fas fa-plus"></i> Tambah Berita
            </a>
        </div>
        
        <div id="newsList" class="table-responsive">
            <table class="table table-custom">
                <thead>
                    <tr><th>ID</th><th>Judul</th><th>Kategori</th><th>Tanggal</th><th>Aksi</th></tr>
                </thead>
                <tbody id="newsTableBody">
                    <tr><td colspan="5" class="text-center">Memuat data...</td></tr>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- FAVORITES -->
    <div class="favorites-section">
        <h3><i class="fas fa-heart" style="color: #ff4757;"></i> Karakter Favoritmu</h3>
        
        <?php if (empty($favorites)): ?>
            <div class="empty-fav">
                <i class="fas fa-heart-broken" style="font-size: 3rem; margin-bottom: 15px;"></i>
                <p>Belum ada karakter favorit.</p>
                <a href="karakter.html" class="btn-primary-custom">+ Tambah Favorit</a>
            </div>
        <?php else: ?>
            <div class="favorite-grid">
                <?php foreach($favorites as $fav): ?>
                    <div class="favorite-item">
                        <img src="img/<?= strtolower(str_replace(' ', '', str_replace('(', '', str_replace(')', '', $fav)))) ?>.jpg" 
                             alt="<?= htmlspecialchars($fav) ?>"
                             onerror="this.src='https://via.placeholder.com/150x120/1a1a3a/fff?text='+encodeURIComponent('<?= htmlspecialchars($fav) ?>')">
                        <p><?= htmlspecialchars($fav) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<footer class="footer">
    <div class="container">
        <p>&copy; 2026 Wuthering Waves Fan Website | Tidak terafiliasi dengan Kuro Games</p>
    </div>
</footer>

<script>
function loadNews() {
    fetch('admin/news_api.php')
        .then(response => response.json())
        .then(data => {
            const tbody = document.getElementById('newsTableBody');
            if (!data || data.length === 0) {
                tbody.innerHTML = ' etxek<td colspan="5" class="text-center">Belum ada berita</td></tr>';
                return;
            }
            tbody.innerHTML = data.map(news => `
                <tr>
                    <td>${news.id}</td>
                    <td>${news.title}</td>
                    <td><span class="badge bg-info">${news.category}</span></td>
                    <td>${news.created_at}</td>
                    <td>
                        <a href="admin/news_edit.php?id=${news.id}" class="btn-edit">Edit</a>
                        <a href="admin/news_delete.php?id=${news.id}" class="btn-delete" onclick="return confirm('Yakin hapus?')">Hapus</a>
                    </td>
                </tr>
            `).join('');
        })
        .catch(error => {
            document.getElementById('newsTableBody').innerHTML = '<tr><td colspan="5" class="text-center">Gagal memuat data</td></tr>';
        });
}
document.addEventListener('DOMContentLoaded', loadNews);
</script>

</body>
</html>