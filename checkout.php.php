<?php
include 'conf.php';

$user = currentUser();
if (!$user) {
    header('Location: login.php');
    exit;
}

$userId = (int)$user['id'];

$result = mysqli_query($conn,
    "SELECT c.product_id, c.quantity, p.name, p.price
     FROM cart c
     JOIN products p ON p.id = c.product_id
     WHERE c.user_id = $userId"
);

$items = [];
while ($row = mysqli_fetch_assoc($result)) {
    $items[] = $row;
}

if (count($items) == 0) {
    header('Location: cart.php');
    exit;
}

$total = 0;
foreach ($items as $it) {
    $total += $it['price'] * $it['quantity'];
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $address = trim($_POST['address'] ?? '');
    $phone   = trim($_POST['phone'] ?? '');
    $payment = $_POST['payment_method'] ?? 'cash';

    if (strlen($address) < 5) {
        $error = 'Укажите корректный адрес';
    } elseif (strlen($phone) < 5) {
        $error = 'Укажите корректный номер телефона';
    } else {
        $addressSafe = mysqli_real_escape_string($conn, $address);
        $phoneSafe   = mysqli_real_escape_string($conn, $phone);
        $paymentSafe = mysqli_real_escape_string($conn, $payment);

        mysqli_query($conn,
            "INSERT INTO orders (user_id, total, address, phone, payment_method, status)
             VALUES ($userId, $total, '$addressSafe', '$phoneSafe', '$paymentSafe', 'Новый')"
        );

        $orderId = mysqli_insert_id($conn);

        foreach ($items as $it) {
            $nameSafe = mysqli_real_escape_string($conn, $it['name']);
            $productId = (int)$it['product_id'];
            $price = (float)$it['price'];
            $qty = (int)$it['quantity'];

            mysqli_query($conn,
                "INSERT INTO order_items (order_id, product_id, name, price, quantity)
                 VALUES ($orderId, $productId, '$nameSafe', $price, $qty)"
            );
        }

        mysqli_query($conn, "DELETE FROM cart WHERE user_id = $userId");

        header("Location: checkout_success.php?order_id=" . $orderId);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Оформление - ZR PERFORMANCE</title>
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
            </ul>
            <ul class="cart">
                <li><span class="user-greet"><?= htmlspecialchars($user['login']) ?></span></li>
                <li><a href="cart.php" class="cart-link"><img src="./image/Group.svg" alt="cart"><span class="cart-count"><?= cartCount() ?></span></a></li>
                <li><a href="logout.php" class="button">Выйти</a></li>
            </ul>
        </div>
    </div>
</header>

<div class="container" style="padding: 40px 20px;">
    <div style="max-width: 600px; margin: 0 auto; background: var(--bg-card); padding: 40px; border-radius: 14px; border:1px solid rgba(0,229,255,.15);">
        <h1 class="section-title" style="text-align:center;">Оформление предзаказа</h1>

        <?php if ($error): ?>
            <p class="error" style="color:var(--danger); text-align:center;"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form method="post">
            <p>Адрес / город:</p>
            <input type="text" name="address" required style="width:100%; padding:12px; margin-bottom:15px; background:#0b0d15; color:#fff; border:1px solid rgba(0,229,255,.25); border-radius:6px;">

            <p>Телефон:</p>
            <input type="tel" name="phone" required style="width:100%; padding:12px; margin-bottom:15px; background:#0b0d15; color:#fff; border:1px solid rgba(0,229,255,.25); border-radius:6px;">

            <p>Способ оплаты:</p>
            <label><input type="radio" name="payment_method" value="cash" checked> Наличными</label>
            <label><input type="radio" name="payment_method" value="card"> Картой</label>

            <div style="margin:20px 0; font-size:20px;">
                Итого: <strong><?= number_format($total, 0, '', ' ') ?> ₽</strong>
            </div>

            <button type="submit" class="main-button" style="width:100%;">Оформить</button>
        </form>
    </div>
</div>
</body>
</html>