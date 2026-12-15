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

if (isset($_POST["ajax"]) && $_POST["ajax"] === "filter") {

    $email = $conn->real_escape_string($_POST['email'] ?? "");
    $phone = $conn->real_escape_string($_POST['phone'] ?? "");
    $currentpage = $_POST['currentpage'] ?? 1;

    $limit = 5;
    $offset = ($currentpage - 1) * $limit;

    $result2 = $conn->query("SELECT count(*) pages FROM euser_details WHERE email LIKE '%$email%' AND phone LIKE '%$phone%'");
    $row2 = $result2->fetch_assoc();
    $page = $row2['pages'];

    $totalpage = ceil($page / $limit);


    $result = $conn->query("SELECT * FROM euser_details 
                        WHERE email LIKE '%$email%' AND phone LIKE '%$phone%' 
                        ORDER BY user_id DESC 
                        LIMIT $limit OFFSET $offset");
    $rows = [];
    $count = 0;
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
        $count++;
    }
    echo json_encode(["success" => true, "result" => $rows, "totalpage" => $totalpage]);
    $count = 0;
    exit;

}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin - User Details</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            margin: 0;
            padding: 0;
        }


        .content {
            margin-left: 220px;

            padding: 20px;
        }


        h2 {
            margin-left: 220px;
            margin-top: 20px;
            font-size: 26px;
        }


        table {
            width: calc(100% - 240px);

            border-collapse: collapse;
            background: #fff;
            margin-left: 230px;

            margin-top: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            border-radius: 6px;
            overflow: hidden;
        }

        th {
            background: #333;
            color: #fff;
            padding: 8px;
            font-size: 14px;
            letter-spacing: 0.5px;
        }


        td {
            padding: 3px;
            border-bottom: 1px solid #ddd;
        }


        tr:hover td {
            background: #f0f0f0;
        }


        .btn {
            padding: 6px 14px;
            border-radius: 5px;
            border: none;
            cursor: pointer;
            font-size: 13px;
            font-weight: bold;
            text-decoration: none;
            display: inline-block;
            transition: 0.2s ease-in-out;
            color: #fff;
        }


        #edit {
            background: #3498db;
        }
.delete-btn {
    
    border: none;
    padding: 6px 10px;
    border-radius: 4px;
    cursor: pointer;
    transition: 0.2s ease;
        background-color: white;

}

.delete-btn i {
    color: #e74c3c;
    font-size: 18px;
    background-color: white;
}


.delete-btn:active {
    transform: scale(0.95);
}



        #edit:hover {
            background: #2980b9;
        }

        h2 {
            text-align: center;

        }


        a.a {
            margin-left: 250px;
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

        /* Pagination container */
        .pagination {
            text-align: center;
            margin: 20px 0;
        }

        /* Pagination buttons */
        .pagination .page-btn {
            background-color: #3498db;
            color: #fff;
            border: none;
            padding: 6px 12px;
            margin: 0 3px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            transition: background-color 0.3s, transform 0.2s;

        }

        .pagination {
            margin-left: 700px;
        }

        /* Hover effect */
        .pagination .page-btn:hover {
            background-color: #2980b9;
            transform: translateY(-2px);
        }

        /* Active page button */
        .pagination .page-btn.active {
            background-color: #2c3e50;
            cursor: default;
        }

        .reset {
            margin-left: 20px;
            padding: 6px 14px;
            background-color: #ff4d4d;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            transition: 0.3s ease;
        }

        .reset:hover {
            background-color: #ff1a1a;
        }

        .reset:active {
            transform: scale(0.96);
        }
    </style>


</head>

<body>

    <?php include("nav.php") ?>

    <div id="move">
        <h2>Admin - User Details</h2>
        <div style="text-align:center; margin-bottom:10px;">
            <label>Email:</label> <input type="text" id="email">
            <label>Phone:</label> <input type="text" id="phone">
            <input type="submit" id="clear" class="reset" value="Reset">
        </div>
        <div id="table"></div>
    </div>
    <script>
        $(document).ready(function () {

            let currentpage = 1
            if (sessionStorage.getItem("currentpage")) {
                currentpage = parseInt(sessionStorage.getItem("currentpage"), 10);
            }
            function filter() {

                let tablediv = $("#table");


                let tableHTML = `<table>
        <tr>
            <th>ID</th>
            <th>User Name</th>
            <th>Email</th>
            <th>Address</th>
            <th>City</th>
            <th>State</th>
            <th>Postal Code</th>
            <th>Country</th>
            <th>Phone</th>
            <th>Created At</th>
            <th>Order Details</th>
        </tr>`;

                if (sessionStorage.getItem("email")) {
                    $("#email").val(sessionStorage.getItem("email"));
                }
                if (sessionStorage.getItem("phone")) {
                    $("#phone").val(sessionStorage.getItem("phone"));
                }

                let email = $("#email").val();
                let phone = $("#phone").val();


                $.ajax({
                    type: "POST",
                    url: "",
                    data: { ajax: "filter", email: email, phone: phone, currentpage: currentpage },
                    dataType: "json",
                    success: function (response) {
                        if (response.success) {
                            response.result.forEach(row => {
                                tableHTML += `<tr id="user-${row.user_id}">
                        <td>${row.user_id}</td>
                        <td>${row.user_name}</td>
                        <td>${row.email}</td>
                        <td>${row.billing_address}</td>
                        <td>${row.city}</td>
                        <td>${row.state}</td>
                        <td>${row.postal_code}</td>
                        <td>${row.country}</td>
                        <td>${row.phone}</td>
                        <td>${row.created_at}</td>
                        <td><a class="edit" href="eorderd.php?user_id=${row.user_id}"><i class="bi bi-eye-fill"></i></a> | 
                        <button class="delete-btn" id="del" data-id="${row.user_id}"><i class="bi bi-trash3-fill"></i></button>
                    </tr>`;
                            });
                        }

                        tableHTML += `</table>`;
                        console.log(response.totalpage)

                        tableHTML += `<div class='pagination'>`;

                        if (response.totalpage > 1) {


                            if (currentpage > 1) {
                                tableHTML += `<button class="page-btn" data-page="${currentpage - 1}">Prev</button>`;
                            }


                            for (let i = 1; i <= response.totalpage; i++) {
                                let activeClass = i === currentpage ? 'active' : '';
                                tableHTML += `<button class="page-btn ${activeClass}" data-page="${i}">${i}</button>`;
                            }


                            if (currentpage < response.totalpage) {
                                tableHTML += `<button class="page-btn" data-page="${currentpage + 1}">Next</button>`;
                            }
                        }

                        tableHTML += `</div>`;


                        tablediv.html(tableHTML);

                    }

                });
            }
            $("#email, #phone").on("input", function () {
                sessionStorage.setItem("email", $("#email").val());
                sessionStorage.setItem("phone", $("#phone").val());
                currentpage = 1; // 
                filter();
            });


            $(document).on("click", ".page-btn", function () {
                currentpage = $(this).data("page");
                filter();
            });
            $(document).on("click", ".edit", function () {

                let email = $("#email").val();
                let phone = $("#phone").val();
                let page = currentpage;
                sessionStorage.setItem("currentpage", page);
                sessionStorage.setItem("email", email);
                sessionStorage.setItem("phone", phone);

                console.log("Session Saved →", email, phone);
            });

            $(document).on("click", "#clear", function () {
                sessionStorage.clear();
                window.location.reload();

            })

            $(document).on("click", ".delete-btn", function () {
                let user_id = $(this).data('id');
                if (confirm("Are you sure you want to delete this user?")) {
                    $.post('delete_user.php', { user_id: user_id }, function (res) {
                        if (res.success) {
                            alert(res.message);
                            $("#user-" + user_id).remove(); // Remove row
                        } else {
                            alert(res.message);
                        }
                    }, 'json');
                }
            });


            // Edit user - redirect to edit page
            $(".edit-btn").click(function () {
                let user_id = $(this).data('id');
                window.location.href = "edit_user.php?user_id=" + user_id;
            });


            filter();
        });
    </script>

</body>

</html>