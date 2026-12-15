<?php

session_start();
$user_id = $_SESSION['user_id'];


require_once __DIR__ . '/db.php';

$conn = db_connect();
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


$stmtcat = $conn->prepare("SELECT id, category FROM ecategory");
$stmtcat->execute();
$cat = $stmtcat->get_result();



// Fetch All Products
$stmt = $conn->prepare("SELECT * FROM eadmin");
$stmt->execute();
$result = $stmt->get_result();
//-----------------cart count----------------------------//

if (isset($_GET['ajax']) && $_GET['ajax'] === 'cart') {

    $userId = $_GET['userId'];


    $stmt = $conn->prepare("SELECT COUNT(user_id) AS total FROM euser_cart WHERE user_id = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $count = $row['total'];

    $stmtpen = $conn->prepare('
    SELECT COUNT(status) AS total_pending 
    FROM euser_order 
    WHERE status = "pending" AND user_id = ?');

    $stmtpen->bind_param('i', $userId);
    $stmtpen->execute();
    $result2 = $stmtpen->get_result();

    $row = $result2->fetch_assoc();
    $count2 = $row['total_pending'];

    $stt2 = $conn->prepare("SELECT user_name FROM euser_details WHERE user_id= ?");
    $stt2->bind_param('i', $userId);
    $stt2->execute();
    $result3 = $stt2->get_result();
    $row3 = $result3->fetch_assoc();
    $ans = $row3['user_name'];

    echo json_encode(['success' => true, 'count' => $count, 'count2' => $count2, 'username' => $ans]);
    exit();

}
if (isset($_POST['ajax']) && $_POST['ajax'] === 'quantity-box') {
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];

    $s1 = $conn->prepare("SELECT quantity FROM eadmin WHERE product_id = ?");
    $s1->bind_param("i", $product_id);
    $s1->execute();
    $re1 = $s1->get_result()->fetch_assoc();
    $available = (int) $re1['quantity'];

    if ($quantity > $available) {
        echo json_encode([
            'success' => false,
            'message' => "Only $available units available",
            'available' => $available
        ]);
    }

    exit;
}

// ==================== FILTER PRODUCTS ====================
if (isset($_POST['ajax']) && $_POST['ajax'] === "filter") {

    $filter_cat = $_POST['cat'] ?? ($_GET['category'] ?? "");
    $filter_subcat = $_POST['subcat'];
    $search = $_POST['search'] ?? "";

    $sql = "SELECT * FROM eadmin WHERE 1=1";
    $params = [];
    $types = '';


    if (!empty($filter_cat)) {

        $stmtcatname = $conn->prepare("SELECT category FROM ecategory WHERE id = ?");
        $stmtcatname->bind_param("i", $filter_cat);
        $stmtcatname->execute();
        $rescat = $stmtcatname->get_result()->fetch_assoc();
        $cat_name = $rescat['category'];

        $sql .= " AND category = ?";
        $params[] = $cat_name;
        $types .= 's';
    }


    if (!empty($filter_subcat)) {
        $stmtsubname = $conn->prepare("SELECT subcategory FROM esubcategory WHERE id = ?");
        $stmtsubname->bind_param("i", $filter_subcat);
        $stmtsubname->execute();
        $ressub = $stmtsubname->get_result()->fetch_assoc();
        $subcat_name = $ressub['subcategory'];

        $sql .= " AND subcategory = ?";
        $params[] = $subcat_name;
        $types .= 's';
    }

    if (!empty($search)) {
        $sql .= " AND (pname LIKE ? OR pdiscription LIKE ?)";
        $params[] = "%$search%";
        $params[] = "%$search%";
        $types .= 'ss';
    }

    $stmt = $conn->prepare($sql);
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    $product = [];
    while ($row = $result->fetch_assoc()) {
        $product[] = $row;
    }
    echo json_encode($product);
    exit;
}

// ==================== FETCH SUBCATEGORIES ====================
if (isset($_POST['ajax']) && $_POST['ajax'] === 'subcat') {
    $cat = $_POST['cat'];

    $stmtsubcat = $conn->prepare("SELECT id, subcategory FROM esubcategory WHERE category_id = ?");
    $stmtsubcat->bind_param("i", $cat);
    $stmtsubcat->execute();

    $result = $stmtsubcat->get_result();
    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    echo json_encode($data);
    exit;
}

// ==================== ADD TO CART ====================
if (isset($_POST['ajax']) && $_POST['ajax'] == "addcard") {

    session_start();

    // Check login
    if (!isset($_SESSION['user_id'])) {
        echo json_encode([
            "success" => false,
            "message" => "Please login first!"
        ]);
        exit;
    }

    $user_id = $_SESSION["user_id"];
    $product_id = $_POST["product_id"];
    $product_name = $_POST["product_name"];
    $product_image = $_POST["product_image"];
    $quantity = $_POST["quantity"];
    $price = $_POST["price"];
    $discount = $_POST["discount"];
    $discount_price = $_POST['discount_price'];
    $total_price = $_POST["total_price"];

    $stmtcheck = $conn->prepare("SELECT user_id,product_id FROM euser_cart WHERE user_id=? AND product_id=?");
    $stmtcheck->bind_param("ii", $user_id, $product_id);
    $stmtcheck->execute();

    $check = $stmtcheck->get_result();

    if ($check->num_rows > 0) {
        echo json_encode([
            "success" => false,

            "message" => "This item is already in your cart. You can increase the quantity from your cart page."
        ]);
        exit;

    } else {

        $stmtadd = $conn->prepare("INSERT INTO euser_cart (user_id,product_id,product_name,product_image,
                                     quantity,price,discount,discount_price,total_price)
                                     VALUES(?,?,?,?,?,?,?,?,?)");
        $stmtadd->bind_param(
            'iissidddd',
            $user_id,
            $product_id,
            $product_name,
            $product_image,
            $quantity,
            $price,
            $discount,
            $discount_price,
            $total_price
        );

        if ($stmtadd->execute()) {
            echo json_encode(["success" => true, "message" => ""]);
        } else {
            echo json_encode(["success" => false, "message" => "Error adding to cart"]);
        }
        exit;
    }
}


//---------------------------Cart show---------------------------//

$user_id = $_SESSION['user_id'];
$stmtshow = $conn->prepare("SELECT id,user_id,product_id,product_name,product_image,quantity,price,
discount,discount_price,total_price FROM euser_cart WHERE user_id=? ");
$stmtshow->bind_param("i", $user_id);
$stmtshow->execute();
$cart = $stmtshow->get_result();




//-------------------------Edit Show---------------------------//

$id = $_GET['id'];
$stmtedit = $conn->prepare("SELECT * FROM euser_cart WHERE id=?");
$stmtedit->bind_param("i", $id);
$stmtedit->execute();
$edit = $stmtedit->get_result();

//---------------------Edit cart-----------------------//


if (isset($_POST['ajax']) && $_POST['ajax'] == "editcart") {
    $id = $_POST['id'];
    $quantity = $_POST['quantity'];

    $discount_price = $_POST['discount_price'];
    $total_price = $_POST['total_price'];

    $stmteditcart = $conn->prepare("UPDATE euser_cart SET quantity=?,discount_price=?,
                         total_price=? WHERE id=?");
    $stmteditcart->bind_param("iddi", $quantity, $discount_price, $total_price, $id);
    if ($stmteditcart->execute()) {
        echo json_encode(["success" => "Updated Selected Item"]);
    } else {
        echo json_encode([false => "Error in Item Update"]);

    }

}

if (isset($_POST['ajax']) && $_POST['ajax'] === 'qnt') {

    $quantity = $_POST['quantity'];
    $product_id = $_POST['product_id'];
    $stmtsq = $conn->prepare("SELECT quantity FROM eadmin WHERE product_id = ?");
    $stmtsq->bind_param('i', $product_id);
    $stmtsq->execute();
    $rel = $stmtsq->get_result();
    $resultsq = $rel->fetch_assoc();
    $total = $resultsq['quantity'];

    if ($quantity >= $total) {
        echo json_encode(['success' => true, 'message' => "Quantity available: $total", 'total' => $total]);

    }
    exit;

}


if (isset($_POST['ajax']) && $_POST['ajax'] == 'cancel_order') {

    $order_id = $_POST['order_id'];


    $s1 = $conn->prepare("SELECT product_id, quantity FROM euser_order WHERE order_id = ?");
    $s1->bind_param("i", $order_id);
    $s1->execute();
    $result = $s1->get_result();

    $array = [];
    while ($row = $result->fetch_assoc()) {
        $array[] = [
            "product_id" => $row['product_id'],
            "quantity" => $row['quantity']
        ];
    }

    $allUpdated = true;


    for ($i = 0; $i < count($array); $i++) {

        $product_id = $array[$i]['product_id'];
        $quantity = $array[$i]['quantity'];

        $s2 = $conn->prepare("SELECT quantity , sales_quantity FROM eadmin WHERE product_id = ?");
        $s2->bind_param("i", $product_id);
        $s2->execute();
        $result2 = $s2->get_result();
        $ans = $result2->fetch_assoc();

        $finalans = $ans['quantity'] + $quantity;
        $finalans2 = $ans['sales_quantity'] - $quantity;

        $s3 = $conn->prepare("UPDATE eadmin SET quantity = ? , sales_quantity = ? WHERE product_id = ?");
        $s3->bind_param("iii", $finalans, $finalans2, $product_id);

        if (!$s3->execute()) {
            $allUpdated = false;
            break;
        }
    }


    if ($allUpdated) {

        $status = "rejected";

        $s4 = $conn->prepare("UPDATE euser_order SET status = ? WHERE order_id = ?");
        $s4->bind_param("si", $status, $order_id);
        $s4->execute();

        echo json_encode(["success" => true, "message" => "Order cancelled and stock restored"]);
    } else {
        echo json_encode(["success" => false, "message" => "Failed to update all products"]);
    }

    exit;
}





//---------------------------Remove Cart----------------------------//

if (isset($_POST['ajax']) && $_POST['ajax'] === 'remove') {
    $id = $_POST['id'];
    $stmtremove = $conn->prepare("DELETE FROM euser_cart WHERE id=?");
    $stmtremove->bind_param("i", $id);
    if ($stmtremove->execute()) {
        echo json_encode(["success" => true, "message" => "Item removed"]);
    } else {
        echo json_encode(["success" => false, "message" => "Error removing item"]);
    }
    exit;
}


//---------------------------Show User Detials------------------------------//
$user_id = $_SESSION['user_id'];
$stmtud = $conn->prepare("SELECT * FROM euser_details WHERE user_id=?");
$stmtud->bind_param("i", $user_id);
$stmtud->execute();
$userdetails = $stmtud->get_result()->fetch_assoc();


if (isset($_POST['ajax']) && $_POST['ajax'] === 'updateud') {

    $user_id = $_POST["user_id"];
    $user_name = $_POST["user_name"];
    $password = $_POST["password"];
    $email = $_POST["email"];
    $card_number = $_POST["card_number"];
    $billing_address = $_POST["billing_address"];
    $city = $_POST["city"];
    $state = $_POST["state"];
    $postal_code = $_POST["postal_code"];
    $country = $_POST["country"];
    $phone = $_POST["phone"];

    $stmtupdateud = $conn->prepare("UPDATE euser_details SET user_name=?,
                                password=?,email=?,card_number=?,billing_address=?,
                                city=?,state=?,postal_code=?,country=?,phone=? WHERE user_id=? ");
    $stmtupdateud->bind_param(
        "ssssssssssi",
        $user_name,
        $password,
        $email,
        $card_number,
        $billing_address,
        $city,
        $state,
        $postal_code,
        $country,
        $phone,
        $user_id
    );

    if ($stmtupdateud->execute()) {
        echo json_encode(["success" => "Updated successfully"]);
        exit;
    } else {
        echo json_encode([false => "Error Updating data "]);
        exit;
    }
}
//----------------------------Order history Pending------------------------//
if (isset($_GET['ajax']) && $_GET['ajax'] === "status") {

    $user_id = $_SESSION['user_id'];
    $status = $_GET['status'] ?? "";
    $indate = $_GET['indate'] ?? '';
    $outdate = $_GET['outdate'] ?? '';
    $search = $_GET['search'] ?? '';

    $indate = $indate === '' ? '1900-01-01 00:00:00' : $indate . " 00:00:00";
    $outdate = $outdate === '' ? date('Y-m-d') . " 23:59:59" : $outdate . " 23:59:59";

    $page = (int) ($_GET['page'] ?? 1);
    $limit = 3;
    $offset = ($page - 1) * $limit;

    $countSql = "SELECT COUNT(DISTINCT order_id) AS total 
                 FROM euser_order 
                 WHERE user_id = ? 
                 AND status != 'rejected'
                 AND order_date BETWEEN ? AND ? ";

    $countParams = [$user_id, $indate, $outdate];
    $countTypes = "iss";

    if (!empty($status)) {
        $countSql .= " AND status = ?";
        $countParams[] = $status;
        $countTypes .= "s";
    }

    if (!empty($search)) {
        $countSql .= " AND order_id LIKE ? ";
        $countParams[] = "%$search%";
        $countTypes .= "s";
    }


    $stmtCount = $conn->prepare($countSql);
    $stmtCount->bind_param($countTypes, ...$countParams);
    $stmtCount->execute();

    $totalOrders = $stmtCount->get_result()->fetch_assoc()['total'];
    $totalPages = ceil($totalOrders / $limit);


    $sql = "SELECT DISTINCT order_id 
            FROM euser_order 
            WHERE user_id = ?
            AND status != 'rejected'
            AND order_date BETWEEN ? AND ?";

    $params = [$user_id, $indate, $outdate];
    $types = "iss";

    if (!empty($status)) {
        $sql .= " AND status = ?";
        $params[] = $status;
        $types .= "s";
    }
    if (!empty($search)) {
        $sql .= " AND order_id LIKE ? ";
        $params[] = "%$search%";
        $types .= "s";
    }


    $sql .= " ORDER BY order_id DESC LIMIT ? OFFSET ?";
    $params[] = $limit;
    $params[] = $offset;
    $types .= "ii";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $order_ids_result = $stmt->get_result();

    $orders = [];


    while ($row = $order_ids_result->fetch_assoc()) {

        $order_id = $row['order_id'];

        // fetch order items table
        $itemStmt = $conn->prepare("SELECT * FROM euser_order WHERE order_id=?");
        $itemStmt->bind_param("i", $order_id);
        $itemStmt->execute();
        $items = $itemStmt->get_result()->fetch_all(MYSQLI_ASSOC);

        // fetch summary table
        $sumStmt = $conn->prepare("SELECT * FROM eorder_summary WHERE order_id=?");
        $sumStmt->bind_param("i", $order_id);
        $sumStmt->execute();
        $summary = $sumStmt->get_result()->fetch_assoc();

        $orders[] = [
            "order_id" => $order_id,
            "final_price" => $summary['final_price'],
            "coupon_amount" => $summary['coupon_amount'],
            "total_price" => $summary['total_price'],
            "total_discount" => $summary['total_discount'],
            "items" => $items
        ];
    }

    echo json_encode([
        "orders" => $orders,
        "current_page" => $page,
        "total_pages" => $totalPages
    ]);
    exit();
}

if (isset($_POST["ajax"]) && $_POST["ajax"] === "like") {
    $userId = $_SESSION['user_id'];
    $product_id = $_POST['product_id'];
    $action = $_POST['action'];

    if (!isset($_SESSION['user_id'])) {
        echo json_encode([
            "success" => false,
            "message" => "Please login first!"
        ]);
        exit;
    }
    if ($action === "add") {
        $check = $conn->prepare("SELECT * FROM euser_favorites WHERE user_id=? AND product_id=?");
        $check->bind_param("ii", $userId, $product_id);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            // Already added
            echo json_encode([
                "success" => false,
                "message" => "Product is already in your favorites"
            ]);
            exit;
        }
        $stmt = $conn->prepare("INSERT INTO euser_favorites (user_id,product_id)VALUES (?,?)");
        $stmt->bind_param("ii", $userId, $product_id);
        if ($stmt->execute()) {
            echo json_encode(["success" => true, "message" => "Add to favorites"]);
        }
    } elseif ($action === "remove") {
        $stmt = $conn->prepare("DELETE FROM euser_favorites WHERE user_id=? AND product_id=?");
        $stmt->bind_param("ii", $userId, $product_id);
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Removed from favorites']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Database error']);

        }

    }
}

?>