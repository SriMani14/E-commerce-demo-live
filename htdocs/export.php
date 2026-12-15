<?php
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
  die("Unauthorized");
}

require_once __DIR__ . '/db.php';
$conn = db_connect();
if ($conn->connect_error) {
    die("DB Error: " . $conn->connect_error);
}

header("Content-Type: text/csv");
header("Content-Disposition: attachment;filename=product_export.csv");
$output = fopen("php://output", "w");


fputcsv($output, [
    "Product Id",
    "Category",
    "Subcategory",
    "Brand",
    "Name",
    "Description",
    "Quantity",
    "Price",
    "Discount",
    "Image"
]);

$sql = "SELECT product_id, category, subcategory, pbrand, pname, pdiscription, quantity, pprice, pdiscount, image 
        FROM eadmin 
        ORDER BY product_id DESC";

$result = $conn->query($sql);

while ($row = $result->fetch_assoc()) {
    fputcsv($output, $row);
}

fclose($output);
$conn->close();
exit;



if (isset($_GET['export']) && $_GET['export'] == 'csv') {
    $order_id = intval($_GET['order_id'] ?? 0);

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=order_' . $order_id . '.csv');

    $output = fopen('php://output', 'w');

    // Column headers for order items
    fputcsv($output, ['Product Name', 'Quantity', 'Price/Qty', 'Discount Price', 'Total Price', 'Status']);

    $stmt = $conn->prepare("SELECT product_name, quantity, price, discount_price, total_price, status FROM euser_order WHERE order_id=?");
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        fputcsv($output, [
            $row['product_name'],
            $row['quantity'],
            $row['price'],
            $row['discount_price'],
            $row['total_price'],
            $row['status']
        ]);
    }

    // Add a blank row
    fputcsv($output, []);

    // Order Summary
    $stmt2 = $conn->prepare("SELECT total_price, total_discount, coupon_amount, final_price, order_date, price_status FROM eorder_summary WHERE order_id=?");
    $stmt2->bind_param("i", $order_id);
    $stmt2->execute();
    $summary = $stmt2->get_result()->fetch_assoc();

    fputcsv($output, ['Order Summary']);
    fputcsv($output, ['Order Date', $summary['order_date']]);
    fputcsv($output, ['Total Price', $summary['total_price']]);
    fputcsv($output, ['Discount', $summary['total_discount']]);
    fputcsv($output, ['Coupon Discount', $summary['coupon_amount']]);
    fputcsv($output, ['Final Price', $summary['final_price']]);
    fputcsv($output, ['Payment Status', $summary['price_status']]);

    
    $stmt3 = $conn->prepare("SELECT email, billing_address, city, state, postal_code, country, phone FROM eadmin_order WHERE id = ?");
    $stmt3->bind_param("i", $order_id);
    $stmt3->execute();
    $customer = $stmt3->get_result()->fetch_assoc();

    fputcsv($output, []);
    fputcsv($output, ['Customer Details']);
    fputcsv($output, ['Phone', $customer['phone']]);
    fputcsv($output, ['Email', $customer['email']]);
    fputcsv($output, ['Street', $customer['billing_address']]);
    fputcsv($output, ['City', $customer['city']]);
    fputcsv($output, ['State', $customer['state']]);
    fputcsv($output, ['Postal Code', $customer['postal_code']]);
    fputcsv($output, ['Country', $customer['country']]);

    fclose($output);
    exit;
}
?>
