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

$limit = 5;
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
if ($page < 1)
    $page = 1;
$offset = ($page - 1) * $limit;

// ----------------- Show Subcategories -----------------
$search = isset($_GET['search']) ? trim($_GET['search']) : "";

$sql_count = "SELECT COUNT(*) AS total FROM esubcategory s 
              LEFT JOIN ecategory c ON s.category_id = c.id";
$sql_data = "SELECT s.id, s.subcategory, s.category_id,
              c.category   FROM esubcategory s 
             LEFT JOIN ecategory c ON s.category_id = c.id";

if ($search !== "") {
    $search_like = "%$search%";
    $search_int = intval($search); // for ID search

    $sql_count .= " WHERE s.subcategory LIKE ? OR c.category LIKE ? OR s.id = ? OR s.category_id = ?";
    $sql_data .= " WHERE s.subcategory LIKE ? OR c.category LIKE ? OR s.id = ? OR s.category_id = ?";
}

$sql_data .= " ORDER BY s.id DESC LIMIT ? OFFSET ?";

if (isset($_GET['ajax']) && $_GET['ajax'] == 'showsub') {
    // Count total rows
    $search = isset($_GET['search']) ? trim($_GET['search']) : "";
    $cat = isset($_GET['cat']) ? intval($_GET['cat']) : 0;
    $subcat = isset($_GET['subcat']) ? intval($_GET['subcat']) : 0;

    $sql_count = "SELECT count(*) AS total FROM esubcategory s
                     left join ecategory c on s.category_id = c.id where 1";

    $sql_data = "SELECT s.id,s.category_id,s.subcategory,
                    c.category from esubcategory s 
                    left join ecategory c on  s.category_id = c.id where 1";


    $params = [];
    $types = "";

    if ($search !== "") {
        $sql_count .= " AND (s.subcategory like ? or c.category like ? or s.id = ? or s.category_id=?)";
        $sql_data .= " AND (s.subcategory like ? or c.category like ? or s.id = ? or s.category_id=?)";
        $search_like = "%$search%";
        $search_int = intval($search);
        $params = array_merge($params, [$search_like, $search_like, $search_int, $search_int]);
        $types .= "ssii";

    }

    if ($cat > 0) {
        $sql_count .= " AND s.category_id=?";
        $sql_data .= " AND s.category_id=?";
        $params[] = $cat;
        $types .= "i";
    }

    if ($subcat > 0) {
        $sql_count .= " AND s.id=?";
        $sql_data .= " AND s.id=?";
        $params[] = $subcat;
        $types .= "i";
    }

    $sql_data .= " ORDER BY s.id DESC LIMIT ? OFFSET ?";
    $paramsWithLimit = $params;
    $paramsWithLimit[] = $limit;
    $paramsWithLimit[] = $offset;
    $typesWithLimit = $types . "ii";


    $stmt_count = $conn->prepare($sql_count);
    if (!empty($params)) {
        $stmt_count->bind_param($types, ...$params);
    }

    $stmt_count->execute();
    $totalRows = $stmt_count->get_result()->fetch_assoc()['total'];
    $totalPages = ceil($totalRows / $limit);

    $stmt_data = $conn->prepare($sql_data);
    $stmt_data->bind_param($typesWithLimit, ...$paramsWithLimit);
    $stmt_data->execute();
    $result1 = $stmt_data->get_result();



    $subcat = [];
    while ($row = $result1->fetch_assoc()) {
        $subcat[] = $row;
    }

    echo json_encode([
        'data' => $subcat,
        'totalPages' => $totalPages,
        'currentPage' => $page
    ]);

    exit;
}

// ----------------- Category List -----------------
$stmt2 = $conn->prepare("SELECT id, category FROM ecategory ORDER BY id ASC");
$stmt2->execute();
$result2 = $stmt2->get_result();

// ----------------- Add Subcategory -----------------
if (isset($_POST["action"]) && $_POST['action'] == "1") {
    $category_id = intval($_POST["category"]);
    $subcategory = trim($_POST["addsub"]);

    if (empty($category_id) || empty($subcategory)) {
        echo json_encode(["success" => false, "message" => "Select Category"]);
        exit;
    }

    $stmt_check = $conn->prepare("SELECT id FROM esubcategory WHERE REPLACE(subcategory, ' ', '') = REPLACE(?, ' ', '') AND category_id = ?");
    $stmt_check->bind_param("si", $subcategory, $category_id);
    $stmt_check->execute();
    $result = $stmt_check->get_result();

    if ($result->num_rows > 0) {
        echo json_encode(["success" => false, "message" => "This subcategory already exists under this category!"]);
        exit;
    } else {
        $stmt4 = $conn->prepare("INSERT INTO esubcategory (category_id, subcategory) VALUES (?, ?)");
        $stmt4->bind_param("is", $category_id, $subcategory);
        if ($stmt4->execute()) {
            echo json_encode(["success" => true, "message" => "Inserted Successfully"]);
            exit;
        }
    }
}

/////////////Delete//////////////////
if (isset($_POST["action"]) && $_POST['action'] == "delete") {
    $sub_id = intval($_POST["sub_id"]);
    $stmt = $conn->prepare("DELETE FROM esubcategory WHERE id = ?");
    $stmt->bind_param("i", $sub_id);
    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Deleted Successfully"]);
    } else {
        echo json_encode(["success" => false, "message" => "Delete failed"]);
    }
    exit;
}
$stmtcat = $conn->prepare("SELECT * FROM ecategory");
$stmtcat->execute();
$ans = $stmtcat->get_result();


$stmtsub = $conn->prepare("SELECT id,subcategory FROM esubcategory");
$stmtsub->execute();
$ans2 = $stmtsub->get_result();

?>
<!DOCTYPE html>
<html>

<head>
    <title>Sub-Category</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

    <link rel="stylesheet" href="subcategory_list.css">
    <style>


    </style>
</head>

<body>
    <?php include("nav.php") ?>
    <div class="container">
        <div id="move">
            <h2>Add Product</h2>
            <form id="addform">
                <input type="hidden" name="action">
                <label>Category</label>
                <select id="category" name="category">
                    <option value="">---Select---</option>
                    <?php while ($row = $result2->fetch_assoc()): ?>
                        <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['category']) ?></option>
                    <?php endwhile ?>
                </select>
                <label>Add Sub-Category</label>
                <input type="text" name="addsub">
                <input type="submit" value="Submit">
            </form>

            <?php
            $cat = isset($_GET['cat']) ? intval(($_GET['cat'])) : "";
            $subcat = isset($_GET['subcat']) ? intval($_GET['subcat']) : "";
            $search = isset($_GET['search']) ? ($_GET['search']) : "";
            ?>
            <div id="filters">
                <span>Select category</span>
                <select name="cat" id="cat">
                    <option>--All category--</option>
                    <?php while ($row = $ans->fetch_assoc()): ?>
                        <option value="<?= $row['id'] ?>" <?= $cat == $row['id'] ? "selected" : "" ?>>
                            <?= htmlspecialchars($row['category']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>

                <span>Sub category</span>
                <select name="subcat" id="subcat">
                    <option>--All Sub category--</option>
                    <?php while ($row2 = $ans2->fetch_assoc()): ?>
                        <option value="<?= $row2['id'] ?>" <?= $subcat == $row2['id'] ? "selected" : "" ?>>
                            <?= htmlspecialchars($row2['subcategory']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>

                <span for="searchbox">Search:</span>
                <input type="text" id="searchbox" placeholder="Search by ID or Name"
                    value="<?= htmlspecialchars($search) ?>">

                <input type="button" id="reset" value="Reset">

            </div>
            <br>
            <div id="contentArea">
                <table id="subtable">
                    <tr>
                        <th>Category ID</th>
                        <th>Category</th>
                        <th>Sub-Category ID</th>
                        <th>Sub-Category</th>
                        <th>Option</th>
                    </tr>
                </table>
                <div id="pagination" style="margin-top: 10px;"></div>
            </div>
        </div>
        <script>
            $(document).ready(function () {

                loadSubcategories();

                let urlPage = new URLSearchParams(window.location.search).get('page') || 1;
                loadSubcategories(urlPage);
                ///////////////add///////////////
                $("#addform").on("submit", function (e) {
                    e.preventDefault();
                    let category = $("#category").val();
                    let subcat = $("input[name='addsub']").val().trim().replace(/\s+/g, ' ');
                    if (!category || !subcat) { alert("Select category and enter subcategory"); return; }

                    let formData = new FormData(this);
                    formData.append("action", "1");

                    $.ajax({
                        url: "",
                        method: "POST",
                        data: formData,
                        processData: false,
                        contentType: false,
                        dataType: "json",
                        success: function (response) {
                            alert(response.message);
                            if (response.success) {
                                $("#addform")[0].reset();
                                loadSubcategories();
                            }
                        }
                    });
                });

                

                $(document).on("click", ".deleteBtn", function () {
                    if (!confirm("Are you sure?")) return;

                    let row = $(this).closest("tr");
                    let sub_id = row.find("td:nth-child(3)").text();

                    $.ajax({
                        url: "",
                        method: "POST",
                        data: { action: "delete", sub_id: sub_id },
                        dataType: "json",
                        success: function (response) {
                            alert(response.message);
                            if (response.success) loadSubcategories();
                        }
                    });
                });


         
                $("#cat, #subcat").on("change", function () {
                    loadSubcategories(1);
                });

                $("#searchbox").on("keyup", function () {
                    loadSubcategories(1);
                });

                $("#reset").click(function () {


                    $("#searchbox").val("");
                    $("#cat").val("");
                    $("#subcat").val("");


                    loadSubcategories(1);


                    window.history.replaceState({}, document.title, "subcategory_list.php");
                });

            });

            function loadSubcategories(page) {

                if (typeof page === "undefined") {
                    let urlParams = new URLSearchParams(window.location.search);
                    page = parseInt(urlParams.get('page')) || 1;
                }
                let cat = parseInt($("#cat").val()) || '';
                let subcat = parseInt($("#subcat").val()) || '';
                let search = $("#searchbox").val().trim() || '';

                $.ajax({
                    url: "",
                    data: { ajax: "showsub", page: page, search: search, cat: cat, subcat: subcat },
                    dataType: "json",
                    success: function (res) {
                        let tableBody = $("#subtable");
                        tableBody.find("tr:gt(0)").remove();

                        res.data.forEach(row => {
                            tableBody.append(`
                    <tr>
                        <td>${row.category_id}</td>
                        <td>${row.category ?? 'No Category'}</td>
                        <td>${row.id}</td>
                        <td>${row.subcategory}</td>
                        <td>
                            <a href="editsubcat.php?subcategory_id=${row.id}&page=${page}&cat=${cat}&subcat=${subcat}&search=${search}" class="editBtn btn btn-primary">Edit</a>
                            <button class="deleteBtn btn-danger">Delete</button>
                        </td>
                    </tr>
                    `);
                        });

                        let pagination = $("#pagination");
                        pagination.empty();
                        if (res.totalPages > 1) {
                            if (page > 1) pagination.append(`<button class="pageBtn" data-page="${page - 1}" data-search="${search}">Prev</button>`);
                            for (let i = 1; i <= res.totalPages; i++) {
                                pagination.append(`<button class="pageBtn ${i === page ? 'active' : ''}" data-page="${i}" data-search="${search}">${i}</button>`);

                            }
                            if (page < res.totalPages) pagination.append(`<button class="pageBtn" data-page="${page + 1}" data-search="${search}">Next</button>`);
                        }

                        $(".pageBtn").click(function () {

                            loadSubcategories($(this).data("page"), $(this).data("search"));
                        });
                    }
                });
            }
        </script>

</body>

</html>