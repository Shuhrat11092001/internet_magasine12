<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: text/html; charset=utf-8');

// Savat uchun sessiyani boshlaymiz
session_start();

require_once '../config/database.php';

// Ulanish kodlashini o'rnatamiz
mysqli_set_charset($conn, "utf8mb4");

// URL dan qidiruv so'rovini va kategoriyani GET-parametrlaridan olamiz
$search_query = isset($_GET['query']) ? trim($_GET['query']) : '';
$category_id = isset($_GET['category']) ? intval($_GET['category']) : 0;

// Menyu uchun barcha kategoriyalarni olamiz
$categories_query = "SELECT * FROM categories ORDER BY name";
$categories_result = mysqli_query($conn, $categories_query);
$categories = [];
while ($category = mysqli_fetch_assoc($categories_result)) {
    $categories[] = $category;
}

// Mahsulotlarni qidirish uchun SQL-so'rovni shakllantiramiz
$products = [];
$total_products = 0;

if (!empty($search_query)) {
    // Asosiy so'rov
    $sql = "SELECT p.*, c.name as category_name 
            FROM products p 
            LEFT JOIN categories c ON p.category_id = c.id 
            WHERE (p.name LIKE ? OR p.description LIKE ?)";
    
    // Agar kategoriya ko'rsatilgan bo'lsa, shartni qo'shamiz
    if ($category_id > 0) {
        $sql .= " AND p.category_id = ?";
    }
    
    // Saralashni qo'shamiz
    $sql .= " ORDER BY p.name ASC";
    
    // So'rovni tayyorlaymiz
    $stmt = mysqli_prepare($conn, $sql);
    
    // Qidirish uchun parametrlarni shakllantiramiz
    $search_param = "%" . $search_query . "%";
    
    if ($category_id > 0) {
        mysqli_stmt_bind_param($stmt, "ssi", $search_param, $search_param, $category_id);
    } else {
        mysqli_stmt_bind_param($stmt, "ss", $search_param, $search_param);
    }
    
    // So'rovni bajaramiz
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    // Natijalarni olamiz
    while ($row = mysqli_fetch_assoc($result)) {
        $products[] = $row;
    }
    
    $total_products = count($products);
}

// Chegirma narxini hisoblash uchun funksiya
function calculateDiscountPrice($price, $discount) {
    if ($discount > 0) {
        return $price * (1 - $discount / 100);
    }
    return $price;
}

// Tanlangan kategoriya nomini olamiz
$selected_category_name = "Barcha kategoriyalar";
if ($category_id > 0) {
    foreach ($categories as $category) {
        if ($category['id'] == $category_id) {
            $selected_category_name = $category['name'];
            break;
        }
    }
}

// Sahifa sarlavhasi
$page_title = !empty($search_query) ? "Qidiruv: " . htmlspecialchars($search_query) : "Mahsulotlarni qidirish";
?>

<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - Internet magazine</title>
    <link rel="stylesheet" href="../styles/main.css">
    <link rel="stylesheet" href="../styles/product-cards.css">
    <link rel="stylesheet" href="../styles/category.css">
    <link rel="stylesheet" href="../styles/search.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <?php include 'header.php'; ?>

    <main class="main search-page">
        <div class="container">
            <div class="breadcrumbs">
                <a href="/">Asosiy</a>
                <span class="separator"><i class="fas fa-chevron-right"></i></span>
                <span class="current">Qidiruv</span>
                <?php if (!empty($search_query)): ?>
                    <span class="separator"><i class="fas fa-chevron-right"></i></span>
                    <span class="current"><?php echo htmlspecialchars($search_query); ?></span>
                <?php endif; ?>
            </div>

            <div class="search-header">
                <h1><?php echo $page_title; ?></h1>
                <?php if ($category_id > 0): ?>
                    <div class="search-category">"<?php echo htmlspecialchars($selected_category_name); ?>" kategoriyasida</div>
                <?php endif; ?>
            </div>

            <div class="search-form-container">
                <form action="search.php" method="GET" class="search-form">
                    <div class="form-group">
                        <select name="category" class="form-control">
                            <option value="0">Barcha kategoriyalar</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?php echo $category['id']; ?>" <?php echo ($category_id == $category['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($category['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group search-input-group">
                        <input type="text" name="query" class="form-control" placeholder="Nimani qidiryapsiz?" value="<?php echo htmlspecialchars($search_query); ?>">
                        <button type="submit" class="search-button">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </form>
            </div>

            <?php if (!empty($search_query)): ?>
                <div class="search-results-info">
                    <?php if ($total_products > 0): ?>
                        <p>Topilgan mahsulotlar: <strong><?php echo $total_products; ?></strong></p>
                    <?php else: ?>
                        <p>Sizning so'rovingiz bo'yicha hech narsa topilmadi. So'rovni o'zgartiring yoki boshqa kategoriyani tanlang.</p>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($products)): ?>
                <div class="products-grid">
                    <?php foreach ($products as $product): ?>
                        <?php 
                        $discount_price = calculateDiscountPrice($product['price'], $product['discount']);
                        ?>
                        <div class="product-card">
                            <a href="product.php?id=<?php echo $product['id']; ?>" class="product-link">
                                <div class="product-image">
                                    <?php if (!empty($product['image_url'])): ?>
                                        <img src="<?php echo htmlspecialchars(str_replace('../', '', $product['image_url'])); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                                    <?php else: ?>
                                        <img src="../images/no-image.jpg" alt="Rasm mavjud emas">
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
                                <button class="add-to-cart-btn" data-product-id="<?php echo $product['id']; ?>">
                                    <i class="fas fa-shopping-cart"></i> Savatga qo'shish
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
                    <h2>Hech narsa topilmadi</h2>
                    <p>Afsuski, sizning so'rovingiz bo'yicha hech narsa topilmadi. So'rovni o'zgartiring yoki boshqa kategoriyani tanlang.</p>
                    <div class="search-suggestions">
                        <h3>Tavsiyalar:</h3>
                        <ul>
                            <li>So'zlarning to'g'ri yozilganligini tekshiring</li>
                            <li>Boshqa kalit so'zlardan foydalanib ko'ring</li>
                            <li>Umumiyroq so'zlardan foydalaning</li>
                            <li>"Barcha kategoriyalar" kategoriyasini tanlang</li>
                        </ul>
                    </div>
                </div>
            <?php else: ?>
                <div class="search-placeholder">
                    <div class="search-icon">
                        <i class="fas fa-search"></i>
                    </div>
                    <h2>Sizga kerak bo'lgan narsani toping</h2>
                    <p>Kerakli mahsulotlarni topish uchun yuqoridagi qidiruv maydoniga kalit so'zlarni kiriting.</p>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <?php include 'footer.php'; ?>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // "Savatga qo'shish" tugmalari uchun ishlov beruvchi
        const addToCartButtons = document.querySelectorAll('.add-to-cart-btn');
        
        addToCartButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const productId = this.getAttribute('data-product-id');
                
                // Mahsulotni savatga qo'shish uchun AJAX so'rovi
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
                        // Muvaffaqiyatli qo'shilganligi haqida xabar ko'rsatamiz
                        alert('Mahsulot savatga qo'shildi!');
                        
                        // Agar mavjud bo'lsa, savatdagi mahsulotlar hisoblagichini yangilaymiz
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
                    alert('Mahsulotni savatga qo'shishda xatolik yuz berdi');
                });
            });
        });
    });
    </script>
</body>
</html>
