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


if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Invalid Coupon ID");
}

$id = intval($_GET['id']);


$stmt = $conn->prepare("SELECT * FROM ecoupons WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Coupon not found!");
}

$coupon = $result->fetch_assoc();


if (isset($_POST['update_coupon'])) {
    $code = $_POST['code'];
    $description = $_POST['description'];
    $discount_type = $_POST['discount_type'];
    $discount_value = $_POST['discount_value'];
    $min_order_amount = $_POST['min_order_amount'];
    $start_date = $_POST['start_date'];
    $expiry_date = $_POST['expiry_date'];
    $max_usage = $_POST['max_usage'];
    $status = $_POST['status'];

    $update_stmt = $conn->prepare("
        UPDATE ecoupons SET 
            code = ?, description = ?, discount_type = ?, discount_value = ?, 
            min_order_amount = ?, start_date = ?, expiry_date = ?, max_usage = ?, status = ?
        WHERE id = ?
    ");
    $update_stmt->bind_param(
        "sssddssisi",
        $code,
        $description,
        $discount_type,
        $discount_value,
        $min_order_amount,
        $start_date,
        $expiry_date,
        $max_usage,
        $status,
        $id
    );

    if ($update_stmt->execute()) {

        $id = $_GET['id'];
        $codefilter = $_GET['codefilter'];
        $status = $_GET['status'];
        $startdate = $_GET['startdate'];
        $enddate = $_GET['enddate'];
        $page = $_GET['page'];
echo "<script>
        alert('Coupon updated successfully!');
        window.location.href = 'ecouponcurd.php?id=$id&codefilter=$codefilter&status=$status&startdate=$startdate&enddate=$enddate&page=$page';
      </script>";
        exit;
    } else {
        echo "<script>alert('Failed to update coupon!');</script>";
    }

}

?>

<!DOCTYPE html>
<html>

<head>
    <title>Edit Coupon</title>
    <style>
        /* Body styling */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        /* Page heading */
        h2 {
            text-align: center;
            margin-top: 30px;
            color: #333;
        }

        /* Form container */
        form {
            max-width: 413px;
            background: #fff;
            margin: -40px auto;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        /* Form labels */
        label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
            color: #555;
        }

        /* Text inputs, number inputs, and date inputs */
        input[type="text"],
        input[type="number"],
        input[type="date"],
        textarea,
        select {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
            box-sizing: border-box;
        }

        /* Textarea */
        textarea {
            resize: vertical;
            min-height: 80px;
        }

        /* Submit button */
        input[type="submit"] {
            background-color: #3498db;
            color: #fff;
            padding: 12px 25px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            transition: background 0.3s;
        }

        /* Button hover effect */
        input[type="submit"]:hover {
            background-color: #2980b9;
        }

        /* Responsive adjustments */
        @media (max-width: 650px) {
            form {
                margin: 20px;
                padding: 20px;
            }
        }

        .a {
            margin-left: 250px;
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
    <h2>Edit Coupon</h2>
  

    <?php
    $id = $_GET['id'];
    $codefilter = $_GET['codefilter'];
    $status = $_GET['status'];
    $startdate = $_GET['startdate'];
    $enddate = $_GET['enddate'];
    $page = $_GET['page'];
    ?>
    <a href="ecouponcurd.php?id=<?= $id ?>&codefilter=<?= $codefilter ?>&status=<?= $status ?>&startdate=<?= $startdate ?>&enddate=<?= $enddate ?>&page=<?= $page ?>"
        class="a">Back</a>
    <form method="post">
        <label>Code:</label>
        <input type="text" name="code" value="<?= htmlspecialchars($coupon['code']) ?>" required><br><br>

        <label>Description:</label>
        <textarea name="description" required><?= htmlspecialchars($coupon['description']) ?></textarea><br><br>

        <label>Discount Type:</label>
        <select name="discount_type">
            <option value="percentage" <?= $coupon['discount_type'] === 'percentage' ? 'selected' : '' ?>>Percentage
            </option>
            <option value="fixed" <?= $coupon['discount_type'] === 'fixed' ? 'selected' : '' ?>>Fixed</option>
        </select><br><br>

        <label>Discount Value:</label>
        <input type="number" step="0.01" name="discount_value" value="<?= $coupon['discount_value'] ?>"
            required><br><br>

        <label>Min Order Amount:</label>
        <input type="number" step="0.01" name="min_order_amount" value="<?= $coupon['min_order_amount'] ?>"><br><br>

        <label>Start Date:</label>
        <input type="date" name="start_date" value="<?= $coupon['start_date'] ?>"><br><br>

        <label>Expiry Date:</label>
        <input type="date" name="expiry_date" value="<?= $coupon['expiry_date'] ?>"><br><br>

        <label>Max Usage:</label>
        <input type="number" name="max_usage" value="<?= $coupon['max_usage'] ?>"><br><br>

        <label>Status:</label>
        <select name="status">
            <option value="active" <?= $coupon['status'] === 'active' ? 'selected' : '' ?>>Active</option>
            <option value="inactive" <?= $coupon['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
        </select><br><br>

        <input type="submit" name="update_coupon" value="Update Coupon">
    </form>

</body>

</html>