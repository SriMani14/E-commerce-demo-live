<?php

session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

// Database connection
require_once __DIR__ . '/db.php';

$conn = db_connect();
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}



$st1 = $conn->prepare("
    SELECT COUNT(user_name) AS total_users
    FROM euser_details
    WHERE MONTH(created_at) = MONTH(CURRENT_DATE())
      AND YEAR(created_at) = YEAR(CURRENT_DATE())
");

$st1->execute();
$result1 = $st1->get_result();
$row1 = $result1->fetch_assoc();
$current_month_users = $row1['total_users'];

$st2 = $conn->prepare("SELECT COUNT(user_name) AS old_users FROM euser_details");
$st2->execute();
$result2 = $st2->get_result();
$row2 = $result2->fetch_assoc();
$user = $row2['old_users'];
$old_users = $user - $current_month_users;


$st3 = $conn->prepare("SELECT COUNT(pname) AS total_products FROM eadmin");
$st3->execute();
$result3 = $st3->get_result();
$row3 = $result3->fetch_assoc();
$total_products = $row3['total_products'];


$st4 = $conn->prepare("SELECT COUNT(status) AS del_status FROM euser_order where status = 'delivered'");
$st4->execute();
$result4 = $st4->get_result();
$row4 = $result4->fetch_assoc();
$delivered_status = $row4['del_status'];


$st5 = $conn->prepare("SELECT COUNT(status) AS pen_status FROM euser_order where status = 'pending'");
$st5->execute();
$result5 = $st5->get_result();
$row5 = $result5->fetch_assoc();
$pending_status = $row5['pen_status'];


$st6 = $conn->prepare("SELECT COUNT(status) AS rej_status FROM euser_order where status = 'rejected'");
$st6->execute();
$result6 = $st6->get_result();
$row6 = $result6->fetch_assoc();
$rejected_status = $row6['rej_status'];



$st7 = $conn->prepare("SELECT final_price FROM eorder_summary where price_status = 'Paid'");
$st7->execute();
$result7 = $st7->get_result();


while ($val = $result7->fetch_assoc()) {

    $total_amount += $val["final_price"];
}
$formatted_amount = "₹ " . number_format($total_amount);


$st8 = $conn->prepare("SELECT final_price FROM eorder_summary where price_status = 'Pending'");
$st8->execute();
$result8 = $st8->get_result();


while ($val = $result8->fetch_assoc()) {

    $total_amount2 += $val["final_price"];
}
$formatted_amount2 = "₹ " . number_format($total_amount2);


?>

<head>
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
        integrity="sha512-kWUjmnE2x8xEvF1VcVbF+3fPh0C6OCBlpJgZsF4h5RkU+Mz0o2p8l8BdRvBqZKf4H6o6KbI8lX9n3a5Vk6n9Zw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        body {
            background-color: #f4f4f4;
        }

        .move {
            margin-left: 250px;
            margin-top: 20px;
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }

        .card {
            display: flex;
            flex-direction: row;
            justify-content: space-between;
            padding: 12px 15px;
            height: 90px;
            width: 280px;
            border-radius: 12px;
            transition: 0.3s;
            cursor: pointer;
        }

        .card:hover {
            transform: translateY(-4px) scale(1.02);
            box-shadow: 0 8px 18px rgba(0, 0, 0, 0.2);
        }

        .card-details {
            text-align: left;
        }

        .card-title {
            margin: 0;
            font-size: 16px;
            font-weight: bold;
        }

        .card-number {
            font-size: 22px;
            margin: 0;
        }

        .card-icon {
            font-size: 42px;
            opacity: 0.8;
            margin-left: 200px;

        }
    </style>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

</head>

<body>
    <?php include("nav.php") ?>
    <div class="move">

        <!-- New Users -->
        <div class="card bg-primary text-white" id="new_user_card">
            <div class="card-details">
                <h5 class="card-title">New Users</h5>
                <p style="margin:0;">This Month</p>
                <h3 class="card-number"><?= htmlspecialchars($current_month_users) ?></h3>
            </div>
            <i class="bi bi-person-fill-up card-icon"></i>
        </div>

        <!-- Old Users -->
        <div class="card bg-secondary text-white" id="old_user_card">
            <div class="card-details">
                <h5 class="card-title">Old Users</h5>
                <p style="margin:0;">Registered Before</p>
                <h3 class="card-number"><?= $old_users ?></h3>
            </div>
            <i class="bi bi-person-vcard-fill card-icon"></i>
        </div>

        <!-- Total Users -->
        <div class="card bg-light text-dark" id="total_user_card">
            <div class="card-details">
                <h5 class="card-title">Total Users</h5>
                <p style="margin:0;">All Registered</p>
                <h3 class="card-number"><?= $user ?></h3>
            </div>
            <i class="bi bi-people-fill card-icon"></i>
        </div>

        <!-- Total Products -->
        <div class="card bg-info text-dark" id="product_card">
            <div class="card-details">
                <h5 class="card-title">Total Products</h5>
                <p style="margin:0;">In Store</p>
                <h3 class="card-number"><?= $total_products ?></h3>
            </div>
            <i class="bi bi-cart4 card-icon"></i>
        </div>

        <!-- Delivered Orders -->
        <div class="card bg-success text-white" id="do">
            <div class="card-details">
                <h5 class="card-title">Delivered</h5>
                <p style="margin:0;">Completed Orders</p>
                <h3 class="card-number"><?= $delivered_status ?></h3>
            </div>
            <i class="bi bi-cart-check-fill card-icon"></i>
        </div>

        <!-- Pending Orders -->
        <div class="card bg-warning text-dark" id="po">
            <div class="card-details">
                <h5 class="card-title">Pending</h5>
                <p style="margin:0;">Awaiting Delivery</p>
                <h3 class="card-number"><?= $pending_status ?></h3>
            </div>
            <i class="bi bi-cart-dash-fill card-icon"></i>
        </div>

        <!-- Rejected Orders -->
        <div class="card bg-danger text-white" id="ro">
            <div class="card-details">
                <h5 class="card-title">Rejected</h5>
                <p style="margin:0;">Cancelled Orders</p>
                <h3 class="card-number"><?= $rejected_status ?></h3>
            </div>
            <i class="bi bi-cart-x-fill card-icon"></i>
        </div>

        <div class="card bg-light text-dark" id="so">
            <div class="card-details">
                <h5 class="card-title">Stock Details</h5>
                <p style="margin:0;">More Quantity Detials </p>
                <h3 class="card-number"></h3>
            </div>

            <i class="bi bi-suitcase-fill card-icon"></i>
        </div>

        <!-- Total Sales -->
        <div class="card bg-dark text-white">
            <div class="card-details">
                <h5 class="card-title">Total Sales</h5>
                <p style="margin:0;">Completed Payment</p>
                <h3 class="card-number"><?= $formatted_amount ?></h3>
            </div>
            <i class="bi bi-currency-rupee card-icon"></i>
        </div>

    </div>

    <script>
        $(document).ready(function () {
            $("#do").click(function () { window.location.href = "eordera.php?order_filter=delivered"; });
            $("#po").click(function () { window.location.href = "eordera.php?order_filter=pending"; });
            $("#ro").click(function () { window.location.href = "eordera.php?order_filter=rejected"; });
            $("#new_user_card").click(function () { window.location.href = "eorderc.php"; });
            $("#old_user_card").click(function () { window.location.href = "eorderc.php"; });
            $("#total_user_card").click(function () { window.location.href = "eorderc.php"; });
            $("#product_card").click(function () { window.location.href = "product_list.php"; });
            $("#so").click(function () { window.location.href = "estatus.php"; });

        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
        crossorigin="anonymous"></script>

</body>