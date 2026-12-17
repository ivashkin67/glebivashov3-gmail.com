<?php
include 'conf.php';

$user = currentUser();

$categories = [];
$catResult = mysqli_query($conn, "SELECT id, name FROM category ORDER BY id");
while ($c = mysqli_fetch_assoc($catResult)) {
    $categories[] = $c;
}

$category_id = $_GET['category_id'] ?? '';
$sort = $_GET['sort'] ?? '';

$sql = "SELECT id, name, price, description, image FROM products";

if ($category_id !== '') {
    $catSafe = (int)$category_id;
    $sql .= " WHERE category_id = $catSafe";
}

if ($sort === 'price_asc') {
    $sql .= " ORDER BY price ASC";
} elseif ($sort === 'price_desc') {
    $sql .= " ORDER BY price DESC";
} else {
    $sql .= " ORDER BY id ASC";
}

$products = [];
$result = mysqli_query($conn, $sql);
while ($row = mysqli_fetch_assoc($result)) {
    $products[] = $row;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Каталог - ZR PERFORMANCE</title>
    <link rel="stylesheet" href="./css/main.css">
</head>
<body>
<header class="header">
    <div class="container">
        <div class="header-flex">
            <a href="index.php" class="logo">ZR PERFORMANCE</a>
            <ul class="header-links">
                <li><a class="link" href="dishes.php?category_id=1">Люкс</a></li>
                <li><a class="link" href="dishes.php?category_id=2">Премиум</a></li>
                <li><a class="link" href="dishes.php?category_id=3">Бизнес</a></li>
                <li><a class="link" href="about.php">О нас</a></li>
                <li><a class="link" href="specs.php">Характеристики</a></li>
            </ul>
            <ul class="cart">
                <?php if ($user): ?>
                   