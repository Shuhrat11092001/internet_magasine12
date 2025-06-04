<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Блог - Новости и статьи</title>
    <link rel="stylesheet" href="styles/blog.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <main class="blog-container">
        <header class="blog-header">
            <h1>Наш блог</h1>
            <p>Последние новости и интересные статьи</p>
        </header>

        <div class="blog-grid">
            <!-- Пример статьи блога -->
            <article class="blog-post">
                <img src="images/bedroom.png" alt="Статья 1" class="blog-post-image">
                <div class="blog-post-content">
                    <h2 class="blog-post-title">Заголовок статьи</h2>
                    <p class="blog-post-excerpt">
                        Краткое описание статьи. Здесь может быть небольшой анонс или введение в тему статьи...
                    </p>
                    <div class="blog-post-meta">
                        <span class="date">21 марта 2025</span>
                        <a href="#" class="read-more">Читать далее</a>
                    </div>
                </div>
            </article>
            <!-- Дополнительные статьи (для примера) -->
            <article class="blog-post">
                <img src="images/bedroom.png" alt="Статья 2" class="blog-post-image">
                <div class="blog-post-content">
                    <h2 class="blog-post-title">Вторая статья</h2>
                    <p class="blog-post-excerpt">
                        Описание второй статьи. Интересные факты и новости...
                    </p>
                    <div class="blog-post-meta">
                        <span class="date">20 марта 2025</span>
                        <a href="#" class="read-more">Читать далее</a>
                    </div>
                </div>
            </article>

            <article class="blog-post">
                <img src="images/bedroom.png" alt="Статья 3" class="blog-post-image">
                <div class="blog-post-content">
                    <h2 class="blog-post-title">Третья статья</h2>
                    <p class="blog-post-excerpt">
                        Описание третьей статьи. Полезная информация для читателей...
                    </p>
                    <div class="blog-post-meta">
                        <span class="date">19 марта 2025</span>
                        <a href="#" class="read-more">Читать далее</a>
                    </div>
                </div>
            </article>
        </div>

        <nav class="pagination">
            <a href="#" class="pagination-button">1</a>
            <a href="#" class="pagination-button">2</a>
            <a href="#" class="pagination-button">3</a>
            <a href="#" class="pagination-button">Следующая</a>
        </nav>
    </main>

    <script src="js/blog.js"></script>
</body>
</html>