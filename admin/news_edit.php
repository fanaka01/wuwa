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

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM news WHERE id = ?");
$stmt->execute([$id]);
$news = $stmt->fetch();

if (!$news) {
    header("Location: ../dashboard.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $category = $_POST['category'];
    $content = $_POST['content'];
    
    $stmt = $pdo->prepare("UPDATE news SET title = ?, category = ?, content = ? WHERE id = ?");
    $stmt->execute([$title, $category, $content, $id]);
    header("Location: ../dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Berita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #0a0a2a, #1a1a4a); }
        .card { background: rgba(255,255,255,0.1); border-radius: 20px; border: none; }
        .card label { color: white; font-weight: bold; }
        .card input, .card textarea, .card select { background: rgba(255,255,255,0.2); border: none; color: white; }
        .btn-submit { background: linear-gradient(135deg, #f39c12, #e67e22); border: none; padding: 10px 25px; border-radius: 25px; color: white; }
        .btn-back { background: #6c5ce7; border: none; padding: 10px 25px; border-radius: 25px; color: white; text-decoration: none; }
    </style>
</head>
<body>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card p-4">
                <h2 class="text-white text-center">✏️ Edit Berita</h2>
                <form method="POST">
                    <div class="mb-3">
                        <label>Judul</label>
                        <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($news['title']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label>Kategori</label>
                        <select name="category" class="form-select">
                            <option value="update" <?= $news['category'] == 'update' ? 'selected' : '' ?>>Update</option>
                            <option value="event" <?= $news['category'] == 'event' ? 'selected' : '' ?>>Event</option>
                            <option value="announcement" <?= $news['category'] == 'announcement' ? 'selected' : '' ?>>Pengumuman</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Konten</label>
                        <textarea name="content" rows="6" class="form-control" required><?= htmlspecialchars($news['content']) ?></textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn-submit">Update</button>
                        <a href="../dashboard.php" class="btn-back">Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>