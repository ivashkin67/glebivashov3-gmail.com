<?php
include 'conf.php';

$user = currentUser();
if (!$user) {
    header('Location: login.php');
    exit;
}

$orderId = (int)($_GET['order_id'] ?? 0);
if ($orderId <= 0) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Заказ оформлен - ZR PERFORMANCE</title>
    <link rel="stylesheet" href="./css/main.css">
</head>
<body>
<div class="container" style="padding: 100px 20px; text-align: center;">
    <h1 class="section-title">✅ Заказ №<?= $orderId ?> оформлен!</h1>
    <p style="margin: 20px 0; color: var(--text-muted);">Спасибо за покупку. Мы свяжемся с вами.</p>
    <a href="index.php" class="main-button">На главную</a>
</div>
</body>
</html>