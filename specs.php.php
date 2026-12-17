<?php include 'conf.php'; $user = currentUser(); ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Характеристики - ZR PERFORMANCE</title>
    <link rel="stylesheet" href="./css/main.css">
    <style>
        .specs-wrap { max-width: 900px; margin: 80px auto; padding: 0 20px; }
        .specs-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .spec-card { background: var(--bg-card); padding: 30px; border-radius: 14px; border: 1px solid rgba(0,229,255,.15); transition: 0.3s; }
        .spec-card:hover { border-color: rgba(255,43,214,.5); box-shadow: 0 10px 30px rgba(0,0,0,.5), 0 0 30px rgba(255,43,214,.15); }
        .spec-card h3 { color: var(--accent); font-size: 14px; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 10px; }
        .spec-card p { color: #fff; font-size: 24px; font-weight: 700; margin: 0; }
        .spec-card span { color: var(--text-muted); font-size: 14px; display: block; margin-top: 5px; }
        @media (max-width: 768px) { .specs-grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="header-flex">
                <a href="index.php" class="logo">ZR PERFORMANCE</a>
                <ul class="header-links">
                    <li><a class="link" href="dishes.php">Автозапчасти</a></li>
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

    <div class="specs-wrap">
        <h1 class="section-title" style="text-align:center; margin-bottom: 20px;">Характеристики</h1>
        <p class="section-subtitle" style="text-align:center; margin-bottom: 60px;">Технические данные по классам запчастей</p>

        <div class="specs-grid">
            <div class="spec-card">
                <h3>Класс Люкс</h3>
                <p>Оригинал OEM</p>
                <span>Гарантия 24 мес.</span>
            </div>
            <div class="spec-card">
                <h3>Класс Премиум</h3>
                <p>Performance</p>
                <span>Гарантия 12 мес.</span>
            </div>
            <div class="spec-card">
                <h3>Класс Бизнес</h3>
                <p>Aftermarket</p>
                <span>Гарантия 6 мес.</span>
            </div>
            <div class="spec-card">
                <h3>Доставка</h3>
                <p>1–3 дня</p>
                <span>По всей России</span>
            </div>
            <div class="spec-card">
                <h3>Подбор</h3>
                <p>По VIN</p>
                <span>Точное совпадение</span>
            </div>
            <div class="spec-card">
                <h3>Оплата</h3>
                <p>Карта / нал.</p>
                <span>Безопасно</span>
            </div>
        </div>
    </div>

    <footer class="footer">
        <div class="container">
            <div class="footer-bottom" style="border: none; padding-top: 0; justify-content: center;">
                <p>&copy; <?= date('Y') ?> ZR PERFORMANCE. Все права защищены.</p>
            </div>
        </div>
    </footer>

    <div id="snow-container" class="snow-container"></div>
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