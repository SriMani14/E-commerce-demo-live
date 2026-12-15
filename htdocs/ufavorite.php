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

$user_id = null;
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
}

$favresult = null;
if ($user_id) {
    $fav = $conn->prepare("
        SELECT e.*, ef.*
        FROM eadmin AS e
        INNER JOIN euser_favorites AS ef 
            ON e.product_id = ef.product_id
        WHERE ef.user_id = ?
    ");
    $fav->bind_param("i", $user_id);
    $fav->execute();
    $favresult = $fav->get_result();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Favorite Products</title>
    <link rel="stylesheet" href="ufav.css">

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
<h1 id="fp">Favorite Products</h1>
    <div class="content-area flex-grow-1 p-3">
        <h1 class="category-heading"></h1>
        <div class="row g-4">


            <?php while ($row = $favresult->fetch_assoc()): ?>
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
                            <h6 class="card-text">
                                Discount: <span class="discount"><?= $row['pdiscount'] ?></span>%
                            </h6>

                            <h5 class="card-text discount-price"></h5>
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
        $(document).ready(function () {

            /* ===============================
               FAVORITE ICON CLICK (ADD / REMOVE)
               =============================== */
            $(document).on("click", ".top-left-icon", function (e) {
                e.stopPropagation();
                e.preventDefault();

                let $icon = $(this);
                let product_id = $icon.closest(".product-card").find(".product-id").val();
                let isFavorite = $icon.hasClass("bi-bookmark-heart-fill");

                $.ajax({
                    type: "POST",
                    url: "uhome0.php",
                    data: {
                        ajax: "like",
                        product_id: product_id,
                        action: isFavorite ? "remove" : "add"
                    },
                    dataType: "json",
                    success: function (response) {
                        if (response.success) {

                            alert(response.message);

                            // If removed → remove card from favorites page
                            if (isFavorite) {
                                $icon.closest(".col-lg-4").fadeOut(300, function () {
                                    $(this).remove();
                                });
                            }

                        } else {
                            alert(response.message);
                        }
                    }
                });
            });


            /* ===============================
               PRODUCT CARD CLICK (VIEW PAGE)
               =============================== */
            $(document).on("click", ".product-card", function () {

                let product_id = $(this).find(".product-id").val();
                let stockText = $(this).find(".quantity").text();

                if (stockText.includes("Out of Stock")) {
                    alert("This product is out of stock!");
                    return;
                }

                window.location.href = "vc.php?product_id=" + product_id;
            });


            /* ===============================
               SEARCH INSIDE FAVORITES (LOCAL)
               =============================== */
            $(".search-box").on("input", function () {

                let query = $(this).val().toLowerCase();

                $(".product-card").each(function () {
                    let name = $(this).find(".product-name").text().toLowerCase();
                    let desc = $(this).find(".product-description").text().toLowerCase();

                    $(this).closest(".col-lg-4").toggle(
                        name.includes(query) || desc.includes(query)
                    );
                });
            });

        });
    </script>
    <script>
$(document).ready(function () {

    function updatePrices() {

        $(".product-card").each(function () {

            let price = parseFloat($(this).find(".rs").text()) || 0;
            let discount = parseFloat($(this).find(".discount").text()) || 0;
            let quantity = 1; // fixed quantity for favorites page

            let discountedPrice = Math.ceil(price * (1 - discount / 100));
            let discountAmount = price - discountedPrice;

            $(this).find(".discount-price").text(
                "You Save: Rs " + discountAmount
            );

            $(this).find(".total-price").html(
                "<b>Final Price: Rs " + discountedPrice + "</b>"
            );
        });
    }

    // Run once when page loads
    updatePrices();

});
</script>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>