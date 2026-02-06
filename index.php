<?php
require_once 'config.php';

// Получаем все записи
$sql = "SELECT * FROM items ORDER BY updated_at DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Система редактирования</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: Arial, sans-serif; margin: 20px; }
        .container { max-width: 800px; margin: 0 auto; }
        .item { border: 1px solid #ddd; padding: 15px; margin: 10px 0; border-radius: 5px; }
        .item h3 { margin-top: 0; }
        .actions { margin-top: 10px; }
        .btn { 
            padding: 5px 10px; 
            text-decoration: none; 
            border-radius: 3px; 
            display: inline-block;
        }
        .edit { background: #4CAF50; color: white; }
        .delete { background: #f44336; color: white; }
        .add { background: #2196F3; color: white; padding: 10px 15px; }
        .success { background: #d4edda; color: #155724; padding: 10px; margin: 10px 0; }
        .error { background: #f8d7da; color: #721c24; padding: 10px; margin: 10px 0; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Система редактирования</h1>
        
        <?php if(isset($_GET['message'])): ?>
            <div class="success"><?php echo htmlspecialchars($_GET['message']); ?></div>
        <?php endif; ?>
        
        <a href="create.php" class="btn add">+ Добавить новую запись</a>
        
        <?php while($row = mysqli_fetch_assoc($result)): ?>
            <div class="item">
                <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                <p><?php echo nl2br(htmlspecialchars($row['content'])); ?></p>
                <p><small>Обновлено: <?php echo $row['updated_at']; ?></small></p>
                <div class="actions">
                    <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn edit">Редактировать</a>
                    <a href="delete.php?id=<?php echo $row['id']; ?>" 
                       class="btn delete" 
                       onclick="return confirm('Удалить запись?')">Удалить</a>
                </div>
            </div>
        <?php endwhile; ?>
        
        <?php if(mysqli_num_rows($result) == 0): ?>
            <p>Записей пока нет.</p>
        <?php endif; ?>
    </div>
</body>
</html>

<?php mysqli_free_result($result); ?>