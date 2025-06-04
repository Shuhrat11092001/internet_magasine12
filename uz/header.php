<?php
// Menyu uchun barcha kategoriyalarni olamiz
require_once '../config/database.php';


$categories_query = "SELECT * FROM categories WHERE lang = 'uz' ORDER BY name";
$categories_result = mysqli_query($conn, $categories_query);


?>
<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Internet magazine</title>
    <link rel="stylesheet" href="../styles/main.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Add Swiper's CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">

</head>

<header class="header">
        <div class="container">
            <div class="header-content">
                <a href="index.php" class="logo">AND-FURNITURE</a>
                
                <nav>
                    <ul class="nav-menu">
                        <li><a href="index.php" class="active">Asosiy</a></li>
                        <li><a href="#">Kategoriyalar <i class="fas fa-chevron-down"></i></a>
                            <ul class="dropdown-menu">
                                <?php while ($category = mysqli_fetch_assoc($categories_result)): ?>
                                    <li><a href="category.php?id=<?php echo $category['id']; ?>"><?php echo htmlspecialchars($category['name']); ?></a></li>
                                <?php endwhile; ?>
                            </ul>
                        </li>
                        <!-- <li><a href="#">Blog <i class="fas fa-chevron-down"></i></a></li> -->
                    </ul>
                </nav>

                <div class="search-bar">
                    <select class="category-select">
                        <option>Barcha kategoriyalar</option>
                        <?php 
                        // Natija ko'rsatkichini qayta o'rnatamiz
                        mysqli_data_seek($categories_result, 0);
                        while ($category = mysqli_fetch_assoc($categories_result)): 
                        ?>
                            <option value="<?php echo $category['id']; ?>"><?php echo htmlspecialchars($category['name']); ?></option>
                        <?php endwhile; ?>
                    </select>
                    <input type="text" class="search-input" placeholder="Tezkor qidiruv...">
                    <button class="search-button">
                        <i class="fas fa-search"></i>
                    </button>
                </div>

                <div class="user-controls">
                    <a href="cart.php" id="cart-link" class="cart-icon" title="Savat">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="cart-count"><?php echo $cart_count; ?></span>
                    </a>
                    <a href="../index.php" title="Русский" class="language-switch">
                        <i class="fas fa-globe"></i>
                        <span>RU</span>
                    </a>
                </div>
            </div>
        </div>
    </header>

