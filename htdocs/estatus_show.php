<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}


require_once __DIR__ . '/db.php';

$conn = db_connect();
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$product_id = $_GET["product_id"] ?? 0;


$stmt = $conn->prepare("SELECT * FROM eadmin WHERE product_id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

$sale_quantity = $row['sales_quantity'];
$product_price = $row['pprice'];
$discount_percent = $row['pdiscount'];


$total_sale_price = $sale_quantity * $product_price;
$total_discount_amount = ($discount_percent / 100) * $total_sale_price;
$ans_price = $total_sale_price - $total_discount_amount;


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
            margin-left: 240px;
            padding: 20px;
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        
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

            transform: translateY(0);
            
        }

        
        .status {
            font-weight: 600;
            padding: 6px 12px;
            border-radius: 4px;
            text-transform: capitalize;
        }



        .stock-col {
            background: #fff7cc !important;
            color: #7a6400;
            font-weight: 600;
                text-align: center;                     

        }


        .sales-col {
            background: #d4f8d4 !important;
            color: #0a7b15;
            font-weight: 600;
                text-align: center;                     

        }


        .bill-card {
            background: #ffffff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.10);
            font-family: 'Segoe UI', sans-serif;
            width: 100%;

        }

        .bill-title {
            font-size: 22px;
            font-weight: bold;
            text-align: center;
            padding-bottom: 10px;
            margin-bottom: 15px;
            border-bottom: 2px solid #e0e0e0;
        }

        .bill-row {
            display: flex;
            justify-content: space-between;
            padding: 6px 0;
            font-size: 16px;
        }

        .bill-row strong {
            font-weight: 600;
        }

        .bill-total {
            margin-top: 15px;
            padding-top: 12px;
            border-top: 2px solid #ccc;
            font-size: 18px;
            font-weight: bold;
            color: green;
            display: flex;
            justify-content: space-between;
        }

        .back-btn {
            display: block;
            text-align: center;
            margin-top: 20px;
            background: #007bff;
            color: white;
            padding: 10px 15px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.2s;
        }

        .back-btn:hover {
            background: #0056b3;
            transform: translateY(-2px);
        }
        .totalstock-col {
    background-color: #d1f7ff !important; 
    color: #004466;                        
    font-weight: 600;
    text-align: center;                     
    padding: 6px 10px;                      
}
.dates {
    background-color: #ccd8ffff !important;
    color: #003344;
    font-weight: 600;
    text-align: center;
    padding: 6px 10px;
}

    </style>
</head>

<body>

    <?php include("nav.php") ?>
    <div id="content">
        
        <div class="table-container">

            <h2>Product_id #<?= htmlspecialchars($product_id) ?></h2>
            <table>
                <tr>
                    <th>Product Name</th>
                    <th>Product Image</th>
                    <th>Category</th>
                    <th>Sub-Category</th>
                    <th>Brand</th>
                    <th>Price</th>
                    <th>Discount %</th>
                    <th>Total Quantity</th>
                    <th>Remaing-Stock</th>
                    <th>Saled Quantity</th>

                    <th>Upload_Date </th>


                </tr>
                <?php if ($row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['pname']) ?></td>
                        <td><img src="uploads/<?= htmlspecialchars($row['image']) ?>" alt=""></td>
                        <td><?= htmlspecialchars($row['category']) ?></td>
                        <td><?= htmlspecialchars($row['subcategory']) ?></td>
                        <td><?= htmlspecialchars($row['pbrand']) ?></td>
                        <td><?= htmlspecialchars($row['pprice']) ?></td>
                        <td> <?= htmlspecialchars($row['pdiscount']) ?> %</td>
                        <td class="totalstock-col"><?= htmlspecialchars($row['quantity'])+$row['sales_quantity'] ?></td>
                        <td class="stock-col"><?= htmlspecialchars($row['quantity']) ?></td>
                        <td class="sales-col"><?= htmlspecialchars($row['sales_quantity']) ?></td>

                        <td class="dates"><?= htmlspecialchars($row['pdate']) ?></td>

                    </tr>
                </table>



                <div class="bill-card">
                    <div class="bill-title">Product Summary</div>

                    <div class="bill-row">
                        <span>Stock Quantity:</span>
                        <strong><?= htmlspecialchars($row['quantity']) ?></strong>
                    </div>

                    <div class="bill-row">
                        <span>Sales Quantity:</span>
                        <strong><?= htmlspecialchars($row['sales_quantity']) ?></strong>
                    </div>

                    <div class="bill-row">
                        <span>Price Per Unit:</span>
                        <strong>₹<?= htmlspecialchars($row['pprice']) ?></strong>
                    </div>

                    <div class="bill-row">
                        <span>Total Sale Price:</span>
                        <strong>₹<?= htmlspecialchars($total_sale_price) ?></strong>
                    </div>

                    <div class="bill-row">
                        <span>Discount (<?= htmlspecialchars($row['pdiscount']) ?>%):</span>
                        <strong>- ₹<?= htmlspecialchars($total_discount_amount) ?></strong>
                    </div>

                    <div class="bill-total">
                        <span>Total Amount:</span>
                        <span>₹<?= htmlspecialchars($ans_price) ?></span>
                    </div>
                    <?php

                    $pro_id = isset($_GET['product_id']) ? trim($_GET['product_id']) : '';
                    $category = isset($_GET['category']) ? trim($_GET['category']) : '';
                    $subcategory = isset($_GET['subcategory']) ? trim($_GET['subcategory']) : '';
                    $search = isset($_GET['search']) ? trim($_GET['search']) : '';
                    $page=isset($_GET['page']) ? trim($_GET['page']) : 1;

                    ?>

                    <a href="estatus.php?product_id=<?= $pro_id ?>&page=<?=$page?>&category=<?= $category ?>&subcategory=<?= $subcategory ?>&search=<?= $search ?>"
                        class="back-btn">Back</a>
                </div>
            <?php endif; ?>


        </div>


    </div>

</body>

</html>