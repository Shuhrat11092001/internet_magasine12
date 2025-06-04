<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: text/html; charset=utf-8');

// Начинаем сессию
session_start();

require_once 'config/database.php';

// Устанавливаем кодировку соединения
mysqli_set_charset($conn, "utf8mb4");

// Получаем ID сессии
$session_id = session_id();

// Получаем все категории для меню
$categories_query = "SELECT * FROM categories ORDER BY name";
$categories_result = mysqli_query($conn, $categories_query);
$categories = [];
while ($category = mysqli_fetch_assoc($categories_result)) {
    $categories[] = $category;
}

// Получаем избранные товары пользователя
$favorites_query = "SELECT p.*, c.name as category_name, f.id as favorite_id 
                   FROM favorites f 
                   JOIN products p ON f.product_id = p.id 
                   LEFT JOIN categories c ON p.category_id = c.id 
                   WHERE f.session_id = ? 
                   ORDER BY f.created_at DESC";

$stmt = mysqli_prepare($conn, $favorites_query);
mysqli_stmt_bind_param($stmt, "s", $session_id);
mysqli_stmt_execute($stmt);
$favorites_result = mysqli_stmt_get_result($stmt);

$favorites = [];
while ($favorite = mysqli_fetch_assoc($favorites_result)) {
    $favorites[] = $favorite;
}

$total_favorites = count($favorites);

// Функция для расчета цены со скидкой
function calculateDiscountPrice($price, $discount) {
    if ($discount > 0) {
        return $price * (1 - $discount / 100);
    }
    return $price;
}

?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Избранное - Internet magazine</title>
    <link rel="stylesheet" href="styles/main.css">
    <link rel="stylesheet" href="styles/product-cards.css">
    <link rel="stylesheet" href="styles/favorites.css">
    <link rel="stylesheet" href="styles/search-form.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <?php include 'header.php'; ?>

    <main class="main favorites-page">
        <div class="container">
            <div class="breadcrumbs">
                <a href="/">Главная</a>
                <span class="separator"><i class="fas fa-chevron-right"></i></span>
                <span class="current">Избранное</span>
            </div>

            <div class="favorites-header">
                <h1>Избранное</h1>
                <div class="favorites-count"><?php echo $total_favorites; ?> <?php echo getProductsCountText($total_favorites); ?></div>
            </div>

            <?php if (!empty($favorites)): ?>
                <div class="favorites-actions">
                    <button id="clear-favorites" class="btn btn-outline">Очистить избранное</button>
                </div>
                
                <div class="products-grid favorites-grid">
                    <?php foreach ($favorites as $product): ?>
                        <?php 
                        $discount_price = calculateDiscountPrice($product['price'], $product['discount']);
                        ?>
                        <div class="product-card" data-product-id="<?php echo $product['id']; ?>">
                            <a href="product.php?id=<?php echo $product['id']; ?>" class="product-link">
                                <div class="product-image">
                                    <?php if (!empty($product['image'])): ?>
                                        <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                                    <?php else: ?>
                                        <img src="images/no-image.png" alt="Нет изображения">
                                    <?php endif; ?>
                                    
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
                                <button class="remove-favorite-btn" data-product-id="<?php echo $product['id']; ?>">
                                    <i class="fas fa-heart"></i> Удалить из избранного
                                </button>
                                <button class="add-to-cart-btn" data-product-id="<?php echo $product['id']; ?>">
                                    <i class="fas fa-shopping-cart"></i> В корзину
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="favorites-empty">
                    <div class="favorites-empty-icon">
                        <i class="far fa-heart"></i>
                    </div>
                    <h2>В избранном пока ничего нет</h2>
                    <p>Добавляйте товары в избранное, чтобы не потерять их и быстро находить, когда они вам понадобятся.</p>
                    <a href="/" class="btn btn-primary">Перейти к покупкам</a>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <?php include 'footer.php'; ?>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Обработчик для кнопок удаления из избранного
        const removeFavoriteButtons = document.querySelectorAll('.remove-favorite-btn');
        
        removeFavoriteButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const productId = this.getAttribute('data-product-id');
                const productCard = this.closest('.product-card');
                
                toggleFavorite(productId, productCard);
            });
        });
        
        // Обработчик для кнопки "Очистить избранное"
        const clearFavoritesButton = document.getElementById('clear-favorites');
        if (clearFavoritesButton) {
            clearFavoritesButton.addEventListener('click', function() {
                if (confirm('Вы уверены, что хотите очистить все избранное?')) {
                    clearAllFavorites();
                }
            });
        }
        
        // Обработчик для кнопок "В корзину"
        const addToCartButtons = document.querySelectorAll('.add-to-cart-btn');
        
        addToCartButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const productId = this.getAttribute('data-product-id');
                
                addToCart(productId);
            });
        });
        
        // Функция для добавления/удаления товара из избранного
        function toggleFavorite(productId, productCard) {
            fetch('api/toggle_favorite.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `product_id=${productId}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Если товар удален из избранного, удаляем карточку товара
                    if (data.action === 'removed' && productCard) {
                        productCard.remove();
                        
                        // Обновляем счетчик избранного
                        const favoritesCount = document.querySelector('.favorites-count');
                        if (favoritesCount) {
                            favoritesCount.textContent = `${data.favorites_count} ${getProductsCountText(data.favorites_count)}`;
                        }
                        
                        // Если больше нет товаров в избранном, показываем сообщение
                        if (data.favorites_count === 0) {
                            const favoritesGrid = document.querySelector('.favorites-grid');
                            const favoritesActions = document.querySelector('.favorites-actions');
                            
                            if (favoritesGrid) {
                                favoritesGrid.remove();
                            }
                            
                            if (favoritesActions) {
                                favoritesActions.remove();
                            }
                            
                            const favoritesContainer = document.querySelector('.favorites-page .container');
                            
                            if (favoritesContainer) {
                                const emptyMessage = document.createElement('div');
                                emptyMessage.className = 'favorites-empty';
                                emptyMessage.innerHTML = `
                                    <div class="favorites-empty-icon">
                                        <i class="far fa-heart"></i>
                                    </div>
                                    <h2>В избранном пока ничего нет</h2>
                                    <p>Добавляйте товары в избранное, чтобы не потерять их и быстро находить, когда они вам понадобятся.</p>
                                    <a href="/" class="btn btn-primary">Перейти к покупкам</a>
                                `;
                                
                                favoritesContainer.appendChild(emptyMessage);
                            }
                        }
                    }
                    
                    // Показываем уведомление
                    alert(data.message);
                } else {
                    alert('Ошибка: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Ошибка:', error);
                alert('Произошла ошибка при обновлении избранного');
            });
        }
        
        // Функция для очистки всего избранного
        function clearAllFavorites() {
            fetch('api/clear_favorites.php', {
                method: 'POST'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Перезагружаем страницу для обновления
                    window.location.reload();
                } else {
                    alert('Ошибка: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Ошибка:', error);
                alert('Произошла ошибка при очистке избранного');
            });
        }
        
        // Функция для добавления товара в корзину
        function addToCart(productId) {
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
        }
        
        // Функция для получения правильного склонения слова "товар"
        function getProductsCountText(count) {
            const lastDigit = count % 10;
            const lastTwoDigits = count % 100;
            
            if (lastTwoDigits >= 11 && lastTwoDigits <= 19) {
                return 'товаров';
            }
            
            if (lastDigit === 1) {
                return 'товар';
            }
            
            if (lastDigit >= 2 && lastDigit <= 4) {
                return 'товара';
            }
            
            return 'товаров';
        }
    });
    </script>
</body>
</html>

<?php
// Функция для получения правильного склонения слова "товар"
function getProductsCountText($count) {
    $lastDigit = $count % 10;
    $lastTwoDigits = $count % 100;
    
    if ($lastTwoDigits >= 11 && $lastTwoDigits <= 19) {
        return 'товаров';
    }
    
    if ($lastDigit === 1) {
        return 'товар';
    }
    
    if ($lastDigit >= 2 && $lastDigit <= 4) {
        return 'товара';
    }
    
    return 'товаров';
}
?>
