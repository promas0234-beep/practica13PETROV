<?php
require 'connect.php';
$stmt = $pdo->query("SELECT * FROM groups_music");
$groups = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Группы</title>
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
    <h2 style="text-align: center;">Список музыкальных групп</h2>
    <table>
        <tr><th>ID</th><th>Название</th><th>Страна</th><th>Год создания</th></tr>
        <?php foreach ($groups as $group): ?>
        <tr>
            <td><?= $group['id'] ?></td>
            <td><a href="artist_albums.php?group_id=<?= $group['id'] ?>"><?= htmlspecialchars($group['name']) ?></a></td>
            <td><?= htmlspecialchars($group['country']) ?></td>
            <td><?= $group['year_created'] ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>