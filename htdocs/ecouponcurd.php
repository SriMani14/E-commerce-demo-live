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

// Delete coupon
if (isset($_POST["ajax"]) && $_POST['ajax'] === "delete_coupon") {
    $id = $_POST['id'];
    $stmt = $conn->prepare("DELETE FROM ecoupons WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Coupon Deleted Successfully!"]);
    } else {
        echo json_encode(["success" => false, "message" => "Failed to delete coupon!"]);
    }
    exit;
}

// Filter coupons
if (isset($_POST['ajax']) && $_POST['ajax'] === 'filter') {

    $code = isset($_POST['codefilter']) ? strtolower(trim($_POST['codefilter'])) : "";
    $status = isset($_POST['status']) ? trim($_POST['status']) : "";
    $startdate = isset($_POST['startdate']) && $_POST['startdate'] != '' ? $_POST['startdate'] : null;
    $enddate = isset($_POST['enddate']) && $_POST['enddate'] != '' ? $_POST['enddate'] : null;
    $page = isset($_POST['currentPage']) ? (int) $_POST['currentPage'] : 1;

    $limit = 5;
    $offset = ($page - 1) * $limit;

    $where = "WHERE 1=1";
    $params = [];
    $types = "";

    if ($code != '') {
        $where .= " AND LOWER(TRIM(code)) LIKE ?";
        $params[] = "%$code%";
        $types .= "s";
    }

    if ($status != '') {
        $where .= " AND LOWER(status) = ?";
        $params[] = strtolower($status);
        $types .= "s";
    }

    if ($startdate != '' && $enddate != '') {
        $where .= " AND expiry_date BETWEEN ? AND ?";
        $params[] = $startdate;
        $params[] = $enddate;
        $types .= "ss";
    }

    // Count total rows
    $countQuery = "SELECT COUNT(*) as count FROM ecoupons $where";
    $countStmt = $conn->prepare($countQuery);
    if (!empty($params)) {
        $countStmt->bind_param($types, ...$params);
    }
    $countStmt->execute();
    $totalRows = $countStmt->get_result()->fetch_assoc()['count'];
    $totalpage = ceil($totalRows / $limit);

    // Fetch data with limit
    $query = "SELECT * FROM ecoupons $where ORDER BY id DESC LIMIT $offset, $limit";
    $stmt = $conn->prepare($query);
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    $rows = $result->fetch_all(MYSQLI_ASSOC);

    echo json_encode(["success" => true, "rows" => $rows, "page" => $page, "totalpage" => $totalpage]);
    exit;
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Coupons List</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <?php include("nav.php") ?>
    <link rel="stylesheet" href="ecouponcurdabc.css">
</head>

<body>

    <h2>All Coupons</h2>
    <div id="filtermove">
        <a href="ecoupon.php" class="a">Add Coupon</a> <br><br>

        <label>Search Coupon:</label>
        <input type="text" id="codefilter">

        <label>Status:</label>
        <select class="statusfilter">
            <option value="">---ALL---</option>
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
        </select>

        <label>
            <h3>Expiry Date </h3>
        </label>
        <label>Start Date:</label>
        <input type="date" id="startdate">

        <label>End Date:</label>
        <input type="date" id="enddate">

        <input type="submit" id="datesubmit" value="Submit">
        <input type="submit" id="reset" value="Reset">
    </div>
    <div id="table"></div>

    <script>
        let currentPage = 1;

        const params = new URLSearchParams(window.location.search);
        const urlCode = params.get("codefilter");
        const urlStatus = params.get("status");
        const urlStartDate = params.get("startdate");
        const urlEndDate = params.get("enddate");
        const urlPage = params.get("page") ? parseInt(params.get("page")) : 1;

        if (urlCode) $("#codefilter").val(urlCode);
        if (urlStatus) $(".statusfilter").val(urlStatus);
        if (urlStartDate) $("#startdate").val(urlStartDate);
        if (urlEndDate) $("#enddate").val(urlEndDate);

        currentPage = urlPage; 

        function filter(page) {
            currentPage = page || 1;

            let codefilter = $("#codefilter").val().toLowerCase().trim();
            let status = $(".statusfilter").val().trim();
            let startdate = $("#startdate").val();
            let enddate = $("#enddate").val();
            let div = $("#table");

            let table = `<table>
                    <tr>
                    <th>ID</th>
                    <th>Code</th>
                    <th>Type</th>
                    <th>Value</th>
                    <th>Min Order</th>
                    <th>Start</th>
                    <th>Expiry</th>
                    <th>Max Usage</th>
                    <th>Used</th>
                    <th>Status</th>
                    <th>Actions</th>
                    </tr>`;

            $.ajax({
                type: "POST",
                url: "",
                data: { ajax: "filter", codefilter, status, startdate, enddate, currentPage },
                dataType: "json",
                success: function (response) {
                    if (response.success) {
                        if (response.rows.length === 0) {
                            table += `<tr><td colspan="11">No records found</td></tr>`;
                        }
                        response.rows.forEach(row => {
                            table += `<tr>
                                <td>${row.id}</td>
                                <td>${row.code}</td>
                                <td>${row.discount_type}</td>
                                <td>${row.discount_value}</td>
                                <td>${row.min_order_amount}</td>
                                <td>${row.start_date}</td>
                                <td>${row.expiry_date}</td>
                                <td>${row.max_usage}</td>
                                <td>${row.used_count}</td>
                                <td>${row.status}</td>
                                <td>
                    <a class="btn edit" id="edit" href="ecouponedit.php?id=${row.id}&codefilter=${codefilter}&status=${status}&startdate=${startdate}&enddate=${enddate}&page=${currentPage}">Edit</a>
                    <button class="btn del" id="del" value="${row.id}">Delete</button>
                                </td>
                              </tr>`;
                        });
                        table += `</table>`;

                        // Pagination
                        table += `<div class="pagination">`;
                        if (currentPage > 1) table += `<button onclick="filter(${currentPage - 1})">Prev</button>`;
                        for (let i = 1; i <= response.totalpage; i++) {
                            let active = (i === currentPage) ? "style='font-weight:bold'" : "";
                            table += `<button ${active} onclick="filter(${i})">${i}</button>`;
                        }
                        if (currentPage < response.totalpage) table += `<button onclick="filter(${currentPage + 1})">Next</button>`;
                        table += `</div>`;

                        div.html(table);
                    }
                }
            });
        }

        window.filter = filter;

        $(document).ready(function () {
            // Load page based on URL page
            filter(currentPage);

            $("#codefilter").on("keyup", function () { filter(1); });
            $(".statusfilter").on("change", function () { filter(1); });
            $("#datesubmit").on("click", function () { filter(1); });

            $("#reset").on("click", function () {
                $("#codefilter").val('');
                $(".statusfilter").val('');
                $("#startdate").val('');
                $("#enddate").val('');
                filter(1);
            });

            $(document).on("click", ".del", function () {
                let id = $(this).val();
                if (!confirm("Are you sure you want to delete this Coupon?")) return;

                $.ajax({
                    type: "POST",
                    url: "",
                    data: { ajax: "delete_coupon", id },
                    dataType: "json",
                    success: function (response) {
                        if (response.success) {
                            alert(response.message);
                            filter(currentPage);
                        } else {
                            alert(response.message);
                        }
                    },
                    error: function () { alert("AJAX request failed!"); }
                });
            });
        });

    </script>

</body>
</html>
