<?php
session_start();

include("uhome0.php");

$userFavorites = [];
if (isset($_SESSION['user_id'])) {
    $userId = $_SESSION['user_id'];

    $stmt = $conn->prepare("SELECT product_id FROM euser_favorites WHERE user_id=?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $userFavorites[] = $row['product_id'];
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Product Page</title>
    <link rel="stylesheet" href="ua.css">

    <style>
        .top-left-icon {
            position: absolute;
            top: -90px;
            left: 180px;
            font-size: 30px;
            color: red;
        }

        .top-left-icon:hover {
            cursor: pointer;
        }

        .active {
            color: red;
        }
    </style>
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
                    <option class="caturl" value="<?= $ans['id'] ?>" <?= ($ans['id'] == $selected_cat) ? 'selected' : '' ?>>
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
            <?php
            $search = $_GET['search'] ?? " ";
            ?>
            <input type="text" class="form-control search-box" value="<?= $search ?>" placeholder="Search products...">
        </div>
        <a href="u.php" class="a"> Home</a>


        <?php
        if (!isset($_SESSION['user_id'])) {

            echo '<a href="login.php" class="a"> Login</a>';
        }
        ?>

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
        <h1 class="category-heading"></h1>
        <div class="row g-4">
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="card h-100 product-card">
                        <div class="product-img-wrapper">
                            <div style="position: relative;">
                                <i
                                    class="bi top-left-icon <?= in_array($row['product_id'], haystack: $userFavorites) ? 'bi-bookmark-heart-fill active' : 'bi-bookmark-heart' ?>"></i>
                            </div>
                            <img src="uploads/<?= htmlspecialchars($row['image']) ?>" class="card-img-top product-img"
                                alt="Product Image">
                        </div>
                        <div class="card-body d-flex flex-column">
                            <input type="hidden" class="product-id" value="<?= $row['product_id'] ?>">
                            <h4 class="card-title product-name"><?= htmlspecialchars($row['pname']) ?></h4>
                            <h5 style="display:none" class="card-title product-description">
                                <?= htmlspecialchars($row['pdiscription']) ?>
                            </h5>
                            <p class="card-text"><s><b>Rs:</b> <span class="rs"><?= $row['pprice'] ?></span></s></p>


                            <input type="hidden" class="quantity-box form-control mb-2" value="1" min="1">
                            <h6 class="card-text discount" style="display:none"><?= $row['pdiscount'] ?></h6>

                            <h5 class="card-text discount-price" style="display:none">Rs: </h5>
                            <h5 class="card-text total-price"></h5>
                            <h6 class="quantity">
                                <?php if ($row['quantity'] === 0): ?>
                                    <span class="text-danger fw-bold">Out of Stock</span>
                                <?php else: ?>
                                    <?= $row['quantity'] ?> Only Left.....!
                                <?php endif; ?>
                            </h6>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>



    <script>
        $(document).on("click", ".top-left-icon", function (e) {
            e.stopPropagation();
            e.preventDefault();


            let $icon = $(this);

            let product_id = $(this).closest(".product-card").find(".product-id").val();

            let isFavorite = $icon.hasClass("bi-bookmark-heart-fill");

            console.log(product_id);
            $.ajax({
                type: "POST",
                url: "uhome0.php",
                data: {
                    ajax: "like", product_id: product_id,
                    action: isFavorite ? "remove" : "add"
                },
                dataType: "json",
                success: function (response) {
                    if (response.success) {
                        alert(response.message);
                        if (isFavorite) {
                            $icon.removeClass("bi-bookmark-heart-fill active").addClass("bi-bookmark-heart");
                        } else {
                            $icon.removeClass("bi-bookmark-heart").addClass("bi-bookmark-heart-fill active");
                        }
                    } else {
                        alert(response.message);
                    }
                }
            });
        });
    </script>
    <script>
        const userFavorites = <?= json_encode($userFavorites) ?>;
        console.log(userFavorites); 
    </script>

    <script>
        function updatePrices() {
            $('.product-card').each(function () {
                let rs = parseFloat($(this).find('.rs').text()) || 0;

                let quantity = parseInt($(this).find('.quantity-box').val()) || 0;
                let discount = parseFloat($(this).find('.discount').text()) || 0;
                let totalPrice = Math.ceil(rs * (1 - discount / 100) * quantity);
                $(this).find('.total-price').text("Total Price: " + totalPrice + " Rs");
                let discount_price = (rs * quantity) - totalPrice;
                $(this).find(".discount-price").text("Discount Price: " + discount_price + " Rs");
            });
        }

        $(document).ready(function () {
            updatePrices();

            $(document).on('click', '.product-card', function () {
                let product_id = $(this).find('.product-id').val();

                let caturl = $(".cat").val() || '';
                let subcaturl = $(".subcat").val() || '';
                let search = $(".search-box").val() || "";

                let stock = parseInt($(this).find('.quantity').text()) || 0;

                if (stock > 0) {
                    window.location.href = `vc.php?product_id=${product_id}&category_id=${caturl}&subcategory_id=${subcaturl}&search=${search}`;
                } else {
                    alert("This product is out of stock!");
                    return;
                }

            });

            $(document).on('input', '.quantity-box', updatePrices);


            function loadSubcategories(catId, callback) {
                if (!catId) {
                    $(".subcat").html('<option value="">--Select--</option>');
                    if (callback) callback();
                    return;
                }

                $.post("uhome0.php", { ajax: "subcat", cat: catId }, function (response) {
                    let options = '<option class ="suburl" value="">--Select--</option>';
                    response.forEach(item => options += `<option value="${item.id}">${item.subcategory}</option>`);
                    $(".subcat").html(options);
                    if (callback) callback();
                }, "json");
            }

            function filterProducts() {
                let cat = $(".cat").val() || $(".category-text.active").data("id");
                let subcat = $(".subcat").val();
                let search = $(".search-box").val();


                let categoryName = $(".cat option:selected").text();
                if (categoryName === "--Select--" || !categoryName) categoryName = "All Products";
                $(".category-heading").text(categoryName);
                $.post("uhome0.php", { ajax: "filter", cat: cat, subcat: subcat, search: search }, function (response) {
                    let container = $(".content-area .row").empty();
                    if (response.length > 0) {
                        response.forEach(product => {
                            container.append(`
                       
                        <div class="col-lg-4 col-md-6 col-sm-12">
                        <div class="card h-100 product-card">
                        <div class="product-img-wrapper">
                        <div style="position: relative;">
                        <i class="bi bi-bookmark-heart top-left-icon"></i>
                        </div>
                        <img src="uploads/${product.image}" class="card-img-top product-img" alt="Product Image">
               </div>
               <div class="card-body d-flex flex-column">
                <input type="hidden" class="product-id" value="${product.product_id}">
                <h4 class="card-title product-name">${product.pname}</h4>
                <h5 style = "display:none" class="card-title product-description">${product.pdiscription}</h5>
                <p class="card-text"><s><b>Rs: </b><span class="rs">${product.pprice}</span></s></p>
                <input type="number" style = "display:none"  class="quantity-box form-control mb-2" value="1" min="1">
                <h6 class="card-text">Discount:<span class="discount" data-discount="${product.pdiscount}">${product.pdiscount}</span>%</h6>
                <h5 class="card-text discount-price" style="display:none"></h5>
                <h5 class="card-text total-price"></h5>
                <h6 class="quantity" data-stock="${product.quantity}">
                   ${product.quantity == 0
                                    ? '<span class="text-danger fw-bold">Out of Stock</span>'
                                    : product.quantity + ' Only Left.....!'}
                </h6>
                </div>
              </div>
               </div>
             `);

                        });
                        updatePrices();
                        $(".top-left-icon").each(function () {
                            const productId = parseInt($(this).closest(".product-card").find(".product-id").val());
                            if (userFavorites.includes(productId)) {
                                $(this).removeClass("bi-bookmark-heart")
                                    .addClass("bi-bookmark-heart-fill active");
                            }
                            else {
                                $(this).removeClass("bi-bookmark-heart-fill active")
                                    .addClass("bi-bookmark-heart");

                            }

                        })

                    } else container.html('<p class="text-center">No products found.</p>');
                }, "json");
            }





            let initialCat = $(".cat").val();
            if (initialCat) loadSubcategories(initialCat, filterProducts);


            $(".cat, .subcat").on("change", filterProducts);

            $(".category-text").on("click", function () {

                clear();
            });


            $(".cat").on("change", function () {
                let catId = $(this).val();

                //clear(true);

                loadSubcategories(catId, filterProducts);
            });

            $(".category-text").on("click", function () {
                $(".category-text").removeClass("active");
                $(this).addClass("active");


                let catId = $(this).data("id");
                $(".cat").val(catId);


                loadSubcategories(catId, filterProducts);
            });

            $(".reset-filters").on("click", function () {
                clear();
            })

            function clear(runFilter = false) {
                $(".cat").val('');
                $(".subcat").html('<option value="">--Select--</option>');
                $(".category-text").removeClass("active");
                $(".search-box").val('');

                filterProducts();
            }

            $(".search-box").on("input", function () {
                let query = $(this).val().toLowerCase();
                $(".product-card").each(function () {
                    let name = $(this).find(".product-name").text().toLowerCase();
                    let desc = $(this).find(".product-description").text().toLowerCase();
                    $(this).closest(".col-lg-4").toggle(name.includes(query) || desc.includes(query));
                });
            });
            $(".search-box").on("input", function () {
                filterProducts();
            });


            $(document).ready(function () {
                const params = new URLSearchParams(window.location.search);
                const search = params.get("search") || "";
                const subcategoryId = params.get("subcategory_id") || "";


                $(".search-box").val(search);


                const categoryId = $(".cat").val();
                if (categoryId) {
                    loadSubcategories(categoryId, function () {

                        if (subcategoryId) {
                            $(".subcat").val(subcategoryId);

                            $(".search-box").val(search);
                        }

                        filterProducts();
                    });
                } else {

                    filterProducts();
                }
            });


        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>