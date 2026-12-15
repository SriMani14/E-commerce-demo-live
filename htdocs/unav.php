<?php
session_start();

if (!isset($_SESSION['user_id'])) {

    header("Location: u.php");
    exit();
}


$user_id = $_SESSION['user_id'];
?>


<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        .navbar-custom {
            background-color: white !important;
            position: fixed;

            top: 0;
            left: 0;
            width: 100%;
            height: 70px;
            z-index: 1100;

            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        }


        .navbar-custom .nav-link {
            font-weight: bold;
            color: #0d6efd;
            margin: 0 18px;

            padding: 10px 15px;
            border-radius: 6px;
        }

        .navbar-custom .nav-link:hover {
            background-color: red !important;
            color: white !important;
        }

        .navbar-brand {
            font-weight: bold;
            color: #0d6efd !important;
        }

        .btn-search:hover {
            background-color: red !important;
            color: white !important;
            border-color: red !important;
        }

        body {
            padding-top: 70px;
        }

        .position-absolute {
            margin-top: 5px;
            margin-left: -18px;
        }

        .nav-link .bi-cart-check-fill {
            font-size: 1.4rem;
            vertical-align: middle;
        }

        / .nav-link .badge {
            font-size: 0.8rem;
            padding: 0.4em 0.4em;
        }

        .pending-badge {
            position: absolute;
            top: -8px;
            right: 90px;
            background-color: #ffc107 !important;
            color: #000;
            font-size: 0.7rem;
            padding: 3px 8px;
            border-radius: 10px;
            font-weight: 600;
        }


        .nav-a-container {
            position: absolute;
            top: 0px;
            right: 20px;
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 5px;
        }

        .nav-ab {
            color: #0d6efd;
            font-weight: bold;
            text-decoration: none;
            padding: 0px 8px;
            border-radius: 6px;
            transition: all 0.3s ease;
        }

        .nav-ab:hover {
            background-color: red !important;
            color: white;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-custom shadow-sm">
        <div class="container-fluid">


            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarScroll"
                aria-controls="navbarScroll" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-center" id="navbarScroll">

            </div>
        </div>
    </nav>



    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        $(document).ready(function () {

            var userId = <?php echo json_encode($user_id); ?>;
            console.log(userId);
            $.ajax({
                type: "GET",
                url: "uhome0.php",
                data: { ajax: "cart", userId: userId },
                dataType: "json",
                success: function (response) {
                    if (response.success) {
                        let count = response.count;
                        let count2 = response.count2;
                        let username = response.username;
                        let navbarHTML = `
                <ul class="navbar-nav my-2 my-lg-0 navbar-nav-scroll" style="--bs-scroll-height: 100px;">
                    <li class="nav-item">
                        <a class="nav-link" href="u.php"><i class="bi bi-house-door-fill"></i> Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="ua.php"><i class="bi bi-bag-check-fill"></i> Products </a>
                    </li>
                    
                  <li class="nav-item position-relative">
                   <a class="nav-link" href="uorder_details.php">
                      <span class="pending-badge">
                       ${count2} pending
                        </span>
                    <i class="bi bi-basket-fill"></i> Orders Details
                 </a>
                  </li>

                    <li class="nav-item position-relative">
                     <a class="nav-link" href="ucard.php">
                    <i class="bi bi-cart-check-fill"></i> Cart
                    <span class="position-absolute top-0 start-50 translate-middle badge rounded-pill bg-danger">
                    ${count}
                    </span>
                  </a>
                 </li>

                 <li class="nav-item">
                        <a class="nav-link" href="ufavorite.php"><i class="bi bi-bookmark-heart-fill"></i> Favorite's 
                    </a>
                    </li>

                </ul>
                <div class="nav-a-container">
    <a class="nav-ab" href="uuser_details.php"><i class="bi bi-person-circle"></i> Welcome, ${username}</a>
    <a class="nav-ab" href="logout.php"><i class="bi bi-slash-circle"></i> Logout</a>
</div>`
;
                        $('#navbarScroll').html(navbarHTML);
                    } else {
                        $('#navbarScroll').html('<p class="text-danger">Failed to load cart count.</p>');
                    }
                },
                error: function () {
                    $('#navbarScroll').html('<p class="text-danger">AJAX error.</p>');
                }
            });
        });
    </script>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>