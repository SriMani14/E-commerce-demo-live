<?php

session_start();

if(!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true){
    header("Location: u.php");
    exit;
}

require_once __DIR__ . '/db.php';

$conn = db_connect();
if ($conn->connect_error) {
    die("connection failed" . $conn->connect_error);
}

////////////////// SHOW CATEGORY //////////////////////
$stmt = $conn->prepare("SELECT * FROM ecategory");
$stmt->execute();
$result = $stmt->get_result();

////////////////// AJAX: FETCH SUBCATEGORY //////////////////////
if (isset($_GET["ajax"]) && $_GET["ajax"] === "subcategory") {
    $category_id = $_GET['category_id'];
    $stmt2 = $conn->prepare("SELECT id, subcategory FROM esubcategory WHERE category_id=?");
    $stmt2->bind_param("i", $category_id);
    $stmt2->execute();
    $result2 = $stmt2->get_result();

    $subcategories = [];
    while ($row = $result2->fetch_assoc()) {
        $subcategories[] = $row;
    }

    header('Content-type: application/json');
    echo json_encode($subcategories);
    exit;
}

////////////////// INSERT PRODUCT //////////////////////
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST["action"]) && $_POST['action'] == "1") {
    $pname = $_POST['pname'];
    $pdis = $_POST['pdiscription'];
    $category = $_POST['category'];
    $subcategory = $_POST['subcategory'];
    $pprice = $_POST['pprice'];
    $pbrand = $_POST['pbrand'];
    $pdiscount = $_POST['pdiscount'];
    $quantity = $_POST['quantity'];
    
$pdate = date("Y-m-d");

// Get posted value
$pupdate = date("Y-m-d");

    $image = "";
    $message = "";

    if (isset($_FILES['image']) && $_FILES['image']['error'] == UPLOAD_ERR_OK) {
        $allow_img = ['image/jpeg', 'image/jpg', 'image/png'];
        $size = 2 * 1024 * 1024;

        if (!in_array($_FILES['image']['type'], $allow_img)) {
            $message = "Invalid image format";
        } elseif ($_FILES['image']['size'] > $size) {
            $message = "Image must be less than 2 MB";
        } else {
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $random_str = bin2hex(random_bytes(6));
            $image_name = $random_str . "_" . time() . "." . $ext;
            $upload_path = "uploads/" . $image_name;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                $image = $image_name;
            } else {
                $message = "Failed to upload image";
            }
        }
    } else {
        $message = "Product image required";
    }
if ($message == "") {
    
    $cat_stmt = $conn->prepare("SELECT category FROM ecategory WHERE id = ?");
    $cat_stmt->bind_param("i", $category);
    $cat_stmt->execute();
    $cat_result = $cat_stmt->get_result();
    $cat_row = $cat_result->fetch_assoc();
    $category_name = $cat_row ? $cat_row['category'] : "";

    
    $sub_stmt = $conn->prepare("SELECT subcategory FROM esubcategory WHERE id = ?");
    $sub_stmt->bind_param("i", $subcategory);
    $sub_stmt->execute();
    $sub_result = $sub_stmt->get_result();
    $sub_row = $sub_result->fetch_assoc();
    $subcategory_name = $sub_row ? $sub_row['subcategory'] : ""; 

    
    $sql = $conn->prepare("INSERT INTO eadmin (pname, pdiscription, category, subcategory, pprice, pbrand, pdiscount, image,quantity, pdate, pupdate)
                           VALUES (?, ?, ?, ?, ?, ?, ?, ?,?, ?, ?)");
    $sql->bind_param("ssssssssiss", $pname, $pdis, $category_name, $subcategory_name, $pprice, $pbrand, $pdiscount, $image, $quantity,$pdate, $pupdate);

    if ($sql->execute()) {
        echo json_encode(["message" => "Product added successfully"]);
        exit;
    } else {
        echo json_encode(["message" => "Database insert failed"]);
        exit;
    }
}
else {
        echo json_encode(["message" => $message]);
        exit;
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Product</title>
<link rel="stylesheet" href="addproli.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <?php include("nav.php")?>

<form enctype="multipart/form-data" id="productForm">
    <a href="product_list.php">Back</a>
    <h1>E-commerce</h1>
    <h2>Admin Page</h2>

    <label>Product Name</label>
    <input type="text" id="pname" name="pname" required>

    <label>Product Description</label>
    <input type="text" id="pdiscription" name="pdiscription" required>

    <label>Main Category:</label>
    <select id="category" name="category" required>
        <option value="">-- Select a Category --</option>
        <?php while ($row = $result->fetch_assoc()): ?>
            <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['category']) ?></option>
        <?php endwhile ?>
    </select>

    <label>Subcategory:</label>
    <select id="subcategory" name="subcategory" required>
        <option value="">-- Select Subcategory --</option>
    </select>

    <label>Brand:</label>
    <input type="text" id="pbrand" name="pbrand" required>

    <label>Quantity</label>
    <input type="number" id="quantity" name="quantity" required>

    <label>Price</label>
    <input type="number" id="pprice" name="pprice" required>

    
    <label>Discount %</label>
    <input type="number" id="pdiscount" name="pdiscount" required>


    <label>Product Image:</label>
    <input type="file" id="image" name="image" required>


    <input type="text" id="pdate" name="pdate" hidden>

    
    <input type="text" id="pupdate" name="pupdate"  hidden>

    <button type="submit">Save Product</button>
</form>

<script>
$(document).ready(function(){
    // Save product
    $("#productForm").submit(function(e){
        e.preventDefault();
        var formData = new FormData(this);
        formData.append("action","1");
        $.ajax({
            type: "POST",
            url: "",
            data: formData,
            dataType: "json",
            contentType: false,
            processData: false,
            success: function (response) {
                alert(response.message);
                $("#productForm")[0].reset();
                window.location.href="product_list.php"
            },
            error: function (xhr, status, error) {
                alert("Error: " + error);
            }
        });
    });

    
    $("#category").change(function(){
        let category_id = $(this).val();
        $("#subcategory").html('<option value="">-- Select Subcategory --</option>');

        if(category_id === "") return;

        $.ajax({
            type: "GET",
            url: "<?= basename($_SERVER['PHP_SELF']); ?>", 
            data: { ajax: "subcategory", category_id: category_id },
            dataType: "json",
            success: function (data) {
                data.forEach(function(item){
                    $("#subcategory").append(`<option value="${item.id}">${item.subcategory}</option>`);
                });
            },
            error: function (xhr, status, error) {
                console.error("AJAX Error:", error);
            }
        });
    });
});
</script>

</body>
</html>
