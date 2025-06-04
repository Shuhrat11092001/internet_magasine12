<?php
// Barcha kategoriyalarni menu uchun olish
require_once '../config/database.php';
$categories_query = "SELECT * FROM categories WHERE lang = 'uz' ORDER BY name";
$categories_result = mysqli_query($conn, $categories_query);

// Kategoriyalarni qayta foydalanish uchun massivga saqlash
$categories = [];
while ($category = mysqli_fetch_assoc($categories_result)) {
    $categories[] = $category;
}


?>

<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Internet magazine</title>
    <link rel="stylesheet" href="../styles/main.css">
    <link rel="stylesheet" href="../styles/product-cards.css">
    <link rel="stylesheet" href="../styles/search-form.css">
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
                
                <div class="mobile-menu-toggle" aria-label="Menyuni ochish">
                    <i class="fas fa-bars"></i>
                </div>
            </div>
                
                <nav>
                    <ul class="nav-menu">
                        <li><a href="index.php" class="active">Asosiy</a></li>
                        <!-- <li><a href="blog.php" class="">Blog</a></li> -->
                        <li><a href="#">Kategoriyalar <i class="fas fa-chevron-down"></i></a>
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
                            <option value="0">Barcha kategoriyalar</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?php echo $category['id']; ?>"><?php echo htmlspecialchars($category['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <div class="search-container">
                            <input type="text" name="query" class="search-input" placeholder="Tezkor qidiruv..." required>
                            <button type="submit" class="search-button">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </form>
                </div>

                <div class="user-controls">
                    <a href="cart.php" class="cart-icon" title="Savat">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="cart-count">0</span>
                    </a>
                    <a href="../index.php" title="O'zbekcha" class="language-switch">
                        <i class="fas fa-globe"></i>
                        <span>RU</span>
                    </a>
                </div>
            </div>  
        </div>
    </header>

    <!-- Mobil menyu -->
    <div class="mobile-menu">
        <div class="mobile-menu-content">
            <div class="mobile-menu-close" aria-label="Menyuni yopish">
                <i class="fas fa-times"></i>
            </div>
            <ul class="mobile-nav-menu">
                <li><a href="/" class="active">Asosiy</a></li>
                <li><a href="/shop">Kategoriyalar</a></li>
                <!-- <li><a href="/blog">Blog</a></li> -->
                <li><a href="/login">Shaxsiy kabinet</a></li>
                <li><a href="cart.php">Savat</a></li>
            </ul>
        </div>
    </div>

    <main class="main">
        <div class="container">
            <!-- Promotional Banner -->
            <div class="promo-banner">
                <div class="promo-content">
                    <h2>Birinchi mebel xaridingizga 20% chegirma – qulay narxda shinamlik!</h2>
                    <p>Faqat yangi mijozlar uchun: qulaylik va uslub taqdim etuvchi mebelga maxsus chegirma.</p>
                    <div class="promo-discount">-20%</div>
                    <div class="promo-bonus">
                        <i class="fas fa-truck"></i>
                        <span>10000 ₽ dan bepul yetkazib berish</span>
                    </div>
                </div>
                <div class="promo-image">
                    <img src="../images/image (1).png" alt="Zamonaviy mebel">
                </div>
            </div>


            <!-- Category Grid -->
            <div class="furniture-categories">
                <div id="category-row" class="category-row">
 
                </div>

            </div>

            <!-- Room Categories -->
            <div class="room-categories swiper" role="region" aria-label="Xona kategoriyalari" style="padding-top: 50px; overflow: none;">
                <div class="swiper-wrapper" id="room-category-list">
                    <div class="swiper-slide" role="group" aria-label="1 из 6">
                        <a href="category.php?id=7" class="room-category">
                            <div class="room-loading-placeholder"></div>
                            <img src="../images/living_room.jpg" alt="Mehmonxona" loading="lazy">
                            <div class="room-overlay">
                                <div class="room-frame"></div>
                                <h3 class="room-title">Mehmonxona</h3>
                                <button class="shop-now-btn">Ko'rish</button>
                            </div>
                        </a>
                    </div>
                    <div class="swiper-slide" role="group" aria-label="2 из 6">
                        <a href="category.php?id=1" class="room-category">
                            <div class="room-loading-placeholder"></div>
                            <img src="../images/kitchen.jpg" alt="Oshxona" loading="lazy">
                            <div class="room-overlay">
                                <div class="room-frame"></div>
                                <h3 class="room-title">Oshxona</h3>
                                <button class="shop-now-btn">Ko'rish</button>
                            </div>
                        </a>
                    </div>
                    <div class="swiper-slide" role="group" aria-label="3 из 6">
                        <a href="category.php?id=6" class="room-category">
                            <div class="room-loading-placeholder"></div>
                            <img src="../images/living-room-2569325.jpg" alt="Yotoqxona" loading="lazy">
                            <div class="room-overlay">
                                <div class="room-frame"></div>
                                <h3 class="room-title">Yotoqxona</h3>
                                <button class="shop-now-btn">Ko'rish</button>
                            </div>
                        </a>
                    </div>
                    <div class="swiper-slide" role="group" aria-label="4 из 6">
                        <a href="category.php?id=16" class="room-category">
                            <div class="room-loading-placeholder"></div>
                            <img src="../images/living-room-8800183.jpg" alt="Bolalar xonasi" loading="lazy">
                            <div class="room-overlay">
                                <div class="room-frame"></div>
                                <h3 class="room-title">Bolalar xonasi</h3>
                                <button class="shop-now-btn">Ko'rish</button>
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
                    <h2>Chegirmalar</h2>
                </div>
                <div class="products-grid">
                    <!-- Mahsulotlar JavaScript yordamida yuklanadi -->
                </div>
                <div class="view-all">
                    <a href="#">Hammasini ko'rish <i class="fas fa-arrow-right"></i></a>
                </div>
            </section>

        </div>
    </main>

    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>Biz haqimizda</h3>
                    <p>DAVICI - sifatli mebel bilan qulay uy yaratishda ishonchli hamkoringiz.</p>
                </div>
                <div class="footer-section">
                    <h3>Kontaktlar</h3>
                    <p><i class="fas fa-phone"></i> +7 (999) 123-45-67</p>
                    <p><i class="fas fa-envelope"></i> info@davici.ru</p>
                </div>
                <div class="footer-section">
                    <h3>Ijtimoiy tarmoqlar</h3>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-vk"></i></a>
                        <a href="#"><i class="fab fa-telegram"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 DAVICI. Barcha huquqlar himoyalangan.</p>
            </div>
        </div>
    </footer>

    <!-- Mobil quyi menyu -->
    <div class="mobile-bottom-menu">
        <a href="/" class="mobile-menu-item">
            <i class="fas fa-home"></i>
            <span>Asosiy</span>
        </a>
        <a href="#" class="mobile-menu-item">
            <i class="fas fa-search"></i>
            <span>Qidiruv</span>
        </a>
        <a href="/wishlist" class="mobile-menu-item">
            <i class="far fa-heart"></i>
            <span>Sevimlilar</span>
        </a>
        <a href="/cart" class="mobile-menu-item">
            <i class="fas fa-shopping-cart"></i>
            <span>Savat</span>
        </a>
        <a href="/login" class="mobile-menu-item">
            <i class="fas fa-user"></i>
            <span>Profil</span>
        </a>
    </div>

    <!-- Add Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="js/main.js"></script>
    
    <script>

    // Проверяем, есть ли уже ID в localStorage
    let session_id = localStorage.getItem('session_id');
    console.log('session_id', session_id);

    // Если нет — создаём новый случайный ID
    if (!session_id) {
        session_id = 'user_' + Math.random().toString(36).substring(2, 12); // Например: "user_kx9pz4m6"
        localStorage.setItem('session_id', session_id); // Сохраняем в браузере
    }

    fetch('../api/save_session.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ session_id: session_id })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            console.log('session_id saved successfully');
        } else {
            console.error('Failed to save session_id', data.error);
        }
    })
    .catch(error => {
        console.error('Fetch error:', error);
    });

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

        // Mobil menyu
        const mobileMenuToggle = document.querySelector('.mobile-menu-toggle');
        const mobileMenuClose = document.querySelector('.mobile-menu-close');
        const mobileMenu = document.querySelector('.mobile-menu');

        if (mobileMenuToggle && mobileMenuClose && mobileMenu) {
            mobileMenuToggle.addEventListener('click', function() {
                mobileMenu.classList.add('active');
                document.body.style.overflow = 'hidden'; // Sahifa aylantirish bloklash
            });

            mobileMenuClose.addEventListener('click', function() {
                mobileMenu.classList.remove('active');
                document.body.style.overflow = ''; // Aylantirish qaytarish
            });

            // Menyu tashqarisiga bosganda yopish
            mobileMenu.addEventListener('click', function(e) {
                if (e.target === mobileMenu) {
                    mobileMenu.classList.remove('active');
                    document.body.style.overflow = '';
                }
            });
        }

        // Joriy punktni mobil quyi menyuda faollashtirish
        document.addEventListener('DOMContentLoaded', function() {
            const currentPath = window.location.pathname;
            const mobileMenuItems = document.querySelectorAll('.mobile-menu-item');
            
            mobileMenuItems.forEach(item => {
                const itemPath = item.getAttribute('href');
                if (currentPath === itemPath || (currentPath === '/' && itemPath === '/')) {
                    item.classList.add('active');
                }
            });
            
            // Qidiruv ikonkasiga bosganda qidiruvni ochish
            const searchButton = document.querySelector('.mobile-menu-item:nth-child(2)');
            if (searchButton) {
                searchButton.addEventListener('click', function(e) {
                    e.preventDefault();
                    // Bu yerda qidiruvni ochish logikasini qo'shish mumkin
                    // Masalan, qidiruv formasi bilan modal oynani ko'rsatish
                    alert('Qidiruv keyinroq qo\'shiladi');
                });
            }


            const category_row = document.getElementById('category-row');
            if (!category_row) {
                console.error('Элемент с id="category-row" не найден');
                return;
            }

            fetch('../api/get_categories.php?lang=uz')
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    console.log('Получены данные категорий:', data);
                    category_row.innerHTML = '';

                    data.forEach(category => {
                        const link = document.createElement('a');
                        link.href = `category.php?id=${encodeURIComponent(category.id)}`;
                        link.className = 'furniture-category';
                        
                        const icon = document.createElement('div');
                        icon.className = 'category-icon';
                        
                        const img = document.createElement('img');
                        img.src = `../${category.image}`;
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
            fetch('../api/get_room_categories.php?lang=uz')
            .then(response => response.json())
            .then(data => {
                console.log('Получение списка комнатных категорий', data);
                if (data.success) {
                    room_category_list.innerHTML = '';
                    data.data.forEach(category => {
                        const room_category = document.createElement('div');
                        room_category.className = 'swiper-slide';
                        room_category.setAttribute('role', 'group');
                        room_category.setAttribute('aria-label', '1 из 2');
                        room_category.setAttribute('style', 'width: 570px; margin-right: 30px;');
                        room_category.innerHTML = `
                            <a href="category.php?id=${category.id}" class="room-category">
                                <div class="room-loading-placeholder"></div>
                                <img src="../${category.image}" alt="${category.name}" loading="lazy">
                                <div class="room-overlay">
                                    <div class="room-frame"></div>
                                    <h3 class="room-title">${category.name}</h3>
                                    <button class="shop-now-btn">Ko'rish</button>
                                </div>
                            </a>
                        `;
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
                    const response = await fetch('../api/get_products.php?lang=uz');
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

               if (products.success === false) {
                    productsGrid.innerHTML = '<p>' + products.message + '</p>';
                    return;
                }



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
                            <a href="../uz/product.php?id=${product.id}" class="product-link">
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