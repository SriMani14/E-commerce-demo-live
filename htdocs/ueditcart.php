<head>
    <title>Edit Cart</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f5fa;
            margin: 0;
            padding: 20px;
        }

        form {
            background-color: #fff;
            padding: 20px;
            max-width: 500px;
            margin: 40px auto;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: 600;
            color: #333;
        }

        span {
            display: block;
            margin-top: 5px;
            padding: 5px 10px;
            background-color: #f0f0f0;
            border-radius: 5px;
        }

        input[type="number"] {
            width: 100%;
            padding: 8px 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }

        img {
            display: block;
            max-width: 150px;
            margin-top: 10px;
            border-radius: 5px;
        }

        input[type="submit"] {
            margin-top: 20px;
            width: 100%;
            padding: 10px 0;
            background-color: #0d6efd;
            color: #fff;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s;
        }

        input[type="submit"]:hover {
            background-color: #0056b3;
        }

        a.back-link {
            display: inline-block;
            padding: 8px 18px;
            background-color: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            transition: 0.3s;
            margin: 10px 0;
        }

        a.back-link:hover {
            background-color: #217dbb;
        }
    </style>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

</head>

<body>
    <?php include("uhome0.php") ?>

    <form>
        <?php while ($row = $edit->fetch_assoc()): ?>
            <a href="ucard.php?user_id=<?= $row['user_id'] ?>" class="back-link">Back</a>
            <input type="hidden" value="<?= $row['id'] ?>" id="id">
            <label>User Id</label>
            <span id="user_id"><?= htmlspecialchars($row['user_id']) ?></span>
            <label>Product Id</label>
            <span id="product_id"><?= htmlspecialchars($row['product_id']) ?></span>
            <label>Product Name</label>
            <span><?= htmlspecialchars($row['product_name']) ?></span>
            <label>Product Image</label>
            <img src="<?= htmlspecialchars($row['product_image']) ?>">
            <label>Quentity</label>
            <input type="number" value="<?= $row['quantity'] ?>" id="quantity" min="1">
            <label>Price</label>
            <span id="price"><?= htmlspecialchars($row['price']) ?></span>
            <label>Discount</label>
            <span id="discount"><?= htmlspecialchars($row['discount']) ?></span>
            <label>Discount Price</label>
            <span id="discount_price"><?= htmlspecialchars($row['discount_price']) ?></span>
            <label>Total Price</label>
            <span id="total_price"><?= htmlspecialchars($row['total_price']) ?></span>
            <input type="submit" value="Save">
        <?php endwhile; ?>
    </form>


    <script>$(document).ready(function () {

    $("input[type='submit']").on("click", function (e) {
        e.preventDefault();
        let user_id = parseInt(document.getElementById("user_id").innerText);
        let id = parseInt(document.getElementById("id").value);
        let quantity = parseInt(document.getElementById("quantity").value);
        let discount_price = parseFloat(document.getElementById("discount_price").innerText);
        let total_price = parseFloat(document.getElementById("total_price").innerText);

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
                    alert("Product Updated Successfully");
                    window.location.href = "ucard.php?user_id=" + user_id;
                } else if (response.message) {
                    alert(response.message);
                }
            }
        });
    });

    function updatequantity() {
        let product_id = parseInt(document.getElementById("product_id").innerText);
        let quantity = parseInt(document.getElementById("quantity").value);

        let price = parseFloat(document.getElementById("price").innerText);
        let discount = parseFloat(document.getElementById("discount").innerText);

        let discountedPrice = price - (price * discount / 100);
        let total_price = Math.ceil(discountedPrice * quantity);
        let discount_price = (price * quantity) - total_price;

        document.getElementById("total_price").innerText = total_price;
        document.getElementById("discount_price").innerText = discount_price;

        
        $.ajax({
            type: "POST",
            url: "uhome0.php",
            data: { ajax: "qnt", quantity: quantity, product_id: product_id },
            dataType: "json",
            success: function (response) {
                if (response.total !== undefined) {
                    document.getElementById("quantity").value = response.total;
                }
                if (response.message && !$("#quantity").data("alerted")) {
                    alert(response.message);
                    $("#quantity").data("alerted", true); 
                }
            }
        });
    }

    $("#quantity").on("input", function () {
        $(this).data("alerted", false); 
        updatequantity();
    });

});

    </script>



</body>