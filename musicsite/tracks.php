<?php
require 'connect.php';
$sql = "SELECT tracks.title, tracks.duration, albums.title AS album_name, groups_music.name AS group_name 
        FROM tracks 
        JOIN albums ON tracks.album_id = albums.id
        JOIN groups_music ON albums.group_id = groups_music.id";
$stmt = $pdo->query($sql);
$tracks = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Треки</title>
    <style>
        body { font-family: Arial, sans-serif; }
        nav { text-align: center; margin: 20px; padding: 10px; background: #eee; }
        nav a { margin: 0 15px; text-decoration: none; color: #333; font-weight: bold; }
        table { border-collapse: collapse; width: 70%; margin: 0 auto; }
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
    <h2 style="text-align: center;">Список всех треков</h2>
    <table>
        <tr><th>Название трека</th><th>Исполнитель</th><th>Альбом</th><th>Длительность</th></tr>
        <?php foreach ($tracks as $track): ?>
        <tr>
            <td><?= htmlspecialchars($track['title']) ?></td>
            <td><?= htmlspecialchars($track['group_name']) ?></td>
            <td><?= htmlspecialchars($track['album_name']) ?></td>
            <td><?= htmlspecialchars($track['duration']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>