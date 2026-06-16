<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$host = 'localhost';
$dbname = 'db_wuwa';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Koneksi gagal: " . $e->getMessage());
}

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $category = $_POST['category'];
    $content = $_POST['content'];
    $author = $_SESSION['username'];
    
    if (empty($title) || empty($content)) {
        $error = "Judul dan konten harus diisi!";
    } else {
        $stmt = $pdo->prepare("INSERT INTO news (title, category, content, author) VALUES (?, ?, ?, ?)");
        $stmt->execute([$title, $category, $content, $author]);
        $success = "Berita berhasil ditambahkan!";
        header("refresh:2; url=../dashboard.php");
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Berita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #0a0a2a, #1a1a4a); font-family: 'Segoe UI', sans-serif; }
        .card { background: rgba(255,255,255,0.1); border-radius: 20px; border: none; }
        .card label { color: white; font-weight: bold; }
        .card input, .card textarea, .card select { background: rgba(255,255,255,0.2); border: none; color: white; }
        .btn-submit { background: linear-gradient(135deg, #00d4ff, #0066ff); border: none; padding: 10px 25px; border-radius: 25px; color: white; }
        .btn-back { background: #6c5ce7; border: none; padding: 10px 25px; border-radius: 25px; color: white; text-decoration: none; }
    </style>
</head>
<body>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card p-4">
                <h2 class="text-white text-center">➕ Tambah Berita Baru</h2>
                <?php if($error): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>
                <?php if($success): ?>
                    <div class="alert alert-success"><?= $success ?></div>
                <?php endif; ?>
                <form method="POST">
                    <div class="mb-3">
                        <label>Judul Berita</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Kategori</label>
                        <select name="category" class="form-select">
                            <option value="update">Update</option>
                            <option value="event">Event</option>
                            <option value="announcement">Pengumuman</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Konten</label>
                        <textarea name="content" rows="6" class="form-control" required></textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn-submit">Simpan</button>
                        <a href="../dashboard.php" class="btn-back">Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>