<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog - Yangiliklar va maqolalar</title>
    <link rel="stylesheet" href="../styles/blog.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <main class="blog-container">
        <header class="blog-header">
            <h1>Bizning blog</h1>
            <p>So'nggi yangiliklar va qiziqarli maqolalar</p>
        </header>

        <div class="blog-grid">
            <!-- Blog maqolasi namunasi -->
            <article class="blog-post">
                <img src="../images/bedroom.png" alt="Maqola 1" class="blog-post-image">
                <div class="blog-post-content">
                    <h2 class="blog-post-title">Maqola sarlavhasi</h2>
                    <p class="blog-post-excerpt">
                        Maqolaning qisqacha tavsifi. Bu yerda kichik anons yoki maqola mavzusiga kirish bo'lishi mumkin...
                    </p>
                    <div class="blog-post-meta">
                        <span class="date">21 mart 2025</span>
                        <a href="#" class="read-more">Batafsil o'qish</a>
                    </div>
                </div>
            </article>
            <!-- Qo'shimcha maqolalar (namuna uchun) -->
            <article class="blog-post">
                <img src="../images/bedroom.png" alt="Maqola 2" class="blog-post-image">
                <div class="blog-post-content">
                    <h2 class="blog-post-title">Ikkinchi maqola</h2>
                    <p class="blog-post-excerpt">
                        Ikkinchi maqola tavsifi. Qiziqarli faktlar va yangiliklar...
                    </p>
                    <div class="blog-post-meta">
                        <span class="date">20 mart 2025</span>
                        <a href="#" class="read-more">Batafsil o'qish</a>
                    </div>
                </div>
            </article>

            <article class="blog-post">
                <img src="../images/bedroom.png" alt="Maqola 3" class="blog-post-image">
                <div class="blog-post-content">
                    <h2 class="blog-post-title">Uchinchi maqola</h2>
                    <p class="blog-post-excerpt">
                        Uchinchi maqola tavsifi. O'quvchilar uchun foydali ma'lumotlar...
                    </p>
                    <div class="blog-post-meta">
                        <span class="date">19 mart 2025</span>
                        <a href="#" class="read-more">Batafsil o'qish</a>
                    </div>
                </div>
            </article>
        </div>

        <nav class="pagination">
            <a href="#" class="pagination-button">1</a>
            <a href="#" class="pagination-button">2</a>
            <a href="#" class="pagination-button">3</a>
            <a href="#" class="pagination-button">Keyingi</a>
        </nav>
    </main>

    <?php include 'footer.php'; ?>

    <script src="../js/blog.js"></script>
</body>
</html>