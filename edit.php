<?php
require_once 'config.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = intval($_GET['id']);

// Получаем данные записи
$sql = "SELECT * FROM items WHERE id = $id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

if (!$row) {
    header("Location: index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $content = mysqli_real_escape_string($conn, $_POST['content']);
    
    $sql = "UPDATE items SET title = '$title', content = '$content' WHERE id = $id";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: index.php?message=Запись успешно обновлена");
        exit();
    } else {
        $error = "Ошибка: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Редактировать запись</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .container { max-width: 600px; margin: 0 auto; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], textarea { 
            width: 100%; 
            padding: 8px; 
            border: 1px solid #ddd;
            border-radius: 4px; 
        }
        textarea { height: 200px; }
        .btn { 
            padding: 10px 20px; 
            background: #4CAF50; 
            color: white; 
            border: none; 
            border-radius: 4px; 
            cursor: pointer;
        }
        .btn-cancel { background: #757575; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Редактировать запись</h1>
        
        <?php if(isset($error)): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label for="title">Заголовок:</label>
                <input type="text" id="title" name="title" 
                       value="<?php echo htmlspecialchars($row['title']); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="content">Содержимое:</label>
                <textarea id="content" name="content" required><?php echo htmlspecialchars($row['content']); ?></textarea>
            </div>
            
            <div class="form-group">
                <button type="submit" class="btn">Обновить</button>
                <a href="index.php" class="btn btn-cancel">Отмена</a>
            </div>
        </form>
    </div>
</body>
</html>

<?php mysqli_free_result($result); ?>