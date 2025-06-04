<?php
require_once '../config/database.php';
session_start();
// Здесь можно добавить проверку авторизации администратора
// if (!isset($_SESSION['admin_id'])) {
//     header('Location: login.php');
//     exit;
// }

// Получаем список всех категорий для выпадающего списка
$categories = mysqli_query($conn, "SELECT * FROM categories ORDER BY name");
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Управление товарами - Интернет-магазин</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="admin_products.css">
    <style>
        :root {
            --primary-color: #6627d1;
            --secondary-color: #4a89dc;
            --success-color: #37bc9b;
            --danger-color: #da4453;
            --warning-color: #f6bb42;
            --info-color: #3bafda;
            --light-color: #f5f7fa;
            --dark-color: #434a54;
            --white-color: #ffffff;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f7fa;
            color: #434a54;
            line-height: 1.6;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .admin-header {
            background-color: var(--white-color);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 15px 0;
            margin-bottom: 30px;
        }
        
        .admin-header .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .admin-logo {
            font-size: 24px;
            font-weight: 700;
            color: var(--primary-color);
            text-decoration: none;
        }
        
        .admin-nav {
            display: flex;
            gap: 20px;
        }
        
        .admin-nav a {
            color: var(--dark-color);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
        }
        
        .admin-nav a:hover {
            color: var(--primary-color);
        }
        
        .page-title {
            font-size: 28px;
            margin-bottom: 30px;
            color: var(--dark-color);
            border-left: 5px solid var(--primary-color);
            padding-left: 15px;
        }
        
        .language-toggle {
            display: flex;
            justify-content: center;
            margin-bottom: 30px;
            gap: 20px;
        }
        
        .language-btn {
            padding: 10px 20px;
            background-color: var(--light-color);
            border: 2px solid var(--primary-color);
            border-radius: 5px;
            color: var(--primary-color);
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .language-btn.active {
            background-color: var(--primary-color);
            color: var(--white-color);
        }
        
        .language-btn:hover {
            background-color: var(--primary-color);
            color: var(--white-color);
        }
        
        .product-form-container {
            background-color: var(--white-color);
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            padding: 20px;
            margin-bottom: 30px;
        }
        
        .product-form-container h2 {
            color: var(--primary-color);
            margin-bottom: 20px;
            font-size: 22px;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
            color: var(--dark-color);
        }
        
        .form-group input[type="text"],
        .form-group input[type="number"],
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-family: 'Poppins', sans-serif;
        }
        
        .form-group textarea {
            min-height: 100px;
            resize: vertical;
        }
        
        .form-row {
            display: flex;
            gap: 15px;
        }
        
        .form-group.half {
            flex: 1;
        }
        
        .file-input-container {
            position: relative;
            margin-top: 5px;
        }
        
        .file-input-label {
            display: inline-block;
            padding: 10px 15px;
            background-color: var(--secondary-color);
            color: var(--white-color);
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        
        .file-input-label:hover {
            background-color: #3a79cc;
        }
        
        input[type="file"] {
            position: absolute;
            width: 0.1px;
            height: 0.1px;
            opacity: 0;
            overflow: hidden;
            z-index: -1;
        }
        
        .submit-btn {
            background-color: var(--primary-color);
            color: var(--white-color);
            border: none;
            padding: 12px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
            transition: background-color 0.3s;
            margin-top: 10px;
        }
        
        .submit-btn:hover {
            background-color: #5020b5;
        }
        
        .preview-container {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin: 15px 0;
        }
        
        .preview-item {
            position: relative;
            width: 100px;
            height: 100px;
            border-radius: 5px;
            overflow: hidden;
        }
        
        .preview-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .delete-btn {
            position: absolute;
            top: 5px;
            right: 5px;
            width: 20px;
            height: 20px;
            background-color: var(--danger-color);
            color: var(--white-color);
            border: none;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
        }
        
        .gallery-container {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 20px;
        }
        
        .gallery-item {
            width: 150px;
            height: 150px;
            border-radius: 5px;
            overflow: hidden;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        
        .gallery-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .products-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
        }
        
        .product-item {
            background-color: var(--white-color);
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            padding: 20px;
            transition: transform 0.3s, box-shadow 0.3s;
            border: 1px solid var(--primary-color);
        }
        
        .product-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px rgba(0, 0, 0, 0.1);
        }
        
        .product-item img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 5px;
            margin-bottom: 15px;
        }
        
        .product-item h3 {
            color: var(--primary-color);
            margin-bottom: 10px;
            font-size: 18px;
        }
        
        .product-item p {
            color: var(--dark-color);
            margin-bottom: 10px;
            font-size: 14px;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .product-item .price {
            color: var(--danger-color);
            font-weight: 600;
            font-size: 16px;
        }
        
        .product-item .discount {
            color: var(--success-color);
            font-weight: 500;
        }
        
        .product-item .category {
            color: var(--secondary-color);
            font-style: italic;
            margin-bottom: 15px;
        }
        
        .product-item .delete-btn {
            display: inline-block;
            padding: 8px 15px;
            background-color: var(--danger-color);
            color: var(--white-color);
            border-radius: 5px;
            text-decoration: none;
            font-weight: 500;
            font-size: 14px;
            position: static;
            width: auto;
            height: auto;
            margin-top: 10px;
        }

        .image-preview-container {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 15px;
        }

        .preview-image {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 3px;
        }
                
        .footer {
            background-color: var(--white-color);
            padding: 20px 0;
            text-align: center;
            margin-top: 50px;
            box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .footer p {
            color: var(--dark-color);
            font-size: 14px;
        }
        
        .footer a {
            color: var(--primary-color);
            text-decoration: none;
        }
    </style>
</head>
<body>
    <header class="admin-header">
        <div class="container">
            <a href="index.php" class="admin-logo">
                <i class="fas fa-store"></i> Админ-панель
            </a>
            <nav class="admin-nav">
                <a href="admin_category_panel.php"><i class="fas fa-tags"></i> Категории</a>
                <a href="admin_products_panel.php"><i class="fas fa-box-open"></i> Товары</a>
                <a href="../index.php" target="_blank"><i class="fas fa-home"></i> На сайт</a>
            </nav>
        </div>
    </header>

    <main class="container">
        <h1 class="page-title">Управление товарами</h1>
        
        <div class="language-toggle">
            <button class="language-btn active" data-lang="ru">Русская версия</button>
            <button class="language-btn" data-lang="uz">Узбекская версия</button>
        </div>
        
        <div class="product-form-container">
            <h2>Добавить новый товар</h2>
            <form method="POST" action="admin_products.php" id="productForm" class="product-form" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="name">Название товара</label>
                    <input type="text" id="name" name="name" placeholder="Название товара" required>
                </div>
                
                <div class="form-group">
                    <label for="description">Описание товара</label>
                    <textarea id="description" name="description" placeholder="Описание товара" required></textarea>
                </div>
                
                <div class="form-row">
                    <div class="form-group half">
                        <label for="price">Цена товара</label>
                        <input type="number" id="price" name="price" placeholder="Цена товара" step="0.01" required>
                    </div>
                    
                    <div class="form-group half">
                        <label for="discount">Скидка (%)</label>
                        <input type="number" id="discount" name="discount" placeholder="Скидка товара" min="0" max="100">
                    </div>
                </div>

                <div class="form-group">
                    <label for="category_id">Категория товара</label>
                    <select id="category_id" name="category_id" required>
                        <option value="">Выберите категорию</option>
                        
                    </select>
                </div>
                       
                <div class="form-group">
                    <label for="images">Изображения товара</label>
                    <div class="file-input-container">
                        <input type="file" id="images" name="images[]" multiple accept="image/*">
                        <label for="images" class="file-input-label">Выбрать изображения</label>
                    </div>
                    <!-- Блок для превью фотографий -->
                    <div id="preview" class="preview-container"></div>

                    <!-- Блок для галереи -->
                    <div id="gallery" class="gallery-container"></div>  
                </div>




                <div class="form-group">
                    <label for="images_characteristics">Изображения характеристики товара</label>
                    <div class="file-input-container">
                        <input type="file" id="images_characteristics" name="images_characteristics[]" accept="image/*" multiple>
                        <label for="images_characteristics" class="file-input-label">Выбрать изображения</label>
                    </div>
                    <!-- Контейнер для предпросмотра выбранных изображений -->
                    <div id="imagePreview" class="image-preview-container"></div>
                </div>



                <div class="link-to-youtube">
                    <label for="link_to_youtube">Ссылка на видео</label>
                    <input type="text" id="link_to_youtube" name="link_to_youtube">
                </div>


                
                <button type="submit" id="submit-btn" class="submit-btn">Добавить товар</button>
            </form>
        </div>
      
        <h2 class="section-title">Список товаров на русском</h2>
        <div class="products-list">
            <div class="product-item" id='product-item_ru'>

            </div>
        </div>

        <h2 class="section-title">Список товаров на узбекском</h2>
        <div class="products-list">
            <div class="product-item" id='product-item_uz'>

            </div>
        </div>
    </main>

    <footer class="footer">
        <div class="container">
            <p>&copy; 2025 Интернет-магазин. Все права защищены. <a href="../index.php">На главную</a></p>
        </div>
    </footer>

    <script>
        const photoUpload = document.getElementById("images");
        const preview = document.getElementById("preview");
        const gallery = document.getElementById("gallery");
        const productForm = document.getElementById("productForm");
        languageBtns = document.querySelectorAll('.language-btn');

        // Массив для хранения выбранных фото
        let selectedPhotos = [];

        // 1. Просмотр выбранных фото
        photoUpload.addEventListener("change", (event) => {
            const files = event.target.files; // Получаем все выбранные файлы

            // Очищаем превью перед новым выбором
            preview.innerHTML = "";
            selectedPhotos = [];

            // Показываем каждую фотографию в превью
            for (let file of files) {
                const reader = new FileReader(); // Чтение файла

                reader.onload = (e) => {
                    // Создаем миниатюру + кнопку удаления
                    const previewDiv = document.createElement("div");
                    previewDiv.className = "preview-item";

                    const img = document.createElement("img");
                    img.src = e.target.result;
                    img.className = "preview-image";

                    const deleteBtn = document.createElement("button");
                    deleteBtn.textContent = "×";
                    deleteBtn.className = "delete-btn";
                    deleteBtn.onclick = () => {
                        previewDiv.remove(); // Удаляем превью
                        selectedPhotos = selectedPhotos.filter(photo => photo !== file); // Удаляем файл из массива
                    };

                    previewDiv.appendChild(img);
                    previewDiv.appendChild(deleteBtn);
                    preview.appendChild(previewDiv);

                    selectedPhotos.push(file); // Добавляем файл в массив
                };

                reader.readAsDataURL(file); // Загружаем файл
            }
        });

        lang = 'ru';

        languageBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                lang = this.getAttribute('data-lang');
                
                // Убираем класс active у всех кнопок
                languageBtns.forEach(b => b.classList.remove('active'));
                
                // Добавляем класс active текущей кнопке
                this.classList.add('active');
            });
        });

        // Обработка отправки формы
        productForm.addEventListener("submit", function(e) {
            e.preventDefault(); // Отменяем перезагрузку страницы
            
            const formData = new FormData(this); // Собираем все данные формы

            formData.append('lang', lang);


     
            fetch("admin_products.php", { // Отправляем на сервер (admin_products.php)
                method: "POST",
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                console.log("Ответ сервера:", data); // Покажем ответ
                if (data.status === "success") {
                    alert("Товар успешно добавлен!");
                    preview.innerHTML = ""; // Очищаем превью
                    gallery.innerHTML = ""; // Очищаем галерею
                    productForm.reset(); // Сбрасываем форму
                    window.location.reload(); // Перезагружаем страницу для отображения нового товара
                } else {
                    alert("Произошла ошибка при добавлении товара. Пожалуйста, попробуйте снова.");
                }
            })
            .catch(error => {
                console.error("Ошибка:", error);
                alert("Произошла ошибка при добавлении товара. Пожалуйста, попробуйте снова.");
            });
        });



        document.getElementById('images_characteristics').addEventListener('change', function(e) {
        const previewContainer = document.getElementById('imagePreview');
        previewContainer.innerHTML = ''; // Очищаем предыдущий предпросмотр
        
        // Проверяем, есть ли выбранные файлы
        if (this.files && this.files.length > 0) {
            // Перебираем все выбранные файлы
            Array.from(this.files).forEach(file => {
                // Проверяем, является ли файл изображением
                if (file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    
                    reader.onload = function(e) {
                        // Создаем элемент изображения для предпросмотра
                        const img = document.createElement('img');
                        img.src = e.target.result;
                        img.className = 'preview-image';
                        img.title = file.name;
                        previewContainer.appendChild(img);
                    }
                    
                    // Читаем файл как URL данных
                    reader.readAsDataURL(file);
                }
            });
            }
        });

        const category_select = document.getElementById('category_id');
        languageBtns = document.querySelectorAll('.language-btn');
        document.addEventListener('DOMContentLoaded', function() {
            fetch('../api/get_categories.php?lang=' + lang, {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                console.log('Получение списка категорий', data);
                category_select.innerHTML = '';
                data.forEach(category => {
                    const option = document.createElement('option');
                    option.value = category.id;
                    option.textContent = category.name;
                    category_select.appendChild(option);
                });
            })
            .catch(error => {
                console.error('Error:', error);
            })

            languageBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                lang = this.getAttribute('data-lang');
                console.log('Выбран язык', lang);
                fetch('../api/get_categories.php?lang=' + lang, {
                    method: 'GET',
                    headers: {
                        'Content-Type': 'application/json'
                    }
                }) 
                .then(response => response.json())
                .then(data => {
                    console.log('Получение списка категорий', data);
                    category_select.innerHTML = '';
                    data.forEach(category => {
                        const option = document.createElement('option');
                        option.value = category.id;
                        option.textContent = category.name;
                        category_select.appendChild(option);
                    });
                })
                .catch(error => {
                    console.error('Error:', error);
                })
            });
        });
        });

        let productItemRu = document.getElementById('product-item_ru');
        let productItemUz = document.getElementById('product-item_uz');

        fetch('../api/get_products.php?lang=ru', {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            console.log('Получения списка продуктов ru', data);
            productItemRu.innerHTML = '';
            data.forEach(product => {
                const div = document.createElement('div');
                div.className = 'product';
                let imagesHtml = '';
                if (product.images && product.images.length > 0) {
                    product.images.forEach(image => {
                        imagesHtml += `<img src="${image.image_url}" alt="${product.name}">`;
                    });
                }
                div.innerHTML = `
                    <h3>${product.name}</h3>
                    <p>${product.description}</p>
                    <p>Цена: ${product.price}</p>
                    <p>Скидка: ${product.discount}%</p>
                    <p>Категория: ${product.category_id}</p>
                    <p>Ссылка на видео: ${product.youtube_url}</p>
                    <h4>фотографии характеристики</h4>
                    <img src="../${product.product_photos_characteristics}" alt="${product.name}">
                    <h4>фотографии товара</h4>
                    ${imagesHtml}
                    <button type="button" onclick="deleteProduct(${product.id})">Удалить</button>
                `;
                productItemRu.appendChild(div);
            });
        })
        .catch(error => {
            console.error('Error:', error);
        })



        fetch('../api/get_products.php?lang=uz', {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            console.log('Получения списка продуктов uz', data);
            productItemUz.innerHTML = '';
            data.forEach(product => {
                const div = document.createElement('div');
                div.className = 'product';
                let imagesHtml = '';
                if (product.images && product.images.length > 0) {
                    product.images.forEach(image => {
                        imagesHtml += `<img src="${image.image_url}" alt="${product.name}">`;
                    });
                }
                div.innerHTML = `
                    <h3>${product.name}</h3>
                    <p>${product.description}</p>
                    <p>Цена: ${product.price}</p>
                    <p>Скидка: ${product.discount}%</p>
                    <p>Категория: ${product.category_id}</p>
                    <p>Ссылка на видео: ${product.youtube_url}</p>
                    <h4>фотографии характеристики</h4>
                    <img src="${product.product_photos_characteristics}" alt="${product.name}">
                    <h4>фотографии товара</h4>
                    ${imagesHtml}
                    <button type="button" class="delete-btn" onclick="deleteProduct(${product.id})">Удалить</button>
                `;
                productItemUz.appendChild(div);
            });
        })
        .catch(error => {
            console.error('Error:', error);
        })
        
        
        function deleteProduct(productId) {
            fetch('../api/delete_product.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ product_id: productId })
            })
            .then(response => response.json())
            .then(data => {
                console.log('product_id', productId);
                console.log('Product', data);
                if (data.success) {
                    alert('Товар успешно удален');
                    location.reload();
                } else {
                    alert('Ошибка удаления товара');
                }
            })
            .catch(error => {
                console.error('Error:', error);
            })
        }
    </script>
</body>
</html>