<?php
session_start();

// ==========================
// DATABASE CONNECTION
// ==========================
require_once __DIR__ . '/db.php';

$conn = db_connect();
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

/* ================================================
    AJAX ADD TO CART – WITH STOCK LIMIT CHECK
================================================ */
if (isset($_POST['ajax']) && $_POST['ajax'] == "addcart") {

    if (!isset($_SESSION['user_id'])) {
        echo json_encode(["success" => false, "message" => "Please login first!"]);
        exit;
    }

    $user_id = $_SESSION["user_id"];
    $product_id = intval($_POST["product_id"]);
    $quantity = intval($_POST["quantity"]);
    $price = floatval($_POST["price"]);
    $discount = floatval($_POST["discount"]);
    $product_name = $_POST["product_name"];
    $product_image = $_POST["product_image"];
    $total_price = floatval($_POST["total_price"]);
    $discount_price = floatval($_POST["discount_price"]);

    // stock
    $st = $conn->prepare("SELECT quantity FROM eadmin WHERE product_id = ?");
    $st->bind_param("i", $product_id);
    $st->execute();
    $stockResult = $st->get_result()->fetch_assoc();
    $available_stock = intval($stockResult['quantity']);

    if ($quantity > $available_stock) {
        echo json_encode([
            "success" => false,
            "stockError" => true,
            "available" => $available_stock,
            "message" => "Only $available_stock items available!"
        ]);
        exit;
    }

    // CHECK IF ALREADY IN CART
    $check = $conn->prepare("SELECT quantity FROM euser_cart WHERE user_id=? AND product_id=?");
    $check->bind_param("ii", $user_id, $product_id);
    $check->execute();
    $r = $check->get_result();

    if ($r->num_rows > 0) {

        $current = $r->fetch_assoc();
        $oldQty = intval($current['quantity']);
        $newQty = $oldQty + $quantity;

        // STOCK VALIDATION
        if ($newQty > $available_stock) {
            echo json_encode([
                "success" => false,
                "stockError" => true,
                "message" => "You already have $oldQty in cart. Max stock: $available_stock.",
                "available" => $available_stock
            ]);
            exit;
        }

        // UPDATE QUANTITY
        $upd = $conn->prepare("UPDATE euser_cart SET quantity=?, total_price=?, discount_price=? 
                           WHERE user_id=? AND product_id=?");

        $total_price = ceil($price * (1 - $discount / 100) * $newQty);
        $discount_price = ($price * $newQty) - $total_price;

        $upd->bind_param("idddi", $newQty, $total_price, $discount_price, $user_id, $product_id);
        $upd->execute();

        echo json_encode([
            "success" => true,
            "updated" => true,
            "newQuantity" => $newQty
        ]);
        exit;
    }


    // INSERT INTO CART
    $stmt = $conn->prepare("INSERT INTO euser_cart(user_id,product_id,product_name,product_image,
        quantity,price,discount,discount_price,total_price) VALUES (?,?,?,?,?,?,?,?,?)");

    $stmt->bind_param(
        "iissidddd",
        $user_id,
        $product_id,
        $product_name,
        $product_image,
        $quantity,
        $price,
        $discount,
        $discount_price,
        $total_price
    );

    if ($stmt->execute()) {
        echo json_encode(["success" => true]);
    } else {
        echo json_encode(["success" => false, "message" => "Error adding to cart"]);
    }
    exit;
}

$product_id = intval($_GET['product_id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM eadmin WHERE product_id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();

// LOAD CATEGORIES FOR SIDEBAR
$cat2 = $conn->query("SELECT * FROM ecategory");
if (isset($_POST["ajax"]) && $_POST["ajax"] === "save_reviwe") {

    header('Content-Type: application/json');

    /*if (!isset($_SESSION['user_id'])) {
        echo json_encode([
            "success" => false,
            "message" => "Please login first to rate"
        ]);
        exit;
    }*/

    $product_id = intval($_POST['product_id']);
    $rating = intval($_POST['rating']);
    $text = trim($_POST['text']);
    $user_id = $_SESSION['user_id'] ?? 0 ;


    $stmt = $conn->prepare(
        "INSERT INTO eproduct_reviews (product_id, user_id, rating, review)
         VALUES (?, ?, ?, ?)"
    );

    if (!$stmt) {
        echo json_encode([
            "success" => false,
            "message" => $conn->error
        ]);
        exit;
    }

    $stmt->bind_param("iiis", $product_id, $user_id, $rating, $text);

    if ($stmt->execute()) {
        echo json_encode([
            "success" => true,
            "message" => "Review added successfully!"
        ]);
    } else {
        echo json_encode([
            "success" => false,
            "message" => $stmt->error
        ]);
    }

    exit;
}

$pid = $_GET['product_id'];
$rw = $conn->prepare("SELECT * FROM eproduct_reviews WHERE product_id = ? ORDER BY created_at DESC ");
$rw->bind_param("i", $pid);
$rw->execute();
$res = $rw->get_result();

$avgStmt = $conn->prepare("
    SELECT 
        AVG(rating) AS avg_rating,
        COUNT(*) AS total_reviews
    FROM eproduct_reviews
    WHERE product_id = ?
");
$avgStmt->bind_param("i", $pid);
$avgStmt->execute();
$avgData = $avgStmt->get_result()->fetch_assoc();

$avgRating = round($avgData['avg_rating'], 1);
$totalReviews = $avgData['total_reviews'];


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Product View</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="vc.css">
    <style>
        .stars {
            font-size: 30px;
            color: #ccc;
            cursor: pointer;
        }

        .stars .star.active {
            color: gold;
        }

        #review-text {
            width: 100%;
            height: 80px;
            margin-top: 10px;
        }

        .rating-box {
            margin-top: 20px;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background: #fafafa;
        }

        .rating-box h5 {
            margin-bottom: 10px;
            font-size: 16px;
            font-weight: 600;
        }

        /* Stars */
        .stars {
            font-size: 28px;
            margin-bottom: 10px;
        }

        .stars .star {
            cursor: pointer;
            color: #ccc;
            transition: color 0.2s;
        }

        .stars .star.active {
            color: gold;
        }

        /* Review textarea */
        #review-text {
            width: 100%;
            height: 80px;
            padding: 8px;
            border-radius: 6px;
            border: 1px solid #ccc;
            resize: none;
            margin-bottom: 10px;
        }

        /* Submit rating button */
        #submit-rating {
            background-color: #28a745;
            color: #fff;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
        }

        #submit-rating:hover {
            background-color: #218838;
        }

        /* =======================
   SHOW REVIEW BUTTON
======================= */
        #showreviwe {
            margin-top: 12px;
            background-color: #007bff;
            color: #fff;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
        }

        #showreviwe:hover {
            background-color: #0056b3;
        }

        /* =======================
   REVIEW LIST
======================= */
        .show {
            margin-top: 20px;
            padding: 15px;
            background: #f9f9f9;
            border-radius: 8px;
            border: 1px solid #ddd;
        }

        .show h5 {
            padding: 8px;
            margin-bottom: 8px;
            background: #fff;
            border-left: 4px solid #ffc107;
            font-size: 14px;
            border-radius: 4px;
        }

        /* =======================
   AVERAGE RATING
======================= */
        .average-rating {
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 12px 0;
            font-size: 16px;
        }

        .avg-number {
            font-weight: bold;
            font-size: 18px;
        }

        .avg-stars {
            color: gold;
            font-size: 20px;
        }

        .review-count {
            color: #666;
            font-size: 14px;
        }
    </style>

</head>

<body>
    <div class="page-wrapper">
        <div id="nav-container">
            <?php if (isset($_SESSION['user_id']))
                include("unav.php"); ?>
        </div>


        <nav id="sidebarMenu" class="filter-bar bg-light">
            <a href="u.php" class="a"> Home</a>
            <?php
            if (!isset($_SESSION['user_id'])) {

                echo '<a href="login.php" class="a"> Login</a>';
            }
            ?>

        </nav>

        <div class="category-list-container">
            <ul class="category-list">
                <?php while ($ans2 = $cat2->fetch_assoc()): ?>
                    <li class="category-item">
                        <p class="category-text" data-id="<?= $ans2['id'] ?>"><?= htmlspecialchars($ans2['category']) ?></p>
                    </li>
                <?php endwhile; ?>
            </ul>
        </div>

        <div class="card">
            <h1 style="text-align:center">Welcome To E-Card</h1>

            <?php if ($row): ?>
                <?php $stock = intval($row['quantity']); ?>
                <div class="product-container">
                    <img class="product-img" src="uploads/<?= htmlspecialchars($row['image']) ?>" alt="Product Image">

                    <div class="product-card">
                        <input type="hidden" class="product-id" value="<?= $row['product_id'] ?>">
                        <input type="hidden" class="product-stock" value="<?= $stock ?>">

                        <h1 class="product-name"><?= htmlspecialchars($row['pname']) ?></h1>
                        <p><?= nl2br(htmlspecialchars($row['pdiscription'])) ?></p>

                        <div>Price: Rs <span class="rs"><?= $row['pprice'] ?></span></div>
                        <div>Discount: <span class="discount"><?= $row['pdiscount'] ?></span>%</div>
                        <div>Stock Available: <b class="stock"><?= $stock ?></b></div>

                        <div class="total-price">Total: 0 Rs</div>
                        <div class="discount-price">You Saved: 0 Rs</div>

                        <input type="number" class="quantity-box" min="1" value="1">
                        <button class="addcart">Add to Cart</button>
                        <?php
                        $category_id = $_GET['category_id'] ?? '';
                        $subcategory_id = $_GET['subcategory_id'] ?? '';
                        $search = $_GET['search'] ?? '';

                        $params = array_filter([
                            'category_id' => $category_id,
                            'subcategory_id' => $subcategory_id,
                            'search' => $search
                        ]);

                        $backUrl = 'ua.php' . (!empty($params) ? '?' . http_build_query($params) : '');

                        ?>
                        <a href="<?php echo htmlspecialchars($backUrl); ?>" class="btn btn-secondary mt-2"
                            style="margin-bottom: 10px;">Back</a>

                        <a href="ucard.php" class="view-cart" id="view-cart-button" style="display:none;">View Cart</a>

                        <div class="rating-box">

                            <h5>Rate the product</h5>
                            <div class="stars">
                                <i class="star" data-value="1">★</i>
                                <i class="star" data-value="2">★</i>
                                <i class="star" data-value="3">★</i>
                                <i class="star" data-value="4">★</i>
                                <i class="star" data-value="5">★</i>

                            </div>
                            <textarea id="review-text" placeholder="Write a review (optional)"></textarea>
                            <button id="submit-rating">Submit Rating</button>
                            <button type="submit" id="showreviwe">Show Review</button>

                        </div>
                    </div>
                </div>
                <div class="show" id="review-container" style="display:none">
                    <div class="average-rating">
                        <span class="avg-number"><?= $avgRating ?: '0.0' ?></span>
                        <span class="avg-stars">
                            <?php
                            for ($i = 1; $i <= 5; $i++) {
                                echo $i <= $avgRating ? '★' : '☆';
                            }
                            ?>
                        </span>
                        <span class="review-count">
                            (<?= $totalReviews ?> review<?= $totalReviews != 1 ? 's' : '' ?>)
                        </span>
                    </div>

                    <div id="review-list">
                        <?php while ($row2 = $res->fetch_assoc()): ?>
                            <?php if (!empty($row2['review'])): ?>
                                <h5> <?= htmlspecialchars($row2['review']) ?></h5>
                            <?php endif; ?>
                        <?php endwhile; ?>
                    </div>
                </div>


                <!-- FOOTER -->


            <?php else: ?>
                <p>Product not found.</p>
            <?php endif; ?>
        </div>
    </div>
    <script>


        $(document).ready(function () {

            $("#showreviwe").on("click", function () {
                $(".show").show();


            })


            let selectedRating = 0;


            $(".star").on("mouseenter", function () {
                let val = $(this).data("value");
                highlightStars(val);
            });


            $(".stars").on("mouseleave", function () {
                highlightStars(selectedRating);
            });


            $(".star").on("click", function () {
                selectedRating = $(this).data("value");
                highlightStars(selectedRating);
            });

            function highlightStars(value) {
                $(".star").each(function () {
                    $(this).toggleClass("active", $(this).data("value") <= value);
                });
            }


            $("#submit-rating").on("click", function () {
                if (selectedRating === 0) {
                    alert("Please select a rating!");
                    return;
                }

                let product_id = $(".product-id").val();
                let rating = selectedRating;
                let text = $("#review-text").val();
                console.log(product_id);
                console.log(rating);
                console.log(text);

                $.ajax({
                    type: "POST",
                    url: "",
                    data: {
                        ajax: "save_reviwe",
                        product_id: product_id,
                        rating: rating,
                        text: text

                    },
                    dataType: "json",
                    success: function (res) {


                        if (!res.success) {
                            alert(res.message);
                            return;
                        }

                        alert(res.message);

                    
                        selectedRating = 0;
                        highlightStars(selectedRating);
                        $("#review-text").val("");

                        $("#review-container").show();

                        
                        if (text.trim() !== "") {
                            $("#review-list").prepend(
                                $("<h5>").text(text)
                            );
                        }


                        // update average rating UI
                        let avg = parseFloat($(".avg-number").text());
                        let count = parseInt($(".review-count").text().match(/\d+/)[0]);

                        avg = ((avg * count) + rating) / (count + 1);
                        count++;

                        $(".avg-number").text(avg.toFixed(1));
                        $(".avg-stars").html(generateStars(avg));
                        $(".review-count").text(`(${count} review${count != 1 ? 's' : ''})`);
                    }


                });
            });

        });




    </script>

    <script>
        $(document).ready(function () {

            updatePrices()
            // Category click redirect
            $(".category-text").on("click", function () {
                let catId = $(this).data("id");
                window.location.href = `ua.php?category_id=${catId}`;
            });

            // Update total and discount price
            function updatePrices() {
                let card = $(".product-card");
                let price = parseFloat(card.find(".rs").text());
                let qty = parseInt(card.find(".quantity-box").val()) || 1;
                let discount = parseFloat(card.find(".discount").text());

                let total = Math.ceil(price * (1 - discount / 100) * qty);
                let saved = (price * qty) - total;

                card.find(".total-price").text("Total: " + total + " Rs");
                card.find(".discount-price").text("You Saved: " + saved + " Rs");
            }

            // Quantity input validation
            $(".quantity-box").on("input", function () {
                let stock = parseInt($(".stock").text());
                let qty = parseInt($(this).val());

                if (qty > stock) {
                    alert("Only " + stock + " items available!");
                    $(this).val(stock);
                    qty = stock;
                }

                if (qty <= 0) $(this).val(1);

                updatePrices();
            });

            // Add to cart
            $(".addcart").on("click", function () {
                let card = $(".product-card");
                let qty = parseInt(card.find(".quantity-box").val());
                let stock = parseInt($(".stock").text());

                if (!qty || qty <= 0) {
                    alert("Enter a valid quantity!");
                    return;
                }
                if (qty > stock) {
                    alert("Only " + stock + " items available!");
                    card.find(".quantity-box").val(stock);
                    updatePrices();
                    return;
                }

                let data = {
                    ajax: "addcart",
                    product_id: card.find(".product-id").val(),
                    product_name: card.find(".product-name").text(),
                    product_image: $(".product-img").attr("src"),
                    quantity: qty,
                    price: parseFloat(card.find(".rs").text()),
                    discount: parseFloat(card.find(".discount").text())
                };

                data.total_price = Math.ceil(data.price * (1 - data.discount / 100) * qty);
                data.discount_price = (data.price * qty) - data.total_price;
                $.post("", data, function (response) {


                    if (response.stockError) {
                        alert(response.message);
                        card.find(".quantity-box").val(response.available);
                        updatePrices();
                        return;
                    }


                    if (response.updated) {
                        alert("Quantity updated! New quantity: " + response.newQuantity);
                        $("#view-cart-button").fadeIn();
                        $("#nav-container").load("unav.php");
                        return;
                    }


                    if (response.success) {
                        alert("Added to cart!");
                        $("#view-cart-button").fadeIn();
                        $("#nav-container").load("unav.php");
                    } else {
                        alert(response.message);
                    }

                }, "json");

            });

        });
    </script>

</body>

</html>