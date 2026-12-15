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

///////////////////////// ADD CATEGORY //////////////////////
if (isset($_POST['action']) && $_POST['action'] === 'addcategory') {
    $category = trim($_POST['addcategoryvalue']);


    if (empty($category)) {
        echo json_encode(["success" => false, "message" => "Category name cannot be empty or spaces only"]);
        exit;
    }

    $stmt_check = $conn->prepare("SELECT id FROM ecategory WHERE REPLACE(category, ' ', '') = REPLACE(?, ' ', '')");
    $stmt_check->bind_param("s", $category);
    $stmt_check->execute();
    $result_check = $stmt_check->get_result();

    if ($result_check->num_rows > 0) {
        echo json_encode(["success" => false, "message" => "Category already exists"]);
        exit;
    } else {
        // Insert new category
        $stmt = $conn->prepare("INSERT INTO ecategory (category) VALUES(?)");
        $stmt->bind_param("s", $category);
        if ($stmt->execute()) {
            echo json_encode(["success" => true, "message" => "Category added successfully"]);
        } else {
            echo json_encode(["success" => false, "message" => "Error adding category"]);
        }
        $stmt->close();
    }

    $stmt_check->close();
    exit;
}

///////////////////////// SHOW CATEGORY WITH PAGINATION ////////////////////
if (isset($_GET['ajax']) && $_GET['ajax'] == "getcategory") {
    $limit = isset($_GET['limit']) ? intval($_GET['limit']) : 5;
    $page = isset($_GET['page']) ? intval($_GET['page']) : 1;
    $offset = ($page - 1) * $limit;

    $search = isset($_GET['search']) ? trim($_GET['search']) : "";
    $selectCategory = isset($_GET['selectcat']) && $_GET['selectcat'] !== "" ? intval($_GET['selectcat']) : "";

    $query = "SELECT * FROM ecategory WHERE 1";
    $countQuery = "SELECT COUNT(*) AS total FROM ecategory WHERE 1";
    $params = [];
    $types = "";

    if ($selectCategory !== "") {
        $query .= " AND id = ?";
        $countQuery .= " AND id = ?";
        $params[] = $selectCategory;
        $types .= "i";
    }

    if ($search !== "") {
        $query .= " AND (category LIKE ? OR id = ?)";
        $countQuery .= " AND (category LIKE ? OR id = ?)";

        $idSearch = is_numeric($search) ? intval($search) : 0; // only numbers for id
        $params[] = "%{$search}%";
        $params[] = $idSearch;
        $types .= "si";
    }

    
    $stmt_count = $conn->prepare($countQuery);
    if (!empty($params)) {
        $stmt_count->bind_param($types, ...$params);
    }
    $stmt_count->execute();
    $total = $stmt_count->get_result()->fetch_assoc()['total'];

    // Add ordering and pagination
    $query .= " ORDER BY id DESC LIMIT ?, ?";
    $paramsWithLimit = $params;
    $typesWithLimit = $types . "ii";
    $paramsWithLimit[] = $offset;
    $paramsWithLimit[] = $limit;

    $stmt = $conn->prepare($query);
    $stmt->bind_param($typesWithLimit, ...$paramsWithLimit);
    $stmt->execute();
    $result = $stmt->get_result();

    $categories = [];
    while ($row = $result->fetch_assoc()) {
        $categories[] = $row;
    }

    echo json_encode([
        "data" => $categories,
        "total_pages" => ceil($total / $limit),
        "current_page" => $page
    ]);
    exit;
}

///////////////////////// UPDATE CATEGORY //////////////////////
if (isset($_POST['action']) && $_POST['action'] == "categoryupdate") {
    $id = $_POST['editcatid'];
    $categoryupdate = $_POST['editcatcategory'];

    $stmt3 = $conn->prepare("UPDATE ecategory SET category = ? WHERE id = ?");
    $stmt3->bind_param("si", $categoryupdate, $id);

    if ($stmt3->execute()) {
        echo json_encode(["success" => true, "message" => "Category updated successfully"]);
    } else {
        echo json_encode(["success" => false, "message" => "Error updating category"]);
    }
    exit;
}

///////////////////////// DELETE CATEGORY //////////////////////
if (isset($_POST['action']) && $_POST['action'] === "categorydelete") {
    $id = $_POST['deletecatid'];

    $stmt_del_sub = $conn->prepare("DELETE FROM esubcategory WHERE category_id = ?");
    $stmt_del_sub->bind_param("i", $id);
    $stmt_del_sub->execute();

    $stmt_del_cat = $conn->prepare("DELETE FROM ecategory WHERE id = ?");
    $stmt_del_cat->bind_param("i", $id);

    if ($stmt_del_cat->execute()) {
        echo json_encode([
            "success" => true,
            "message" => "Category and its subcategories deleted successfully"
        ]);
    } else {
        echo json_encode([
            "success" => false,
            "message" => "Error deleting category"
        ]);
    }
    exit;
}


$selectstmt = $conn->prepare("SELECT * FROM ecategory");
$selectstmt->execute();
$allCategories = $selectstmt->get_result();

$conn->close();
?>

<!DOCTYPE html>
<html>

<head>
    <title>Category Management</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="category_list.css">

</head>

<body>
    <?php include("nav.php") ?>

    <div id="container">
        <div id="move">

            <?php

            $category = isset($_GET['category']) ? ($_GET['category']) : "";
            $search = isset($_GET['search']) ? ($_GET['search']) : "";

            ?>

            <form id="categoryform">
                <label>Add Category</label>
                <input type="text" id="addcategoryvalue" name="addcategoryvalue" placeholder="Enter new category">
                <button type="submit" id="addsubmit">Submit</button>
            </form>

            <div id="search">
                <span for="dropdowncat">Select:</span>
                <select name="category" id="category">
                    <option value="">--All Categories--</option>
                    <?php while ($option = $allCategories->fetch_assoc()): ?>
                        <option value="<?= $option['id'] ?>" <?= $option['id'] == $category ? "selected" : "" ?>>
                            <?= htmlspecialchars($option['category']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>

                <span for="searchbox">Search:</span>
                <input type="text" id="searchbox" value="<?= htmlspecialchars($search) ?>">
                <input type="button" id="reset" value="Reset">
            </div>

            <table id="editcategorytable">
                <tr>
                    <th>Id No</th>
                    <th>Category</th>
                    <th>Options</th>
                </tr>
            </table>
            <div id="paginationContainer"></div>
        </div>


    </div>
    <script>
        $(document).ready(function () {
            let currentSearch = "";
            let currentSelect = "";

            function loadCategories(page = 1) {
                $("#editcategorytable tr:not(:first)").remove();
                currentSelect = $("#category").val();
                currentSearch = $("#searchbox").val();



                $.ajax({
                    type: "GET",
                    url: "",
                    data: { ajax: "getcategory", page: page, limit: 5, search: currentSearch, selectcat: currentSelect },
                    dataType: "json",
                    success: function (response) {
                        if (response.data && response.data.length > 0) {
                            response.data.forEach(cat => {
                                $("#editcategorytable").append(`
                            <tr>
                                <td>${cat.id}</td>
                                <td>${cat.category}</td>
                                <td>
                                    <a href="edit_category.php?category_id=${cat.id}&page=${response.current_page}&category=${currentSelect}&search=${currentSearch}" class="editBtn btn btn-primary">Edit</a>
                                    <button class="deleteBtn btn btn-danger" data-id="${cat.id} ">Delete</button>
                                </td>
                            </tr>
                        `);
                            });

                            let paginationHTML = "";


                            if (response.current_page > 1) {
                                paginationHTML += `<button class="pageBtn" data-page="${response.current_page - 1}">Prev</button>`;
                            }

                            for (let i = 1; i <= response.total_pages; i++) {
                                paginationHTML += `<button class="pageBtn ${i === response.current_page ? 'active' : ''}" data-page="${i}">${i}</button>`;
                            }

                            if (response.total_pages > response.current_page) {
                                paginationHTML += `<button class="pageBtn" data-page="${response.current_page + 1}">Next</button>`;
                            }

                            $("#paginationContainer").html(paginationHTML);
                        } else {
                            $("#editcategorytable").append("<tr><td colspan='3'>No categories found.</td></tr>");
                            $("#paginationContainer").html("");
                        }
                    },
                    error: function (xhr, status, error) {
                        alert("Ajax error: " + error);
                    }
                });
            }

            let urlPage = new URLSearchParams(window.location.search).get('page') || 1;
            loadCategories(parseInt(urlPage));

            // Pagination 
            $(document).on("click", ".pageBtn", function () {
                let page = $(this).data("page");
                loadCategories(page);
            });

            // Add category
            $("#categoryform").submit(function (e) {
                e.preventDefault();
                let formData = new FormData();
                formData.append("action", "addcategory");
                let categoryValue = $("#addcategoryvalue").val().trim();
                formData.append("addcategoryvalue", categoryValue);

                $.ajax({
                    type: "POST",
                    url: "",
                    data: formData,
                    dataType: "json",
                    processData: false,
                    contentType: false,
                    success: function (response) {
                        alert(response.message);
                        $("#addcategoryvalue").val("");
                        loadCategories();
                    },
                    error: function (xhr, status, error) {
                        alert("Ajax error: " + error);
                    }
                });
            });

            // Search input
            $("#searchbox").on("keyup", function () {
                loadCategories(1);
            });

            // Dropdown filter
            $("#category").on("change", function () {

                loadCategories(1);
            });

            // Delete category
            $(document).on("click", ".deleteBtn", function () {
                let id = $(this).data("id");
                if (!confirm("Are you sure you want to delete this category?")) return;

                let formData = new FormData();
                formData.append("action", "categorydelete");
                formData.append("deletecatid", id);

                $.ajax({
                    type: "POST",
                    url: "",
                    data: formData,
                    dataType: "json",
                    processData: false,
                    contentType: false,
                    success: function (response) {
                        alert(response.message);
                        loadCategories();
                    },
                    error: function (xhr, status, error) {
                        alert("Ajax error: " + error);
                    }
                });
            });

            $("#reset").click(function () {

                $("#searchbox").val("");
                $("#category").val("");
                loadCategories(1);
                window.history.replaceState({}, document.title, "category_list.php");
            });

        });
    </script>
</body>

</html>