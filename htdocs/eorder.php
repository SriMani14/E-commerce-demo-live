<?php
session_start();

require_once __DIR__ . '/db.php';

$conn = db_connect();
if ($conn->connect_error)
    die("Connection failed: " . $conn->connect_error);


//FETCH ALL ORDERS 

if (isset($_GET['ajax']) && $_GET['ajax'] === "status") {
    $status = $_GET['status'] ?? '';
    $order_id = $_GET['order_id'] ?? '';
    $user = $_GET['user'] ?? '';
    $page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
    $per_page = 5; 

    $param = [];
    $type = '';
    $where = [];

    if ($status !== '') {
        $where[] = "status=?";
        $type .= "s";
        $param[] = $status;
    }

    if ($order_id !== "") {
        $where[] = "order_id=?";
        $type .= "i";
        $param[] = $order_id;
    }

    if ($user !== "") {
        if (is_numeric($user)) {
            $where[] = "(user_id = ? OR user_id IN (SELECT user_id FROM euser_details WHERE user_name LIKE ?))";
            $type .= "is";
            $param[] = intval($user);
            $param[] = "%$user%";
        } else {
            $where[] = "user_id IN (SELECT user_id FROM euser_details WHERE user_name LIKE ?)";
            $type .= "s";
            $param[] = "%$user%";
        }
    }

    //  pagination
    $count_sql = "SELECT COUNT(DISTINCT order_id) as total FROM euser_order";
    if ($where) $count_sql .= " WHERE " . implode(" AND ", $where);
    $stmt = $conn->prepare($count_sql);
    if ($param) $stmt->bind_param($type, ...$param);
    $stmt->execute();
    $total_orders = $stmt->get_result()->fetch_assoc()['total'];
    $total_pages = ceil($total_orders / $per_page);
    $offset = ($page - 1) * $per_page;

    
    $sql = "SELECT * FROM euser_order";
    if ($where) $sql .= " WHERE " . implode(" AND ", $where);
    $sql .= " GROUP BY order_id, id ORDER BY order_id DESC LIMIT $offset, $per_page"; // DESC order
    $stmt = $conn->prepare($sql);
    if ($param) $stmt->bind_param($type, ...$param);
    $stmt->execute();
    $res = $stmt->get_result();

    $orders = [];
    while ($row = $res->fetch_assoc()) {
        $oid = $row['order_id'];
        if (!isset($orders[$oid])) {
            $stm_summary = $conn->prepare("SELECT final_price FROM eorder_summary WHERE order_id=?");
            $stm_summary->bind_param("i", $oid);
            $stm_summary->execute();
            $summary_result = $stm_summary->get_result()->fetch_assoc();
            $final_price = $summary_result['final_price'] ?? 0;

            $orders[$oid] = [
                'final_price' => $final_price,
                'items' => []
            ];
        }
        $orders[$oid]['items'][] = $row;
    }

    echo json_encode([
        "orders" => $orders,
        "total_pages" => $total_pages,
        "current_page" => $page
    ]);
    exit;
}

//  FETCH ONE ORDER FOR MODAL 
if (isset($_GET['ajax']) && $_GET['ajax'] === "form" && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $conn->prepare("SELECT * FROM euser_order WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $order = $stmt->get_result()->fetch_assoc();

    if ($order) {
        $st = $conn->prepare("SELECT final_price FROM eorder_summary WHERE order_id=?");
        $st->bind_param("i", $order['order_id']);
        $st->execute();
        $summary = $st->get_result()->fetch_assoc();
        $final_price = $summary['final_price'] ?? 0;
        ?>
        <form id="updateForm">
            <p><b>Id:</b> <?= $order['id'] ?></p>
            <p><b>Order Id:</b> <?= $order['order_id'] ?></p>
            <p><b>User Id:</b> <?= $order['user_id'] ?></p>
            <p><b>Product:</b> <?= $order['product_name'] ?></p>
            <img src="<?= $order['product_image'] ?>" width="100"><br>
            <p><b>Quantity:</b> <?= $order['quantity'] ?></p>

            <label>Status:</label>
            <select id="status">
                <option value="pending" <?= $order['status'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                <option value="delivered" <?= $order['status'] == 'delivered' ? 'selected' : '' ?>>Delivered</option>
                <option value="rejected" <?= $order['status'] == 'rejected' ? 'selected' : '' ?>>Rejected</option>
            </select>

            <p><b>Final Price:</b> <?= $final_price ?></p>

            <input type="hidden" id="id" value="<?= $order['id'] ?>">
            <button type="button" id="submit">Update Status</button>
        </form>

        <script>
            $("#submit").click(function () {
                $.post("", { ajax: "update", id: $("#id").val(), status: $("#status").val() }, function (res) {
                    let r = JSON.parse(res);
                    alert(r.message);
                    if (r.success) {
                        $("#updateModal").hide();
                        loadOrders();
                    }
                });
            });
        </script>
        <?php
    } else {
        echo "<p>Order not found.</p>";
    }
    exit;
}

//  UPDATE ORDER STATUS 
if (isset($_POST['ajax']) && $_POST['ajax'] === "update") {
    $id = intval($_POST['id']);
    $status = $_POST['status'];
    $stmt = $conn->prepare("UPDATE euser_order SET status=? WHERE id=?");
    $stmt->bind_param("si", $status, $id);
    $ok = $stmt->execute();
    echo json_encode([
        "success" => $ok,
        "message" => $ok ? "Updated Successfully" : "Update Failed"
    ]);
    exit;
}

//  GET ADDRESS INFO FOR EACH ORDER 
if (isset($_GET['ajax']) && $_GET['ajax'] === "address" && isset($_GET['oid'])) {
    $order_id = intval($_GET["oid"]);
    $stmt = $conn->prepare("SELECT * FROM eadmin_order WHERE id=?");
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $order = $stmt->get_result()->fetch_assoc();
    if (!$order) { echo json_encode(["success" => false]); exit; }
    $user_id = $order['user_id'];
    $stmt2 = $conn->prepare("SELECT user_name FROM euser_details WHERE user_id=?");
    $stmt2->bind_param("i", $user_id);
    $stmt2->execute();
    $user = $stmt2->get_result()->fetch_assoc();
    echo json_encode([
        "success" => true,
        "user_name" => $user['user_name'] ?? "N/A",
        "email" => $order['email'],
        "address" => $order['billing_address'],
        "city" => $order['city'],
        "state" => $order['state'],
        "postal" => $order['postal_code'],
        "country" => $order['country'],
        "phone" => $order['phone'],
        "created" => $order['created_at']
    ]);
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Orders</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="eorder.css">
</head>
<body>
    <?php include("nav.php") ?>

    <div id="table">
        <h2 id="h2">All Orders</h2>
        <br>
        <div id="filters">
            <label>Status Filter:</label>
            <select id="statusfilter">
                <option value="">--All--</option>
                <option value="pending">Pending</option>
                <option value="delivered">Delivered</option>
                <option value="rejected">Rejected</option>
            </select>

            <label>Search Order Id </label>
            <input type="text" id="order_id">

            <label>Search User Id or User name</label>
            <input type="text" id="user">
        </div>

        <div id="cointainer"></div>

        <div id="updateModal">
            <span id="closeModal">&times;</span>
            <div id="modalContent"></div>
        </div>
    </div>

<script>
$(document).ready(function () {
    loadOrders(); 
    $("#statusfilter, #order_id, #user").on("change keyup", function () {
        loadOrders();
    });
});

function loadOrders(page = 1) {
    let status = $("#statusfilter").val();
    let order_id = $("#order_id").val();
    let user = $("#user").val();

    $.get("", { ajax: "status", status: status, order_id: order_id, user: user, page: page }, function (res) {
        let data = JSON.parse(res);
        let orders = data.orders;
        let total_pages = data.total_pages;
        let current_page = data.current_page;

        $("#cointainer").html("");
        $("#pagination").remove();

        if (Object.keys(orders).length === 0) {
            $("#cointainer").html('<div class="no-data">Data not found</div>');
            return;
        }

        Object.keys(orders).forEach(function (oid) {
            let order = orders[oid];
            let items = order.items;

            let html = `<div class="order-block" data-oid="${oid}">
                <h3>Order ID: ${oid} | User ID: ${items[0].user_id}</h3>
                <h5>Order Date: ${items[0].order_date.split(" ")[0]}</h5>
                <table>
                    <tr>
                        <th>ID</th><th>Product</th><th>Qty</th><th>Price</th>
                        <th>Discount</th><th>Image</th><th>Total</th>
                        <th>Status</th><th>Action</th>
                    </tr>`;

            items.forEach(function (it) {
                html += `<tr>
                    <td>${it.id}</td>
                    <td>${it.product_name}</td>
                    <td>${it.quantity}</td>
                    <td>${it.price}</td>
                    <td>${it.discount}</td>
                    <td><img src="${it.product_image}"></td>
                    <td>${it.total_price}</td>
                    <td><span class="status-badge status-${it.status}">${it.status}</span></td>
                    <td><a href="#" class="updateorder" data-id="${it.id}">Update</a></td>
                </tr>`;
            });

            html += `</table>
                <p class="final-price"><b>Final Price:</b> ${order.final_price}</p>
                <div class="address-container">Loading address...</div>
            </div><hr>`;

            $("#cointainer").append(html);

            // Fetch address
            $.get("", { ajax: "address", oid: oid }, function (res) {
                if (res.success) {
                    let addrHtml = `
                        <p><b>User Name:</b> ${res.user_name}</p>
                        <p><b>Email:</b> ${res.email}</p>
                        <p><b>Address:</b> ${res.address}</p>
                        <p><b>City:</b> ${res.city}</p>
                        <p><b>State:</b> ${res.state}</p>
                        <p><b>Postal Code:</b> ${res.postal}</p>
                        <p><b>Country:</b> ${res.country}</p>
                        <p><b>Phone:</b> ${res.phone}</p>
                        <p><b>Order Date:</b> ${res.created}</p>`;
                    $(`.order-block[data-oid='${oid}'] .address-container`).html(addrHtml);
                }
            }, "json");
        });

        // Pagination buttons
        let pagHtml = `<div id="pagination" style="text-align:center;margin-top:10px;">`;
        if (current_page > 1) pagHtml += `<button onclick="loadOrders(${current_page - 1})">Prev</button>`;
        for (let i = 1; i <= total_pages; i++) {
            if (i === current_page) pagHtml += `<button class="current-page" disabled>${i}</button>`;
            else pagHtml += `<button onclick="loadOrders(${i})">${i}</button>`;
        }
        if (current_page < total_pages) pagHtml += `<button onclick="loadOrders(${current_page + 1})">Next</button>`;
        pagHtml += `</div>`;
        $("#cointainer").after(pagHtml);
    });
}

// Modal for updating order
$(document).on("click", ".updateorder", function (e) {
    e.preventDefault();
    let id = $(this).data("id");
    $("#modalContent").html("Loading...");
    $("#updateModal").show();
    $("#modalContent").load("?ajax=form&id=" + id);
});

$("#closeModal").click(function () {
    $("#updateModal").hide();
    $("#modalContent").html("");
});
</script>

</body>
</html>
