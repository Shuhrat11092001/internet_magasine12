<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Управление категориями - Админ панель</title>
    <link rel="stylesheet" href="../styles/main.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #4a6bff;
            --secondary-color: #f8f9fa;
            --text-color: #333;
            --light-color: #fff;
            --border-color: #e0e0e0;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 20px;
            color: var(--text-color);
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }

        .admin-header {
            background-color: var(--light-color);
            padding: 20px 0;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }


        .category-form {
            background: var(--light-color);
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
        }

        .form-control {
            width: 100%;
            padding: 10px 15px;
            border: 1px solid var(--border-color);
            border-radius: 5px;
            font-size: 16px;
            transition: border-color 0.3s;
        }


        .btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: var(--primary-color);
            color: var(--light-color);
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 500;
            transition: background-color 0.3s;
        }


        .btn:hover {
            background-color: #3a56d4;
        }


        #category-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }


        .category-item {
            background: var(--light-color);
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s;
        }


        .category-item:hover {
            transform: translateY(-5px);
        }


        .category-item h2 {
            margin-top: 0;
            color: var(--primary-color);
        }


        .category-item img {
            max-width: 100%;
            height: auto;
            border-radius: 5px;
            margin: 10px 0;
        }


        .delete-category {
            background-color: #dc3545;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 4px;
            cursor: pointer;
            margin-top: 10px;
        }


        .delete-category:hover {
            background-color: #c82333;
        }


        .language-toggle {
            display: flex;
            justify-content: center;
            margin: 20px 0;
            gap: 15px;
        }


        .language-btn {
            padding: 8px 16px;
            background-color: transparent;
            border: 2px solid var(--primary-color);
            border-radius: 5px;
            color: var(--primary-color);
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }


        .language-btn:hover,
        .language-btn.active {
            background-color: var(--primary-color);
            color: white;
        }

        .category-list{
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
        }

        .category-item{
            display: flex;
            width: 350px;
        }
    </style>
</head>
<body>
    <div class="admin-header">
        <div class="container">
            <h1>Управление категориями</h1>
        </div>
    </div>

    <div class="container">
        <form id="category-form" class="category-form" data-lang="ru">
            <div class="language-toggle">
                <button type="button" class="language-btn active" id="ru" data-lang="ru">Русский</button>
                <button type="button" class="language-btn" id="uz" data-lang="uz">O'zbekcha</button>
            </div>

            <div class="form-group">
                <label for="name">Название категории</label>
                <input type="text" id="name" name="name" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="description">Описание</label>
                <textarea id="description" name="description" class="form-control" rows="3"></textarea>
            </div>

            <div class="form-group">
                <label for="image">Изображение категории</label>
                <input type="file" id="image" name="image" class="form-control" accept="image/*">
            </div>


            <button type="submit" class="btn">Добавить категорию</button>
        </form>
        <h1>Cписок категорий на русском</h1>
        <div class="category-list" id="category-list-ru">
            <!-- Список категорий будет загружен сюда -->

        </div>
        <h1>Cписок категорий на узбекском</h1>
        <div class="category-list" id="category-list-uz">
            <!-- Список категорий будет загружен сюда -->

        </div>
    </div>

    <script>
        lang = ''


            const languageBtns = document.querySelectorAll('.language-btn');
            languageBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                
                // Убираем класс active у всех кнопок
                languageBtns.forEach(b => b.classList.remove('active'));
                
                // Добавляем класс active текущей кнопке
                this.classList.add('active');

                lang = this.getAttribute('data-lang');
                console.log('switch_lang',  lang);
                

            });
        });
        document.getElementById('category-form').addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);

            formData.append('lang', lang);
            console.log('lang',lang);

            fetch('../api/add_category.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                console.log("Ответ сервера:", data); // Покажем ответ
                if (data.success) {
                    alert('Категория успешно добавлена!');
                    this.reset();
                    // Обновляем список категорий
                    loadCategories();
                } else {
                    alert('Ошибка при добавлении категории: ' + (data.message || 'Неизвестная ошибка'));
                }
            })
            .catch(error => {
                console.error('Ошибка:', error);
                alert('Ошибка при добавлении категории!');
            });
        });

        // Загрузка категорий при загрузке страницы
        document.addEventListener('DOMContentLoaded', function() {
            loadCategories();
        });

        function loadCategories() {
            fetch('../api/get_categories.php?lang=ru')
                .then(response => response.json())
                .then(response => {
                    categoryListRu = document.getElementById('category-list-ru');
                    
                    // Clear existing content
                    categoryListRu.innerHTML = '';


                    response.forEach(category => {
                        categoryDiv = createCategoryElement(category);
                        categoryListRu.appendChild(categoryDiv);
                    });

                    // Add event listeners for delete buttons
                    setupDeleteButtons();
                })
                .catch(error => {
                    console.error('Ошибка загрузки категорий:', error);
                });
            fetch('../api/get_categories.php?lang=uz')
                .then(response => response.json())
                .then(response => {
                    categoryListUz = document.getElementById('category-list-uz');
                        

                    categoryListUz.innerHTML = '';


                    response.forEach(category => {
                        categoryDiv = createCategoryElement(category);
                        categoryListUz.appendChild(categoryDiv);
                    });

                    // Add event listeners for delete buttons
                    setupDeleteButtons();
                })
                .catch(error => {
                    console.error('Ошибка загрузки категорий:', error);
                });
        }


        function createCategoryElement(category) {
            categoryDiv = document.createElement('div');
            categoryDiv.className = 'category-item';
            categoryDiv.innerHTML = `
                <h2>${category.name || 'Без названия'}</h2>
                <p>${category.description || 'Нет описания'}</p>
                ${category.image ? `<img src="../${category.image}" alt="${category.name || ''}">` : ''}
                <button class="delete-category" data-id="${category.id}">Удалить</button>
            `;
            return categoryDiv;
        }


        function setupDeleteButtons() {
            document.querySelectorAll('.delete-category').forEach(button => {
                button.addEventListener('click', function() {
                    const categoryId = this.getAttribute('data-id');
                    if (confirm('Вы уверены, что хотите удалить эту категорию?')) {
                        deleteCategory(categoryId);
                    }
                });
            });
        }


        function deleteCategory(id) {
            fetch(`../api/delete_category.php?id=${id}`, {
                method: 'DELETE'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Категория успешно удалена!');
                    loadCategories();
                } else {
                    throw new Error(data.message || 'Не удалось удалить категорию');
                }
            })
            .catch(error => {
                console.error('Ошибка удаления категории:', error);
                alert('Ошибка при удалении категории: ' + error.message);
            });
        }
    </script>
</body>
</html>