<?php
session_start();
?>

<head>
    <title>Cart Details</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f5fa;
            margin: 0;
            padding: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            background-color: #fff;
        }


        td {
            padding: 6px 10px;
            text-align: center;
            border: 1px solid #ddd;
        }

        th {
            text-align: center;
            padding: 12px 12px;
            background-color: #ffcccc;
            color: #333;
            font-weight: 600;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        img {
            max-width: 80px;
            border-radius: 5px;
        }

        button {
            padding: 5px 8px;
            background-color: #ff4d4d;
            color: #fff;
            border: none;
            border-radius: 10px;
            cursor: pointer;
        }

        button:hover {
            background-color: #e60000;
        }

        a {
            margin-left: 30px;
            margin-bottom: 10px;
            text-decoration: none;
            color: #0d6efd;
            font-weight: 500;
            padding: 4px 8px;
            border: 1px solid #0d6efd;
            border-radius: 5px;
            transition: all 0.3s ease;
            display: inline-block;
        }

        a:hover {
            background-color: #0d6efd;
            color: #fff;
        }

        h1 {
            text-align: center;
            color: #333;
        }

        #cointener {
            margin-top: 30px;
        }

        #total_price {
            font-weight: bold;
            font-size: 18px;
            color: #27ae60;
            margin-left: 10px;
        }


        .total-price-row {
            text-align: right;
            font-size: 18px;
            font-weight: bold;
            padding-top: 10px;
            padding-bottom: 10px;
        }

        #button {
            border-radius: 10px;
        }

        .placeorder-container {
            text-align: center;
            margin-top: 20px;

        }

        .placeorder {
            padding: 10px 20px;
            font-size: 16px;
            background-color: #27ae60;
            border-radius: 20px;
            color: #fff;
            border: none;
            cursor: pointer;
            transition: 0.3s ease;
        }

        .placeorder:hover {
            background-color: #219150;
        }

        #cpd {
            display: none;

            color: #28a745;
            font-weight: 600;
            margin-top: 10px;
        }

        #cpd span#couponprice {
            font-weight: bold;
            color: #ff4500;
        }

        .save {
            background-color: green;
        }

        .save:hover {
            background-color: green;
        }
    </style>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

</head>

<body>

    <?php include("unav.php") ?>
    <?php include("uhome0.php") ?>
    <?php include("uplaceorder.php"); ?>
    <div id="cointener">
        <h1>Card Details</h1>
        <label for="coupon">Enter Coupon Code If You Have :</label>
        <input type="text" id="coupon" name="coupon_code">
        <input type="hidden" id="used_coupon" value="">

        <button type="submit" id="applycoupon">Apply Coupon</button>
        <button type="submit" id="change" style="display:none">Change Coupon</button>
        <h4 id="cpd">Coupon Discount <span id="couponprice"></span></h4>
        <input type="hidden" id="used_coupon" value="0">
        <input type="hidden" id="coupon_amount" value="0">

        <input type="hidden" id="user_id" value="<?= $_SESSION['user_id']; ?>">
        <table>
            <tr>
                <th>No.Items</th>
                <th>User Id</th>
                <th>Product Id</th>
                <th>Product Image</th>
                <th>Product Name</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Discount</th>
                <th>Discount Price</th>
                <th>Total Price</th>
                <th>Option</th>
            </tr>
            <?php $count = 1;
            $count2 = 0; ?>
            <?php while ($row = $cart->fetch_assoc()): ?>
                <tr>
                    <td><?= $count; ?></td>
                    <input type="hidden" value="<?= $row['id']; ?>" class="card_id">
                    <td> <span class="user_id"><?= htmlspecialchars($row['user_id']) ?></span></td>
                    <td><span class="product_id"><?= htmlspecialchars($row['product_id']) ?></span></td>
                    <td><img src="<?= htmlspecialchars($row['product_image']) ?>"></td>
                    <td class="product_name"><span><?= htmlspecialchars($row['product_name']) ?></span></td>
                    <td><input type="number" value="<?= htmlspecialchars($row['quantity']); ?>" readonly
                            class="form-control quantity" min="1" style="width:80px"></td>
                    <td><span class="price"><?= htmlspecialchars($row['price']) ?></span></td>
                    <td><span class="discount"><?= htmlspecialchars($row['discount']) ?></span>%</td>
                    <td><span class="discount_price"><?= htmlspecialchars($row['discount_price']) ?></span></td>
                    <td><span class="total_price"><?= htmlspecialchars($row['total_price']) ?></span></td>
                    <td>
                        <button class="edit">Edit</button> <button class="save" style="display:none">Save</button> |
                        <button type="button" class="button remove-btn" data-id="<?= $row['id']; ?>">Remove</button>
                    </td>
                </tr>

                <?php $count++;
                $count2++;
                $total_price += $row['total_price'] ?>
            <?php endwhile; ?>
            <tr class="total-price-row">
                <td colspan="11">
                    Final Price: <span id="total_price"><?= $total_price ?></span>
                </td>
            </tr>

        </table>
        <?php if ($count2 > 0): ?>
            <div class="placeorder-container">
                <button type="submit" class="placeorder">Place Orders</button>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>

        $(document).ready(function () {
            function updateFinalPrice(row) {
                let final = 0;

                $(".total_price").each(function () {
                    let val = parseFloat($(this).text());
                    if (!isNaN(val)) final += val;
                });

                $("#total_price").text(final);
            }

            function updatequantity(row) {

                let product_id = parseInt(row.find(".product_id").text());
                let quantity = parseInt(row.find(".quantity").val());

                let price = parseFloat(row.find(".price").text());
                let discount = parseFloat(row.find(".discount").text());

                let discountedPrice = price - (price * discount / 100);
                let total_price = Math.ceil(discountedPrice * quantity);
                let discount_price = (price * quantity) - total_price;

                row.find(".total_price").text(total_price);
                row.find(".discount_price").text(discount_price);
                updateFinalPrice();
                $.ajax({
                    type: "POST",
                    url: "uhome0.php",
                    data: { ajax: "qnt", quantity: quantity, product_id: product_id },
                    dataType: "json",
                    success: function (response) {

                        let qtyInput = row.find(".quantity");

                        if (response.total !== undefined) {

                            let updatedQty = parseInt(response.total);

                            if (updatedQty !== quantity) {

                                qtyInput.val(updatedQty);

                                let newDiscountPrice = price - (price * discount / 100);
                                let newTotal = Math.ceil(newDiscountPrice * updatedQty);
                                let newDiscountAmount = (price * updatedQty) - newTotal;

                                row.find(".total_price").text(newTotal);
                                row.find(".discount_price").text(newDiscountAmount);
                                updateFinalPrice();

                                if (!qtyInput.data("alerted")) {
                                    alert("Quantity reduced to available stock: " + updatedQty);
                                    qtyInput.data("alerted", true);
                                }
                            }
                        }


                        if (response.message && !qtyInput.data("alerted2")) {
                            alert(response.message);
                            qtyInput.data("alerted2", true);
                        }
                    }
                });
            }

            $(document).on("input", ".quantity", function () {
                let row = $(this).closest("tr");
                row.data("alerted", false);
                updatequantity(row);
            });
            $(document).on("click", ".save", function () {

                let row = $(this).closest("tr");

                let id = row.find(".card_id").val();
                let quantity = parseInt(row.find(".quantity").val());
                let discount_price = parseFloat(row.find(".discount_price").text());
                let total_price = parseFloat(row.find(".total_price").text());

                $.ajax({
                    type: "POST",
                    url: "uhome0.php",
                    data: {
                        ajax: "editcart",
                        id: id,
                        quantity: quantity,
                        discount_price: discount_price,
                        total_price: total_price
                    },
                    dataType: "json",
                    success: function (response) {

                        if (response.success) {
                            alert("Product updated successfully");
                            row.find(".quantity").prop("readonly", true);
                            row.find(".save").hide();
                            row.find(".edit").show();
                        } else {
                            alert(response.message);
                        }
                    }
                });
            });


            $(document).on("click", ".edit", function () {

                let row = $(this).closest("tr");

                row.find(".quantity").prop("readonly", false)
                row.find(".edit").hide();
                row.find(".save").show();

            });


            $("#change").on("click", function () {
                window.location.reload();
            });

            $('#applycoupon').on("click", function () {

                let $btn = $(this);


                if ($btn.prop('disabled')) {
                    alert("Coupon already applied!");
                    return;
                }

                let coupon = $("#coupon").val().toLowerCase();
                console.log(coupon);
                let date = new Date().toISOString().split('T')[0];
                let amount = parseFloat($("#total_price").text());

                $.ajax({
                    type: "POST",
                    url: "uplaceorder.php",
                    data: {
                        ajax: "coupon",
                        coupon: coupon,
                        date: date,
                        amount: amount
                    },
                    dataType: "json",
                    success: function (response) {

                        let price = response.final_amount;
                        let discount = response.discount > 0 ? response.discount : "No discount apply ";
                        let message = response.message;
                        let discount_amount = response.discount || 0;


                        alert(message + " | Discount Applied: " + discount);
                        $("#change").show();
                        if (response.success) {

                            $("#total_price").text(price);
                            $("#cpd").show();
                            $("#couponprice").text(discount);
                            $("#coupon_amount").val(discount_amount);
                            $("#used_coupon").val(coupon);
                            $btn.prop('disabled', true);
                            $btn.text("Coupon Applied");
                            $("#coupon").prop('disabled', true);
                        }
                    }
                });

            });
        });




        $(document).ready(function () {

            //-------------------Place Orders----------------------------------//
            $(document).on("click", ".placeorder", function () {


                if ($(".save:visible").length > 0) {
                    alert("Please save all edited products before placing the order.");
                    return;
                }

                if (confirm("Are you sure Place Your Order")) {



                    let user_id = $("#user_id").val();

                    let cart_items = [];

                    $("table tr").each(function () {

                        // skip header row
                        if ($(this).find("th").length > 0) return;

                        // skip total row
                        if ($(this).hasClass("total-price-row")) return;

                        let tds = $(this).find("td");


                        // skip empty rows
                        if (tds.eq(2).text().trim() === "") return;
                        cart_items.push({
                            product_id: parseInt(tds.eq(2).text()),
                            product_name: tds.eq(4).text(),
                            product_image: tds.eq(3).find("img").attr("src"),
                            quantity: parseInt(tds.eq(5).find("input").val()), // <-- FIXED
                            price: parseFloat(tds.eq(6).text()),
                            discount: parseFloat(tds.eq(7).text()),
                            discount_price: parseFloat(tds.eq(8).text()),
                            total_price: parseFloat(tds.eq(9).text())
                        });


                    });

                    // ------------- IMPORTANT: CHECK AFTER LOOP -------------
                    if (cart_items.length === 0) {
                        alert("Cart is empty. Cannot place order.");
                        return;
                    }
                    // --------------------------------------------------------

                 let coupon_name = $("#used_coupon").val().toLowerCase();
                    

                    let coupon = parseFloat($("#coupon_amount").val()) || 0;

                    $.ajax({
                        type: "POST",
                        url: "uplaceorder.php",
                        data: {
                            ajax: "placeorder",
                            user_id: user_id,
                            cart_items: JSON.stringify(cart_items),
                            coupon: coupon, coupon_name: coupon_name
                        },
                        dataType: "json",
                        success: function (response) {
                            if (response.status === "success") {
                                alert("Order Placed Successfully");
                                window.location.href = "ua.php?";
                            }
                            else {
                                alert(response.message);
                            }
                        }
                    });

                }

            });


            //------------------Remove-------------------//
            $(document).on("click", ".remove-btn", function () {
                let $row = $(this).closest("tr");
                let id = $(this).data("id");
                let product_name = $row.find(".product_name").text();

                if (confirm("Are you sure you want to remove this item?")) {
                    $.ajax({
                        type: "POST",
                        url: "uhome0.php",
                        data: { ajax: "remove", id: id },
                        dataType: "json",
                        success: function (response) {
                            if (response.success) {
                                alert("Product (" + product_name + ") removed successfully!");
                                $row.remove();
                                window.location.reload();
                            } else {
                                alert("Failed to remove item");
                            }
                        },
                        error: function () {
                            alert("AJAX request failed");
                        }
                    });
                }
            });

        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>