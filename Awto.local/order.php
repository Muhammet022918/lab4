<?php
// Включаем отображение ошибок
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Подключаем скрипт работы с БД
require_once 'script.php';

$message = '';
$messageType = '';

// Обрабатываем отправку формы
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Получаем данные из формы
    $fullName = trim($_POST['full_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $car = trim($_POST['car'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $comment = trim($_POST['comment'] ?? '');
    $totalPrice = isset($_POST['total_price']) ? (float)$_POST['total_price'] : 0.00;
    
    // Проверяем обязательные поля
    if ($fullName && $phone && $email && $address) {
        try {
            // Подключаемся к БД
            $conn = getDBConnection();
            
            // Подготавливаем SQL-запрос
            $stmt = $conn->prepare("INSERT INTO orders (full_name, phone, email, car, address, comment, total_price) VALUES (?, ?, ?, ?, ?, ?, ?)");
            
            // Привязываем параметры
            $stmt->bind_param("ssssssd", $fullName, $phone, $email, $car, $address, $comment, $totalPrice);
            
            // Выполняем запрос
            if ($stmt->execute()) {
                $message = "✅ Заказ успешно оформлен! Данные сохранены в базе данных.";
                $messageType = "success";
                // Очищаем POST данные
                $_POST = array();
            } else {
                $message = "❌ Ошибка выполнения запроса: " . $stmt->error;
                $messageType = "danger";
            }
            
            $stmt->close();
            $conn->close();
        } catch (Exception $e) {
            $message = "❌ Ошибка: " . $e->getMessage();
            $messageType = "danger";
        }
    } else {
        $message = "⚠️ Заполните все обязательные поля (ФИО, Телефон, Email, Адрес).";
        $messageType = "warning";
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Оформление заказа - AutoParts</title>
    <link rel="icon" href="img/favicon.ico" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <!-- ==================== ШАПКА САЙТА ==================== -->
    <header>
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
            <div class="container">
                <a class="navbar-brand" href="index.html">
                    <img src="img/favicon.ico" width="30" height="30" alt="Logo" class="d-inline-block align-top">
                    AutoParts
                </a>
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ml-auto align-items-center">
                        <li class="nav-item"><a class="nav-link" href="index.html">Главная</a></li>
                        <li class="nav-item"><a class="nav-link" href="catalog.php">Каталог товаров</a></li>
                        <li class="nav-item"><a class="nav-link" href="product.html">Пример товара</a></li>
                        <li class="nav-item active"><a class="nav-link" href="order.php">Оформить заказ</a></li>
                        <li class="nav-item ml-3">
                            <a class="nav-link position-relative" href="cart.html">
                                <i class="fas fa-shopping-cart fa-lg"></i>
                                <span class="cart-counter badge badge-danger position-absolute" style="top: 0; right: 0; display: none;">0</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <!-- ==================== ОСНОВНОЙ КОНТЕНТ ==================== -->
    <main class="container py-5">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-transparent p-0">
                <li class="breadcrumb-item"><a href="index.html">Главная</a></li>
                <li class="breadcrumb-item active" aria-current="page">Оформление заказа</li>
            </ol>
        </nav>

        <h1 class="mb-4"><i class="fas fa-file-invoice"></i> Оформление заказа</h1>

        <!-- Сообщение об успехе/ошибке -->
        <?php if ($message): ?>
            <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show" role="alert">
                <?php echo $message; ?>
                <button type="button" class="close" data-dismiss="alert">
                    <span>&times;</span>
                </button>
            </div>
        <?php endif; ?>

        <div class="alert alert-info" role="alert">
            <i class="fas fa-info-circle mr-2"></i> Заполните все обязательные поля, отмеченные звездочкой (*).
        </div>

        <div class="row justify-content-center">
            <div class="col-md-8">
                <!-- ==================== ФОРМА ЗАКАЗА ==================== -->
                <form method="POST" action="order.php">
                    <input type="hidden" name="total_price" id="total_price_input" value="0">
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="inputName"><i class="fas fa-user mr-1"></i> ФИО *</label>
                            <input type="text" class="form-control" id="inputName" name="full_name" 
                                   value="<?php echo htmlspecialchars($_POST['full_name'] ?? ''); ?>" 
                                   placeholder="Иванов Иван Иванович" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="inputPhone"><i class="fas fa-phone mr-1"></i> Телефон *</label>
                            <input type="tel" class="form-control" id="inputPhone" name="phone" 
                                   value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>" 
                                   placeholder="+7 (999) 000-00-00" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="inputEmail"><i class="fas fa-envelope mr-1"></i> Email *</label>
                        <input type="email" class="form-control" id="inputEmail" name="email" 
                               value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" 
                               placeholder="example@mail.ru" required>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="inputCar"><i class="fas fa-car mr-1"></i> Марка автомобиля *</label>
                            <input type="text" class="form-control" id="inputCar" name="car" 
                                   value="<?php echo htmlspecialchars($_POST['car'] ?? ''); ?>" 
                                   placeholder="Например: Toyota Camry" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="inputYear"><i class="fas fa-calendar mr-1"></i> Год выпуска</label>
                            <input type="number" class="form-control" id="inputYear" name="year" 
                                   value="<?php echo htmlspecialchars($_POST['year'] ?? ''); ?>" 
                                   placeholder="2020" min="1990" max="2026">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="inputAddress"><i class="fas fa-map-marker-alt mr-1"></i> Адрес доставки *</label>
                        <textarea class="form-control" id="inputAddress" name="address" rows="3" 
                                  placeholder="Город, улица, дом, квартира" required><?php echo htmlspecialchars($_POST['address'] ?? ''); ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="inputComment"><i class="fas fa-comment mr-1"></i> Комментарий к заказу</label>
                        <textarea class="form-control" id="inputComment" name="comment" rows="2" 
                                  placeholder="Удобное время доставки, код домофона и т.д."><?php echo htmlspecialchars($_POST['comment'] ?? ''); ?></textarea>
                    </div>

                    <div class="form-group">
                        <label><i class="fas fa-truck mr-1"></i> Способ получения:</label>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="delivery" id="deliveryCourier" value="courier" checked>
                            <label class="form-check-label" for="deliveryCourier">Курьерская доставка</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="delivery" id="deliveryPickup" value="pickup">
                            <label class="form-check-label" for="deliveryPickup">Самовывоз из пункта выдачи</label>
                        </div>
                    </div>

                    <div class="form-group form-check">
                        <input type="checkbox" class="form-check-input" id="checkAgree" required>
                        <label class="form-check-label" for="checkAgree">Я согласен на обработку персональных данных *</label>
                    </div>

                    <button type="submit" class="btn btn-success btn-lg btn-block">
                        <i class="fas fa-check-circle mr-2"></i> Подтвердить заказ
                    </button>
                </form>
            </div>
        </div>
    </main>

    <!-- ==================== ПОДВАЛ САЙТА ==================== -->
    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container text-center">
            <p class="mb-0">&copy; 2026 AutoParts. Все права защищены. Тел: +7 (800) 555-35-35</p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- ВАЖНО: НЕ подключаем main.js, чтобы он не блокировал форму! -->
     <script>
// Считываем сумму из localStorage и подставляем в скрытое поле формы
document.addEventListener('DOMContentLoaded', function() {
    const cart = localStorage.getItem('cart');
    let total = 0;
    if (cart) {
        const cartItems = JSON.parse(cart);
        total = cartItems.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    }
    document.getElementById('total_price_input').value = total;
});
</script>
</body>
</html>