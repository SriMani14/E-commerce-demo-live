<?php

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: u.php");
    exit;
}
require_once __DIR__ . '/db.php';

$conn = db_connect();
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
//---------------coupon--------------------------//
if (isset($_POST["ajax"]) && $_POST['ajax'] === "coupon") {

    $coupon_code = $_POST['coupon'];
    $date = $_POST['date'];
    $amount = floatval($_POST['amount']);

    // Fetch coupon
    $st = $conn->prepare("SELECT * FROM ecoupons WHERE code = ?");
    $st->bind_param("s", $coupon_code);
    $st->execute();
    $coupon = $st->get_result()->fetch_assoc();
    $st->close();

    // Invalid coupon
    if (!$coupon) {
        echo json_encode(["success" => false, "message" => "Invalid Coupon"]);
        exit;
    }

    // Expiry check
    if ($date < $coupon['start_date'] || $date > $coupon['expiry_date']) {
        echo json_encode(["success" => false, "message" => "Coupon Expired"]);
        exit;
    }

    // Minimum order check
    if ($amount < $coupon['min_order_amount']) {
        echo json_encode([
            "success" => false,
            "message" => "Minimum order amount is {$coupon['min_order_amount']} Rs"
        ]);
        exit;
    }

    // Usage limit check
    if ($coupon['max_usage'] !== null && $coupon['used_count'] >= $coupon['max_usage']) {
        echo json_encode(["success" => false, "message" => "Coupon usage limit reached"]);
        exit;
    }

    // Discount calculation
    if ($coupon['discount_type'] === 'percentage') {
        $discount = ($coupon['discount_value'] / 100) * $amount;
    } else {
        $discount = $coupon['discount_value'];
    }

    $final_amount = max(0, $amount - $discount);

    // Update usage

    // Success response
    echo json_encode([
        "success" => true,
        "message" => "Coupon applied successfully",
        "discount" => $discount,
        "final_amount" => $final_amount
    ]);
    exit;
}
/////////////////////////////////////////////////

if (isset($_POST['ajax']) && $_POST['ajax'] === "placeorder") {

    $user_id = $_POST['user_id'];
    $cart_items = isset($_POST['cart_items']) ? json_decode($_POST['cart_items'], true) : [];
    $coupon = isset($_POST['coupon']) ? $_POST['coupon'] : 0;
    $coupon_code = trim($_POST['coupon_name']);

    foreach ($cart_items as $item) {
        $product_id = $item['product_id'];
        $requested_qty = $item['quantity'];

        $qn = $conn->prepare("SELECT quantity, sales_quantity FROM eadmin WHERE product_id = ?");
        $qn->bind_param("i", $product_id);
        $qn->execute();
        $result = $qn->get_result();
        $row = $result->fetch_assoc();
        $qn->close();

        if (!$row) {
            echo json_encode([
                "status" => "error",
                "message" => "Product not found in inventory."
            ]);
            exit;
        }

        $stock = (int) $row['quantity'];
        $sales_stock = (int) $row['sales_quantity'];

        if ($stock < $requested_qty) {
            echo json_encode([
                "status" => "error",
                "message" => "{$item['product_name']} out of stock. Available: $stock"
            ]);
            exit;
        }

        $new_stock = $stock - $requested_qty;
        $new_sales = $sales_stock + $requested_qty;

        $up = $conn->prepare("UPDATE eadmin SET quantity = ?, sales_quantity = ? WHERE product_id = ?");
        $up->bind_param("iii", $new_stock, $new_sales, $product_id);

        if (!$up->execute()) {
            echo json_encode([
                "status" => "error",
                "message" => "Failed to update inventory for {$item['product_name']}"
            ]);
            exit;
        }
        $up->close();
    }




    if (empty($cart_items)) {
        echo json_encode(["status" => "error", "message" => "Cart is empty"]);
        exit;
    }



    if ($user_id <= 0) {
        echo json_encode(["status" => "error", "message" => "Invalid user_id, please log in"]);
        exit;
    }

    // Fetch user details
    $stmt = $conn->prepare("SELECT user_name,email,billing_address,city,state,postal_code,country,phone FROM euser_details WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        echo json_encode(["status" => "error", "message" => "User details not found. Please update your profile."]);
        exit;
    }

    $details = $result->fetch_assoc();

    // Check if required user fields are filled
    $required_fields = [
        'email' => 'Email',
        'billing_address' => 'Billing address',
        'city' => 'City',
        'state' => 'State',
        'postal_code' => 'Postal code',
        'country' => 'Country',
        'phone' => 'Phone number'
    ];

    foreach ($required_fields as $field => $label) {
        if (empty(trim($details[$field]))) {
            echo json_encode([
                "status" => "error",
                "message" => "$label is missing. Please update your profile before placing order."
            ]);
            exit;
        }
    }



    $insert = $conn->prepare("INSERT INTO eadmin_order(user_id,email,billing_address,city,state,postal_code,country,phone)
                              VALUES (?,?,?,?,?,?,?,?)");
    $insert->bind_param(
        "isssssss",
        $user_id,
        $details['email'],
        $details['billing_address'],
        $details['city'],
        $details['state'],
        $details['postal_code'],
        $details['country'],
        $details['phone']
    );

    if (!$insert->execute()) {
        echo json_encode(["status" => "error", "message" => "Failed to create order"]);
        exit;
    }


    $order_id = $insert->insert_id;

    $insert_user = $conn->prepare("INSERT INTO euser_order(order_id,user_id,product_id,product_name,product_image,quantity,
  price,discount,discount_price,total_price) VALUES(?,?,?,?,?,?,?,?,?,?)");

    foreach ($cart_items as $item) {

        $insert_user->bind_param(
            "iiissidddd",
            $order_id,
            $user_id,
            $item["product_id"],
            $item['product_name'],
            $item['product_image'],
            $item['quantity'],
            $item['price'],
            $item['discount'],
            $item['discount_price'],
            $item['total_price']
        );
        $insert_user->execute();
    }


    $stmt = $conn->prepare("SELECT quantity, price, discount_price, total_price FROM euser_order WHERE order_id=?");
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $result = $stmt->get_result();

$coup = $conn->prepare("SELECT id FROM ecoupons WHERE LOWER(code) = ?");
$coup->bind_param("s", $coupon_code);
$coup->execute();
$coupon_result = $coup->get_result();

if ($coupon_result->num_rows > 0) {
    $row = $coupon_result->fetch_assoc();
    $coupon_id = $row['id'];
} else {
    $coupon_id = null;
}


    $total_items = 0;
    $total_price = 0;
    $total_discount = 0;
    $final_price = 0;

    while ($row = $result->fetch_assoc()) {
        $total_items += $row['quantity'];
        $total_price += $row['price'] * $row['quantity'];
        $total_discount += $row['discount_price'];
        $final_price += $row['total_price'];
    }
    $final_price = $final_price - $coupon;

    // Insert into order_summary table
    $stmt3 = $conn->prepare("INSERT INTO eorder_summary (order_id, user_id, total_items, total_price, total_discount, coupon_amount,coupon_id ,final_price,price_status)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $status = 'Pending';
    $stmt3->bind_param(
        "iiiddiids",
        $order_id,
        $user_id,
        $total_items,
        $total_price,
        $total_discount,
        $coupon,
        $coupon_id,
        $final_price,
        $status
        
    );
    if ($stmt3->execute()) {

        //-----------------------------coupon update-----------------------------------------//




        if (!empty($coupon_code) && $coupon_code !== "0") {

            $st = $conn->prepare("SELECT id FROM ecoupons WHERE LOWER(code) = ?");
            $st->bind_param("s", $coupon_code);
            $st->execute();
            $couponid = $st->get_result()->fetch_assoc();
            $st->close();

            if ($couponid) {

                // Update usage count
                $stmt2 = $conn->prepare("UPDATE ecoupons SET used_count = used_count + 1 WHERE id = ?");
                $stmt2->bind_param("i", $couponid['id']);
                $stmt2->execute();
                $stmt2->close();

            }
        }




        $delete_cart = $conn->prepare("DELETE FROM euser_cart WHERE user_id=?");
        $delete_cart->bind_param("i", $user_id);
        if ($delete_cart->execute()) {
            echo json_encode(["status" => "success", "message" => "Order placed successfully"]);
            exit;
        }


    }

}
?>