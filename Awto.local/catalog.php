<?php
// ==================== ПОДКЛЮЧЕНИЕ СКРИПТА РАБОТЫ С БД ====================
require_once 'script.php';

// ==================== ПОЛУЧЕНИЕ ДАННЫХ ИЗ БАЗЫ ====================
// Вызываем функцию из script.php для получения всех товаров
$products = getAllProducts();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Каталог товаров - AutoParts</title>
    <link rel="icon" href="img/favicon.ico" type="image/x-icon">
    
    <!-- Подключение Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome иконки -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Подключение своих стилей -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <!-- ==================== ШАПКА САЙТА ==================== -->
    <header>
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
            <div class="container">
                <!-- Логотип -->
                <a class="navbar-brand" href="index.html">
                    <img src="img/favicon.ico" width="30" height="30" alt="Logo" class="d-inline-block align-top">
                    AutoParts
                </a>
                
                <!-- Кнопка для мобильного меню -->
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                
                <!-- Меню навигации -->
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ml-auto align-items-center">
                        <li class="nav-item">
                            <a class="nav-link" href="index.html">Главная</a>
                        </li>
                        <li class="nav-item active">
                            <a class="nav-link" href="catalog.php">Каталог товаров</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="product.html">Пример товара</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="order.php">Оформить заказ</a>
                        </li>
                        <!-- Корзина -->
                        <li class="nav-item ml-3">
                            <a class="nav-link position-relative" href="cart.html">
                                <i class="fas fa-shopping-cart fa-lg"></i>
                                <span class="cart-counter badge badge-danger position-absolute" 
                                      style="top: 0; right: 0; display: none;">0</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <!-- ==================== ОСНОВНОЙ КОНТЕНТ ==================== -->
    <main class="container py-5">
        <!-- Хлебные крошки -->
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-transparent p-0">
                <li class="breadcrumb-item"><a href="index.html">Главная</a></li>
                <li class="breadcrumb-item active" aria-current="page">Каталог товаров</li>
            </ol>
        </nav>

        <h1 class="mb-4"><i class="fas fa-list"></i> Каталог автозапчастей</h1>

        <!-- Таблица со списком данных -->
        <div class="table-responsive product-table">
            <table class="table table-hover align-middle">
                <thead class="thead-dark">
                    <tr>
                        <th scope="col">Фото</th>
                        <th scope="col">Наименование</th>
                        <th scope="col">Артикул</th>
                        <th scope="col">Категория</th>
                        <th scope="col">Цена</th>
                        <th scope="col">Наличие</th>
                        <th scope="col">Действие</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- ==================== ЦИКЛ FOREACH ДЛЯ ВЫВОДА ТОВАРОВ ИЗ БД ==================== -->
                    <?php foreach ($products as $product): ?>
                    <tr>
                        <td>
                            <img src="<?= htmlspecialchars($product['image']) ?>" 
                                 alt="<?= htmlspecialchars($product['name']) ?>" 
                                 class="img-fluid rounded" 
                                 style="width: 80px; height: 80px; object-fit: cover;">
                        </td>
                        <td><?= htmlspecialchars($product['name']) ?></td>
                        <td><?= htmlspecialchars($product['article']) ?></td>
                        <td><?= htmlspecialchars($product['category']) ?></td>
                        <td><strong><?= number_format($product['price'], 0, '.', ' ') ?> ₽</strong></td>
                        <td>
                            <?php if ($product['in_stock']): ?>
                                <span class="badge badge-success">В наличии</span>
                            <?php else: ?>
                                <span class="badge badge-warning">Под заказ</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="product.html?id=<?= $product['id'] ?>" class="btn btn-sm btn-outline-primary mr-1">
                                <i class="fas fa-info-circle"></i>
                            </a>
                            <button class="btn btn-sm btn-success add-to-cart-btn" data-product-id="<?= $product['id'] ?>">
                                <i class="fas fa-shopping-cart"></i>
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <!-- ==================== КОНЕЦ ЦИКЛА FOREACH ==================== -->
                </tbody>
            </table>
        </div>

        <!-- Пагинация -->
        <nav aria-label="Page navigation">
            <ul class="pagination justify-content-center">
                <li class="page-item disabled">
                    <a class="page-link" href="#"><i class="fas fa-chevron-left"></i></a>
                </li>
                <li class="page-item active"><a class="page-link" href="#">1</a></li>
                <li class="page-item"><a class="page-link" href="#">2</a></li>
                <li class="page-item"><a class="page-link" href="#">3</a></li>
                <li class="page-item">
                    <a class="page-link" href="#"><i class="fas fa-chevron-right"></i></a>
                </li>
            </ul>
        </nav>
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
    

</body>
</html>