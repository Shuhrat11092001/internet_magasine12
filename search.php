<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: text/html; charset=utf-8');

// Начинаем сессию для корзины
session_start();

require_once 'config/database.php';

// Устанавливаем кодировку соединения
mysqli_set_charset($conn, "utf8mb4");

// Получаем поисковый запрос и категорию из GET-параметров
$search_query = isset($_GET['query']) ? trim($_GET['query']) : '';
$category_id = isset($_GET['category']) ? intval($_GET['category']) : 0;

// Получаем все категории для меню
$categories_query = "SELECT * FROM categories WHERE lang = 'ru' ORDER BY name ";
$categories_result = mysqli_query($conn, $categories_query);
$categories = [];
while ($category = mysqli_fetch_assoc($categories_result)) {
    $categories[] = $category;
}

// Формируем SQL-запрос для поиска товаров
$products = [];
$total_products = 0;

if (!empty($search_query)) {
    // Базовый запрос
    $sql = "SELECT p.*, c.name as category_name 
            FROM products p 
            LEFT JOIN categories c ON p.category_id = c.id 
            WHERE c.lang = 'ru' AND (p.name LIKE ? OR p.description LIKE ?)";
    
    // Если указана категория, добавляем условие
    if ($category_id > 0) {
        $sql .= " AND p.category_id = ?";
    }
    
    // Добавляем сортировку
    $sql .= " ORDER BY p.name ASC";
    
    // Подготавливаем запрос
    $stmt = mysqli_prepare($conn, $sql);
    
    // Формируем параметры для поиска
    $search_param = "%" . $search_query . "%";
    
    if ($category_id > 0) {
        mysqli_stmt_bind_param($stmt, "ssi", $search_param, $search_param, $category_id);
    } else {
        mysqli_stmt_bind_param($stmt, "ss", $search_param, $search_param);
    }
    
    // Выполняем запрос
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    // Получаем результаты
    while ($row = mysqli_fetch_assoc($result)) {
        $products[] = $row;
    }
    
    $total_products = count($products);
}

// Функция для расчета цены со скидкой
function calculateDiscountPrice($price, $discount) {
    if ($discount > 0) {
        return $price * (1 - $discount / 100);
    }
    return $price;
}

// Получаем название выбранной категории
$selected_category_name = "Все категории";
if ($category_id > 0) {
    foreach ($categories as $category) {
        if ($category['id'] == $category_id) {
            $selected_category_name = $category['name'];
            break;
        }
    }
}

// Заголовок страницы
$page_title = !empty($search_query) ? "Поиск: " . htmlspecialchars($search_query) : "Поиск товаров";
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - Internet magazine</title>
    <link rel="stylesheet" href="styles/main.css">
    <link rel="stylesheet" href="styles/product-cards.css">
    <link rel="stylesheet" href="styles/category.css">
    <link rel="stylesheet" href="styles/search.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <?php include 'header.php'; ?>

    <main class="main search-page">
        <div class="container">
            <div class="breadcrumbs">
                <a href="/">Главная</a>
                <span class="separator"><i class="fas fa-chevron-right"></i></span>
                <span class="current">Поиск</span>
                <?php if (!empty($search_query)): ?>
                    <span class="separator"><i class="fas fa-chevron-right"></i></span>
                    <span class="current"><?php echo htmlspecialchars($search_query); ?></span>
                <?php endif; ?>
            </div>

            <div class="search-header">
                <h1><?php echo $page_title; ?></h1>
                <?php if ($category_id > 0): ?>
                    <div class="search-category">в категории "<?php echo htmlspecialchars($selected_category_name); ?>"</div>
                <?php endif; ?>
            </div>

            <div class="search-form-container">
                <form action="search.php" method="GET" class="search-form">
                    <div class="form-group">
                        <select name="category" class="form-control">
                            <option value="0">Все категории</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?php echo $category['id']; ?>" <?php echo ($category_id == $category['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($category['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group search-input-group">
                        <input type="text" name="query" class="form-control" placeholder="Что вы ищете?" value="<?php echo htmlspecialchars($search_query); ?>">
                        <button type="submit" class="search-button">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </form>
            </div>

            <?php if (!empty($search_query)): ?>
                <div class="search-results-info">
                    <?php if ($total_products > 0): ?>
                        <p>Найдено товаров: <strong><?php echo $total_products; ?></strong></p>
                    <?php else: ?>
                        <p>По вашему запросу ничего не найдено. Попробуйте изменить запрос или выбрать другую категорию.</p>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($products)): ?>
                <div class="products-grid">
                    <?php foreach ($products as $product): ?>
                        <?php $sql="SELECT * FROM product_images WHERE product_id=".$product['id'];?>
                        <?php $result = mysqli_query($conn, $sql); ?>
                        <?php $row = mysqli_fetch_assoc($result); ?>
                        <?php 
                        $discount_price = calculateDiscountPrice($product['price'], $product['discount']);
                        ?>
                        <div class="product-card">
                            <a href="product.php?id=<?php echo $product['id']; ?>" class="product-link">

                                <div class="product-image">
                              
                                    <?php 
                                $imageUrl = !empty($row['image_url']) ? 
                                    '/' . ltrim(str_replace('../', '', $row['image_url']), '/') : 
                                    'images/no-image.png';
                                ?>
                                <img src="<?php echo htmlspecialchars($imageUrl); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                                    
                                    <?php if ($product['discount'] > 0): ?>
                                        <div class="product-top-badges">
                                            <span class="product-badge badge-red">-<?php echo $product['discount']; ?>%</span>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="product-info">
                                    <h3 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h3>
                                    <div class="product-category"><?php echo htmlspecialchars($product['category_name']); ?></div>
                                    <div class="product-price">
                                        <?php if ($product['discount'] > 0): ?>
                                            <span class="discount-price"><?php echo number_format($discount_price, 0, '.', ' '); ?> ₽</span>
                                            <span class="original-price"><?php echo number_format($product['price'], 0, '.', ' '); ?> ₽</span>
                                        <?php else: ?>
                                            <span class="current-price"><?php echo number_format($product['price'], 0, '.', ' '); ?> ₽</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </a>
                            <div class="product-actions">
                                <button class="add-to-cart-btn" data-product-id="<?php echo $product['id']; ?>">
                                    <i class="fas fa-shopping-cart"></i> В корзину
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php elseif (!empty($search_query)): ?>
                <div class="no-results">
                    <div class="no-results-icon">
                        <i class="fas fa-search"></i>
                    </div>
                    <h2>Ничего не найдено</h2>
                    <p>К сожалению, по вашему запросу ничего не найдено. Попробуйте изменить запрос или выбрать другую категорию.</p>
                    <div class="search-suggestions">
                        <h3>Рекомендации:</h3>
                        <ul>
                            <li>Проверьте правильность написания слов</li>
                            <li>Попробуйте использовать другие ключевые слова</li>
                            <li>Используйте более общие слова</li>
                            <li>Выберите категорию "Все категории"</li>
                        </ul>
                    </div>
                </div>
            <?php else: ?>
                <div class="search-placeholder">
                    <div class="search-icon">
                        <i class="fas fa-search"></i>
                    </div>
                    <h2>Найдите то, что вам нужно</h2>
                    <p>Введите ключевые слова в поле поиска выше, чтобы найти нужные товары.</p>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <?php include 'footer.php'; ?>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Обработчик для кнопок "В корзину"
        const addToCartButtons = document.querySelectorAll('.add-to-cart-btn');
        
        addToCartButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const productId = this.getAttribute('data-product-id');
                
                // AJAX запрос для добавления товара в корзину
                fetch('api/add_to_cart.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `product_id=${productId}&quantity=1`
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Показываем уведомление об успешном добавлении
                        alert('Товар добавлен в корзину!');
                        
                        // Обновляем счетчик товаров в корзине, если он есть
                        const cartCounter = document.querySelector('.cart-counter');
                        if (cartCounter) {
                            cartCounter.textContent = data.cart_count;
                            cartCounter.style.display = 'block';
                        }
                    } else {
                        alert('Ошибка: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Ошибка:', error);
                    alert('Произошла ошибка при добавлении товара в корзину');
                });
            });
        });
    });
    </script>
</body>
</html>
