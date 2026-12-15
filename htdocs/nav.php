<head>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #f4f5fa;
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
        }

        #sidebarMenu {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: 220px;
            padding-top: 20px;
            background: white;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.25);
            z-index: 1000;
            transition: width 0.3s ease-in-out;
        }

        #sidebarMenu h4 {
            color: rgb(94, 80, 80);
            font-weight: 600;
            letter-spacing: 1px;
            margin-bottom: 20px;
            padding-left: 18px;
            text-transform: uppercase;
        }

        #sidebarMenu .nav-link {
            color: rgb(94, 80, 80);
            text-decoration: none;
            font-size: 15px;
            font-weight: 500;
            padding: 7px 18px;
            margin: 5px 0;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: all 0.25s ease-in-out;
        }

        /* Icon size */
        #sidebarMenu .nav-link i {
            font-size: 18px;
        }

        /* Hover effect */
        #sidebarMenu .nav-link:hover {
            background: #4f4f4f;
            color: #fff;
            transform: translateX(6px);
        }


        #sidebarMenu ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        #sidebarMenu .nav-link.current {
            background: #6c63ff;
            color: #fff;
            text-decoration: none;
        }
    </style>
</head>

<body>

    </html>
    <?php
    $currentPage = basename($_SERVER['PHP_SELF']); // get current page name
    ?>

    <nav id="sidebarMenu" class="d-flex flex-column">
        <ul class="nav flex-column px-3">

            <h4>E-commerce Panel</h4>

            <li class="nav-item">
                <a class="nav-link <?= ($currentPage == 'edashboard.php') ? 'current' : '' ?> " href="edashboard.php">
                    <i class="bi bi-house-dash-fill"></i> Dashboard
                </a>
            </li>



            <li class="nav-item">
                <a class="nav-link <?= ($currentPage == 'product_list.php') ? 'current' : '' ?>"
                    href="product_list.php">
                    <i class="bi bi-eye-fill"></i> Products
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link <?= ($currentPage == 'category_list.php') ? 'current' : '' ?>"
                    href="category_list.php">
                    <i class="bi bi-pencil-fill"></i> Category
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link <?= ($currentPage == 'subcategory_list.php') ? 'current' : '' ?>"
                    href="subcategory_list.php">
                    <i class="bi bi-caret-down-square-fill"></i> Sub-Category
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= ($currentPage == 'ecouponcurd.php') ? 'current' : '' ?>" href="ecouponcurd.php">
                    <i class="bi bi-backpack4-fill"></i>Coupons
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= ($currentPage == 'eorderc.php') ? 'current' : '' ?>" href="eorderc.php">
                    <i class="bi bi-person-fill-check"></i> User Detials
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link <?= ($currentPage == 'eordera.php') ? 'current' : '' ?>" href="eordera.php">
                    <i class="bi bi-cart-check-fill"></i>Odrers Detials
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link <?= ($currentPage == 'logout.php') ? 'current' : '' ?>" href="logout.php">
                    <i class="bi bi-box-arrow-left"></i> Log out
                </a>
            </li>
        </ul>
    </nav>

</body>