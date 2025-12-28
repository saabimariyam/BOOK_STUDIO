<?php
include 'connect.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Studio</title>

    <link rel="stylesheet" href="homepage.css">
</head>

<body>

    <header class="header" id="home">
        <div class="nav-container">
            <div class="brand">BOOK STUDIO</div>

            <nav class="nav" id="navMenu">
                <a href="#home">Home</a>
                <a href="#about">About</a>
                <a href="#books">Books</a>
                <a href="logout.php" class="logout">Logout</a>
            </nav>

            <!-- Hamburger -->
            <div class="hamburger" onclick="toggleMenu()">
                ☰
            </div>
        </div>
    </header>

    <!-- hero section -->
    <section class="hero">
        <div class="hero-overlay">
            <h1>BOOK STUDIO</h1>
            <p class="subtitle">A place for thoughtful reading</p>
        </div>
    </section>

    <!-- about -->
    <section class="about" id="about">
        <h2>Who We Are</h2>
        <p>
            We curate a simple and meaningful collection of books
            for readers who value calm design, quality stories,
            and a distraction-free experience.
        </p>
        <a href="#" class="link">Read our story →</a>
    </section>

    <hr>

    <!-- books -->
    <section class="books" id="books">
        <h2>Featured Books</h2>

        <div class="book-grid">
            <div class="book">
                <img src="" alt="Book">
                <p class="title">The Silent Reader</p>
                <span class="author">by John Smith</span>
            </div>

            <div class="book">
                <img src="" alt="Book">
                <p class="title">Moments & Memories</p>
                <span class="author">by Anna Lee</span>
            </div>

            <div class="book">
                <img src="" alt="Book">
                <p class="title">Stillness</p>
                <span class="author">by David Brown</span>
            </div>
        </div>

        <a href="#" class="btn">View All Books</a>
    </section>

    <hr>

    <!-- footer -->
    <footer class="footer">
        <p style="margin-bottom: 10px;">Thankyouuh <?php echo $_SESSION['username']; ?>!!</p>
        <p>© 2025 Book Studio</p>
    </footer>


    <script>
        function toggleMenu() {
            document.getElementById("navMenu").classList.toggle("show");
        }
    </script>

</body>

</html>