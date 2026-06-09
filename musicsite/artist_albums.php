<?php
require 'connect.php';
$group_id = $_GET['group_id'] ?? 1;

$stmt = $pdo->prepare("SELECT * FROM albums WHERE group_id = ?");
$stmt->execute([$group_id]);
$albums = $stmt->fetchAll();

$stmt_group = $pdo->prepare("SELECT name FROM groups_music WHERE id = ?");
$stmt_group->execute([$group_id]);
$group = $stmt_group->fetch();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Альбомы исполнителя</title>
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
    <h2 style="text-align: center;">Альбомы группы: <?= htmlspecialchars($group['name'] ?? 'Неизвестно') ?></h2>
    <p style="text-align: center;"><a href="groups.php">← Вернуться к списку групп</a></p>
    <table>
        <tr><th>Название альбома</th><th>Год выпуска</th></tr>
        <?php if ($albums): ?>
            <?php foreach ($albums as $album): ?>
            <tr>
                <td><a href="album_tracks.php?album_id=<?= $album['id'] ?>"><?= htmlspecialchars($album['title']) ?></a></td>
                <td><?= $album['release_year'] ?></td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="2" style="text-align: center;">Альбомы не найдены</td></tr>
        <?php endif; ?>
    </table>
</body>
</html>