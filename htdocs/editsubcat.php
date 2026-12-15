<?php
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: u.php");
    exit;
}


// -------------------- Database Connection --------------------
require_once __DIR__ . '/db.php';

$conn = db_connect();
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$subcategory_id = isset($_GET["subcategory_id"]) ? (int) $_GET["subcategory_id"] : 0;

// ----------------- Show Subcategory -----------------
$stmt1 = $conn->prepare("
    SELECT s.id, s.subcategory, s.category_id, c.category 
    FROM esubcategory s 
    LEFT JOIN ecategory c ON s.category_id = c.id 
    WHERE s.id = ?");
$stmt1->bind_param("i", $subcategory_id);
$stmt1->execute();
$result1 = $stmt1->get_result();
$subcat = $result1->fetch_assoc();

// ----------------- Category List -----------------
$stmt2 = $conn->prepare("SELECT id, category FROM ecategory ORDER BY id ASC");
$stmt2->execute();
$result2 = $stmt2->get_result();

// ----------------- Subcategory list -----------------
$stmtsub = $conn->prepare("SELECT id, subcategory FROM esubcategory");
$stmtsub->execute();
$result3 = $stmtsub->get_result();



// ----------------- Update Subcategory -----------------
if (isset($_POST['action']) && $_POST['action'] == "update_name") {

    $cat_id = intval($_POST['cat_id']); 
    $sub_id = intval($_POST['sub_id']); 
    $sub_name = trim($_POST['sub_name']); 

    if ($sub_name == "") {
        echo json_encode(["success" => false, "message" => "Subcategory cannot be empty"]);
        exit;
    }

    // Get old subcategory + old category
    $stmt0 = $conn->prepare("
        SELECT s.subcategory, c.category 
        FROM esubcategory s 
        LEFT JOIN ecategory c ON s.category_id = c.id
        WHERE s.id=?
    ");
    $stmt0->bind_param("i", $sub_id);
    $stmt0->execute();
    $oldData = $stmt0->get_result()->fetch_assoc();

    $old_sub_name = $oldData['subcategory'];
    $old_category_name = $oldData['category'];

    // Get new category name
    $stmtCat = $conn->prepare("SELECT category FROM ecategory WHERE id=?");
    $stmtCat->bind_param("i", $cat_id);
    $stmtCat->execute();
    $catData = $stmtCat->get_result()->fetch_assoc();
    $new_category_name = $catData['category'];

    // Check duplicates
    $stmtCheck = $conn->prepare("SELECT id FROM esubcategory WHERE category_id=? AND subcategory=? AND id<>?");
    $stmtCheck->bind_param("isi", $cat_id, $sub_name, $sub_id);
    $stmtCheck->execute();

    if ($stmtCheck->get_result()->num_rows > 0) {
        echo json_encode(["success" => false, "message" => "This subcategory already exists in this category!"]);
        exit;
    }

    // Update esubcategory
    $stmt1 = $conn->prepare("UPDATE esubcategory SET subcategory=?, category_id=? WHERE id=?");
    $stmt1->bind_param("sii", $sub_name, $cat_id, $sub_id);
    $success1 = $stmt1->execute();

    // Update all products: subcategory
    $stmt2 = $conn->prepare("UPDATE eadmin SET subcategory=? WHERE subcategory=?");
    $stmt2->bind_param("ss", $sub_name, $old_sub_name);
    $success2 = $stmt2->execute();

    // Update all products: category
    $stmt3 = $conn->prepare("UPDATE eadmin SET category=? WHERE subcategory=?");
    $stmt3->bind_param("ss", $new_category_name, $sub_name);
    $success3 = $stmt3->execute();

    if ($success1 && $success2 && $success3) {
        echo json_encode(["success" => true, "message" => "Category & Subcategory updated successfully"]);
    } else {
        echo json_encode(["success" => false, "message" => "Error updating"]);
    }

    exit;
}

?>

<!DOCTYPE html>
<html>

<head>
    <title>Edit Sub-Category</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="editsubcat.css">
</head>

<body>
    <?php include("nav.php") ?>

    <div id="content">
        <h2>Edit Sub-Category</h2>


        <form id="subtable">
            <?php if ($subcat): ?>
                <input type="hidden" name="sub_id" value="<?= $subcat['id'] ?>">
                <input type="hidden" name="cat_id" value="<?= $subcat['category_id'] ?>">

                <label>Category:</label><br>
                <select name="cat_sel">
                    <option value="">---Select---</option>
                    <?php while ($row = $result2->fetch_assoc()): ?>
                        <option value="<?= $row['id'] ?>" <?= ($row['id'] == $subcat['category_id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($row['category']) ?>
                        </option>
                    <?php endwhile; ?>
                </select><br>

                <label>Sub-Category Name:</label><br>
                <input type="text" name="sub_cat" value="<?= htmlspecialchars($subcat['subcategory']) ?>"><br><br>
                <button type="button" id="saveBtn">Save</button>
            <?php endif; ?>
            
            <?php 
            $subcategory_id=$_GET['subcategory_id'];
            $page=$_GET['page'];
            $cat=$_GET['subcat'];
            $subcat=$_GET['subcat'];
            $search=$_GET['search'];
            ?>
            <a href="subcategory_list.php?subcategory_id=<?=$subcategory_id?>&page=<?=$page?>&cat=<?=$cat?>subcat=<?=$subcat?>search=<?=$search?>">Back</a>
            <div id="message"></div>
        </form>
    </div>

    <script>

        $("#saveBtn").click(function (e) {
            e.preventDefault(); 

            let sub_id = $("input[name='sub_id']").val();
            let cat_id = $("select[name='cat_sel']").val(); 
            let sub_name = $("input[name='sub_cat']").val().trim();

            if (sub_name === "") { alert("Subcategory cannot be empty"); return; }
            if (cat_id === "") { alert("Select a category"); return; }

            $.ajax({
                url: "", 
                type: "POST",
                data: { action: "update_name", sub_id, cat_id, sub_name },
                dataType: "json",
                success: function (res) {
                    alert(res.message);
                    $("#message").text(res.message);

                    if (res.success) {

                        $("input[name='cat_id']").val(cat_id);

                        $("input[name='sub_cat']").prop("readonly", true).css("background-color", "#ffffff");
                        let page = new URLSearchParams(window.location.search).get('page') || '';
                        let cat = new URLSearchParams(window.location.search).get('cat') || '';
                        let subcat = new URLSearchParams(window.location.search).get('subcat') || '';
                        let search = new URLSearchParams(window.location.search).get('search') || '';
                        window.location.href = "subcategory_list.php?page=" + page + "&cat=" + cat + "&subcat=" + subcat + "&search=" + encodeURIComponent(search);
                    }
                },
                error: function () {
                    alert("AJAX request failed");
                }
            });
        });

    </script>

</body>

</html>