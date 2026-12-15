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

// ---------------- SHOW CATEGORY FOR EDIT ----------------
if (!isset($_GET['category_id'])) {
    die("No category specified");
}
$category_id = $_GET['category_id'];

$stmt = $conn->prepare("SELECT id, category FROM ecategory WHERE id = ?");
$stmt->bind_param("i", $category_id);
$stmt->execute();
$result_getcat = $stmt->get_result();

// ---------------- UPDATE CATEGORY ----------------
if (isset($_POST['action']) && $_POST['action'] == "categoryupdate") {

    $id = $_POST['editcatid'];
    $categoryupdate = trim($_POST['editcatcategory']);

    if ($categoryupdate === "") {
        echo json_encode(["success" => false, "message" => "Category name cannot be empty"]);
        exit;
    }

    $stmt0 = $conn->prepare("SELECT category FROM ecategory WHERE id = ?");
    $stmt0->bind_param("i", $id);
    $stmt0->execute();
    $current_result = $stmt0->get_result();
    $current_row = $current_result->fetch_assoc();
    $current_category_name = $current_row['category'];
    $stmt0->close();



    $check_stmt = $conn->prepare("SELECT id , category FROM ecategory WHERE category = ? AND id != ?");
    $check_stmt->bind_param("si", $categoryupdate, $id);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();

    if ($check_result->num_rows > 0) {
        echo json_encode(["success" => false, "message" => "Category already exists"]);
        exit;
    }

    // Proceed to update
    $stmt3 = $conn->prepare("UPDATE ecategory SET category = ? WHERE id = ?");
    $stmt3->bind_param("si", $categoryupdate, $id);

    $stmt4 = $conn->prepare("UPDATE eadmin SET category = ? WHERE category = ?");
    $stmt4->bind_param("ss", $categoryupdate, $current_category_name);

    if ($stmt3->execute() && $stmt4->execute()) {
        echo json_encode(["success" => true, "message" => "Category updated successfully"]);
    } else {
        echo json_encode(["success" => false, "message" => "Error updating category"]);
    }
    exit;
}

$conn->close();
?>

<!DOCTYPE html>
<html>

<head>
    <title>Edit Category</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <?php include("nav.php") ?>
    <style>
        
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
        }

        
        #editcategorytable {
            background-color: #fff;
            max-width: 600px;
            margin: 50px auto;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

    
        h1,
        h2 {
            text-align: center;
            margin: 0;
            color: #333;
        }

        h2 {
            margin-bottom: 20px;
            font-weight: normal;
            color: #666;
        }


        label {
            display: block;
            margin-top: 15px;
            margin-bottom: 5px;
            font-weight: bold;
            color: #333;
        }

        /* Inputs */
        input[type="text"],
        input[type="hidden"] {
            width: 100%;
            padding: 10px;
            border-radius: 4px;
            border: 1px solid #ccc;
            box-sizing: border-box;
            background-color: #fff;
        }

        /* Buttons */
        button.saveBtn {
            width: 100%;
            padding: 12px;
            margin-top: 25px;
            background-color: #28a745;
            border: none;
            border-radius: 4px;
            color: white;
            font-size: 16px;
            cursor: pointer;
        }

        button.saveBtn:hover {
            background-color: #218838;
        }

        /* Message Box */
        #message {
            margin-top: 20px;
            text-align: center;
            font-weight: bold;
        }

        /* Back Link */
        a {
            display: inline-block;
            margin-top: 20px;
            color: #007bff;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        /* Responsive */
        @media (max-width: 768px) {
            #editcategorytable {
                width: 90%;
                padding: 20px;
                margin: 20px auto;
            }
        }
    </style>
</head>

<body>

    <form id="editcategorytable">
        <?php while ($row = $result_getcat->fetch_assoc()): ?>
            <label>Category Id</label>
            <span><?= htmlspecialchars($row['id']) ?></span><br>
            <input type="hidden" name="editcatid" value="<?= $row['id'] ?>">

            <label>Category Name</label>
            <input type="text" name="editcatcategory" value="<?= htmlspecialchars($row['category']) ?>">
            <button type="button" class="saveBtn">Save</button>
        <?php endwhile; ?>
        <div id="message"></div>

        <?php
        $category_id = $_GET['category_id'];
        $page = $_GET['page'];
        $category = $_GET['category'];
        $search = $_GET['search'];
        ?>
        <a
            href="category_list.php?category_id=<?= $category_id ?>&page=<?= $page ?>&category=<?= $category ?>&search=<?= $search ?>">⬅
            Back to list</a>
    </form>


    <script>
        $(document).ready(function () {
            // Save category
            $(document).on("click", ".saveBtn", function () {
                let form = $(this).closest("form");

                let formData = new FormData();
                formData.append("action", "categoryupdate");
                formData.append("editcatid", form.find("input[name='editcatid']").val().trim());
                formData.append("editcatcategory", form.find("input[name='editcatcategory']").val().trim());

                $.ajax({
                    type: "POST",
                    url: "",
                    data: formData,
                    dataType: "json",
                    processData: false,
                    contentType: false,
                    success: function (response) {
                        alert(response.message);
                        $("#message").html('<span style="color:green;">' + response.message + '</span>');
                        let page = new URLSearchParams(window.location.search).get('page') || 1;
                        let category = new URLSearchParams(window.location.search).get('category') || " ";
                        let search = new URLSearchParams(window.location.search).get('search') || "";
                        window.location.href = "category_list.php?page=" + page + "&category=" + category + "&search=" + search;


                    },
                    error: function (xhr, status, error) {
                        alert("Ajax error: " + error);
                    }
                });
            });
        });
    </script>

</body>

</html>