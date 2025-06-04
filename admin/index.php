<?php
session_start();
// Здесь можно добавить проверку авторизации администратора
// if (!isset($_SESSION['admin_id'])) {
//     header('Location: login.php');
//     exit;
// }
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Панель администратора - Интернет-магазин</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/admin.css">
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
        
        .admin-dashboard {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }
        
        .dashboard-card {
            background-color: var(--white-color);
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            padding: 20px;
            transition: transform 0.3s, box-shadow 0.3s;
            text-decoration: none;
            color: var(--dark-color);
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }
        
        .dashboard-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px rgba(0, 0, 0, 0.1);
        }
        
        .card-icon {
            font-size: 40px;
            margin-bottom: 15px;
            color: var(--primary-color);
            width: 80px;
            height: 80px;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: rgba(102, 39, 209, 0.1);
            border-radius: 50%;
        }
        
        .card-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 10px;
        }
        
        .card-description {
            font-size: 14px;
            color: #777;
            margin-bottom: 15px;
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
        
        .section-title {
            font-size: 22px;
            margin: 30px 0 20px;
            color: var(--dark-color);
            border-bottom: 2px solid var(--primary-color);
            padding-bottom: 10px;
            display: inline-block;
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
                <a href="../index.php" target="_blank"><i class="fas fa-home"></i> На сайт</a>
                <a href="#"><i class="fas fa-user"></i> Профиль</a>
                <a href="#"><i class="fas fa-sign-out-alt"></i> Выход</a>
            </nav>
        </div>
    </header>
    
    <main class="container">
        <h1 class="page-title">Панель управления</h1>
        
        <div class="language-toggle">
            <button class="language-btn active" data-lang="ru">Русская версия</button>
            <button class="language-btn" data-lang="uz">Узбекская версия</button>
        </div>
        
        <div class="content-ru">
            <h2 class="section-title">Управление контентом</h2>
            
            <div class="admin-dashboard">
                <a href="admin_category_panel.php" class="dashboard-card">
                    <div class="card-icon">
                        <i class="fas fa-tags"></i>
                    </div>
                    <h3 class="card-title">Категории</h3>
                    <p class="card-description">Управление категориями товаров</p>
                </a>
                
                <a href="admin_products_panel.php" class="dashboard-card">
                    <div class="card-icon">
                        <i class="fas fa-box-open"></i>
                    </div>
                    <h3 class="card-title">Товары</h3>
                    <p class="card-description">Управление товарами и их свойствами</p>
                </a>
                
                <a href="#" class="dashboard-card">
                    <div class="card-icon">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <h3 class="card-title">Заказы</h3>
                    <p class="card-description">Просмотр и управление заказами</p>
                </a>
                
                <a href="#" class="dashboard-card">
                    <div class="card-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3 class="card-title">Пользователи</h3>
                    <p class="card-description">Управление пользователями сайта</p>
                </a>
            </div>
        </div>
        
        <div class="content-uz" style="display: none;">
            <h2 class="section-title">Kontentni boshqarish</h2>
            
            <div class="admin-dashboard">
                <a href="admin_category_uz.php" class="dashboard-card">
                    <div class="card-icon">
                        <i class="fas fa-tags"></i>
                    </div>
                    <h3 class="card-title">Kategoriyalar</h3>
                    <p class="card-description">Mahsulot kategoriyalarini boshqarish</p>
                </a>
                
                <a href="admin_products_uz.php" class="dashboard-card">
                    <div class="card-icon">
                        <i class="fas fa-box-open"></i>
                    </div>
                    <h3 class="card-title">Mahsulotlar</h3>
                    <p class="card-description">Mahsulotlar va ularning xususiyatlarini boshqarish</p>
                </a>
                
                <a href="#" class="dashboard-card">
                    <div class="card-icon">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <h3 class="card-title">Buyurtmalar</h3>
                    <p class="card-description">Buyurtmalarni ko'rish va boshqarish</p>
                </a>
                
                <a href="#" class="dashboard-card">
                    <div class="card-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3 class="card-title">Foydalanuvchilar</h3>
                    <p class="card-description">Sayt foydalanuvchilarini boshqarish</p>
                </a>
            </div>
        </div>
        
        <h2 class="section-title">Инструменты</h2>
        
        <div class="admin-dashboard">
            <a href="#" class="dashboard-card">
                <div class="card-icon">
                    <i class="fas fa-chart-bar"></i>
                </div>
                <h3 class="card-title">Статистика</h3>
                <p class="card-description">Просмотр статистики посещений и продаж</p>
            </a>
            
            <a href="#" class="dashboard-card">
                <div class="card-icon">
                    <i class="fas fa-cog"></i>
                </div>
                <h3 class="card-title">Настройки</h3>
                <p class="card-description">Настройки магазина и сайта</p>
            </a>
            
            <a href="#" class="dashboard-card">
                <div class="card-icon">
                    <i class="fas fa-database"></i>
                </div>
                <h3 class="card-title">База данных</h3>
                <p class="card-description">Управление базой данных</p>
            </a>
            
            <a href="#" class="dashboard-card">
                <div class="card-icon">
                    <i class="fas fa-file-alt"></i>
                </div>
                <h3 class="card-title">Отчеты</h3>
                <p class="card-description">Формирование и просмотр отчетов</p>
            </a>
        </div>
    </main>
    
    <footer class="footer">
        <div class="container">
            <p>&copy; 2025 Интернет-магазин. Все права защищены. <a href="../index.php">На главную</a></p>
        </div>
    </footer>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Переключение между языковыми версиями
            const langButtons = document.querySelectorAll('.language-btn');
            const contentRu = document.querySelector('.content-ru');
            const contentUz = document.querySelector('.content-uz');
            
            langButtons.forEach(button => {
                button.addEventListener('click', function() {
                    // Удаляем активный класс у всех кнопок
                    langButtons.forEach(btn => btn.classList.remove('active'));
                    
                    // Добавляем активный класс к нажатой кнопке
                    this.classList.add('active');
                    
                    // Показываем соответствующий контент
                    if (this.getAttribute('data-lang') === 'ru') {
                        contentRu.style.display = 'block';
                        contentUz.style.display = 'none';
                    } else {
                        contentRu.style.display = 'none';
                        contentUz.style.display = 'block';
                    }
                });
            });
        });
    </script>
</body>
</html>
