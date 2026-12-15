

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

        /* Brand */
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
    </style>
</head>

<body>

    <!-- CUSTOM WHITE NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-custom shadow-sm">
        <div class="container-fluid">

            <a class="navbar-brand mx-auto" href="login.php">
                <i class="bi bi-menu-button-wide-fill"></i> Log in
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarScroll"
                aria-controls="navbarScroll" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-center" id="navbarScroll">

                <ul class="navbar-nav my-2 my-lg-0 navbar-nav-scroll" style="--bs-scroll-height: 100px;">

                    <li class="nav-item">
                        <a class="nav-link " href="#"><i class="bi bi-house-door-fill"></i> Home</a>
                    </li>   

                </ul>
            </div>
        </div>
    </nav>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>