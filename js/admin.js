document.addEventListener("DOMContentLoaded", function () {
    // Загрузка категорий
    function loadCategories() {
        fetch("../server.php")
            .then(response => {
                if (!response.ok) {
                    return response.text().then(text => { throw new Error(text) });
                }
                return response.json();
            })
            .then(data => {
                // Заполняем выпадающий список для добавления товара
                let categorySelect = document.getElementById("category");
                categorySelect.innerHTML = '<option value="">Выберите категорию</option>';
                
                // Заполняем выпадающий список для фильтрации
                let categoryFilter = document.getElementById("category-filter");
                categoryFilter.innerHTML = '<option value="">Все категории</option>';
                
                data.forEach(category => {
                    let option = document.createElement("option");
                    option.value = category.id;
                    option.textContent = category.name;
                    categorySelect.appendChild(option.cloneNode(true));
                    categoryFilter.appendChild(option);
                });
            })
            .catch(error => console.error("Ошибка загрузки категорий:", error));
    }

    // Функция удаления товара
    function deleteProduct(productId) {
        if (confirm('Вы уверены, что хотите удалить этот товар?')) {
            fetch("../api/delete_product.php", {
                method: "DELETE",
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({ id: productId })
            })
            .then(response => {
                if (!response.ok) {
                    return response.text().then(text => { throw new Error(text) });
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    // Перезагружаем список товаров
                    loadProducts(document.getElementById("category-filter").value);
                    // Показываем сообщение об успехе
                    showMessage(data.message, true);
                } else {
                    showMessage(data.message, false);
                }
            })
            .catch(error => {
                console.error("Ошибка при удалении товара:", error);
                let errorMessage = "Неизвестная ошибка сервера";
                
                try {
                    // Try to parse error message as JSON
                    if (error.message && error.message.startsWith('{')) {
                        const data = JSON.parse(error.message);
                        errorMessage = data.message || errorMessage;
                    }
                } catch (e) {
                    // If message contains HTML, show a more user-friendly message
                    if (error.message.includes('<br/>') || error.message.includes('<br />')) {
                        errorMessage = "Ошибка на сервере. Пожалуйста, проверьте все поля формы.";
                    }
                }
                
                showMessage(errorMessage, false);
            });
        }
    }

    // Показ сообщения
    function showMessage(message, isSuccess) {
        const messageDiv = document.getElementById("message");
        messageDiv.innerHTML = `<div class="message ${isSuccess ? 'success' : 'error'}">${message}</div>`;
        setTimeout(() => {
            messageDiv.innerHTML = '';
        }, 3000);
    }

    // Загрузка товаров
    function loadProducts(categoryId = '') {
        let url = "../api/get_products.php";
        if (categoryId) {
            url += `?category_id=${categoryId}`;
        }

        fetch(url)
            .then(response => {
                if (!response.ok) {
                    return response.text().then(text => { throw new Error(text) });
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    let productsList = document.getElementById("products-list");
                    productsList.innerHTML = '';

                    if (data.products.length === 0) {
                        productsList.innerHTML = '<p>Товары не найдены</p>';
                        return;
                    }

                    data.products.forEach(product => {
                        let productCard = document.createElement("div");
                        productCard.classList.add("product-card");
                        
                        // Формируем HTML для отображения цен и скидки
                        let priceHTML = `<div class="price">`;
                        if (product.discount > 0) {
                            priceHTML += `
                                <span class="current-price">${product.price} ₽</span>
                                <span class="original-price">${product.original_price} ₽</span>
                                <span class="discount-badge">-${product.discount}%</span>
                            `;
                        } else {
                            priceHTML += `<span class="current-price">${product.price} ₽</span>`;
                        }
                        priceHTML += '</div>';

                        productCard.innerHTML = `
                            <div class="product-image">
                                <img src="../${product.image || 'images/no-image.jpg'}" alt="${product.name}">
                            </div>
                            <div class="product-info">
                                <div class="category-name">Категория: ${product.category_name}</div>
                                <h3>${product.name}</h3>
                                <p>${product.description || 'Описание отсутствует'}</p>
                                ${priceHTML}
                                <button class="delete-btn" onclick="deleteProduct(${product.id})">Удалить</button>
                            </div>
                        `;
                        productsList.appendChild(productCard);
                    });
                } else {
                    console.error("Ошибка при загрузке товаров:", data.message);
                }
            })
            .catch(error => {
                console.error("Ошибка загрузки товаров:", error);
                let errorMessage = "Неизвестная ошибка сервера";
                
                try {
                    // Try to parse error message as JSON
                    if (error.message && error.message.startsWith('{')) {
                        const data = JSON.parse(error.message);
                        errorMessage = data.message || errorMessage;
                    }
                } catch (e) {
                    // If message contains HTML, show a more user-friendly message
                    if (error.message.includes('<br/>') || error.message.includes('<br />')) {
                        errorMessage = "Ошибка на сервере. Пожалуйста, проверьте все поля формы.";
                    }
                }
                
                showMessage(errorMessage, false);
            });
    }

    // Обработка переключения вкладок
    const tabs = document.querySelectorAll('.tab');
    tabs.forEach(tab => {
        tab.addEventListener('click', function() {
            // Убираем активный класс со всех вкладок
            tabs.forEach(t => t.classList.remove('active'));
            // Добавляем активный класс текущей вкладке
            this.classList.add('active');

            // Скрываем все секции контента
            document.querySelectorAll('.tab-content').forEach(content => {
                content.classList.remove('active');
            });
            // Показываем нужную секцию
            document.getElementById(this.dataset.tab).classList.add('active');
        });
    });


    // Обработка фильтрации по категориям
    document.getElementById("category-filter").addEventListener("change", function(e) {
        loadProducts(e.target.value);
    });

    // Обработка отправки формы
    const productForm = document.getElementById("productForm");
    const messageDiv = document.getElementById("message");

    productForm.addEventListener("submit", function(e) {
        e.preventDefault();

        // Создаем объект FormData для отправки файлов
        const formData = new FormData();
        formData.append('category_id', document.getElementById("category").value);
        formData.append('name', document.getElementById("name").value);
        formData.append('description', document.getElementById("description").value);
        formData.append('price', document.getElementById("price").value);
        
        // Добавляем дополнительные поля
        const originalPrice = document.getElementById("original_price").value;
        const discount = document.getElementById("discount").value;
        if (originalPrice) formData.append('original_price', originalPrice);
        if (discount) formData.append('discount', discount);

        // Добавляем файл изображения
        const imageFile = document.getElementById("image").files[0];
        if (imageFile) {
            formData.append('image', imageFile);
        }

        fetch("../api/add_product.php", {
            method: "POST",
            body: formData // FormData автоматически установит правильный Content-Type
        })
        .then(response => {
            if (!response.ok) {
                return response.text().then(text => { throw new Error(text) });
            }
            return response.json();
        })
        .then(data => {
            showMessage(data.message, data.success);
            if (data.success) {
                productForm.reset();
                // Очищаем предпросмотр изображения
                document.querySelector('.image-preview').style.display = 'none';
                document.querySelector('.file-name').textContent = '';
                // Перезагружаем список товаров
                loadProducts();
                // Переключаемся на вкладку с товарами
                document.querySelector('[data-tab="products"]').click();
            }
        })
        .catch(error => {
            console.error("Raw response:", error); 
            let errorMessage = "Неизвестная ошибка сервера";
            
            try {
                // Try to parse error message as JSON
                if (error.message && error.message.startsWith('{')) {
                    const data = JSON.parse(error.message);
                    errorMessage = data.message || errorMessage;
                }
            } catch (e) {
                // If message contains HTML, show a more user-friendly message
                if (error.message.includes('<br/>') || error.message.includes('<br />')) {
                    errorMessage = "Ошибка на сервере. Пожалуйста, проверьте все поля формы.";
                }
            }
            
            showMessage(errorMessage, false);
        });
    });

    // Делаем функцию удаления глобально доступной
    window.deleteProduct = deleteProduct;

    // Инициализация
    loadCategories();
    loadProducts();
});