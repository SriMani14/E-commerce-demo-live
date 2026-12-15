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

if(isset($_POST['ajax']) && $_POST['ajax']=='user')
{
    $user_id = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;
    $status = "delivered";

    
    $stmt = $conn->prepare("
        SELECT *,
        (SELECT SUM(total_price) FROM euser_order WHERE user_id=? AND status=?) AS total_purchase
        FROM euser_order
        WHERE user_id=? AND status=?
        ORDER BY order_id DESC
    ");
    $stmt->bind_param("isis", $user_id, $status, $user_id, $status);
    $stmt->execute();
    $result = $stmt->get_result();
    $orders = $result->fetch_all(MYSQLI_ASSOC);

    if(empty($orders)){
        echo json_encode(["success"=>false, "msg"=>"No delivered orders for user_id $user_id"]);
        exit;
    }

    echo json_encode(["success"=>true, "details"=>$orders]);
    exit;
}
?>
<html>
<head>
    <title>User Order Details</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
    
        #table table {
            width: 80%;
            border-collapse: collapse;
            margin-top: 20px;
            font-family: Arial, sans-serif;
            margin-left: 230px;
        }
        #table th {
            background-color: #4CAF50;
            color: white;
            padding: 10px;
            text-align: left;
            border: 1px solid #ddd;
        }
        #table td {
            padding: 10px;
            border: 1px solid #ddd;
        }
        #table tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        #table tr:hover {
            background-color: #ddd;
        }
        #table img {
            display: block;
            height: auto;
            border-radius: 4px;
        }
        #table td[colspan="6"] {
            text-align: center;
            font-weight: bold;
            color: #555;
            padding: 20px;
        }
        #table .total-row td {
            font-weight: bold;
            background-color: #e0f7fa;
        }
        
        a.back-btn {
    display: inline-block;
    margin-left: 230px;   
    margin-top: 20px;
    padding: 10px 20px;
    background-color: #4CAF50;  
    color: white;
    text-decoration: none;
    font-weight: bold;
    border-radius: 5px;
    transition: background-color 0.3s;
}

a.back-btn:hover {
    background-color: #45a049;  
}
a.show-btn {
    padding: 5px 10px;
    background-color: #2196F3;
    color: white;
    text-decoration: none;
    border-radius: 4px;
    font-size: 14px;
    transition: background-color 0.3s;
}

a.show-btn:hover {
    background-color: #0b7dda;
}


    </style>
</head>
<body>
    <?php include("nav.php"); ?>
    <a href="eorderc.php" class="back-btn">Back</a>
    <div id="table"></div>

<script>
$(document).ready(function () {
    let params = new URLSearchParams(window.location.search);
    let user_id = params.get('user_id') || '';
    let show = $("#table");

    $.ajax({
        type: "POST",
        url: window.location.href,
        data: { ajax:"user", user_id:user_id },
        dataType: "json",
        success: function(response){
            let table = `<table>
                <tr>
                    <th>Order_id</th>
                    <th>Product Name</th>
                    <th>Product Image</th>
                    <th>Total Price</th>
                    <th>Status</th>
                    <th>Order Date</th>
                    <th>Details</th>
                </tr>`;

            if(response.success && response.details.length > 0){
                let totalPurchase = response.details[0].total_purchase; 
                response.details.forEach(row => {
                    table += `<tr>
                        <td id="order_id">${row.order_id}</td>
                        <td>${row.product_name}</td>
                        <td><img src="${row.product_image}" width="60"></td>
                        <td>${row.total_price}</td>
                        <td>${row.status}</td>
                        <td>${row.order_date}</td>
                        <td><a class="show-btn" href="eordere.php?order_id=${row.order_id }&user_id=${row.user_id}">Show</a></td>
                    </tr>`;
                });

                // Total Purchase row
                table += `<tr class="total-row">
                    <td colspan="4" style="text-align:right;">Total Purchase Price:</td>
                    <td colspan="3">${totalPurchase}</td>
                </tr>`;
            } else {
                table += `<tr><td colspan="7">No delivered orders found for user_id ${user_id}</td></tr>`;
            }

            table += `</table>`;
            show.html(table);
        }
    });
});
</script>
</body>
</html>
