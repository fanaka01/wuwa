<?php
header('Content-Type: application/json');

$host = 'localhost';
$dbname = 'db_wuwa';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $stmt = $pdo->query("SELECT * FROM news ORDER BY id DESC");
    $news = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode($news);
    
} catch(PDOException $e) {
    echo json_encode([]);
}
?>