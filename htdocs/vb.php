<?php
session_start();
include("uhome0.php");

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Home Page</title>
    <link rel="stylesheet" href="change.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body class="<?= isset($_SESSION['user_id']) ? 'has-navbar' : '' ?>">


    <?php
    if (isset($_SESSION['user_id'])) {
        include("unav.php");
    } else {

    }
    ?>

    <nav id="sidebarMenu" class="filter-bar bg-light">
        <h4 class="filter-title">Apply Filters</h4>

        <div class="filter-item">
            <label>Select Category</label>
            <?php
            $cat = $conn->query("SELECT * FROM ecategory");
            $selected_cat = $_GET['category_id'] ?? '';
            ?>
            <select class="cat form-select" name="cat">
                <option value="">--Select--</option>
                <?php while ($ans = $cat->fetch_assoc()): ?>
                    <option value="<?= $ans['id'] ?>" <?= ($ans['id'] == $selected_cat) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($ans['category']) ?>
                    </option>
                <?php endwhile; ?>
            </select>

        </div>

        <div class="filter-item">
            <label>Select Sub Category</label>
            <select class="subcat form-select">
                <option value="">--Select--</option>
            </select>
        </div>

        <div class="filter-item">
            <label>Search</label>
            <input type="text" class="form-control search-box" placeholder="Search products...">
        </div>
        <a href="u.php" class="a"> Home</a>

        <a href="login.php" class="a"> Login</a>
        
    </nav>

    <?php
    $cat2 = $conn->query("SELECT * FROM ecategory");
    ?>
    <div class="category-list-container">
        <ul class="category-list">
            <?php while ($ans2 = $cat2->fetch_assoc()): ?>
                <li class="category-item">
                    <p class="category-text" data-id="<?= $ans2['id'] ?>">
                        <?= htmlspecialchars($ans2['category']) ?>
                    </p>
                </li>
            <?php endwhile; ?>
        </ul>
        <div class="filter-item mt-2">
            <button type="button" class="btn btn-secondary reset-filters">Reset Filters</button>
        </div>
    </div>

    <div class="content-area flex-grow-1 p-3">
        <div class="row g-4">
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="card h-100 product-card">
                        <div class="product-img-wrapper">
                            <img src="uploads/<?= htmlspecialchars($row['image']) ?>" class="card-img-top product-img"
                                alt="Product Image">
                        </div>
                        <div class="card-body d-flex flex-column">
                            <input type="hidden" class="product-id" value="<?= $row['product_id'] ?>">
                            <h4 class="card-title product-name"><?= htmlspecialchars($row['pname']) ?></h4>
                            <h5 class="card-title product-description"><?= htmlspecialchars($row['pdiscription']) ?></h5>
                            Rs: <p class="card-text rs"><?= $row['pprice'] ?></p>
                            <h6>discount </h6>
                            <h6 class="card-text discount"><?= $row['pdiscount'] ?>%</h6>
                            <h5 class="card-text discount-price">Rs: </h5>
                            <h5 class="card-text total-price"></h5>
                            <input type="number" class="quantity-box form-control mb-2" value="1" min="1">
                            <button class="btn btn-primary addcart mt-auto">Add to Cart</button>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>

    <script>
        function updatePrices() {
            $('.product-card').each(function () {
                let rs = parseFloat($(this).find('.rs').text()) || 0;
                let quantity = parseInt($(this).find('.quantity-box').val()) || 1;
                let discount = parseFloat($(this).find('.discount').text().replace('%', '')) || 0;
                let totalPrice = Math.ceil(rs * (1 - discount / 100) * quantity);
                $(this).find('.total-price').text("Total Price: " + totalPrice + " Rs");
                let discount_price = (rs * quantity) - totalPrice;
                $(this).find(".discount-price").text("Discount Price: " + discount_price + " Rs");
            });
        }

        $(document).ready(function () {
            updatePrices();

            $(document).on('input', '.quantity-box', updatePrices);

            // Add to cart
            $(document).on('click', '.addcart', function () {
                let card = $(this).closest('.product-card');
                let data = {
                    ajax: "addcard",
                    product_id: card.find('.product-id').val(),
                    product_name: card.find('.product-name').text().trim(),
                    product_image: card.find('.product-img').attr('src'),
                    quantity: parseInt(card.find('.quantity-box').val()) || 1,
                    price: parseFloat(card.find('.rs').text()) || 0,
                    discount: parseFloat(card.find('.discount').text().replace('%', '')) || 0
                };
                data.total_price = Math.ceil(data.price * (1 - data.discount / 100) * data.quantity);
                data.discount_price = (data.price * data.quantity) - data.total_price;

                $.post("uhome0.php", data, function (response) {
                    if (response.success){
                         alert("Added to cart successfully!");
                         window.location.reload();

                    }
                    else alert(response.message);
                }, "json");
            });

            function loadSubcategories(catId, callback) {
                if (!catId) {
                    $(".subcat").html('<option value="">--Select--</option>');
                    if (callback) callback();
                    return;
                }
                $.post("uhome0.php", { ajax: "subcat", cat: catId }, function (response) {
                    let options = '<option value="">--Select--</option>';
                    response.forEach(item => options += `<option value="${item.id}">${item.subcategory}</option>`);
                    $(".subcat").html(options);
                    if (callback) callback();
                }, "json");
            }

            function filterProducts() {
                let cat = $(".cat").val() || $(".category-text.active").data("id");
                let subcat = $(".subcat").val();

                $.post("uhome0.php", { ajax: "filter", cat: cat, subcat: subcat }, function (response) {
                    let container = $(".content-area .row").empty();
                    if (response.length > 0) {
                        response.forEach(product => {
                            container.append(`
                        <div class="col-lg-4 col-md-6 col-sm-12">
                            <div class="card h-100 product-card">
                                <div class="product-img-wrapper">
                                    <img src="uploads/${product.image}" class="card-img-top product-img" alt="Product Image">
                                </div>
                                <div class="card-body d-flex flex-column">
                                    <input type="hidden" class="product-id" value="${product.product_id}">
                                    <h4 class="card-title product-name">${product.pname}</h4>
                                    <h5 class="card-title product-description">${product.pdiscription}</h5>
                                    Rs: <p class="card-text rs">${product.pprice}</p>
                                    <h6 class="card-text discount">${product.pdiscount}%</h6>
                                    <h5 class="card-text discount-price"></h5>
                                    <h5 class="card-text total-price"></h5>
                                    <input type="number" class="quantity-box form-control mb-2" value="1" min="1">
                                    <button class="btn btn-primary addcart mt-auto">Add to Cart</button>
                                </div>
                            </div>
                        </div>
                    `);
                        });
                        updatePrices();
                    } else container.html('<p class="text-center">No products found.</p>');
                }, "json");
            }

            let initialCat = $(".cat").val();
            if (initialCat) loadSubcategories(initialCat, filterProducts);

            $(".cat, .subcat").on("change", filterProducts);

            $(".cat").on("change", function () {
                loadSubcategories($(this).val(), filterProducts);
            });
            $(".category-text").on("click", function () {
                $(".category-text").removeClass("active");
                $(this).addClass("active");


                let catId = $(this).data("id");
                $(".cat").val(catId);


                loadSubcategories(catId, filterProducts);
            });

            $(".reset-filters").on("click", function () {
                $(".cat").val('');
                $(".subcat").html('<option value="">--Select--</option>');
                $(".category-text").removeClass("active");
                $(".search-box").val('');
                filterProducts();
            });

            $(".search-box").on("input", function () {
                let query = $(this).val().toLowerCase();
                $(".product-card").each(function () {
                    let name = $(this).find(".product-name").text().toLowerCase();
                    let desc = $(this).find(".product-description").text().toLowerCase();
                    $(this).closest(".col-lg-4").toggle(name.includes(query) || desc.includes(query));
                });
            });
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>