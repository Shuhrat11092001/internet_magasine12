<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: text/html; charset=utf-8');

// Savat uchun sessiyani boshlaymiz
session_start();

require_once 'config/database.php';

if (!$conn) {
    die('Ошибка подключения к базе данных: ' . mysqli_connect_error());
}

// Ulanish kodlashini o'rnatamiz
mysqli_set_charset($conn, "utf8mb4");



// URL dan mahsulot ID sini olamiz
$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Nosozliklarni aniqlash uchun
error_log("Product ID: " . $product_id);

// Mahsulot haqida ma'lumot olamiz va uzb tilidagi tarjimalarni qo'shamiz
$product_query = "SELECT p.*, c.name AS category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.id = ?";



$stmt = mysqli_prepare($conn, $product_query);
if (!$stmt) {
    die('Ошибка подготовки запроса: ' . mysqli_error($conn));
}

if (!mysqli_stmt_bind_param($stmt, "i", $product_id)) {
    die('Ошибка привязки параметров: ' . mysqli_stmt_error($stmt));
}

if (!mysqli_stmt_execute($stmt)) {
    die('Ошибка выполнения запроса: ' . mysqli_stmt_error($stmt));
}

$product_result = $stmt->get_result();
if (!$product_result) {
    die('Ошибка получения результата: ' . mysqli_error($conn));
}

$product = $product_result->fetch_assoc();
if (!$product) {
    die('Товар не найден или ошибка выборки.');
}


$product_image_query = $conn->query("SELECT image_url FROM product_images WHERE product_id = " . intval($product['id']));
if (!$product_image_query) {
    die('Ошибка запроса изображения: ' . mysqli_error($conn));
}

$product_image = $product_image_query->fetch_assoc();
// To'g'ri ko'rsatish uchun yo'lni o'zgartiramiz
$image_path = $product_image && !empty($product_image['image_url']) ? 'admin/' . str_replace('../', '', $product_image['image_url']) : '../images/no-image.jpg';
// O'xshash mahsulotlarni bir xil kategoriyadan olamiz
$related_products = [];

if ($product) {
    $related_query = "SELECT * FROM products WHERE category_id = ? AND id != ? 
                      ORDER BY RAND() LIMIT 4";

    

    $stmt = mysqli_prepare($conn, $related_query);
    if (!$stmt) {
        die('Ошибка подготовки запроса: ' . mysqli_error($conn));
    }

    mysqli_stmt_bind_param($stmt, "ii", $product['category_id'], $product_id);

    if (!$stmt->execute()) {
        die('Ошибка выполнения запроса: ' . mysqli_stmt_error($stmt));
    }

    $related_result = $stmt->get_result();
    
    if (!$related_result) {
        die('Ошибка получения результата: ' . mysqli_error($conn));
    }
    
    while ($related = $related_result->fetch_assoc()) {
        $related_products[] = $related;
    }
}

// Chegirmali narxni hisoblash uchun funksiya
function calculateDiscountPrice($price, $discount) {
    if ($discount > 0) {
        return $price * (1 - $discount / 100);
    }
    return $price;
}

// Mahsulotni savatga muvaffaqiyatli qo'shilganligi haqidagi xabarni tekshiramiz
$cart_message = '';
if (isset($_GET['added']) && $_GET['added'] == 1) {
    $cart_message = 'Mahsulot savatga muvaffaqiyatli qo\'shildi!';
}

include 'header.php';
?>

<head>
    <link rel="stylesheet" href="styles/product.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>

<main class="product-page">
    <div class="container">
        <?php if ($product): ?>
            <?php if (!empty($cart_message)): ?>
                <div class="cart-message success">
                    <i class="fas fa-check-circle"></i>
                    <?php echo $cart_message; ?>
                    <a href="cart.php" class="view-cart-btn">Добавить в корзину</a>
                    <button class="close-message"><i class="fas fa-times"></i></button>
                </div>
            <?php endif; ?>
            
            <div class="breadcrumbs">
                <a href="index.php">Главная</a>
                <span class="separator">/</span>
                <a href="category.php?id=<?php echo $product['category_id']; ?>"><?php echo htmlspecialchars($product['category_name']); ?></a>
                <span class="separator">/</span>
                <span class="current"><?php echo htmlspecialchars($product['name']); ?></span>
            </div>
            
            <div class="product-details">
                <div class="product-gallery">
                    <div class="main-image">

                        <?php
                        // Функция для преобразования YouTube-ссылки в embed-формат
                        function getYoutubeEmbedUrl($url) {
                            if (preg_match('/youtu\.be\/([\w-]+)/', $url, $matches)) {
                                return 'https://www.youtube.com/embed/' . $matches[1];
                            }
                            if (preg_match('/youtube\.com\/watch\?v=([\w-]+)/', $url, $matches)) {
                                return 'https://www.youtube.com/embed/' . $matches[1];
                            }
                            return '';
                        }
                        $embed_url = isset($product['youtube_url']) ? getYoutubeEmbedUrl($product['youtube_url']) : '';
                        ?>
                        <?php if ($embed_url): ?>
                            <div class="product-video" style="margin-top:20px; height: 100%;">
                                <iframe width="100%" height="100%" src="<?php echo htmlspecialchars($embed_url); ?>" frameborder="0" allowfullscreen></iframe>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="image-thumbnails">

                        <?php
                        
                        $stmt = $conn->prepare("SELECT image_url FROM product_images WHERE product_id = ?");
                        if (!$stmt) {
                            die('Ошибка подготовки запроса: ' . mysqli_error($conn));
                        }
                        
                        $stmt->bind_param("i", $product['id']);
                        
                        if (!$stmt->execute()) {
                            die('Ошибка выполнения запроса: ' . mysqli_stmt_error($stmt));
                        }
                        
                        $result = $stmt->get_result();
                        
                        if (!$result) {
                            die('Ошибка получения результата: ' . mysqli_error($conn));
                        }
                        
                        $embed_url = isset($product['youtube_url']) ? getYoutubeEmbedUrl($product['youtube_url']) : '';
                        ?> 
                        <div class="thumbnail">
                            <iframe width="100%" height="100%" src="<?php echo htmlspecialchars($embed_url); ?>" frameborder="0" allowfullscreen></iframe>
                        </div>
                        <?php while ($photo = $result->fetch_assoc()) {
                            $image_path = $photo['image_url'];
                            // To'g'ri ko'rsatish uchun yo'lni o'zgartiramiz
                            $image_path = str_replace('../', '', $image_path);
                        ?> 
                            <div class="thumbnail">
                                <img data-img="admin/<?php echo htmlspecialchars($image_path); ?>" src="admin/<?php echo htmlspecialchars($image_path); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                            </div>
                        <?php } ?>
                    </div>
                </div>
                
                <div class="product-info">
                    <h1 class="product-title"><?php echo htmlspecialchars($product['name_uz'] ?? $product['name']); ?></h1>
                    
                    <div class="product-meta">
                        <div class="product-id">Артикул: <?php echo $product['id']; ?></div>
                        <div class="product-category">Категория: <a href="category.php?id=<?php echo $product['category_id']; ?>"><?php echo htmlspecialchars($product['category_name']); ?></a></div>
                    </div>
                    
                    <div class="product-price">
                        <?php if ($product['discount'] > 0): ?>
                            <div class="discount-price"><?php echo number_format(calculateDiscountPrice($product['price'], $product['discount']), 0, ',', ' '); ?> сум</div>
                            <div class="original-price"><?php echo number_format($product['price'], 0, ',', ' '); ?> сум</div>
                            <div class="discount-badge">Скидка <?php echo $product['discount']; ?>%</div>
                        <?php else: ?>
                            <div class="current-price"><?php echo number_format($product['price'], 0, ',', ' '); ?> сум</div>
                        <?php endif; ?>
                    </div>
                    
                    <form id="add-to-cart-form" action="cart.php?action=add&id=<?php echo $product['id']; ?>" method="post">
                        <input type="hidden" name="action" value="add">
                        <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
                        
                        <div class="product-actions">
                            <div class="quantity-selector">
                                <button type="button" class="quantity-btn minus"><i class="fas fa-minus"></i></button>
                                <input type="number" name="quantity" class="quantity-input" value="1" min="1" max="99">
                                <button type="button" class="quantity-btn plus"><i class="fas fa-plus"></i></button>
                            </div>
                            
                            <button type="submit" class="add-to-cart-btn">
                                <i class="fas fa-shopping-cart"></i>
                                Добавить в корзину
                            </button>
                            
                        </div>
                    </form>
                    
                    <div class="product-description">
                        <h3>Описание</h3>
                        <?php if (!empty($product['description_uz']) || !empty($product['description'])): ?>
                            <div class="description-content">
                                <?php echo nl2br(htmlspecialchars($product['description_uz'] ?? $product['description'])); ?>
                            </div>
                        <?php else: ?>
                            <div class="description-content">
                                <p>Описание товара отсутствует.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="delivery-info">
                        <div class="delivery-item">
                            <i class="fas fa-truck"></i>
                            <div class="delivery-text">
                                <h4>Доставка</h4>
                                <p>Доставка по городу Андишан</p>
                            </div>
                        </div>
                        
                        <div class="delivery-item">
                            <i class="fas fa-undo"></i>
                            <div class="delivery-text">
                                <h4>Возврат</h4>
                                <p>Возврат товара за 14 дней</p>
                            </div>
                        </div>
                        
                        <div class="delivery-item">
                            <i class="fas fa-shield-alt"></i>
                            <div class="delivery-text">
                                <h4>Гарантия</h4>
                                <p>12 месяцев гарантия</p>
                            </div>
                        </div>
                    </div>

                    <div id="product-buttons" class="buttons">
                        <a href="" class="b1">
                            <p>
                                <i class="fas fa-shopping-cart"></i>
                                Добавить в корзину
                            </p>
                        </a>
                        <a href="" class="b2">
                            <i class="fas fa-phone"></i>
                            <p>Телефоном заказать</p>
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Qo'shimcha ma'lumotlar uchun tablar -->
            <div class="product-tabs">
                <div class="tabs-header">
                    <button class="tab-btn active" data-tab="description">Описание</button>
                    <button class="tab-btn" data-tab="specifications">Характеристики</button>
                </div>
                
                <div class="tabs-content">
                    <div class="tab-pane active" id="description">
                        <?php if (!empty($product['description_uz']) || !empty($product['description'])): ?>
                            <?php echo nl2br(htmlspecialchars($product['description_uz'] ?? $product['description'])); ?>
                        <?php else: ?>
                            <p>Описание товара отсутствует.</p>
                        <?php endif; ?>
                    </div>
                    
                    <div class="tab-pane" id="specifications">   
                    
                    </div>
                </div>
            </div>

            <?php  
            $sql = "SELECT * FROM products WHERE category_id = ?  AND id != ? ORDER BY RAND() LIMIT 4";
            $stmt = $conn->prepare($sql);
            if (!$stmt) {
                die('Ошибка подготовки запроса: ' . mysqli_error($conn));
            }
            $stmt->bind_param("ii", $product['category_id'], $product['id']);
            if (!$stmt->execute()) {
                die('Ошибка выполнения запроса: ' . mysqli_stmt_error($stmt));
            }
            $result = $stmt->get_result();
            if (!$result) {
                die('Ошибка получения результата: ' . mysqli_error($conn));
            }
            $related_products = $result->fetch_all(MYSQLI_ASSOC);   
            if (empty($related_products)) {
                echo '<p>Похожих товаров не найдено.</p>';
            }               
            ?>
            <!-- O'xshash mahsulotlar -->
            <?php if (!empty($related_products)): ?>
                <div class="related-products">
                    <h2>O'xshash mahsulotlar</h2>
                    <div class="products-grid">
                        <?php foreach ($related_products as $related): ?>
                            <?php 
                            // Получаем изображение для каждого похожего товара
                            $related_image = $conn->query("SELECT image_url FROM product_images WHERE product_id = " . intval($related['id']))->fetch_assoc();
                            $related_image_path = $related_image && !empty($related_image['image_url']) ? 'admin/' . str_replace('../', '', $related_image['image_url']) : '../images/no-image.jpg';
                            $discount_price = isset($related['discount']) && $related['discount'] > 0 ? calculateDiscountPrice($related['price'], $related['discount']) : null;
                            ?>
                            <div class="product-card">
                                <a href="product.php?id=<?php echo $related['id']; ?>" class="product-link">
                                    <div class="product-image
                                        <img src="<?php echo htmlspecialchars($related_image_path); ?>" alt="<?php echo htmlspecialchars($related['name_uz'] ?? $related['name']); ?>">
                                        <?php if (!empty($related['discount']) && $related['discount'] > 0): ?>
                                            <div class="product-badge">-<?php echo $related['discount']; ?>%</div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-title"><?php echo htmlspecialchars($related['name_uz'] ?? $related['name']); ?></h3>
                                        <div class="product-price">
                                            <?php if (!empty($related['discount']) && $related['discount'] > 0): ?>
                                                <span class="discount-price"><?php echo number_format($discount_price, 0, '.', ' '); ?> ₽</span>
                                                <span class="original-price"><?php echo number_format($related['price'], 0, '.', ' '); ?> ₽</span>
                                            <?php else: ?>
                                                <span class="current-price"><?php echo number_format($related['price'], 0, '.', ' '); ?> ₽</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="image-thumbnails">

    </div>
</main>

<script>



document.addEventListener('DOMContentLoaded', function() {
    const thumbnails = document.querySelectorAll('.image-thumbnails .thumbnail');
    const mainImageContainer = document.querySelector('.main-image');

    if (!thumbnails.length === 0 || !mainImageContainer) {
        console.error('Thumbnails and mainImageContainer not found');
        return;
    }

    thumbnails.forEach(function(thumbnail) {
        thumbnail.addEventListener('click', function() {
            thumbnails.forEach(t => t.classList.remove('active'));
            thumbnail.classList.add('active');
            mainImageContainer.innerHTML = '';
            const main_image = document.createElement("img");
            main_image.src = thumbnail.querySelector("img").src;
            mainImageContainer.appendChild(main_image);
        });
    });


    


    
    // Tablar uchun ishlov beruvchilar
    const tabBtns = document.querySelectorAll('.tab-btn');
    const tabPanes = document.querySelectorAll('.tab-pane');
    



    tabBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            // Barcha tugmalar va tablardan faol sinfni olib tashlaymiz
            tabBtns.forEach(b => b.classList.remove('active'));
            tabPanes.forEach(p => p.classList.remove('active'));
            
            // Tanlangan tugmaga faol sinfni qo'shamiz
            this.classList.add('active');
            
            // Mos tabni ko'rsatamiz
            const tabId = this.getAttribute('data-tab');
            document.getElementById(tabId).classList.add('active');
        });
    });

    fetch('api/get_specifications.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ product_id: <?php echo $product['id']; ?> }),
    })
    .then(response => response.json())
    .then(data => {
        console.log('get_specifications.php вернул:', data);
        const specification = data.specification;
        const specificationContainer = document.getElementById('specifications');
        specificationContainer.innerHTML = '<img src="' + specification + '" alt=""/>';
    })
    .catch(error => console.error('Error:', error));



});


const productButtons = document.querySelectorAll('.buttons a');

productButtons.forEach(button => {
    button.addEventListener('click', function(e) {
        e.preventDefault();
        console.log('Button clicked:', this);
        addToCart(<?php echo $product['id']; ?>);
    });
});


function generateSessionId() {
    return Math.random().toString(36).substring(2, 15) + Math.random().toString(36).substring(2, 15);
}


function addToCart(productId) {
    console.log('Adding to cart:', productId);
    session_id = localStorage.getItem('session_id');
    if (session_id == null) {
        session_id = generateSessionId();
        localStorage.setItem('session_id', session_id);
    }
    console.log('Session ID:', session_id);
    lang = 'ru';
    window.location.href = 'cart.php?session_id=' + session_id  + '&product_id=' + productId + '&lang=' + lang;
}
</script>

<?php include 'footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="js/cart.js"></script>
</body>
</html>

<?php endif; ?>
<?php mysqli_close($conn); ?>
