
<?php 

    include 'header.php';
    require_once '../config/database.php';

    if (!$conn) {
        die("Ошибка подключения к базе данных: " . mysqli_connect_error());
    }

    $conn->set_charset("utf8mb4");
    try {
        // Получаем список категорий
        $categories_query = "SELECT id, name, description FROM categories WHERE lang = 'uz' ORDER BY name";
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


    } catch (\Throwable $th) {
        echo "Error: " . $th->getMessage();
    }
?>
    <link rel="stylesheet" href="../styles/category.css">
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
                <h3>Filtrlar</h3>
                <form id="filter-form">
                    <input type="hidden" id="category-id" value="<?php echo $current_category['id']; ?>">
                    
                    <div class="filter-group">
                        <h4>Kategoriyalar</h4>
                        <select id="category-filter" class="filter-select">
                            <?php foreach ($categories as $category): ?>
                                <option value="<?php echo $category['id']; ?>"><?php echo htmlspecialchars($category['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="filter-group">
                        <h4>Narx</h4>
                        <div class="price-range-inputs">
                            <input type="number" id="min-price" class="price-input" placeholder="От" value="">
                            <span>-</span>
                            <input type="number" id="max-price" class="price-input" placeholder="До" value="">
                        </div>
                        <div id="price-slider"></div>
                    </div>
                    
                    <div class="filter-group">
                        <h4>Sotib olish</h4>
                        <select id="sort-by" class="filter-select">
                            <option value="created_at-DESC">Yangi</option>
                            <option value="price-ASC">Narx: oshib ketish</option>
                            <option value="price-DESC">Narx: kamaytirish</option>
                            <option value="name-ASC">Nomi: A-Z</option>
                            <option value="name-DESC">Nomi: Z-A</option>
                        </select>
                    </div>
                    
                    <button type="submit" id="apply-filters" class="filter-button">Qo'shish</button>
                    <button type="reset" id="reset-filters" class="filter-button filter-button-secondary">ochirsh</button>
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
                                    <span class="current-price">1 000 000 so`m</span>
                                    <span class="original-price">1 250 000 so`m</span>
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
                                    <span class="current-price">2 500 000 so`m</span>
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
                                    <span class="current-price">3 400 000 so`m</span>
                                    <span class="original-price">4 000 000 so`m</span>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <script>

let productsGrid = document.getElementById('products-grid');
let filterForm = document.getElementById('filter-form');

// Берём текущий URL страницы
const url = new URL(window.location.href); // "https://pizza-shop.com/category.php?category_id=1"
const categoryId = url.searchParams.get('id');


// Загружаем товары
loadProducts(categoryId);




// Обработчик формы
filterForm.addEventListener('submit', (e) => {
    e.preventDefault();
    console.log('Form submitted');
    const categoryId = document.getElementById('category-filter').value;
    const filters = {
        category: categoryId,
        minPrice: document.getElementById('min-price').value,
        maxPrice: document.getElementById('max-price').value,
        sortBy: document.getElementById('sort-by').value
    };

    const categoryTitle = document.getElementById('category-title');
    const categoryDescription = document.getElementById('category-description');

    // Обновляем категорию из выпадающего списка
    const selectedOption = document.querySelector(`#category-filter option[value="${categoryId}"]`);
    if (selectedOption) {
        categoryTitle.textContent = selectedOption.textContent;
        // Если нужно обновить описание, можно добавить data-атрибут к option
        categoryDescription.textContent = selectedOption.dataset.description || '';
    }

    loadProducts_with_filters(categoryId, filters);
});



function loadProducts_with_filters(categoryId, filters = {}) {
    return fetch('../api/get_products.php?category_id=' + categoryId + '&filters=' + JSON.stringify(filters))
        .then(response => response.json())
        .then(data => {
            console.log(data);
            displayProducts(data);
            return data; // Возвращаем данные для последующего использования
        })
        .catch(error => {
            console.error('Error:', error);
            throw error; // Пробрасываем ошибку для обработки в вызывающем коде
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
        return;
    }
    
    fetch(`../api/get_products.php?category_id=${categoryId}`)
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            console.log('Response data:', data);
            if (data && data.message) {
                // Если пришло сообщение (например, "No products found")
                productsGrid.innerHTML = `<p>${data.message}</p>`;
            } else if (Array.isArray(data)) {
                displayProducts(data);
            } else {
                console.error('Unexpected data format:', data);
                displayProducts([]);
            }
        })
        .catch(error => {
            console.error('Error loading products:', error);
            productsGrid.innerHTML = '<p>Ошибка загрузки товаров. Пожалуйста, попробуйте позже.</p>';
        });
}

function displayProducts(products) {
    console.log('Received products data:', products); // Добавляем логирование
    
    // Проверяем, что products существует и является массивом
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
                    <img src="../admin/${product.image_url}" alt="${product.name}">
                </div>
                <div class="product-info">
                    <h3>${product.name}</h3>
                    <div class="price">
                        <span class="current-price">${product.price} ₽</span>
                    </div>
                </div>
            </a>
        `;
        productsGrid.appendChild(productCard);
    });
}
</script>

    <?php include 'footer.php'; ?>
