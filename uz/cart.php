<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: text/html; charset=utf-8');
require_once '../config/database.php';


$session_id = $_GET['session_id'];

// Функция загрузки корзины из базы
function loadCartFromDb($conn, $session_id) {
    $_SESSION['cart'] = [];
    $query = "SELECT k.product_id, k.count, p.name, p.price, p.discount, ph.image_url
                FROM session_korzina k
                JOIN products p ON k.product_id = p.id
                LEFT JOIN product_images ph ON ph.product_id = p.id
                WHERE k.session_id = ?";
    
    $stmt = mysqli_prepare($conn, $query);
    if (!$stmt) {
        die('Ошибка подготовки запроса: ' . mysqli_error($conn));
    }
    if (!mysqli_stmt_bind_param($stmt, "s", $session_id)) {
        die('Ошибка привязки параметров: ' . mysqli_stmt_error($stmt));
    }
    if (!mysqli_stmt_execute($stmt)) {
        die('Ошибка выполнения запроса: ' . mysqli_stmt_error($stmt));
    }
    $result = mysqli_stmt_get_result($stmt);
    if (!$result) {
        die('Ошибка получения результата: ' . mysqli_error($conn));
    }




    while ($row = mysqli_fetch_assoc($result)) {
        $_SESSION['cart'][$row['product_id']] = [
            'id' => $row['product_id'],
            'name' => $row['name'],
            'price' => $row['price'],
            'discount' => $row['discount'],
            'image' => $row['image_url'],
            'quantity' => $row['count']
        ];
    }
    echo '<pre>';
    print_r($_SESSION['cart']);
    echo '</pre>';


}

// Функция сохранения корзины в базу
function saveCartToDb($conn, $session_id) {
    // Удаляем старые записи для этой сессии
    $stmt = mysqli_prepare($conn, "DELETE FROM session_korzina WHERE session_id = ?");
    if (!$stmt) {
        die('Ошибка подготовки запроса: ' . mysqli_error($conn));
    }
    if (!mysqli_stmt_bind_param($stmt, "s", $session_id)) {
        die('Ошибка привязки параметров: ' . mysqli_stmt_error($stmt));
    }
    if (!mysqli_stmt_execute($stmt)) {
        die('Ошибка выполнения запроса: ' . mysqli_stmt_error($stmt));
    }

    foreach ($_SESSION['cart'] as $item) {
        $product_id = intval($item['id']);
        $count = intval($item['quantity']);
        $stmt = mysqli_prepare($conn, "INSERT INTO session_korzina (session_id, product_id, count) VALUES (?, ?, ?)");
        if (!$stmt) {
            die('Ошибка подготовки запроса: ' . mysqli_error($conn));
        }
        if (!mysqli_stmt_bind_param($stmt, "sii", $session_id, $product_id, $count)) {
            die('Ошибка привязки параметров: ' . mysqli_stmt_error($stmt));
        }
        if (!mysqli_stmt_execute($stmt)) {
            die('Ошибка выполнения запроса: ' . mysqli_stmt_error($stmt));
        }
    }
}   

loadCartFromDb($conn, $session_id);
echo '<pre>';
print_r($_SESSION['cart']);
echo '</pre>';
echo "Session ID: $session_id";


// Ulanish kodlashini o'rnatamiz
mysqli_set_charset($conn, "utf8mb4");

// Agar savat mavjud bo'lmasa, uni yaratamiz
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Savat bilan ishlash
if (isset($_GET['action'])) {
    $action = $_GET['action'];
    
    // Savatga mahsulot qo'shish
    if ($action === 'add' && isset($_GET['id'])) {
        $product_id = intval($_GET['id']);
        $quantity = isset($_GET['quantity']) ? intval($_GET['quantity']) : 1;
        
        // Mahsulot mavjudligini tekshiramiz
        $check_query = "SELECT * FROM products WHERE id = ?";
        $stmt = mysqli_prepare($conn, $check_query);
        if (!$stmt) {
            die('Ошибка подготовки запроса: ' . mysqli_error($conn));
        }
        if (!mysqli_stmt_bind_param($stmt, "i", $product_id)) {
            die('Ошибка привязки параметров: ' . mysqli_stmt_error($stmt));
        }
        if (!mysqli_stmt_execute($stmt)) {
            die('Ошибка выполнения запроса: ' . mysqli_stmt_error($stmt));
        }
        $result = mysqli_stmt_get_result($stmt);
        if (!$result) {
            die('Ошибка получения результата: ' . mysqli_error($conn));
        }
        
        if (mysqli_num_rows($result) > 0) {
            $product = mysqli_fetch_assoc($result);
            
            // Bu mahsulot savatda borligini tekshiramiz
            if (isset($_SESSION['cart'][$product_id])) {
                $_SESSION['cart'][$product_id]['quantity'] += $quantity;
            } else {
                $_SESSION['cart'][$product_id] = [
                    'id' => $product_id,
                    'name' => $product['name'],
                    'price' => $product['price'],
                    'discount' => $product['discount'],
                    'image' => $product['image'],
                    'quantity' => $quantity
                ];
            }

            saveCartToDb($conn, $session_id);
            
            // Savat sahifasiga qaytaramiz
            header('Location: cart.php?status=added');
            exit;
        }
    }
    
    // Mahsulotni savatdan o'chirish
    if ($action === 'remove' && isset($_GET['id'])) {
        $product_id = intval($_GET['id']);
        if (isset($_SESSION['cart'][$product_id])) {
            unset($_SESSION['cart'][$product_id]);
            saveCartToDb($conn, $session_id);
            header('Location: cart.php?status=removed');
            exit;
        }
    }
    

    if ($action === 'update' && isset($_POST['quantity'])) {
        foreach ($_POST['quantity'] as $product_id => $quantity) {
            $product_id = intval($product_id);
            $quantity = intval($quantity);
        
            // Обновляем в сессии
            if (isset($_SESSION['cart'][$product_id])) {
                $_SESSION['cart'][$product_id]['quantity'] = $quantity;
            }
        
            // Обновляем в базе
            $sql = "UPDATE session_korzina SET count = $quantity WHERE session_id = '$session_id' AND product_id = $product_id";
            $result = mysqli_query($conn, $sql);
        
            if (!$result) {
                die('Ошибка выполнения запроса: ' . mysqli_error($conn));
            }
        }
        saveCartToDb($conn, $session_id);
        header('Location: cart.php?action=update&session_id=' . urlencode($session_id));
        exit;
    }


    
    // Savatni tozalash
    if ($action === 'clear') {
        $_SESSION['cart'] = [];
        saveCartToDb($conn, $session_id);
        header('Location: cart.php?action=clear&session_id=' . urlencode($session_id));
        exit;
    }
}

// Chegirmali narxni hisoblash uchun funksiya
function calculateDiscountPrice($price, $discount) {
    if ($discount > 0) {
        return $price * (1 - $discount / 100);
    }
    return $price;
}

// Savatning umumiy narxini hisoblash
$total_price = 0;
$total_discount = 0;

if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $item_price = $item['price'] * $item['quantity'];
        $discounted_price = calculateDiscountPrice($item['price'], $item['discount']) * $item['quantity'];
    
    $total_price += $item_price;
    $total_discount += ($item_price - $discounted_price);
}
}
$final_price = $total_price - $total_discount;

include 'header.php';
?>

<head>
    <link rel="stylesheet" href="../styles/cart.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>

<main class="cart-page">
    <div class="container">
        <h1 class="page-title">Savat</h1>
        
        <?php if (!empty($_SESSION['cart'])): ?>
            <form action="cart.php?action=update&session_id=user_qybu3fsa22" method="post" id="cart-form">
                <div class="cart-container">
                    <div class="cart-items">
                        <div class="cart-header">
                            <div class="cart-header-product">Mahsulot</div>
                            <div class="cart-header-price">Narx</div>
                            <div class="cart-header-quantity">Miqdori</div>
                            <div class="cart-header-total">Jami</div>
                            <div class="cart-header-actions"></div>
                        </div>
                        
                        <?php foreach ($_SESSION['cart'] as $item): ?>
                            <?php 
                                $item_price = $item['price'];
                                $item_discount_price = calculateDiscountPrice($item['price'], $item['discount']);
                                $item_total = $item_discount_price * $item['quantity'];
                            ?>
                            <div class="cart-item">
                                <div class="cart-item-product">
                                    <div class="cart-item-image">
                                        <?php if ($item['image']): ?>
                                            <img src="../admin/<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                                        <?php else: ?>
                                            <img src="../images/no-image.jpg" alt="Rasm mavjud emas">
                                        <?php endif; ?>
                                    </div>
                                    <div class="cart-item-details">
                                        <h3 class="cart-item-name">
                                            <a href="product.php?id=<?php echo $item['id']; ?>">
                                                <?php echo htmlspecialchars($item['name']); ?>
                                            </a>
                                        </h3>
                                        <div class="cart-item-meta">
                                            <span class="cart-item-id">Artikul: <?php echo $item['id']; ?></span>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="cart-item-price">
                                    <?php if ($item['discount'] > 0): ?>
                                        <div class="discount-price"><?php echo number_format($item_discount_price, 0, ',', ' '); ?> ₽</div>
                                        <div class="original-price"><?php echo number_format($item_price, 0, ',', ' '); ?> ₽</div>
                                        <div class="discount-badge">-<?php echo $item['discount']; ?>%</div>
                                    <?php else: ?>
                                        <div class="current-price"><?php echo number_format($item_price, 0, ',', ' '); ?> ₽</div>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="cart-item-quantity">
                                    <div class="quantity-selector">
                                        <button type="button" class="quantity-btn minus"><i class="fas fa-minus"></i></button>
                                        <input type="number" name="quantity[<?php echo $item['id']; ?>]" class="quantity-input" value="<?php echo $item['quantity']; ?>" min="1" max="99">
                                        <button type="button" class="quantity-btn plus"><i class="fas fa-plus"></i></button>
                                    </div>
                                </div>
                                
                                <div class="cart-item-total">
                                    <?php echo number_format($item_total, 0, ',', ' '); ?> ₽
                                </div>
                                
                                <div class="cart-item-actions">
                                    <a href="cart.php?action=remove&id=<?php echo $item['id']; ?>" class="remove-item" title="O'chirish">
                                        <i class="fas fa-times"></i>
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <div class="cart-sidebar">
                        <div class="cart-summary">
                            <h3 class="summary-title">Sizning buyurtmangiz</h3>
                            
                            <div class="summary-row">
                                <div class="summary-label">Mahsulotlar (<?php echo count($_SESSION['cart']); ?>)</div>
                                <div class="summary-value"><?php echo number_format($total_price, 0, ',', ' '); ?> ₽</div>
                            </div>
                            
                            <?php if ($total_discount > 0): ?>
                                <div class="summary-row discount">
                                    <div class="summary-label">Chegirma</div>
                                    <div class="summary-value">-<?php echo number_format($total_discount, 0, ',', ' '); ?> ₽</div>
                                </div>
                            <?php endif; ?>
                            
                            <div class="summary-row total">
                                <div class="summary-label">Jami</div>
                                <div class="summary-value"><?php echo number_format($final_price, 0, ',', ' '); ?> ₽</div>
                            </div>
                            
                            <div class="cart-actions">
                                <button type="submit" class="update-cart-btn">Savatni yangilash</button>
                                <a href="checkout.php" class="checkout-btn">Telefon orqali buyurtma berish</a>
                                <a href="cart.php?action=clear" class="clear-cart-btn">Olib ketish</a>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        <?php else: ?>
            <div class="empty-cart">
                <div class="empty-cart-icon">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <h2>Sizning savatingiz bo'sh</h2>
                <p>Buyurtma berish uchun savatga mahsulotlarni qo'shing</p>
                <a href="index.php" class="continue-shopping">Xarid qilishni davom ettirish</a>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($_SESSION['cart'])): ?>
            <div class="continue-shopping-container">
                <a href="index.php" class="continue-shopping-link">
                    <i class="fas fa-arrow-left"></i> Xarid qilishni davom ettirish
                </a>
            </div>
        <?php endif; ?>
    </div>
</main>

<script>

document.addEventListener('DOMContentLoaded', function() {
    // Mahsulot miqdori tugmalari uchun ishlov beruvchilar
    const minusBtns = document.querySelectorAll('.quantity-btn.minus');
    const plusBtns = document.querySelectorAll('.quantity-btn.plus');
    


    minusBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const input = this.parentNode.querySelector('.quantity-input');
            let value = parseInt(input.value);
            if (value > 1) {
                input.value = value - 1;
                input.dispatchEvent(new Event('change')); // Добавить эту строку
            }
        });
    });

    plusBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const input = this.parentNode.querySelector('.quantity-input');
            let value = parseInt(input.value);
            if (value < 99) {
                input.value = value + 1;
                input.dispatchEvent(new Event('change')); // Добавить эту строку
            }
        });
    });
    
    // Miqdor o'zgartirilganda savatni avtomatik yangilash
    const quantityInputs = document.querySelectorAll('.quantity-input');
    quantityInputs.forEach(input => {
        input.addEventListener('change', function() {
            document.getElementById('cart-form').submit();
        });
    });
    
    // Savatni tozalashni tasdiqlash
    const clearCartBtn = document.querySelector('.clear-cart-btn');
    if (clearCartBtn) {
        clearCartBtn.addEventListener('click', function(e) {
            if (!confirm('Savatni tozalashni xohlaysizmi?')) {
                e.preventDefault();
            }
        });
    }
    
    // Mahsulotni o'chirishni tasdiqlash
    const removeItemBtns = document.querySelectorAll('.remove-item');
    removeItemBtns.forEach(btn => {
        btn.addEventListener('click', function(e) {
            if (!confirm('Bu mahsulotni savatdan o\'chirishni xohlaysizmi?')) {
                e.preventDefault();
            }
        });
    });
    
    // Promokod bilan ishlash (namuna)
    const promoBtn = document.querySelector('.promo-btn');
    if (promoBtn) {
        promoBtn.addEventListener('click', function() {
            const promoInput = document.querySelector('.promo-input');
            const promoCode = promoInput.value.trim();
            
            if (promoCode) {
                // Bu yerda promokodni tekshirish kodi bo'ladi
                // Haqiqiy loyihada bu serverga AJAX-so'rov bo'ladi
                alert('Promokod "' + promoCode + '" qo\'llandi!');
            } else {
                alert('Promokodni kiriting');
            }
        });
    }
});
</script>

<?php include 'footer.php'; ?>
<?php mysqli_close($conn); ?>