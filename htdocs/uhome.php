<?php
session_start();
include("uhome0.php"); 
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Home Page</title>
    <link rel="stylesheet" href="u11home.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body>
    
    <?php
session_start();
include("uhome0.php");


if (isset($_SESSION['user_id'])) {
    include("unav.php");
}
else {
    include("unav2.php");
}
?>

    <?php include("uhome0.php") ?>

    <div class="full">
        <nav id="sidebarMenu" class="d-flex flex-column p-3 bg-light">
            <h4>Apply Filters</h4>

            <label>Select Category</label>
            <select class="cat form-select mb-3" name="cat">
                <option value="">--Select--</option>
                <?php while ($ans = $cat->fetch_assoc()): ?>
                    <option value="<?= $ans['id'] ?>"><?= htmlspecialchars($ans['category']) ?></option>
                <?php endwhile; ?>
            </select>

            <label>Select Sub Category</label>
            <select class="subcat form-select mb-3">
                <option value="">--Select--</option>
            </select>

            <label>Search</label>
            <input type="text" class="form-control search-box mb-3" placeholder="Search products...">
        </nav>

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
                                <h5 class="card-title product-description"><?= htmlspecialchars($row['pdiscription']) ?>
                                </h5>
                                Rs: <p class="card-text rs"><?= $row['pprice'] ?></p>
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

            // Update prices on quantity change
            $('.quantity-box').on('input', updatePrices);

            // Add to cart
            $(document).on('click', '.addcart', function () {
                let card = $(this).closest('.product-card');
                let product_id = card.find('.product-id').val();
                let product_name = card.find('.product-name').text().trim();
                let product_image = card.find('.product-img').attr('src');
                let quantity = parseInt(card.find('.quantity-box').val()) || 1;
                let price = parseFloat(card.find('.rs').text()) || 0;
                let discount = parseFloat(card.find('.discount').text().replace('%', '')) || 0;
                let total_price = Math.ceil(price * (1 - discount / 100) * quantity);
                let discount_price = (price * quantity) - total_price;

                $.ajax({
                    type: "POST",
                    url: "uhome0.php",
                    data: {
                        ajax: "addcard",
                        product_id: product_id,
                        product_name: product_name,
                        product_image: product_image,
                        quantity: quantity,
                        price: price,
                        discount: discount,
                        discount_price: discount_price,
                        total_price: total_price
                    },
                    dataType: "json",
                    success: function (response) {
                        if (response.success) {
                            alert("Added to cart successfully!");
                        } else {
                            alert(response.message);
                        }
                    },

                    error: function (err) {
                        console.log(err);
                    }
                });
            });

            // Load subcategories when category changes
            $(".cat").on("change", function () {
                let cat = $(this).val();
                $.ajax({
                    type: "POST",
                    url: "uhome0.php",
                    data: { ajax: "subcat", cat: cat },
                    dataType: "json",
                    success: function (response) {
                        let options = '<option value="">--Select--</option>';
                        response.forEach(function (item) {
                            options += `<option value="${item.id}">${item.subcategory}</option>`;
                        });
                        $(".subcat").html(options);
                    }
                });
            });

            // Filter products by category and subcategory
            $(".cat, .subcat").on("change", function () {
                let cat = $(".cat").val();
                let subcat = $(".subcat").val();
                $.ajax({
                    type: "POST",
                    url: "uhome0.php",
                    data: { ajax: "filter", cat: cat, subcat: subcat },
                    dataType: "json",
                    success: function (response) {
                        let container = $(".content-area .row");
                        container.empty();
                        if (response.length > 0) {
                            response.forEach(function (product) {
                                let cardHtml = `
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
                        </div>`;
                                container.append(cardHtml);
                            });
                            updatePrices();
                        } else {
                            container.html('<p class="text-center">No products found.</p>'); // show message if empty
                        }
                    }
                });
            });
            $(".search-box").on("input", function () {
                let query = $(this).val().toLowerCase();
                $(".product-card").each(function () {
                    let name = $(this).find(".product-name").text().toLowerCase();
                    let desc = $(this).find(".product-description").text().toLowerCase();
                    if (name.includes(query) || desc.includes(query)) {
                        $(this).closest(".col-lg-4").show();
                    } else {
                        $(this).closest(".col-lg-4").hide();
                    }
                });
            });

        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>