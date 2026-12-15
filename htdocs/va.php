<?php
session_start();

require_once __DIR__ . '/db.php';

$conn = db_connect();
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT ecategory.id AS category_id, ecategory.category, COUNT(eadmin.product_id) as product_count, MIN(eadmin.product_id) as first_product_id 
        FROM eadmin 
        INNER JOIN ecategory ON eadmin.category = ecategory.category
        GROUP BY ecategory.id, ecategory.category
        ORDER BY ecategory.category ASC";

$result = $conn->query($sql);

$images = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $product_id = $row['first_product_id'];

        $imgResult = $conn->query("SELECT image FROM eadmin WHERE product_id = $product_id LIMIT 1");
        $imgRow = $imgResult->fetch_assoc();
        $images[] = [
            'category_id' => $row['category_id'],
            'category' => $row['category'],
            'image' => $imgRow['image'] ?? '',
            'count' => $row['product_count']
        ];
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Home Page</title>
    <link rel="stylesheet" href="u11.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body>

    <?php
    if (isset($_SESSION['user_id'])) {
        include("unav.php");
    } else {

    }
    ?>
    <h1>Welcome To E-commerce Web side</h1>

    <div id="page">
        <h1>The best home</h1>
        <h1>entertainment</h1>
        <h1>system is here</h1>
        <h5>Sit diam odio eget rhoncus volutpat est nibh velit posuere egestas.</h5>
        <h5>Shop now</h5>
        <a href="login.php" class="a">Login</a>
    </div>
    <div class="carousel">
        <div class="carousel-track">
            <div class="carousel-slide"><img src="ms1.jpg" alt="Category 1"></div>
            <div class="carousel-slide"><img src="ms2.jpg" alt="Category 2"></div>
            <div class="carousel-slide"><img src="ms7.jpg" alt="Category 4"></div>

            <div class="carousel-slide"><img src="ms6.jpg" alt="Category 3"></div>
            <div class="carousel-slide"><img src="ms5.jpg" alt="Category 4"></div>

        </div>
    </div>

    <h1>Our Categories</h1>
    <div class="product-grid">
        <?php foreach ($images as $data): ?>
            <div class="product-item">
                <?php if (!empty($data['image']) && file_exists("uploads/" . $data['image'])): ?>
                    <img src="uploads/<?= htmlspecialchars($data['image']) ?>" alt="<?= htmlspecialchars($data['category']) ?>">
                <?php else: ?>
                    <img src="uploads/default.png" alt="No Image">
                <?php endif; ?>
                <h5><?= htmlspecialchars($data['category']) ?></h5>
                <p><?= $data['count'] ?> Products</p>
                <a href="vb.php?category_id=<?= $data['category_id'] ?>" class="btn">View Products</a>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- ==================== Footer ==================== -->
    <footer class="footer">
        <div class="footer-container">
        
            <div class="footer-section company">
                <h3>ShopMate</h3>
                <p>Your one-stop shop for all your electronics, books, home appliances, and more.</p>
                <div class="social-icons">
                    <a href="#" target="_blank"><i class="bi bi-facebook"></i></a>
                    <a href="#" target="_blank"><i class="bi bi-twitter"></i></a>
                    <a href="#" target="_blank"><i class="bi bi-instagram"></i></a>
                    <a href="#" target="_blank"><i class="bi bi-linkedin"></i></a>
                </div>
            </div>

            <
            <div class="footer-section links">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="#">Home</a></li>
                    <li><a href="#">Shop</a></li>
                    <li><a href="#">About Us</a></li>
                    <li><a href="#">Blog</a></li>
                    <li><a href="#">Contact</a></li>
                </ul>
            </div>

            
            <div class="footer-section support">
                <h4>Customer Service</h4>
                <ul>
                    <li><a href="#">Help Center</a></li>
                    <li><a href="#">Returns</a></li>
                    <li><a href="#">Shipping</a></li>
                    <li><a href="#">Track Order</a></li>
                    <li><a href="#">FAQs</a></li>
                </ul>
            </div>

            <
            <div class="footer-section newsletter">
                <h4>Subscribe to our Newsletter</h4>
                <p>Get the latest offers, products, and updates.</p>
                <form id="newsletter-form">
                    <input type="email" placeholder="Enter your email" required>
                    <button type="submit">Subscribe</button>
                </form>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; 2025 ShopMate. All Rights Reserved.</p>
        </div>
    </footer>


    <script>
        const track = document.querySelector('.carousel-track');
        const slides = Array.from(track.children);
        let currentIndex = 0;

        function moveSlide() {
            currentIndex = (currentIndex + 1) % slides.length;
            const width = slides[0].getBoundingClientRect().width;
            track.style.transform = `translateX(-${currentIndex * width}px)`;
        }

        
        setInterval(moveSlide, 3000);

    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>


