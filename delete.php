<?php
require_once 'config.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    $sql = "DELETE FROM items WHERE id = $id";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: index.php?message=Запись успешно удалена");
    } else {
        header("Location: index.php?message=Ошибка при удалении");
    }
} else {
    header("Location: index.php");
}
exit();
?>