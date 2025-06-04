<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: text/html; charset=utf-8');

// Sessiyani boshlaymiz
session_start();

require_once '../config/database.php';

// Ulanish kodlashini o'rnatamiz
mysqli_set_charset($conn, "utf8mb4");

// Sessiya ID sini olamiz
$session_id = session_id();

// Menyu uchun barcha kategoriyalarni olamiz
$categories_query = "SELECT * FROM categories ORDER BY name";
$categories_result = mysqli_query($conn, $categories_query);
$categories = [];
while ($category = mysqli_fetch_assoc($categories_result)) {
    $categories[] = $category;
}

// Foydalanuvchining sevimli mahsulotlarini olamiz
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

// Chegirmali narxni hisoblash uchun funksiya
function calculateDiscountPrice($price, $discount) {
    if ($discount > 0) {
        return $price * (1 - $discount / 100);
    }
    return $price;
}

?>

<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sevimlilar - Internet magazine</title>
    <link rel="stylesheet" href="../styles/main.css">
    <link rel="stylesheet" href="../styles/product-cards.css">
    <link rel="stylesheet" href="../styles/favorites.css">
    <link rel="stylesheet" href="../styles/search-form.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <?php include 'header.php'; ?>

    <main class="main favorites-page">
        <div class="container">
            <div class="breadcrumbs">
                <a href="/">Asosiy</a>
                <span class="separator"><i class="fas fa-chevron-right"></i></span>
                <span class="current">Sevimlilar</span>
            </div>

            <div class="favorites-header">
                <h1>Sevimlilar</h1>
                <div class="favorites-count"><?php echo $total_favorites; ?> <?php echo getProductsCountText($total_favorites); ?></div>
            </div>

            <?php if (!empty($favorites)): ?>
                <div class="favorites-actions">
                    <button id="clear-favorites" class="btn btn-outline">Sevimlilarni tozalash</button>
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
                                        <img src="../images/no-image.png" alt="Rasm yo'q">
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
                                    <i class="fas fa-heart"></i> Sevimlilardan o'chirish
                                </button>
                                <button class="add-to-cart-btn" data-product-id="<?php echo $product['id']; ?>">
                                    <i class="fas fa-shopping-cart"></i> Savatga qo'shish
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
                    <h2>Sevimlilar ro'yxati hozircha bo'sh</h2>
                    <p>Mahsulotlarni sevimlilar ro'yxatiga qo'shing, ularni yo'qotmaslik va kerak bo'lganda tezda topish uchun.</p>
                    <a href="/" class="btn btn-primary">Xarid qilishga o'tish</a>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <?php include 'footer.php'; ?>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Sevimlilardan o'chirish tugmalari uchun ishlov beruvchilar
        const removeFavoriteButtons = document.querySelectorAll('.remove-favorite-btn');
        
        removeFavoriteButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const productId = this.getAttribute('data-product-id');
                const productCard = this.closest('.product-card');
                
                toggleFavorite(productId, productCard);
            });
        });
        
        // "Sevimlilarni tozalash" tugmasi uchun ishlov beruvchi
        const clearFavoritesButton = document.getElementById('clear-favorites');
        if (clearFavoritesButton) {
            clearFavoritesButton.addEventListener('click', function() {
                if (confirm('Haqiqatan ham barcha sevimlilarni tozalashni xohlaysizmi?')) {
                    clearAllFavorites();
                }
            });
        }
        
        // "Savatga qo'shish" tugmalari uchun ishlov beruvchilar
        const addToCartButtons = document.querySelectorAll('.add-to-cart-btn');
        
        addToCartButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const productId = this.getAttribute('data-product-id');
                
                addToCart(productId);
            });
        });
        
        // Mahsulotni sevimlilar ro'yxatiga qo'shish/o'chirish funksiyasi
        function toggleFavorite(productId, productCard) {
            fetch('../api/toggle_favorite.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `product_id=${productId}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Agar mahsulot sevimlilardan o'chirilgan bo'lsa, mahsulot kartochkasini o'chiramiz
                    if (data.action === 'removed' && productCard) {
                        productCard.remove();
                        
                        // Sevimlilar hisoblagichini yangilaymiz
                        const favoritesCount = document.querySelector('.favorites-count');
                        if (favoritesCount) {
                            favoritesCount.textContent = `${data.favorites_count} ${getProductsCountText(data.favorites_count)}`;
                        }
                        
                        // Agar sevimlilar ro'yxatida mahsulotlar qolmagan bo'lsa, xabar ko'rsatamiz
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
                                    <h2>Sevimlilar ro'yxati hozircha bo'sh</h2>
                                    <p>Mahsulotlarni sevimlilar ro'yxatiga qo'shing, ularni yo'qotmaslik va kerak bo'lganda tezda topish uchun.</p>
                                    <a href="/" class="btn btn-primary">Xarid qilishga o'tish</a>
                                `;
                                
                                favoritesContainer.appendChild(emptyMessage);
                            }
                        }
                    }
                    
                    // Xabarnoma ko'rsatamiz
                    alert(data.message);
                } else {
                    alert('Xato: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Xato:', error);
                alert('Sevimlilarni yangilashda xatolik yuz berdi');
            });
        }
        
        // Barcha sevimlilarni tozalash funksiyasi
        function clearAllFavorites() {
            fetch('../api/clear_favorites.php', {
                method: 'POST'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Yangilash uchun sahifani qayta yuklaymiz
                    window.location.reload();
                } else {
                    alert('Xato: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Xato:', error);
                alert('Sevimlilarni tozalashda xatolik yuz berdi');
            });
        }
        
        // Mahsulotni savatga qo'shish funksiyasi
        function addToCart(productId) {
            fetch('../api/add_to_cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `product_id=${productId}&quantity=1`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Muvaffaqiyatli qo'shilganligi haqida xabarnoma ko'rsatamiz
                    alert('Mahsulot savatga qo\'shildi!');
                    
                    // Savatdagi mahsulotlar hisoblagichini yangilaymiz, agar u mavjud bo'lsa
                    const cartCounter = document.querySelector('.cart-counter');
                    if (cartCounter) {
                        cartCounter.textContent = data.cart_count;
                        cartCounter.style.display = 'block';
                    }
                } else {
                    alert('Xato: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Xato:', error);
                alert('Mahsulotni savatga qo\'shishda xatolik yuz berdi');
            });
        }
        
        // "Mahsulot" so'zining to'g'ri shaklini olish funksiyasi
        function getProductsCountText(count) {
            return 'mahsulot';
        }
    });
    </script>
</body>
</html>

<?php
// "Mahsulot" so'zining to'g'ri shaklini olish funksiyasi
function getProductsCountText($count) {
    return 'mahsulot';
}
?>
