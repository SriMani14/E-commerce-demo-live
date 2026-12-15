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

$msg = "";


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajax']) && $_POST['ajax'] === 'addco') {

    $code = trim($_POST['code']);
    $description = trim($_POST['description']);
    $discount_type = $_POST['discount_type'];
    $discount_value = floatval($_POST['discount_value']);
    $min_order_amount = floatval($_POST['min_order_amount']);
    $start_date = $_POST['start_date'];
    $expiry_date = $_POST['expiry_date'];

    
    $max_usage = ($_POST['max_usage'] === "" || !isset($_POST['max_usage'])) ? null : intval($_POST['max_usage']);

    $usedcount = 0;
    $status = $_POST['status'];

    $stmt = $conn->prepare("INSERT INTO ecoupons 
        (code, description, discount_type, discount_value, min_order_amount, 
         start_date, expiry_date, max_usage, used_count, status)
         VALUES (?,?,?,?,?,?,?,?,?,?)");

    $stmt->bind_param(
        "sssddssiis",
        $code,
        $description,
        $discount_type,
        $discount_value,
        $min_order_amount,
        $start_date,
        $expiry_date,
        $max_usage,
        $usedcount,
        $status
    );

    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Coupon added successfully"]);
    } else {
        echo json_encode(["success" => false, "message" => "DB Error: " . $stmt->error]);
    }
    exit;
}

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Add Coupon</title>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <style>
        body {
            font-family: Arial;
            background: #f4f4f4;
            padding: 20px;
        }

        form {
            background: #fff;
            padding: 20px;
            max-width: 500px;
            margin: auto;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        input, select {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        button {
            padding: 10px 20px;
            background: #27ae60;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background: #219150;
        }
        .a{
            margin-left: 220px;
        }
    
a.a {
    display: inline-block;
    padding: 10px 20px;
    background-color: #3498db; 
    color: #fff; 
    text-decoration: none; 
    border-radius: 5px;
    font-weight: bold;
    transition: background-color 0.3s, transform 0.2s;
    margin-top: 20px;
}


a.a:hover {
    background-color: #2980b9; 
    transform: translateY(-2px); 
}


    </style>
</head>

<body>
<?php include("nav.php") ?>
<h2 style="text-align:center;">Add New Coupon</h2>
<a href="ecouponcurd.php" class="a"> Back </a>

<form method="POST" id="couponForm">

    <label>Coupon Code</label>
    <input type="text" name="code" required>

    <label>Description</label>
    <input type="text" name="description">

    <label>Discount Type</label>
    <select name="discount_type" required>
        <option value="percentage">Percentage</option>
        <option value="fixed">Fixed</option>
    </select>

    <label>Discount Value</label>
    <input type="number" step="0.01" name="discount_value" required>

    <label>Minimum Order Amount</label>
    <input type="number" step="0.01" name="min_order_amount" value="0">

    <label>Start Date</label>
    <input type="date" name="start_date" required>

    <label>Expiry Date</label>
    <input type="date" name="expiry_date" required>

    <label>Maximum Usage (leave empty for unlimited)</label>
    <input type="number" name="max_usage">

    <label>Status</label>
    <select name="status" required>
        <option value="active">Active</option>
        <option value="inactive">Inactive</option>
    </select>

    <button type="submit">Add Coupon</button>
</form>

<script>
$(document).ready(function () {
    $("#couponForm").on("submit", function (e) {
        e.preventDefault(); 

        $.ajax({
            type: "POST",
            url: "",
            data: {
                ajax: "addco",
                code: $("input[name='code']").val(),
                description: $("input[name='description']").val(),
                discount_type: $("select[name='discount_type']").val(),
                discount_value: $("input[name='discount_value']").val(),
                min_order_amount: $("input[name='min_order_amount']").val(),
                start_date: $("input[name='start_date']").val(),
                expiry_date: $("input[name='expiry_date']").val(),
                max_usage: $("input[name='max_usage']").val(),
                status: $("select[name='status']").val()
            },
            dataType: "json",
            success: function (response) {
                alert(response.message);
                    $("#couponForm")[0].reset(); 
                window.location.reload();
            }
        });
    });
});
</script>

</body>
</html>
