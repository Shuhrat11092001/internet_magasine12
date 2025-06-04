
<?php 
    include 'header.php';
    require_once 'config/database.php';

    // Получаем список категорий
    $categories_query = "SELECT id, name, description FROM categories WHERE lang = 'ru' ORDER BY name";
    $categories_result = mysqli_query($conn, $categories_query);
    $categories = [];
    while ($row = mysqli_fetch_assoc($categories_result)) {
        $categories[] = $row;
    }
    // В начале файла, после получения списка категорий
    $current_category_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    $current_category = null;

    // Ищем текущую категорию
    foreach ($categories as $cat) {
        if ($cat['id'] == $current_category_id) {
            $current_category = $cat;
            break;
        }
    }
?>
    <link rel="stylesheet" href="styles/category.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    
    <main>
        <div class="category-container">
            <div class="category-header">
                <h1 class="category-title" id="category-title"><?php echo htmlspecialchars($current_category['name']); ?></h1>
                <p class="category-description" id="category-description"><?php echo htmlspecialchars($current_category['description']); ?></p>
            </div>
            
            <div class="filter-sidebar">
                <h3>Фильтры</h3>
                <form id="filter-form">
                    <input type="hidden" id="category-id" value="<?php echo $current_category['id']; ?>">
                    
                    <div class="filter-group">
                        <h4>Категория</h4>
                        <select id="category-filter" class="filter-select">
                            <?php foreach ($categories as $category): ?>
                                <option value="<?php echo $category['id']; ?>"><?php echo htmlspecialchars($category['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="filter-group">
                        <h4>Цена</h4>
                        <div class="price-range-inputs">
                            <input type="number" id="min-price" class="price-input" placeholder="От" value="">
                            <span>-</span>
                            <input type="number" id="max-price" class="price-input" placeholder="До" value="">
                        </div>
                        <div id="price-slider"></div>
                    </div>
                    
                    <div class="filter-group">
                        <h4>Сортировка</h4>
                        <select id="sort-by" class="filter-select">
                            <option value="created_at-DESC">Новые</option>
                            <option value="price-ASC">Цена: по возрастанию</option>
                            <option value="price-DESC">Цена: по убыванию</option>
                            <option value="name-ASC">Название: А-Я</option>
                            <option value="name-DESC">Название: Я-А</option>
                        </select>
                    </div>
                    
                    <button type="submit" id="apply-filters" class="filter-button">Применить</button>
                    <button type="reset" id="reset-filters" class="filter-button filter-button-secondary">Сбросить</button>
                </form>
            </div>
            
            <div class="products-container">
                <div id="products-grid" class="products-grid">
                    <!-- Пример карточки товара -->
                    <div class="product-card">
                        <a href="product.html?id=1" class="product-link">
                            <div class="product-image">
                                <img src="uploads/product1.jpg" alt="Товар 1">
                            </div>
                        
                            <div class="product-badges">
                                <span class="badge sale">-20%</span>
                            </div>

                            <div class="product-actions">
                                <button class="action-btn"><i class="far fa-heart"></i></button>
                                <button class="action-btn add-to-cart" data-id="1"><i class="fas fa-shopping-cart"></i></button>
                            </div>
                        
                            <div class="product-info">
                                <h3>Товар 1</h3>
                                <div class="price">
                                    <span class="current-price">1 000 ₽</span>
                                    <span class="original-price">1 250 ₽</span>
                                </div>
                            </div>
                        </a>
                    </div>
                    
                    <!-- Пример карточки товара -->
                    <div class="product-card">
                        <a href="product.html?id=2" class="product-link">
                            <div class="product-image">
                                <img src="uploads/product2.jpg" alt="Товар 2">
                            </div>

                            <div class="product-actions">
                                <button class="action-btn"><i class="far fa-heart"></i></button>
                                <button class="action-btn add-to-cart" data-id="2"><i class="fas fa-shopping-cart"></i></button>
                            </div>
                        
                            <div class="product-info">
                                <h3>Товар 2</h3>
                                <div class="price">
                                    <span class="current-price">2 500 ₽</span>
                                </div>
                            </div>
                        </a>
                    </div>
                    
                    <!-- Пример карточки товара -->
                    <div class="product-card">
                        <a href="product.html?id=3" class="product-link">
                            <div class="product-image">
                                <img src="uploads/product3.jpg" alt="Товар 3">
                            </div>
                        
                            <div class="product-badges">
                                <span class="badge sale">-15%</span>
                            </div>

                            <div class="product-actions">
                                <button class="action-btn"><i class="far fa-heart"></i></button>
                                <button class="action-btn add-to-cart" data-id="3"><i class="fas fa-shopping-cart"></i></button>
                            </div>
                        
                            <div class="product-info">
                                <h3>Товар 3</h3>
                                <div class="price">
                                    <span class="current-price">3 400 ₽</span>
                                    <span class="original-price">4 000 ₽</span>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <?php include 'footer.php'; ?>

<script>
let productsGrid = document.getElementById('products-grid');
let filterForm = document.getElementById('filter-form');

// Получаем текущий URL страницы
const url = new URL(window.location.href);
const categoryId = url.searchParams.get('id');

// Загружаем товары
loadProducts(categoryId);

// Обработчик формы
filterForm.addEventListener('submit', (e) => {
    e.preventDefault();
    const categoryId = document.getElementById('category-filter').value;
    const filters = {
        minPrice: document.getElementById('min-price').value,
        maxPrice: document.getElementById('max-price').value,
        sortBy: document.getElementById('sort-by').value
    };

    loadProducts_with_filters(categoryId, filters);
});

function loadProducts_with_filters(categoryId, filters = {}) {
    return fetch(`api/get_products.php?category_id=${categoryId}&filters=${encodeURIComponent(JSON.stringify(filters))}&lang=ru`)
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            if (Array.isArray(data)) {
                displayProducts(data);
            } else {
                console.error('Unexpected data format:', data);
                productsGrid.innerHTML = '<p>Ошибка загрузки товаров. Пожалуйста, попробуйте позже.</p>';
            }
            return data;
        })
        .catch(error => {
            console.error('Error:', error);
            productsGrid.innerHTML = '<p>Ошибка загрузки товаров. Пожалуйста, попробуйте позже.</p>';
            throw error;
        });
}

function resetFilters() {
    filterForm.reset();
    loadProducts(categoryId);
}

filterForm.addEventListener('reset', () => {
    resetFilters();
});

function loadProducts(categoryId) {
    if (!categoryId) {
        console.error('Category ID is required');
        productsGrid.innerHTML = '<p>Ошибка загрузки товаров. Пожалуйста, попробуйте позже.</p>';
        return;
    }
    
    fetch(`api/get_products.php?category_id=${categoryId}&lang=ru`)
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            if (Array.isArray(data)) {
                displayProducts(data);
            } else {
                console.error('Unexpected data format:', data);
                productsGrid.innerHTML = '<p>Ошибка загрузки товаров. Пожалуйте попробуйте позже.</p>';
            }
        })
        .catch(error => {
            console.error('Error loading products:', error);
            productsGrid.innerHTML = '<p>Ошибка загрузки товаров. Пожалуйста, попробуйте позже.</p>';
        });
}

function displayProducts(products) {
    if (!products || !Array.isArray(products)) {
        console.error('Error: products is not an array', products);
        productsGrid.innerHTML = '<p>Ошибка загрузки товаров. Пожалуйста, попробуйте позже.</p>';
        return;
    }

    productsGrid.innerHTML = '';
    
    if (products.length === 0) {
        productsGrid.innerHTML = '<p>Товары не найдены</p>';
        return;
    }
    
    products.forEach(product => {
        // Проверяем наличие изображения и используем заглушку, если оно отсутствует
        const productImage = product.image_url ? product.image_url : 'images/no-image.jpg';
        
        const productCard = document.createElement('div');
        productCard.classList.add('product-card');
        productCard.innerHTML = `
            <a href="product.php?id=${product.id}" class="product-link">
                <div class="product-image">
                    <img src="${productImage}" alt="${product.name}">
                </div>
                <div class="product-info">
                    <h3>${product.name}</h3>
                    <div class="price">
                        <span class="current-price">${product.price} ₽</span>
                        ${product.original_price ? `<span class="original-price">${product.original_price} ₽</span>` : ''}
                    </div>
                </div>
            </a>
        `;
        productsGrid.appendChild(productCard);
    });
}
</script>

</body>
</html>
