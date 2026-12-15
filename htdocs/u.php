<?php
session_start();


require_once __DIR__ . '/db.php';

$conn = db_connect();
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch one product per category and count of products, including category ID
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
    <style>
        .qr-tooltip {
            position: relative;
            display: inline-block;
            cursor: pointer;
        }

        .qr-tooltip .tooltip-text {
            visibility: hidden;
            width: 400px;
            background-color: black;
            color: #fff;
            text-align: left;
            border-radius: 5px;
            padding: 8px;
            position: absolute;
            top: -50px;
            left: 0;
            z-index: 10;
            font-size: 14px;
            word-wrap: break-word;
        }

        .qr-tooltip:hover .tooltip-text {
            visibility: visible;
        }
    </style>
</head>

<body>

    <?php
    if (isset($_SESSION['user_id'])) {
        include("unav.php");
    } else {

    }
    ?>
    <h1>Welcome To E-commerce Web site</h1>

    <div id="page">
        <h1>The best home</h1>
        <h1>entertainment</h1>
        <h1>system is here</h1>
        <h5>Sit diam odio eget rhoncus volutpat est nibh velit posuere egestas.</h5>
        <h5><a href="ua.php">Shop now</a></h5>
        <?php if (!isset($_SESSION['user_id'])): ?>
            <a href="login.php" class="a">Login</a>
        <?php endif; ?>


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
                <a href="ua.php?category_id=<?= $data['category_id'] ?>" class="btn">View Products</a>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- ==================== Footer ==================== -->
    <footer class="footer">
        <div class="footer-container">
            <!-- Company Info -->
            <div class="footer-section company">
                <h3>ShopMate</h3>
                <a href="http://172.21.4.102/training/manikandan/php/E-commerce-final/ua.php" target="_blank"
                    class="qr-tooltip">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=http://172.21.4.102/training/manikandan/php/E-commerce-final/ua.php"
                        alt="QR Code">
                    <span
                        class="tooltip-text">http://172.21.4.102/training/manikandan/php/E-commerce-final/ua.php</span>
                </a>


                <p>Your one-stop shop for all your electronics, books, home appliances, and more.</p>
                <div class="social-icons">
                    <a href="#" target="_blank"><i class="bi bi-facebook"></i></a>
                    <a href="#" target="_blank"><i class="bi bi-twitter"></i></a>
                    <a href="#" target="_blank"><i class="bi bi-instagram"></i></a>
                    <a href="#" target="_blank"><i class="bi bi-linkedin"></i></a>
                </div>
            </div>

            <!-- Quick Links -->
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

            <!-- Customer Service -->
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

            <!-- Newsletter Subscription -->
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

        // Move slide every 3 seconds
        setInterval(moveSlide, 3000);

    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>