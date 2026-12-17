<?php include 'conf.php'; $user = currentUser(); ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>О нас - ZR PERFORMANCE</title>
    <link rel="stylesheet" href="./css/main.css">
    <style>
        .about-wrap { max-width: 1000px; margin: 80px auto; padding: 0 20px; }
        .about-text { background: var(--bg-card); padding: 40px; border-radius: 14px; border: 1px solid rgba(0,229,255,.15); margin-bottom: 40px; }
        .about-text h2 { color: var(--accent); font-size: 32px; margin-bottom: 20px; }
        .about-text p { color: var(--text-muted); font-size: 18px; line-height: 1.8; margin-bottom: 15px; }
        .map-placeholder {
            border-radius: 14px; height: 420px; display: flex; align-items: center; justify-content: center;
            background: repeating-linear-gradient(45deg, rgba(0,229,255,.08) 0 14px, rgba(255,43,214,.08) 14px 28px), #0b0d15;
            border: 1px solid rgba(0,229,255,.25); color: var(--text-muted); font-weight: 800; letter-spacing: 3px; text-transform: uppercase;
        }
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

    <div class="about-wrap">
        <h1 class="section-title" style="text-align:center; margin-bottom: 50px;">О Нас</h1>

        <div class="about-text">
            <h2>ZR PERFORMANCE — запчасти для любых классов</h2>
            <p>Мы поставляем оригинальные и performance-комплектующие для автомобилей люкс, премиум и бизнес-сегмента. В нашем каталоге — тормозные системы, подвеска, выхлоп, фильтры и аксессуары.</p>
            <p>Оформляйте предзаказ онлайн: мы подберём деталь под ваш VIN, проверим совместимость и организуем доставку по всей России.</p>
            <p><b>Ждём ваши заказы!</b></p>
        </div>

        <div class="map-placeholder">ZR PERFORMANCE · ШОУРУМ</div>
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