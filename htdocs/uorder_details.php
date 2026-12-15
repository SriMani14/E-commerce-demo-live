<?php
session_start();


if (!isset($_SESSION['user_id'])) {

    header("Location: u.php");
    exit();
}
require_once __DIR__ . '/db.php';

$conn = db_connect();
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user_id = $_SESSION['user_id'];
if (!isset($_SESSION['order_filters'])) {
    $_SESSION['order_filters'] = [
        'status' => '',
        'search' => '',
        'indate' => '',
        'enddate' => '',
        'page' => 1
    ];
}

// Handle AJAX saving of filters
if (isset($_POST['ajax']) && $_POST['ajax'] === 'save_filters') {
    $_SESSION['order_filters'] = [
        'status' => $_POST['status'] ?? '',
        'search' => $_POST['search'] ?? '',
        'indate' => $_POST['indate'] ?? '',
        'enddate' => $_POST['enddate'] ?? '',
        'page' => $_POST['page'] ?? 1
    ];
    echo json_encode(['success' => true]);
    exit;
}

// Load current filters from session
$filters = $_SESSION['order_filters'];
if (isset($_POST['ajax']) && $_POST['ajax'] === 'cancel_order') {

    header('Content-Type: application/json');

    $conn->begin_transaction();

    $id = (int) $_POST['id'];
    $order_id = (int) $_POST['order_id'];

    /* Fetch order item */
    $s1 = $conn->prepare("
        SELECT product_id, quantity, price, discount_price
        FROM euser_order WHERE id = ?
    ");
    $s1->bind_param("i", $id);
    $s1->execute();
    $change = $s1->get_result()->fetch_assoc();

    if (!$change) {
        $conn->rollback();
        echo json_encode(["success" => false, "message" => "Invalid order item"]);
        exit;
    }

    $product_id = $change['product_id'];
    $quantity = $change['quantity'];
    $price = $change['price'] * $quantity;
    $discount_price = $change['discount_price'];

    
    $s2 = $conn->prepare("
        SELECT total_items, total_price, total_discount, coupon_id
        FROM eorder_summary WHERE order_id = ?
    ");
    $s2->bind_param("i", $order_id);
    $s2->execute();
    $summary = $s2->get_result()->fetch_assoc();

    $coupon_id = $summary['coupon_id'];
    $es_total_items = $summary['total_items'] - $quantity;
    $es_total_price = $summary['total_price'] - $price;
    $es_total_discount = $summary['total_discount'] - $discount_price;

    
    $s3 = $conn->prepare("
        UPDATE eorder_summary
        SET total_items=?, total_price=?, total_discount=?
        WHERE order_id=?
    ");
    $s3->bind_param("iddi", $es_total_items, $es_total_price, $es_total_discount, $order_id);

    $s4 = $conn->prepare("
        UPDATE euser_order SET status='rejected' WHERE id=?
    ");
    $s4->bind_param("i", $id);

    if (!$s3->execute() || !$s4->execute()) {
        $conn->rollback();
        echo json_encode(["success" => false, "message" => "Update failed"]);
        exit;
    }

    
    $stmt = $conn->prepare("
        SELECT SUM(total_price) AS total
        FROM euser_order
        WHERE order_id=? AND status='pending'
    ");
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $pending_total = $stmt->get_result()->fetch_assoc()['total'] ?? 0;

    
    if ($coupon_id > 0) {

        $cs = $conn->prepare("
            SELECT discount_type, discount_value, min_order_amount
            FROM ecoupons WHERE id=? AND status='active'
        ");
        $cs->bind_param("i", $coupon_id);
        $cs->execute();
        $coupon = $cs->get_result()->fetch_assoc();

        if ($coupon && $pending_total >= $coupon['min_order_amount']) {

            if ($coupon['discount_type'] === 'percentage') {
                $coupon_amount = ($pending_total * $coupon['discount_value']) / 100;
            } else {
                $coupon_amount = $coupon['discount_value'];
            }

            $final_price = $pending_total - $coupon_amount;

        } else {
            $coupon_amount = 0;
            $final_price = $pending_total;
        }

    } else {
        $coupon_amount = 0;
        $final_price = $pending_total;
    }

    
    $stmt = $conn->prepare("
        UPDATE eorder_summary
        SET coupon_amount=?, final_price=?
        WHERE order_id=?
    ");
    $stmt->bind_param("ddi", $coupon_amount, $final_price, $order_id);
    $stmt->execute();

    
    $stmt = $conn->prepare("
        UPDATE eadmin SET quantity = quantity + ?
        WHERE product_id = ?
    ");
    $stmt->bind_param("ii", $quantity, $product_id);
    $stmt->execute();

    $conn->commit();

    echo json_encode(["success" => true, "message" => "Order item cancelled successfully"]);
    exit;
}


?>



<head>
    <title>Order Page</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="uorder_details.css">

</head>

<body>
    <?php include("unav.php") ?>
    <?php include("uhome0.php") ?>

    <div id="div">
        <label>Status</label>
        <button id="pending" <?= $filters['status'] == 'pending' ? 'style="background:#1f78b4;"' : '' ?>>Pending</button>
        <button id="complete" <?= $filters['status'] == 'delivered' ? 'style="background:#27ae60;"' : '' ?>>Complete</button>


        <div id="pen">
            <label>Search Order History </label><br>
            <label>Start Date</label>
            <input type="date" id="indate" value="<?= $filters['indate'] ?>">
            <label>End Date</label>
            <input type="date" id="enddate" value="<?= $filters['enddate'] ?>">
            <input type="submit" id="pending_submit" value="Submit">
            <label>Search Order Id</label>
            <input type="input" id="search" placeholder="Ex:40" value="<?= $filters['search'] ?>">

            <input type="submit" id="pending_clear" value="Clear">

        </div>
    </div>
    <div id="cointainer">

    </div>
    <div id="cointainer2" style="display:none">


    </div>
    <script>
        $(document).ready(function () {

            let status = "<?= $filters['status'] ?>";
            console.log(status);
            let indate = "<?= $filters['indate'] ?>";
            let enddate = "<?= $filters['enddate'] ?>";
            let search = "<?= $filters['search'] ?>";
            let page = <?= $filters['page'] ?>;
            showOrders(status, indate, enddate, search, page);

            function saveFilters(status, indate, enddate, search, page) {
                $.post("", { ajax: "save_filters", status, indate, enddate, search, page }, function (response) {
                    console.log("Filters saved:", response);
                }, "json");
            }


            $("#search").on("keyup", function () {
                let search = $("#search").val() || '';
                let indate = $("#indate").val() || '';
                let enddate = $("#enddate").val() || '';
                showOrders(status, indate, enddate, search);
                saveFilters(status, $("#indate").val(), $("#enddate").val(), $("#search").val() || '', 1);

            })

            $("#pending").on("click", function () {
                status = "pending";
                let search = $("#search").val() || '';
                let indate = $("#indate").val() || '';
                let enddate = $("#enddate").val() || '';

                showOrders(status, indate, enddate, search);
                saveFilters(status, $("#indate").val(), $("#enddate").val(), $("#search").val() || '', 1);
            });

            $("#complete").on("click", function () {
                status = "delivered";
                let search = $("#search").val() || '';
                let indate = $("#indate").val() || '';
                let enddate = $("#enddate").val() || '';
                showOrders(status, indate, enddate, search);
                saveFilters(status, $("#indate").val(), $("#enddate").val(), $("#search").val() || '', 1);
            });

            // Filter by date
            $("#pending_submit").on("click", function () {
                let search = $("#search").val() || '';
                let indate = $("#indate").val() || '';
                let enddate = $("#enddate").val() || '';
                showOrders(status, indate, enddate, search);
                saveFilters(status, indate, enddate, $("#search").val() || '', 1);
            });

            // Clear filter
            $("#pending_clear").on("click", function () {

                $("#indate").val('');
                $("#enddate").val('');
                $("#search").val('');


                status = "";
                indate = "";
                enddate = "";
                search = "";
                page = 1;


                showOrders(status, indate, enddate, search, page);


                saveFilters(status, indate, enddate, search, page);
            });
            $("#cointainer").on("click", ".cancel", function () {
                let id = $(this).val();
                console.log(id);
                let order_id = $(this).data("order-id");
                console.log(order_id);
                if (!confirm("Are you sure you want to cancel this order?")) return;

                $.ajax({
                    type: "POST",
                    url: "",
                    data: { ajax: "cancel_order", id: id, order_id: order_id },
                    dataType: "json",
                    success: function (response) {
                        alert(response.message);
                        window.location.reload();
                        showOrders(status, $("#indate").val(), $("#enddate").val(), $("#search").val(), page);
                    },
                    error: function () {
                        alert("Error cancelling order. Please try again.");
                    }
                });
            });

            function showOrders(statusFilter = "", indate = "", enddate = "", search = "", page = 1) {
                console.log(search);

                $.ajax({
                    type: "GET",
                    url: "uhome0.php",
                    data: { ajax: "status", status: statusFilter, indate: indate, outdate: enddate, search: search, page: page },
                    dataType: "json",
                    success: function (response) {
                        $("#cointainer").html("");

                        if (!response || !response.orders || response.orders.length === 0) {
                            $("#cointainer").html(`
                        <table><tr>
                            <td colspan="10" style="text-align:center;color:red;font-weight:bold;">
                                No orders found.
                            </td>
                        </tr></table>
                    `);
                            $("#paginationContainer").html("");
                            return;
                        }

                        response.orders.forEach(function (order) {
                            let items = order.items;
                            let orderPickedUp = items.some(item => item.status === 'delivered');

                            // Hide cancel button if order status is "delivered"

                            let table = `
                        <h3>Order ID: ${order.order_id} | User ID: ${items[0].user_id}</h3>
                        <h5>Order Date: ${items[0].order_date.split(' ')[0]}</h5>
                        <div class="cp">
                            
                            <a href="uorder_details_print.php?order_id=${order.order_id}" class="order-btn print-btn">Product details</a>
                        </div>
                        <table>
                            <tr>
                                <th>Product Name</th>
                                <th>Product Image</th>
                                <th>Discount %</th>   
                                <th>Quantity</th>
                                <th>Price</th>
                                <th>Total Price</th>
                                <th>Discount Price</th>
                                <th>Total Amount</th>
                                <th>Status</th>
                                <th>Cancel Order</th>
                            </tr>
                             `;
                            items.forEach(function (item) {
                                let total_amount = item.price * item.quantity;
                                let cancelBtn = '';
                                if (orderPickedUp) {
                                    // If ANY item is delivered, no cancel allowed at all
                                    if (item.status === 'delivered') {
                                        cancelBtn = '<span class="status-delivered">Delivered</span>';
                                    } else if (item.status === 'pending') {
                                        cancelBtn = '<span class="status-picked">Order Picked Up</span>';
                                    } else if (item.status === 'rejected') {
                                        cancelBtn = '<span class="status-rejected">Cancelled</span>';
                                    }
                                } else {
                                    // No item delivered yet → allow cancel for pending
                                    if (item.status === 'pending') {
                                        cancelBtn = `<button type="button"
                                                     class="order-btn cancel-btn cancel"
                                                     data-order-id="${order.order_id}"
                                                     value="${item.id}">Cancel Order</button>`;
                                    } else if (item.status === 'rejected') {
                                        cancelBtn = '<span class="status-rejected">Cancelled</span>';
                                    } else {
                                        cancelBtn = '<span class="status-delivered">Delivered</span>';
                                    }
                                }

                                if (item.status != "rejected")
                                    table += `
                                    <tr>
                                        <td>${item.product_name}</td>
                                        <td><img src="${item.product_image}" /></td>
                                        <td>${parseInt(item.discount)} %</td>
                                        <td>${item.quantity}</td>
                                        <td>${item.price} × ${item.quantity}</td>
                                        <td>₹ ${total_amount}</td>
                                        <td>${item.discount_price}</td>
                                        <td>${item.total_price}</td>
                                        <td><span class="status-badge status-${item.status}">${item.status}</span></td>
                                        <td>${cancelBtn}<input type="hidden" value="${order.order_id}" class="order_id_order"></td>
                                    </tr>`
                                        ;

                            });

                            table += `</table>
                        <p class="p">Total price : <span> ₹ ${order.total_price}</span></p>
                        <p class="p">Discount Price : <span> - ₹ ${order.total_discount}</span></p>
                         `;

                            if (order.coupon_amount > 0) {
                                table += `<p class="p">Coupon Discount : <span> - ₹ ${order.coupon_amount}.00</span></p>`;
                            }

                            table += `<h4 class="final-price">Final Amount : <span>₹ ${order.final_price}</span></h4><hr/>`;

                            $("#cointainer").append(table);
                        });

                        // ----- Pagination -----
                        let paginationHTML = "";

                        if (response.current_page > 1) {
                            paginationHTML += `<button class="pageBtn" data-page="${response.current_page - 1}">Prev</button>`;
                        }

                        for (let i = 1; i <= response.total_pages; i++) {
                            paginationHTML += `<button class="pageBtn ${i === response.current_page ? 'active' : ''}" data-page="${i}">${i}</button>`;
                        }

                        if (response.current_page < response.total_pages) {
                            paginationHTML += `<button class="pageBtn" data-page="${response.current_page + 1}">Next</button>`;
                        }

                        if ($("#paginationContainer").length === 0) {
                            $("#cointainer").after('<div id="paginationContainer" style="text-align:center;margin-top:15px;"></div>');
                        }

                        $("#paginationContainer").html(paginationHTML);
                        $(".pageBtn").click(function () {
                            let selectedPage = $(this).data("page");
                            let search = $("#search").val() || '';
                            let indate = $("#indate").val() || '';
                            let enddate = $("#enddate").val() || '';

                            showOrders(statusFilter, indate, enddate, search, selectedPage);
                            saveFilters(statusFilter, indate, enddate, search, selectedPage);  // <-- ADD THIS
                        });

                    },
                    error: function () {
                        $("#cointainer").html("<p style='color:red;'>Error loading orders.</p>");
                    }
                });
            }
        });
    </script>

</body>