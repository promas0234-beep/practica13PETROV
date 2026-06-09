<?php
require 'connect.php';
$album_id = $_GET['album_id'] ?? 1;

$stmt = $pdo->prepare("SELECT * FROM tracks WHERE album_id = ?");
$stmt->execute([$album_id]);
$tracks = $stmt->fetchAll();

$stmt_album = $pdo->prepare("SELECT title FROM albums WHERE id = ?");
$stmt_album->execute([$album_id]);
$album = $stmt_album->fetch();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Треки альбома</title>
    <style>
        body { font-family: Arial, sans-serif; }
        nav { text-align: center; margin: 20px; padding: 10px; background: #eee; }
        nav a { margin: 0 15px; text-decoration: none; color: #333; font-weight: bold; }
        table { border-collapse: collapse; width: 50%; margin: 0 auto; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #f4f4f4; }
    </style>
</head>
<body>
    <nav>
        <a href="groups.php">Группы</a> | 
        <a href="albums.php">Альбомы</a> | 
        <a href="tracks.php">Треки</a>
    </nav>
    <h2 style="text-align: center;">Треки альбома: <?= htmlspecialchars($album['title'] ?? 'Неизвестно') ?></h2>
    <p style="text-align: center;"><a href="albums.php">← Вернуться к списку альбомов</a></p>
    <table>
        <tr><th>Название трека</th><th>Длительность</th></tr>
        <?php if ($tracks): ?>
            <?php foreach ($tracks as $track): ?>
            <tr>
                <td><?= htmlspecialchars($track['title']) ?></td>
                <td><?= htmlspecialchars($track['duration']) ?></td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="2" style="text-align: center;">Треки не найдены</td></tr>
        <?php endif; ?>
    </table>
</body>
</html>