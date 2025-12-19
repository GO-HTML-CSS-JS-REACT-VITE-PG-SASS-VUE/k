<?php
session_start();

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: ../pages/login.php');
    exit();
}

// Проверка роли пользователя (если нужно)
// if ($_SESSION['user_role'] !== 'admin') {
//     header('Location: ../pages/dashboard.php');
//     exit();
// }
?>
