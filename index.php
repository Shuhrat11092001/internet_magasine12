<?php
// Получаем все категории для меню
require_once 'config/database.php';
$categories_query = "SELECT * FROM categories WHERE lang = 'ru' ORDER BY name";
$categories_result = mysqli_query($conn, $categories_query);

// Сохраняем категории в массив для повторного использования
$categories = [];
while ($category = mysqli_fetch_assoc($categories_result)) {
    $categories[] = $category;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Internet magazine</title>
    <link rel="stylesheet" href="styles/main.css">
    <link rel="stylesheet" href="styles/product-cards.css">
    <link rel="stylesheet" href="styles/search-form.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Add Swiper's CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="header-content">
            <div class="mobile-interface">
                <a href="/" class="logo">ANDIJON-MEBELLARI</a>
                
                <div class="mobile-menu-toggle" aria-label="Открыть меню">
                    <i class="fas fa-bars"></i>
                </div>
            </div>
                
                <nav>
                    <ul class="nav-menu">
                        <li><a href="index.php" class="active">Главное</a></li>
                        <!-- <li><a href="blog.php" class="">Блог</a></li> -->
                        <li><a href="#">Категории <i class="fas fa-chevron-down"></i></a>
                            <ul class="dropdown-menu">
                                <?php foreach ($categories as $category): ?>
                                    <li><a href="category.php?id=<?php echo $category['id']; ?>"><?php echo htmlspecialchars($category['name']); ?></a></li>
                                <?php endforeach; ?>
                            </ul>
                        </li>
                    </ul>
                </nav>

                <div class="search-bar">
                    <form action="search.php" method="GET">
                        <select name="category" class="category-select">
                            <option value="0">Все категории</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?php echo $category['id']; ?>"><?php echo htmlspecialchars($category['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <div class="search-container">
                            <input type="text" name="query" class="search-input" placeholder="Быстрый поиск..." required>
                            <button type="submit" class="search-button">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </form>
                </div>

                <div class="user-controls">
                    <!-- <a href="/login" title="Login">
                        <i class="fas fa-user"></i>
                    </a>
                    <a href="/wishlist" title="Wishlist">
                        <i class="far fa-heart"></i>
                    </a> -->
                    <a href="/cart" class="cart-icon" title="Cart">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="cart-count">0</span>
                    </a>
                    <a href="uz/index.php" title="O'zbekcha" class="language-switch">
                        <i class="fas fa-globe"></i>
                        <span>UZ</span>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Мобильное меню -->
    <div class="mobile-menu">
        <div class="mobile-menu-content">
            <div class="mobile-menu-close" aria-label="Закрыть меню">
                <i class="fas fa-times"></i>
            </div>
            <ul class="mobile-nav-menu">
                <li><a href="/" class="active">Главное</a></li>
                <li><a href="/shop">Категории</a></li>
                <!-- <li><a href="/blog">Блог</a></li> -->
                <li><a href="/login">Личный кабинет</a></li>
                <li><a href="/wishlist">Избранное</a></li>
                <li><a href="cart.php">Корзина</a></li>
            </ul>
        </div>
    </div>

    <main class="main">
        <div class="container">
            <!-- Promotional Banner -->
            <div class="promo-banner">
                <div class="promo-content">
                    <h2>Скидка 20% на первую покупку мебели – ваш уют по лучшей цене!</h2>
                    <p>Только для новых клиентов: эксклюзивная скидка на мебель, которая дарит комфорт и стиль.</p>
                    <div class="promo-discount">-20%</div>
                    <div class="promo-bonus">
                        <i class="fas fa-truck"></i>
                        <span>Бесплатная доставка от 10000 ₽</span>
                    </div>
                </div>
                <div class="promo-image">
                    <img src="images/image (1).png" alt="Современная мебель">
                </div>
            </div>


            <!-- Category Grid -->
            <div class="furniture-categories">
                <div id='category-row' class="category-row">
                    <a href="category.php?id=1" class="furniture-category">
                        <div class="category-icon">
                            <img src="images/Kitchen.png" alt="Кухни">
                        </div>
                        <span>КУХНИ</span>
                    </a>
                    <a href="category.php?id=2" class="furniture-category">
                        <div class="category-icon">
                            <img src="images/living room.png" alt="Мягкая мебель">
                        </div>
                        <span>МЯГКАЯ МЕБЕЛЬ</span>
                    </a>
                    <a href="category.php?id=3" class="furniture-category">
                        <div class="category-icon">
                            <img src="images/bedroom.png" alt="Кровати">
                        </div>
                        <span>КРОВАТИ</span>
                    </a>
                    <a href="category.php?id=4" class="furniture-category">
                        <div class="category-icon">
                            <img src="images/mattresses.png" alt="Матрасы">
                        </div>
                        <span>МАТРАСЫ</span>
                    </a>
                    <a href="category.php?id=5" class="furniture-category">
                        <div class="category-icon">
                            <img src="images/Cabinets.png" alt="Шкафы">
                        </div>
                        <span>ШКАФЫ</span>
                    </a>
                    <a href="category.php?id=15" class="furniture-category">
                        <div class="category-icon">
                            <img src="images/furniture for decoration.svg" alt="Мебель для декора">
                        </div>
                        <span>МЕБЕЛЬ ДЛЯ ДЕКОРА</span>
                    </a>
                </div>

                <!-- <div class="category-row">
                    <a href="category.php?id=6" class="furniture-category">
                        <div class="category-icon">
                            <img src="images/bedroom.png" alt="Спальни">
                        </div>
                        <span>СПАЛЬНИ</span>
                    </a>
                    <a href="category.php?id=7" class="furniture-category">
                        <div class="category-icon">
                            <img src="images/living room.png" alt="Гостиные и стенки">
                        </div>
                        <span>ГОСТИНЫЕ И СТЕНКИ</span>
                    </a>
                    <a href="category.php?id=8" class="furniture-category">
                        <div class="category-icon">
                            <img src="images/chests of drawers.png" alt="Комоды и зеркала">
                        </div>
                        <span>КОМОДЫ И ЗЕРКАЛА</span>
                    </a>
                    <a href="category.php?id=9" class="furniture-category">
                        <div class="category-icon">
                            <img src="images/nightstand.png" alt="Тумбы">
                        </div>
                        <span>ТУМБЫ</span>
                    </a>
                    <a href="category.php?id=10" class="furniture-category">
                        <div class="category-icon">
                            <img src="images/hallway.png" alt="Прихожие и вешалки">
                        </div>
                        <span>ПРИХОЖИЕ И ВЕШАЛКИ</span>
                    </a>
                    <a href="category.php?id=14" class="furniture-category">
                        <div class="category-icon">
                            <img src="images/rattan.svg" alt="Ротанг">
                        </div>
                        <span>РОТАНГ</span>
                    </a>
                </div>

                <div class="category-row">
                    <a href="category.php?id=11" class="furniture-category">
                        <div class="category-icon">
                            <img src="images/bedroom.png" alt="Молодежные">
                        </div>
                        <span>МОЛОДЕЖНЫЕ</span>
                    </a>
                    <a href="category.php?id=12" class="furniture-category">
                        <div class="category-icon">
                            <img src="images/table and chairs.svg" alt="Столы и стулья">
                        </div>
                        <span>СТОЛЫ И СТУЛЬЯ</span>
                    </a>
                    <a href="category.php?id=13" class="furniture-category">
                        <div class="category-icon">
                            <img src="images/dining areas.svg" alt="Обеденные зоны">
                        </div>
                        <span>ОБЕДЕННЫЕ ЗОНЫ</span>
                    </a>
                </div> -->
            </div>

            <!-- Room Categories -->
            <div class="room-categories swiper" role="region" aria-label="Категории комнат" style="padding-top: 50px; overflow: none;">
                <div class="swiper-wrapper">
                    <div class="swiper-slide" role="group" aria-label="1 из 6">
                        <a href="category.php?id=7" class="room-category">
                            <div class="room-loading-placeholder"></div>
                            <img src="images/living_room.jpg" alt="Гостиная" loading="lazy">
                            <div class="room-overlay">
                                <div class="room-frame"></div>
                                <h3 class="room-title">Гостиная</h3>
                                <button class="shop-now-btn">Посмотреть</button>
                            </div>
                        </a>
                    </div>
                    <div class="swiper-slide" role="group" aria-label="2 из 6">
                        <a href="category.php?id=1" class="room-category">
                            <div class="room-loading-placeholder"></div>
                            <img src="images/kitchen.jpg" alt="Кухня" loading="lazy">
                            <div class="room-overlay">
                                <div class="room-frame"></div>
                                <h3 class="room-title">Кухня</h3>
                                <button class="shop-now-btn">Посмотреть</button>
                            </div>
                        </a>
                    </div>
                    <div class="swiper-slide" role="group" aria-label="3 из 6">
                        <a href="category.php?id=6" class="room-category">
                            <div class="room-loading-placeholder"></div>
                            <img src="images/living-room-2569325.jpg" alt="Спальня" loading="lazy">
                            <div class="room-overlay">
                                <div class="room-frame"></div>
                                <h3 class="room-title">Спальня</h3>
                                <button class="shop-now-btn">Посмотреть</button>
                            </div>
                        </a>
                    </div>
                    <div class="swiper-slide" role="group" aria-label="4 из 6">
                        <a href="category.php?id=16" class="room-category">
                            <div class="room-loading-placeholder"></div>
                            <img src="images/living-room-8800183.jpg" alt="Детская" loading="lazy">
                            <div class="room-overlay">
                                <div class="room-frame"></div>
                                <h3 class="room-title">Детская</h3>
                                <button class="shop-now-btn">Посмотреть</button>
                            </div>
                        </a>
                    </div>
                </div>
                <!-- Add Navigation -->
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
                <!-- Add Pagination -->
                <div class="swiper-pagination"></div>
            </div>
            <!-- Hot Sale Section -->
            <section class="hot-sale container">
                <div class="section-header">
                    <h2>Распродажа</h2>
                </div>
                <div class="products-grid">
                    <!-- Товары будут загружены с помощью JavaScript -->
                </div>
                <div class="view-all">
                    <a href="#">Смотреть все <i class="fas fa-arrow-right"></i></a>
                </div>
            </section>

        </div>
    </main>

    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>О нас</h3>
                    <p>DAVICI - ваш надежный партнер в создании уютного дома с качественной мебелью.</p>
                </div>
                <div class="footer-section">
                    <h3>Контакты</h3>
                    <p><i class="fas fa-phone"></i> +7 (999) 123-45-67</p>
                    <p><i class="fas fa-envelope"></i> info@davici.ru</p>
                </div>
                <div class="footer-section">
                    <h3>Мы в соцсетях</h3>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-vk"></i></a>
                        <a href="#"><i class="fab fa-telegram"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 DAVICI. Все права защищены.</p>
            </div>
        </div>
    </footer>

    <!-- Мобильное нижнее меню -->
    <div class="mobile-bottom-menu">
        <a href="/" class="mobile-menu-item">
            <i class="fas fa-home"></i>
            <span>Главная</span>
        </a>
        <a href="#" class="mobile-menu-item">
            <i class="fas fa-search"></i>
            <span>Поиск</span>
        </a>
        <a href="/wishlist" class="mobile-menu-item">
            <i class="far fa-heart"></i>
            <span>Избранное</span>
        </a>
        <a href="/cart" class="mobile-menu-item">
            <i class="fas fa-shopping-cart"></i>
            <span>Корзина</span>
        </a>
        <a href="/login" class="mobile-menu-item">
            <i class="fas fa-user"></i>
            <span>Профиль</span>
        </a>
    </div>

    <!-- Add Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="js/main.js"></script>
    
    <script>
        // Initialize Room Categories Swiper
        const roomSwiper = new Swiper('.room-categories', {
            slidesPerView: 1,
            spaceBetween: 30,
            loop: true,
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            autoplay: {
                delay: 3000,
                disableOnInteraction: false,
            },
            breakpoints: {
                768: {
                    slidesPerView: 2,
                }
            }
        });

        // Initialize Categories Slider
        const categoriesSwiper = new Swiper('.categories-slider', {
            slidesPerView: 2,
            spaceBetween: 20,
            loop: true,
            autoplay: {
                delay: 2000,
                disableOnInteraction: false,
            },
            breakpoints: {
                320: {
                    slidesPerView: 2,
                    spaceBetween: 10
                },
                480: {
                    slidesPerView: 3,
                    spaceBetween: 15
                },
                768: {
                    slidesPerView: 4,
                    spaceBetween: 20
                },
                1024: {
                    slidesPerView: 5,
                    spaceBetween: 30
                }
            }
        });

        // Мобильное меню
        const mobileMenuToggle = document.querySelector('.mobile-menu-toggle');
        const mobileMenuClose = document.querySelector('.mobile-menu-close');
        const mobileMenu = document.querySelector('.mobile-menu');

        if (mobileMenuToggle && mobileMenuClose && mobileMenu) {
            mobileMenuToggle.addEventListener('click', function() {
                mobileMenu.classList.add('active');
                document.body.style.overflow = 'hidden'; // Блокируем прокрутку страницы
            });

            mobileMenuClose.addEventListener('click', function() {
                mobileMenu.classList.remove('active');
                document.body.style.overflow = ''; // Возвращаем прокрутку
            });

            // Закрытие меню при клике вне его области
            mobileMenu.addEventListener('click', function(e) {
                if (e.target === mobileMenu) {
                    mobileMenu.classList.remove('active');
                    document.body.style.overflow = '';
                }
            });
        }
    </script>
    <script>

// Активация текущего пункта в мобильном нижнем меню
document.addEventListener('DOMContentLoaded', function() {
    const currentPath = window.location.pathname;
    const mobileMenuItems = document.querySelectorAll('.mobile-menu-item');
    
    mobileMenuItems.forEach(item => {
        const itemPath = item.getAttribute('href');
        if (currentPath === itemPath || (currentPath === '/' && itemPath === '/')) {
            item.classList.add('active');
        }
    });

    
    // Открытие поиска при клике на иконку поиска
    const searchButton = document.querySelector('.mobile-menu-item:nth-child(2)');
    if (searchButton) {
        searchButton.addEventListener('click', function(e) {
            e.preventDefault();
            // Здесь можно добавить логику открытия поиска
            // Например, показать модальное окно с формой поиска
            alert('Поиск будет добавлен позже');
        });
    }

    const category_row = document.getElementById('category-row');
    if (!category_row) {
        console.error('Элемент с id="category-row" не найден');
        return;
    }

    fetch('api/get_categories.php?lang=ru')
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {

            console.log('Получены данные категорий:', data.data);
            category_row.innerHTML = '';

            data.forEach(category => {
                const link = document.createElement('a');
                link.href = `category.php?id=${encodeURIComponent(category.id)}`;
                link.className = 'furniture-category';
                
                const icon = document.createElement('div');
                icon.className = 'category-icon';
                
                const img = document.createElement('img');
                img.src = `${category.image}`;
                img.alt = category.name;

                const span = document.createElement('span');
                span.textContent = category.name;
                
                icon.appendChild(img);
                link.appendChild(icon);
                link.appendChild(span);
                category_row.appendChild(link);
            });
        })
        .catch(error => {
            console.error('Ошибка при загрузке категорий:', error);
            category_row.innerHTML = `
                <div class="error">
                    Ошибка загрузки категорий: ${error.message}
                    <button onclick="location.reload()">Обновить страницу</button>
                </div>
            `;
        });

    
        const room_category_list = document.getElementById('room-category-list');
            fetch('api/get_room_categories.php?lang=ru')
            .then(response => response.json())
            .then(data => {
                console.log('Получение списка комнатных категорий', data);
                if (data.success) {
                    data.forEach(category => {
                    const room_category = document.createElement('div');
                    room_category.innerHTML = `<div class="swiper-slide" role="group" aria-label="1 из 6">
                        <a href="category.php?id=${category.id}" class="room-category">
                            <div class="room-loading-placeholder"></div>
                            <img src="../${category.image}" alt="${category.name}" loading="lazy">
                            <div class="room-overlay">
                                <div class="room-frame"></div>
                                <h3 class="room-title">${category.name}</h3>
                                <button class="shop-now-btn">Ko'rish</button>
                            </div>
                        </a>
                    </div>`;
                    room_category_list.appendChild(room_category);
                });
            } else {
                console.log('Данные из сервера get_room_categories.php ', data);
            }
            })
            .catch(error => {
                console.error('Ошибка при загрузке категорий:', error);
                room_category_list.innerHTML = `
                    <div class="error">
                        Ошибка загрузки категорий: ${error.message}
                        <button onclick="location.reload()">Обновить страницу</button>
                    </div>
                `;
            });


            // Функция для загрузки товаров
        async function loadProducts()    {
            try {
                const response = await fetch('api/get_products.php?lang=ru');
                const data = await response.json();
                console.log('Получение списка товаров', data);
                
                displayProducts(data);
                setupTabs();
            } catch (error) {
                console.error('Ошибка при загрузке товаров:', error);
            }
        }

        // Функция для отображения товаров
        function displayProducts(products) {
            const productsGrid = document.querySelector('.hot-sale .products-grid');
            if (!productsGrid) return;

            productsGrid.innerHTML = '';



            products.forEach(product => {
                const discountPrice = product.price * (1 - product.discount / 100);
                
                // Генерируем случайное количество отзывов для демонстрации
                const reviewsCount = Math.floor(Math.random() * 100) + 1; // От 1 до 100 отзывов
                
                // Определяем бейджи для товара
                let badgesHTML = '';
                if (product.discount) {
                    badgesHTML += `<span class="product-badge badge-red">-${product.discount}%</span>`;
                }
                
                // Случайно добавляем бейдж "New" или "Hot" для некоторых товаров
                if (Math.random() > 0.7) {
                    badgesHTML += `<span class="product-badge badge-orange">Hot</span>`;
                } else if (Math.random() > 0.7) {
                    badgesHTML += `<span class="product-badge badge-green">New</span>`;
                }


                
                const productHTML = `
                    <div class="product-card">
                        <a href="product.php?id=${product.id}" class="product-link">
                            <div class="product-image">
                                <img src="../admin/${product.images[0].image_url}" alt="${product.name}">
                                ${badgesHTML ? `<div class="product-top-badges">${badgesHTML}</div>` : ''}
                            </div>
                            <div class="product-info">
                                <h3 class="product-title">${product.name}</h3>
                                <div class="product-price">
                                    ${product.discount ? `
                                        <span class="discount-price">${discountPrice.toFixed(0)} ₽</span>
                                        <span class="original-price">${product.price} ₽</span>
                                    ` : `
                                        <span class="current-price">${product.price} ₽</span>
                                    `}
                                </div>
                                <div class="product-reviews">
                                    ${reviewsCount} отзывов
                                </div>
                            </div>
                        </a>
                    </div>
                `;
                
                productsGrid.insertAdjacentHTML('beforeend', productHTML);
            });
        }

        // Настройка вкладок категорий
        function setupTabs() {
            const tabs = document.querySelectorAll('.section-tab');
            if (!tabs.length) return;
            
            tabs.forEach(tab => {
                tab.addEventListener('click', function() {
                    // Удаляем активный класс со всех вкладок
                    tabs.forEach(t => t.classList.remove('active'));
                    // Добавляем активный класс на текущую вкладку
                    this.classList.add('active');
                    
                    const category = this.dataset.category;
                    console.log('Выбрана категория:', category);
                    // Здесь можно добавить фильтрацию товаров по категории
                });
            });
        }
        
        loadProducts();

    });

    </script>
</body>
</html>



             