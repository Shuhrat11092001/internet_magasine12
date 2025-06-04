<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Управление категориями комнат - Админ панель</title>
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


        input[type="text"],
        input[type="file"],
        textarea {
            width: 100%;
            padding: 10px 15px;
            border: 1px solid var(--border-color);
            border-radius: 5px;
            font-size: 14px;
            transition: border-color 0.3s;
        }


        button[type="submit"],
        .delete-room-category {
            background-color: var(--primary-color);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            transition: background-color 0.3s;
        }


        button[type="submit"]:hover,
        .delete-room-category:hover {
            background-color: #3a5bd9;
        }

        .delete-room-category {
            background-color: #dc3545;
            margin-top: 10px;
        }


        .delete-room-category:hover {
            background-color: #c82333;
        }


        .language-toggle {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }


        .language-btn {
            padding: 5px 15px;
            border: 1px solid var(--border-color);
            border-radius: 5px;
            text-decoration: none;
            color: var(--text-color);
            transition: all 0.3s;
        }


        .language-btn.active {
            background-color: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }


        #room-category-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }


        .category-item {
            background: var(--light-color);
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }


        .category-item img {
            max-width: 100%;
            height: auto;
            border-radius: 5px;
            margin: 10px 0;
        }
    </style>
</head>
<body>
    <div class="admin-header">
        <div class="container">
            <h1>Управление категориями комнат</h1>
        </div>
    </div>

    <div class="container">
        <div class="category-form">
            <form id="room-category-form">
                <h2>Добавить новую категорию комнаты</h2>
                <div class="form-group">
                    <div class="language-toggle">
                        <a href="#" class="language-btn active" data-lang="ru">Русская версия</a>
                        <a href="#" class="language-btn" data-lang="uz">Узбекская версия</a>
                    </div>
                </div>
                <div class="form-group">
                    <label for="name">Название категории</label>
                    <input type="text" id="name" name="name" required>
                </div>
                <div class="form-group">
                    <label for="description">Описание категории</label>
                    <textarea id="description" name="description" rows="3"></textarea>
                </div>
                <div class="form-group">
                    <label for="image">Изображение категории</label>
                    <input type="file" id="image" name="image" accept="image/*" required>
                </div>
                <button type="submit">Добавить категорию</button>
            </form>
        </div>
        <h1>Список категорий комнат</h1>
        <div id="room-category-list"></div>
    </div>
</body>
<script>


    const languageBtns = document.querySelectorAll('.language-btn');
        languageBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            
            // Убираем класс active у всех кнопок
            languageBtns.forEach(b => b.classList.remove('active'));
            
            // Добавляем класс active текущей кнопке
            this.classList.add('active');
            

        });
    });

    
    document.getElementById('room-category-form').addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        formData.append('lang', this.getAttribute('data-lang'));
        console.log('lang',this.getAttribute('data-lang'));
        fetch('../api/add_room_category.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Категория добавлена успешно!');
                this.reset();
                location.reload();
            } else {
                alert('Ошибка добавления категории: ' + (data.message || ''));
            }
        })
        .catch(error => {
            console.error('Ошибка:', error);
            alert('Ошибка добавления категории!');
        });
    });

    // Загрузка списка категорий при загрузке страницы
    function loadRoomCategories() {
        fetch('../api/get_room_categories.php')
            .then(response => response.json())
            .then(data => {
                const roomCategoryList = document.getElementById('room-category-list');
                roomCategoryList.innerHTML = '';
                
                if (data.message) {
                    roomCategoryList.innerHTML = `<p>${data.message}</p>`;
                    return;
                }

                data.data.forEach(category => {
                    const categoryItem = document.createElement('div');
                    categoryItem.classList.add('category-item');
                    categoryItem.innerHTML = `
                        <h2>${category.name || 'Без названия'}</h2>
                        ${category.description ? `<p>${category.description}</p>` : ''}
                        ${category.image ? `<img src="../${category.image}" alt="${category.name || 'Категория'}" style="max-width: 100%; height: auto;">` : ''}
                        <button class="delete-room-category" data-id="${category.id}">Удалить</button>
                    `;
                    roomCategoryList.appendChild(categoryItem);
                });

                // Добавляем обработчики событий для кнопок удаления
                document.querySelectorAll('.delete-room-category').forEach(button => {
                    button.addEventListener('click', function() {
                        const categoryId = this.getAttribute('data-id');
                        if (confirm('Вы уверены, что хотите удалить эту категорию?')) {
                            deleteRoomCategory(categoryId);
                        }
                    });
                });
            })
            .catch(error => {
                console.error('Ошибка:', error);
                document.getElementById('room-category-list').innerHTML = 'Ошибка загрузки категорий';
            });
    }


    function deleteRoomCategory(categoryId) {
        fetch('../api/delete_room_category.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ id: categoryId })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Категория удалена успешно!');
                loadRoomCategories(); // Перезагружаем список категорий
            } else {
                alert('Ошибка удаления категории: ' + (data.message || ''));
            }
        })
        .catch(error => {
            console.error('Ошибка:', error);
            alert('Ошибка удаления категории!');
        });
    }




    // Загружаем категории при загрузке страницы
    document.addEventListener('DOMContentLoaded', function() {
        loadRoomCategories();
    });
</script>
</html>
</html>