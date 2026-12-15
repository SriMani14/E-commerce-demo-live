<?php
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: u.php");
    exit;
}

require_once __DIR__ . '/db.php';

$conn = db_connect();
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// DELETE PRODUCT 
if (isset($_POST['action']) && $_POST['action'] === 'delete') {
    $product_id = intval($_POST['product_id']);

    // Delete image if exists
    $stmt_img = $conn->prepare("SELECT image FROM eadmin WHERE product_id=?");
    $stmt_img->bind_param("i", $product_id);
    $stmt_img->execute();
    $result_img = $stmt_img->get_result()->fetch_assoc();
    if (!empty($result_img['image']) && file_exists("uploads/" . $result_img['image'])) {
        unlink("uploads/" . $result_img['image']);
    }

    // Delete row
    $stmt = $conn->prepare("DELETE FROM eadmin WHERE product_id=?");
    $stmt->bind_param("i", $product_id);
    echo json_encode($stmt->execute() ? ["status" => "success"] : ["status" => "error", "message" => "Unable to delete product"]);
    $stmt->close();
    $stmt_img->close();
    $conn->close();
    exit;
}


// FETCH PRODUCTS FOR AJAX
if (isset($_GET['action']) && $_GET['action'] === 'fetch') {
    $search = isset($_GET['search']) ? trim($_GET['search']) : '';
    $category = isset($_GET['category']) ? trim($_GET['category']) : '';
    $subcategory = isset($_GET['subcategory']) ? trim($_GET['subcategory']) : '';
    $page = intval($_GET['page'] ?? 1);
    $indate = isset($_GET['indate']) ? trim($_GET['indate']) : '';

    $outdate = isset($_GET['outdate']) ? trim($_GET['outdate']) : '';
    ;
    $limit = 5;
    $offset = ($page - 1) * $limit;

    $filterSql = "WHERE 1=1";
    $params = [];
    $types = "";

    if ($search !== '') {
        $filterSql .= " AND (pbrand LIKE ? OR pprice LIKE ? OR pdiscount LIKE ? OR category LIKE ? OR subcategory LIKE ? OR pname LIKE ? OR pdiscription LIKE ?)";
        $like = "%$search%";
        $params = [$like, $like, $like, $like, $like, $like, $like];
        $types = "sssssss";
    }

    if ($category !== '' && $category !== 'All') {
        $filterSql .= " AND category=?";
        $params[] = $category;
        $types .= "s";
    }

    if ($subcategory !== '' && $subcategory !== 'All') {
        $filterSql .= " AND subcategory=?";
        $params[] = $subcategory;
        $types .= "s";
    }


    if ($indate == '')
        $indate = '1900-01-01';
    if ($outdate == '')
        $outdate = date('Y-m-d');
    $filterSql .= " AND pdate BETWEEN ? AND ?";
    $params[] = $indate;
    $params[] = $outdate;
    $types .= "ss";

    // COUNT TOTAL ROWS
    $count_sql = "SELECT COUNT(*) FROM eadmin $filterSql";
    $count_stmt = $conn->prepare($count_sql);
    if (!empty($params)) {
        $count_stmt->bind_param($types, ...$params);
    }
    $count_stmt->execute();
    $totalRows = $count_stmt->get_result()->fetch_row()[0];
    $totalPages = ceil($totalRows / $limit);
    $count_stmt->close();

    // FETCH PRODUCTS

    $data_sql = "SELECT * FROM eadmin $filterSql ORDER BY product_id DESC LIMIT ? OFFSET ?";

    $stmt = $conn->prepare($data_sql);
    $params_with_limit = $params;
    $types_with_limit = $types . "ii";  // add 2 integers

    $params_with_limit[] = (int) $limit;
    $params_with_limit[] = (int) $offset;

    $stmt->bind_param($types_with_limit, ...$params_with_limit);


    $stmt->execute();
    $products = $stmt->get_result();

    echo '<table class="productTable">
    <tr>
        <th>Category</th>
        <th>Sub Category</th>
        <th>Image</th>
        <th>Brand</th>
        <th>Date</th>
        <th>Stock-Quantity</th>
        <th>Price</th>
        <th>Discount %</th>
        <th>Option</th>
    </tr>';

    if ($products->num_rows > 0) {
        while ($row = $products->fetch_assoc()) {
            $imagePath = "uploads/" . htmlspecialchars($row['image']);
            echo '<tr>
                <td>' . htmlspecialchars($row['category']) . '</td>
                <td>' . htmlspecialchars($row['subcategory']) . '</td>
                <td>' . (!empty($row['image']) && file_exists($imagePath) ? '<img src="' . $imagePath . '" style="max-width:50px;">' : 'No image') . '</td>
                <td>' . htmlspecialchars($row['pbrand']) . '</td>
                <td>' . htmlspecialchars($row['pdate']) . '</td>

                <td>' . htmlspecialchars($row['quantity']) . '</td>
                <td>' . htmlspecialchars($row['pprice']) . '</td>
                <td>' . htmlspecialchars($row['pdiscount']) . '</td>
                <td>
                    <a href="edit_product.php?product_id=' . urlencode($row['product_id']) . '&page=' . urlencode($page) . '&category=' . urlencode($category) . '&subcategory=' . urlencode($subcategory) . '&search=' . urlencode($search) . '" class="editBtn btn btn-primary">Edit</a>
                    <button class="deleteBtn btn btn-danger" data-id="' . $row['product_id'] . '">Delete</button>
                </td>
            </tr>';
        }
    } else {
        echo '<tr><td colspan="8">No products found</td></tr>';
    }
    echo '</table>';

    // Pagination
    echo "<div class='pagination'>";
    $page = isset($_GET['page']) ? (int) $_GET['page'] : 1;

    if ($page > 1)
        echo "<button class='pageBtn' data-page='" . ($page - 1) . "'>Prev</button>";
    for ($i = 1; $i <= $totalPages; $i++) {
        $active = ($i == $page) ? "active" : "";
        echo "<button class='pageBtn $active' data-page='$i'>$i</button>";
    }
    if ($page < $totalPages)
        echo "<button class='pageBtn' data-page='" . ($page + 1) . "'>Next</button>";
    echo "</div>";

    $stmt->close();
    $conn->close();
    exit;
}



$catResult = $conn->query("SELECT DISTINCT category FROM eadmin ORDER BY category DESC");
$subcatResult = $conn->query("SELECT DISTINCT subcategory FROM eadmin ORDER BY subcategory DESC");

//-------------------------------------Import----------------------------------------//
if (isset($_POST['ajax']) && $_POST['ajax'] === "import") {

    if (!empty($_FILES['csv_file']['tmp_name'])) {

        $file = $_FILES['csv_file']['tmp_name'];

        if (($handle = fopen($file, 'r')) !== false) {

            fgetcsv($handle);

            while ($data = fgetcsv($handle, 1000, ',')) {

                $pname = $data[1];
                $category = $data[3];
                $subcategory = $data[4];
                $pbrand = $data[5];

                // Check duplicate
                $check = $conn->prepare("SELECT product_id FROM eadmin WHERE pname=? AND category=? AND subcategory=? AND pbrand=?");
                $check->bind_param("ssss", $pname, $category, $subcategory, $pbrand);
                $check->execute();
                $check->store_result();

                if ($check->num_rows == 0) {

                    $pdiscription = $data[2];
                    $pprice = (int) $data[6];
                    $pdiscount = (int) $data[7];
                    $image = $data[8];
                    $quantity = (int) $data[9];
                    $pdate = $data[10];
                    $pupdate = $data[11];

                    $insert_stmt = $conn->prepare("
                        INSERT INTO eadmin 
                        (pname, pdiscription, category, subcategory, pbrand, pprice, pdiscount, image, quantity, pdate, pupdate)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

                    $insert_stmt->bind_param(
                        "sssssiissss",
                        $pname,
                        $pdiscription,
                        $category,
                        $subcategory,
                        $pbrand,
                        $pprice,
                        $pdiscount,
                        $image,
                        $quantity,
                        $pdate,
                        $pupdate
                    );

                    $insert_stmt->execute();
                    $insert_stmt->close();
                }

                $check->close();
            }

            fclose($handle);

            echo json_encode(["success" => true, "message" => "Import Product Successfully"]);
        }
        exit;
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Product List</title>
    <link rel="stylesheet" href="pro_list.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

</head>

<body>
    <?php include("nav.php"); ?>

    <div class="main-content">
        <div id="move">
            <h1>Product Details</h1>
            <form method="POST" enctype="multipart/form-data" class="imex">
                <input type="file" name="csv_file" id="csv_file" accept=".csv" required>
                <button type="submit" name="import" id="import" class="btn btn-primary">Import CSV</button>
                <button type="submit" id="export" class="btn btn-primary">Export</button>
                <a href="estatus.php" id="qnt-stk">Quantity-Stock Detials </a>
                <a href="addproducts.php" id="a">Add Product</a>
            </form>


            <div id="search">
                <?php
                $category = isset($_GET['category']) ? trim($_GET['category']) : "";
                $subcategory = isset($_GET['subcategory']) ? trim($_GET['subcategory']) : "";
                $search = isset($_GET['search']) ? trim($_GET['search']) : "";
                ?>
                <span>Category:</span>
                <select id="filterCategory">
                    <option value="">All</option>
                    <?php while ($row = $catResult->fetch_assoc()):
                        $catValue = htmlspecialchars($row['category']);
                        ?>
                        <option value="<?= $catValue ?>" <?= ($catValue == $category) ? "selected" : "" ?>>
                            <?= $catValue ?>
                        </option>
                    <?php endwhile; ?>
                </select>

                <span>Subcategory:</span>
                <select id="filterSubcategory">
                    <option value="">All</option>
                    <?php while ($row = $subcatResult->fetch_assoc()):
                        $subValue = htmlspecialchars($row['subcategory']);
                        ?>
                        <option value="<?= $subValue ?>" <?= ($subValue == $subcategory) ? "selected" : "" ?>>
                            <?= $subValue ?>
                        </option>
                    <?php endwhile; ?>
                </select>

                <span>Search:</span>
                <input type="text" id="searchbox" value="<?= htmlspecialchars($search) ?>">


                <label>Start Date</label><input type="date" id="indate">
                <label>End Date</label><input type="date" id="outdate">
                <input type="submit" value="submit" id="dateSubmit">
                <input type="button" value="Reset" id="clearFilters" class="reset">
            </div>
            <div class="productTable"></div>
        </div>
    </div>

    <script>
        $(function () {
            function fetchProducts(page) {

                if (typeof page === "undefined") {
                    let urlParams = new URLSearchParams(window.location.search);
                    page = parseInt(urlParams.get('page')) || 1;
                }

                $.ajax({
                    url: "",
                    type: "GET",
                    data: {
                        action: "fetch",
                        search: $("#searchbox").val(),
                        category: $("#filterCategory").val(),
                        subcategory: $("#filterSubcategory").val(),
                        page: page,
                        indate: $("#indate").val(),
                        outdate: $("#outdate").val()
                    },
                    success: function (data) {
                        $(".productTable").html(data);
                    }
                });
            }


            fetchProducts();


            $("#searchbox, #filterCategory, #filterSubcategory").on("keyup change", function () {
                fetchProducts(1);
            });

            $("#dateSubmit").on("click", function () {
                fetchProducts(1);
            });

            $("#clearFilters").on("click", function () {
                $("#filterCategory").val("");
                $("#filterSubcategory").val("");
                $("#searchbox").val("");
                $("#indate").val("");
                $("#outdate").val("");
                fetchProducts(1);
            });


            $(document).on("click", ".pageBtn", function () {
                let page = $(this).data("page");
                fetchProducts(page);
            });
        });



        $(document).on("click", ".deleteBtn", function () {
            if (!confirm("Are you sure you want to delete this product?")) return;

            let button = $(this);
            let product_id = button.data("id");

            $.ajax({
                url: "",
                type: "POST",
                data: { action: "delete", product_id: product_id },
                dataType: "json",
                success: function (res) {
                    if (res.status === "success") {
                        button.closest("tr").fadeOut(function () { $(this).remove(); });
                        alert("Product deleted successfully!");
                    } else {
                        alert("Delete failed: " + res.message);
                    }
                }
            });


            $("#export").on("click", function () {
                window.location.href = "export.php";
            });


            $("#import").on("click", function (e) {
                e.preventDefault();
                let fileinput = $("#csv_file")[0].files[0];
                if (!fileinput) {
                    alert("Select the file");
                }

                let formdata = new FormData();
                formdata.append("ajax", "import");
                formdata.append("csv_file", fileinput);

                $.ajax({
                    type: "POST",
                    url: "",
                    data: formdata,
                    processData: false,
                    contentType: false,
                    dataType: "json",
                    success: function (response) {
                        if (response.success) {
                            alert(response.message);
                            location.reload();
                        }
                        else {
                            alert(response.message);
                        }
                    }
                });
            });

        });

    </script>

</body>

</html>