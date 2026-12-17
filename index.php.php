<?php
include 'conf.php';

$user = currentUser();

$products = [];
$result = mysqli_query($conn, "SELECT id, name, price, description, image FROM products ORDER BY id LIMIT 3");
while ($row = mysqli_fetch_assoc($result)) {
    $products[] = $row;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ZR PERFORMANCE - Автосалон</title>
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
                    <li><span class="user-greet"><?= htmlspecialchars($user['login']) ?></span></li>
                    <li><a href="cart.php" class="cart-link"><img src="./image/Group.svg" alt="cart"><span class="cart-count"><?= cartCount() ?></span></a></li>
                    <li><a href="logout.php" class="button">Выйти</a></li>
                <?php else: ?>
                    <li><a href="login.php" class="link">Вход</a></li>
                    <li><a href="register.php" class="button">Регистрация</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</header>

<main>
    <section class="main">
        <div class="container">
            <div class="main-flex">
                <div class="main-content">
                    <h1 class="main-title">Исключительные <span>автомобили</span> для истинных ценителей</h1>
                    <p class="main-description">Откройте для себя коллекцию премиальных автомобилей. Оформите предзаказ на эксклюзивные модели от ведущих мировых производителей.</p>
                    <a href="dishes.php" class="main-button">Смотреть каталог</a>
                </div>
                <div class="main-image">
                    <img src="./image/hero_car.jpg" alt="Car">
                </div>
            </div>
        </div>
    </section>

    <section class="dishes">
        <div class="container">
            <div class="dishes-header">
                <h2 class="section-title">Избранные модели</h2>
                <p class="section-subtitle">Эксклюзивные предложения из нашего салона</p>
            </div>

            <div class="dishes-grid">
                <?php foreach ($products as $p): ?>
                    <div class="dish-item">
                        <?php if (!empty($p['image'])): ?>
                            <img src="./image/<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['name']) ?>">
                        <?php endif; ?>

                        <h3><?= htmlspecialchars($p['name']) ?></h3>
                        <p><?= htmlspecialchars($p['description']) ?></p>
                        <p class="dish-price"><?= number_format($p['price'], 0, '', ' ') ?> ₽</p>

                        <?php if ($user): ?>
                            <form method="post" action="add_to_cart.php" class="add-form">
                                <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                                <button type="submit" class="main-button">Предзаказ</button>
                            </form>
                        <?php else: ?>
                            <a href="login.php" class="main-button" style="display:block;text-align:center;">Войти</a>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>

            <div style="text-align:center; margin-top:50px;">
                <a href="dishes.php" class="learn-more">Весь каталог</a>
            </div>
        </div>
    </section>
</main>

<footer class="footer">
    <div class="container">
        <div class="footer-bottom" style="border:none; padding-top:0; justify-content:center;">
            <p>&copy; <?= date('Y') ?> ZR PERFORMANCE. Все права защищены.</p>
        </div>
    </div>
</footer>

<div id="toast-container"></div>
<div id="snow-container" class="snow-container"></div>
<script src="script.js"></script>
<script>
    function createSnow() {
        const container = document.getElementById('snow-container'); if(!container) return;
        const snowflake = document.createElement('div'); snowflake.classList.add('snowflake');
        snowflake.innerHTML = ['❅', '❆', '•', '·', '❄'][Math.floor(Math.random() * 5)];
        snowflake.style.fontSize = Math.random() * 15 + 5 + 'px'; snowflake.style.left = Math.random() * 100 + 'vw';
        const duration = Math.random() * 10 + 5 + 's'; snowflake.style.animationDuration = duration;
        snowflake.style.animationDelay = Math.random() * 5 + 's'; snowflake.style.opacity = Math.random() * 0.5 + 0.2;
        container.appendChild(snowflake); setTimeout(() => snowflake.remove(), parseFloat(duration) * 1000 + 5000);
    }
    setInterval(createSnow, 200);
</script>
</body>
</html>