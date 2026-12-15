<?php
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: u.php");
    exit;
}

require_once __DIR__ . '/db.php';
$conn = db_connect();
if ($conn->connect_error)
    die("Connection failed: " . $conn->connect_error);

if (isset($_GET["ajax"]) && $_GET["ajax"] === "subcategory") {
    $category_id = $_GET['category_id'];
    $stmt2 = $conn->prepare("SELECT id, subcategory FROM esubcategory WHERE category_id=?");
    $stmt2->bind_param("i", $category_id);
    $stmt2->execute();
    $result2 = $stmt2->get_result();

    $subcategories = [];
    while ($row = $result2->fetch_assoc())
        $subcategories[] = $row;

    header('Content-Type: application/json');
    echo json_encode($subcategories);
    exit;
}


// DELETE IMAGE
if (isset($_POST['action']) && $_POST['action'] === "delete_image") {
    $product_id = $_POST['product_id'];

    $stmt = $conn->prepare("SELECT image FROM eadmin WHERE product_id=?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $stmt->bind_result($image);
    $stmt->fetch();
    $stmt->close();

    if ($image && file_exists("uploads/" . $image)) {
        unlink("uploads/" . $image);
    }

    $stmt = $conn->prepare("UPDATE eadmin SET image='' WHERE product_id=?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $stmt->close();
    echo json_encode(["status" => "success", "message" => "🗑 Image deleted"]);
    exit;
}


// GET PRODUCT ID
if (!isset($_GET['product_id']))
    die("No product specified");
$product_id = $_GET['product_id'];


// FETCH PRODUCT
$stmt = $conn->prepare("SELECT * FROM eadmin WHERE product_id=?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$product)
    die("Product not found");

// UPDATE PRODUCT
if (isset($_POST['action']) && $_POST['action'] === 'update') {
    $product_id = $_POST['product_id'];
    $pname = $_POST['pname'];
    $pdiscription = $_POST['pdiscription'];
    $category_id = $_POST['category'];
    $subcategory_id = $_POST['subcategory'];
    $pbrand = $_POST['pbrand'];
    $pprice = $_POST['pprice'];
    $pdiscount = $_POST['pdiscount'];
    $quantity = $_POST['quantity'];


    $pupdate = date("Y-m-d");

    // Fetch category name
    $cat_stmt = $conn->prepare("SELECT category FROM ecategory WHERE id=?");
    $cat_stmt->bind_param("i", $category_id);
    $cat_stmt->execute();
    $cat_stmt->bind_result($category_name);
    $cat_stmt->fetch();
    $cat_stmt->close();

    // Fetch subcategory name
    $subcat_stmt = $conn->prepare("SELECT subcategory FROM esubcategory WHERE id=?");
    $subcat_stmt->bind_param("i", $subcategory_id);
    $subcat_stmt->execute();
    $subcat_stmt->bind_result($subcategory_name);
    $subcat_stmt->fetch();
    $subcat_stmt->close();

    if (!$category_name)
        $category_name = "";
    if (!$subcategory_name)
        $subcategory_name = "";

    $image = $product['image'];

    // Handle new image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $image_name = bin2hex(random_bytes(6)) . "_" . time() . "." . $ext;
        $upload = "uploads/" . $image_name;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $upload)) {
            if (!empty($product['image']) && file_exists("uploads/" . $product['image'])) {
                unlink("uploads/" . $product['image']);
            }
            $image = $image_name;
        }
    }

    $stmt = $conn->prepare("UPDATE eadmin 
        SET pname=?, pdiscription=?, category=?, subcategory=?, pbrand=?, pprice=?, pdiscount=?, quantity = ?,image=?, pupdate=?
        WHERE product_id=?");

    $stmt->bind_param(
        "sssssdsissi",
        $pname,
        $pdiscription,
        $category_name,
        $subcategory_name,
        $pbrand,
        $pprice,
        $pdiscount,
        $quantity,
        $image,
        $pupdate,
        $product_id
    );

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Product updated successfully"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Update failed: " . $stmt->error]);
    }

    $stmt->close();
    $conn->close();
    exit;
}

// FETCH ALL CATEGORIES
$stmt = $conn->prepare("SELECT * FROM ecategory ORDER BY category ASC");
$stmt->execute();
$categories = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit Product</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="editpro.css">
</head>

<body>
    <?php include("nav.php"); ?>
    <div class="container">

        <h2>Edit Product</h2>

        <form id="save" enctype="multipart/form-data">
            <input type="hidden" name="product_id" value="<?= $product['product_id'] ?>">

            <label>Product Name</label>
            <input type="text" name="pname" value="<?= htmlspecialchars($product['pname']) ?>" required>

            <label>Product Description</label>
            <input type="text" name="pdiscription" value="<?= htmlspecialchars($product['pdiscription']) ?>" required>

            <label>Main Category:</label>
            <select id="category" name="category" required>
                <option value="">-- Select Category --</option>
                <?php while ($row = $categories->fetch_assoc()): ?>
                    <?php $selected = ($row['category'] == $product['category']) ? 'selected' : ''; ?>
                    <option value="<?= $row['id'] ?>" <?= $selected ?>><?= htmlspecialchars($row['category']) ?></option>
                <?php endwhile; ?>
            </select>

            <label>Subcategory:</label>
            <select id="subcategory" name="subcategory" required>
                <option value="">-- Select Subcategory --</option>
            </select>

            <label>Brand:</label>
            <input type="text" name="pbrand" value="<?= htmlspecialchars($product['pbrand']) ?>">

            <label>Quantity:</label>
            <input type="number" name="quantity" value="<?= htmlspecialchars($product['quantity']) ?>">

            <label>Price:</label>
            <input type="number" step="0.01" name="pprice" value="<?= htmlspecialchars($product['pprice']) ?>">

            <label>Discount:</label>
            <input type="number" step="0.01" name="pdiscount" value="<?= htmlspecialchars($product['pdiscount']) ?>">

            <label>Image:</label>
            <input type="file" name="image">

            <?php if (!empty($product['image']) && file_exists("uploads/" . $product['image'])): ?>
                <div id="imageBox">
                    <img src="uploads/<?= $product['image'] ?>">
                    <br>
                    <button type="button" id="deleteImageBtn">
                        🗑 Delete Image
                    </button>
                </div>
            <?php endif; ?>

            <label>Date Added:</label>
            <input type="text" value="<?= htmlspecialchars($product['pdate']) ?>" readonly>

            <label>Last Updated:</label>
            <input type="text" value="<?= htmlspecialchars($product['pupdate']) ?>" readonly>

            <br>
            <button type="submit">💾 Save</button>
            <div id="message"></div>
            <?php

            $product_id = $_GET['product_id'];
            $page = $_GET['page'];
            $category = $_GET['category'];
            $subcategory = $_GET['subcategory'];
            $search = $_GET['search'];

            ?>
            <a
                href="product_list.php?product_id=<?= $product_id ?>&page=<?= $page ?>&category=<?= $category ?>&subcategory=<?= $subcategory ?>&search=<?= $search ?>">⬅
                Back</a>
        </form>

    </div>

    <script>
        $(document).ready(function () {

            const savedSubcategory = "<?= $product['subcategory'] ?>";
            const categoryID = $("#category").val();

            
            if (categoryID) loadSubcategories(categoryID, savedSubcategory);

            $("#category").change(function () {
                loadSubcategories($(this).val(), "");
            });

            function loadSubcategories(catID, selectedSub) {
                $.ajax({
                    type: "GET",
                    url: "<?= basename($_SERVER['PHP_SELF']) ?>",
                    data: { ajax: "subcategory", category_id: catID },
                    dataType: "json",
                    success: function (data) {
                        $("#subcategory").html('<option value="">-- Select Subcategory --</option>');
                        data.forEach(item => {
                            let sel = (item.subcategory === selectedSub) ? "selected" : "";
                            $("#subcategory").append(`<option value="${item.id}" ${sel}>${item.subcategory}</option>`);
                        });
                    }
                });
            }

            // DELETE IMAGE
            $(document).on("click", "#deleteImageBtn", function () {
                if (!confirm("Delete this image?")) return;

                $.ajax({
                    type: "POST",
                    url: "<?= basename($_SERVER['PHP_SELF']) ?>?product_id=<?= $product['product_id'] ?>",
                    data: { action: "delete_image", product_id: <?= $product['product_id'] ?> },
                    dataType: "json",
                    success: function (response) {
                        if (response.status === "success") {
                            $("#imageBox").remove();
                            alert("Image deleted");
                        }
                    }
                });
            });

            // UPDATE PRODUCT
            $("#save").submit(function (e) {
                e.preventDefault();

                let formData = new FormData(this);
                formData.append("action", "update");

                $.ajax({
                    type: "POST",
                    url: "<?= basename($_SERVER['PHP_SELF']) ?>?product_id=<?= $product['product_id'] ?>",
                    data: formData,
                    contentType: false,
                    processData: false,
                    dataType: "json",
                    success: function (response) {
                        alert(response.message);
                        if (response.status === "success") {
                            const params = new URLSearchParams(window.location.search);
                            const search = params.get("search");
                            const page = params.get("page");
                            const category = params.get("category");
                            const subcategory = params.get("subcategory");

                            window.location.href = `product_list.php?page=${encodeURIComponent(page)}&category=${encodeURIComponent(category)}&subcategory=${encodeURIComponent(subcategory)}&search=${encodeURIComponent(search)}`;
                        }
                    }

                });
            });

        });
    </script>

</body>

</html>