<?php
require 'connect.php';
$sql = "SELECT albums.id, albums.title, albums.release_year, groups_music.name AS group_name 
        FROM albums 
        JOIN groups_music ON albums.group_id = groups_music.id";
$stmt = $pdo->query($sql);
$albums = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Альбомы</title>
    <style>
        body { font-family: Arial, sans-serif; }
        nav { text-align: center; margin: 20px; padding: 10px; background: #eee; }
        nav a { margin: 0 15px; text-decoration: none; color: #333; font-weight: bold; }
        table { border-collapse: collapse; width: 60%; margin: 0 auto; }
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
    <h2 style="text-align: center;">Список альбомов</h2>
    <table>
        <tr><th>Название альбома</th><th>Исполнитель</th><th>Год выпуска</th></tr>
        <?php foreach ($albums as $album): ?>
        <tr>
            <td><a href="album_tracks.php?album_id=<?= $album['id'] ?>"><?= htmlspecialchars($album['title']) ?></a></td>
            <td><?= htmlspecialchars($album['group_name']) ?></td>
            <td><?= $album['release_year'] ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>