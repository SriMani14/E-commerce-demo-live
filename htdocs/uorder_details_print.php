<?php
session_start();

// Database connection
require_once __DIR__ . '/db.php';

$conn = db_connect();
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$order_id = $_GET["order_id"] ?? 0;

// Fetch order items
$stmt = $conn->prepare("SELECT product_name, product_image, quantity, price, discount_price, total_price, status FROM euser_order WHERE order_id=?  AND status != 'rejected' " );
$stmt->bind_param("i", $order_id);
$stmt->execute();
$result = $stmt->get_result();

// Fetch order summary
$stmt2 = $conn->prepare("SELECT total_price, total_discount,coupon_amount ,final_price, order_date, price_status FROM eorder_summary WHERE order_id=?");
$stmt2->bind_param("i", $order_id);
$stmt2->execute();
$result2 = $stmt2->get_result();
$summary = $result2->fetch_assoc();

// Fetch customer details
$stmt3 = $conn->prepare("SELECT email, billing_address, city, state, postal_code, country, phone FROM eadmin_order WHERE id = ?");
$stmt3->bind_param("i", $order_id);
$stmt3->execute();
$result3 = $stmt3->get_result();
$customer = $result3->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Order Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #f4f5fa;
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
        }

        #content {
            margin-left: 100px;
            padding: 20px;
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        /* Left Table Section */
        .table-container {
            flex: 2;
            min-width: 600px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
        }

        th,
        td {
            padding: 12px 15px;
            text-align: left;
        }

        th {
            background: #f0f0f0;
            font-weight: 600;
        }

        table img {
            width: 80px;
            height: 80px;
            object-fit: contain;
            border-radius: 5px;
        }

        table tr:hover {
            background: #f9f9f9;
        }

        /* Right Sidebar Cards */
        .right-cards {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 20px;
            min-width: 280px;
        }

        .card {
            background: #fff;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
        }

        .card strong {
            display: block;
            font-size: 18px;
            margin-bottom: 10px;
            color: #333;
        }

        .card div {
            margin: 5px 0;
            font-size: 15px;
        }

        .card .final-price {
            font-size: 20px;
            font-weight: bold;
            color: green;
        }


        .order-summary-below {
            max-width: 1000px;
            margin: 0 auto 30px;
            padding: 20px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
            text-align: right;
        }

        .order-summary-below div {
            margin: 5px 0;
            font-size: 16px;
        }

        .order-summary-below .final-price {
            font-size: 22px;
            font-weight: bold;
            color: green;
        }

        /* Responsive */
        @media (max-width: 992px) {
            #content {
                flex-direction: column;
                margin-left: 0;
            }

            .table-container,
            .right-cards {
                width: 100%;
            }

            .order-summary-below {
                text-align: left;
            }
        }

        .payment-details div.payment-status {
            font-weight: 600;

            color: #ff5722;
            font-size: 16px;
            margin-bottom: 10px;
        }

        .payment-details div.payment-status.paid {
            color: green;
        }

        .payment-details div.payment-status.pending {
            color: red;
        }

        .payment-details div.payment-status.failed {
            color: darkred;
        }

        #back {
            padding: 5px 5px;
            background-color: blue;
            color: white;
        }

        #back {
            display: inline-block;
            padding: 10px 20px;
            background-color: #007bff;

            color: #fff;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
            text-align: center;
            transition: background-color 0.3s, transform 0.2s;
            cursor: pointer;
        }

        #back:hover {
            background-color: #0056b3;

            transform: translateY(-2px);

        }

        #back:active {
            background-color: #004085;
            Even darker on click transform: translateY(0);
            Reset lift on click
        }

        .status {
            font-weight: 600;
            padding: 6px 12px;
            border-radius: 4px;
            text-transform: capitalize;
        }

        .status.pending {
            background: #fff3cd;
            color: #b88600;
        }

        .status.approved,
        .status.completed,
        .status.delivered {
            background: #d4edda;
            color: #155724;
        }

        .status.cancelled,
        .status.rejected,
        .status.failed {
            background: #f8d7da;
            color: #721c24;
        }

        .status.shipped {
            background: #cce5ff;
            color: #004085;
        }
    </style>
</head>

<body>
    <?php include("unav.php") ?>
    <div id="content">
        <div class="table-container">
            <h2>Order #<?= htmlspecialchars($order_id) ?></h2>
            <table>
                <tr>
                    <th>Product Image</th>
                    <th>Product Name</th>
                    <th>Quantity</th>
                    <th>Price/Qty</th>
                    <th>Discount Price</th>
                    <th>Total Price</th>
                    <th>Status</th>
                </tr>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><img src="<?= htmlspecialchars($row['product_image']) ?>" alt=""></td>
                        <td><?= htmlspecialchars($row['product_name']) ?></td>
                        <td><?= htmlspecialchars($row['quantity']) ?></td>
                        <td><?= htmlspecialchars($row['price']) ?></td>
                        <td><?= htmlspecialchars($row['discount_price']) ?></td>
                        <td><?= htmlspecialchars($row['total_price']) ?></td>
                        <td class="status <?= strtolower($row['status']) ?>">
                            <?= htmlspecialchars($row['status']) ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </table>

            <?php if ($summary): ?>
                <div class="order-summary-below">
                    <strong>Order Summary</strong>
                    <div>Order Date : <?= htmlspecialchars($summary['order_date']) ?></div>
                    <div>Total Price : <?= htmlspecialchars($summary['total_price']) ?></div>
                    <div>Discount Price : - <?= htmlspecialchars($summary['total_discount']) ?></div>
                    <div>Coupon Discound : - <?= htmlspecialchars($summary['coupon_amount']) ?>.00</div>
                    <div class="final-price">
                        <p>-------</p>Final Price: <?= htmlspecialchars($summary['final_price']) ?>
                    </div>
                </div>
            <?php endif; ?>
            <a href="uorder_details.php" id="back">Back</a>
            <button id="export-btn" class="btn btn-success mt-2" style="  margin-bottom: 11px;">Export Details</button>

        </div>

        <div class="right-cards">
            <?php if ($customer): ?>
                <div class="card">
                    <strong>Customer Details</strong>
                    <div>Phone: <?= htmlspecialchars($customer['phone']) ?></div>
                    <div>Email: <?= htmlspecialchars($customer['email']) ?></div>
                </div>

                <div class="card">
                    <strong>Billing Address</strong>
                    <div>Street: <?= htmlspecialchars($customer['billing_address']) ?></div>
                    <div>City: <?= htmlspecialchars($customer['city']) ?></div>
                    <div>State: <?= htmlspecialchars($customer['state']) ?></div>
                    <div>Postal Code: <?= htmlspecialchars($customer['postal_code']) ?></div>
                    <div>Country: <?= htmlspecialchars($customer['country']) ?></div>
                </div>
            <?php endif; ?>

            <?php if ($summary): ?>
                <div class="card">
                    <div class="payment-details">
                        <strong>Payment Details</strong>
                        <div class="payment-status <?= strtolower($summary['price_status']) ?>">
                            Payment Status: <?= htmlspecialchars($summary['price_status']) ?>
                        </div>
                        <div class="final-price">Final Price: <?= htmlspecialchars($summary['final_price']) ?></div>
                    </div>

                </div>
            <?php endif; ?>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function () {
            $('#export-btn').on('click', function () {
                var orderId = <?= json_encode($order_id) ?>;
                window.location.href = 'export2.php?order_id=' + orderId;
            });
        });
    </script>
</body>

</html>