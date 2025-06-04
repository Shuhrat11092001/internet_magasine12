<?php
// Начинаем сессию, если она еще не начата
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Инициализируем корзину, если она еще не существует
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Подсчитываем количество товаров в корзине
$cart_count = 0;
foreach ($_SESSION['cart'] as $item) {
    $cart_count += $item['quantity'];
}

// Получаем все категории для меню
require_once 'config/database.php';
$categories_query = "SELECT * FROM categories WHERE lang = 'ru' ORDER BY name ";
$categories_result = mysqli_query($conn, $categories_query);

// Подсчитываем количество товаров в избранном
$favorites_count = 0;
$session_id = session_id();
$favorites_query = "SELECT COUNT(*) as count FROM favorites WHERE session_id = ?";
$stmt = mysqli_prepare($conn, $favorites_query);
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "s", $session_id);
    mysqli_stmt_execute($stmt);
    $favorites_result = mysqli_stmt_get_result($stmt);
    if ($favorites_row = mysqli_fetch_assoc($favorites_result)) {
        $favorites_count = $favorites_row['count'];
    }
} else {
    error_log("Ошибка подготовки запроса к favorites: " . mysqli_error($conn));
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Internet magazine</title>
    <link rel="stylesheet" href="styles/main.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Add Swiper's CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">

</head>

<header class="header">
        <div class="container">
            <div class="header-content">
                <a href="index.php" class="logo">ANDIJON-MEBELLARI</a>
                
                <nav>
                    <ul class="nav-menu">
                        <li><a href="index.php" class="active">Главное</a></li>
                        <li><a href="#">Категории <i class="fas fa-chevron-down"></i></a>
                            <ul class="dropdown-menu">
                                <?php while ($category = mysqli_fetch_assoc($categories_result)): ?>
                                    <li><a href="category.php?id=<?php echo $category['id']; ?>"><?php echo htmlspecialchars($category['name']); ?></a></li>
                                <?php endwhile; ?>
                            </ul>
                        </li>
                        <!-- <li><a href="#">Блог <i class="fas fa-chevron-down"></i></a></li> -->
                    </ul>
                </nav>

                <div class="search-bar">
                    <select class="category-select">
                        <option>Все категории</option>
                        <?php 
                        // Сбрасываем указатель результата запроса
                        mysqli_data_seek($categories_result, 0);
                        while ($category = mysqli_fetch_assoc($categories_result)): 
                        ?>
                            <option value="<?php echo $category['id']; ?>"><?php echo htmlspecialchars($category['name']); ?></option>
                        <?php endwhile; ?>
                    </select>
                    <input type="text" class="search-input" placeholder="Быстрый поиск...">
                    <button class="search-button">
                        <i class="fas fa-search"></i>
                    </button>
                </div>

                <div class="user-controls">
                    <!-- <a href="favorites.php" title="Избранное" class="favorites-icon">
                        <i class="far fa-heart"></i>
                        <?php if ($favorites_count > 0): ?>
                            <span class="favorites-count"><?php echo $favorites_count; ?></span>
                        <?php endif; ?>
                    </a> -->
                    <a href="cart.php" class="cart-icon" title="Корзина">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="cart-count"><?php echo $cart_count; ?></span>
                    </a>
                    <a href="uz/index.php" title="O'zbekcha" class="language-switch">
                        <i class="fas fa-globe"></i>
                        <span>UZ</span>
                    </a>
                </div>
            </div>
        </div>
    </header>
