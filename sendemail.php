<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400..700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" />

    <style>
        body {
            padding: 0;
            margin: 0;
        }

        #navbar {
            background-color: transparent;
            transition: background-color 0.3s ease, box-shadow 0.3s ease;
        }

        .scrolled {
            background-color: black !important;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
        }

        #a2 a {
            text-decoration: none;
            color: #ffffff;
            padding-left: 15px;
            display: block;
            font-size: 20px;
        }

        #a2 a:hover {
            color: rgb(176, 62, 62);
        }

        .navbar-nav {
            text-transform: uppercase;
            font-weight: 500;
            margin-right: 30px;
        }

        #logoutBtn:hover {
            color: black !important;
        }
    </style>

</head>

<body>
    <!-- Header Section -->


    <header>
        <nav class="navbar navbar-expand-lg px-4 bg-black fixed-top " id="navbar">
            <div class="container-fluid">
                <a class="navbar-brand text-danger " href="#" style="font-size: 30px;">BookNest</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#collapsibleNavbar">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="collapsibleNavbar">
                    <ul id="a2" class="navbar-nav ms-auto mb-2 mb-lg-0 fs-5 text-center">
                        <li class="nav-item">
                            <a class="nav-link" href="./home.php">HOME</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="./authors.php">AUTHORS</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="./Contact.php">CONTACT US</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="./buybook.php">BUY BOOKS</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="./competition.php">COMPETITIONS</a>
                        </li>
                        <li class="nav-item">
                            <a href="#" id="logoutBtn" class="btn btn-danger px-2 py-1 mt-2 mx-3"
                                style="font-size: 14px; ">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </a>
                        </li>
                    </ul>

                    <!-- ✅ Cart icon outside of <ul> -->
                    <div style="position: fixed; top: 18px; right: 30px; z-index: 1100;">
                        <a href="view_cart.php"
                            style="text-decoration: none; color: white; font-size: 24px; position: relative;">
                            <i class="fas fa-shopping-cart"></i>
                            <?php
                            $cart_count = 0;

                            if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
                                foreach ($_SESSION['cart'] as $q) {
                                    if (is_numeric($q)) {
                                        $cart_count = $cart_count + $q;
                                    }
                                }
                            }
                            echo "<span id='cart-count' style='background:red; color:white; border-radius:50%; padding:2px 6px; font-size:12px; position:absolute; top:-10px; right:-10px;'>$cart_count</span>";
                            ?>


                        </a>
                    </div>



                </div>
            </div>
        </nav>

        <script>
            window.addEventListener("scroll", function() {
                const navbar = document.getElementById("navbar");
                if (window.scrollY > 50) {
                    navbar.classList.add("scrolled");
                } else {
                    navbar.classList.remove("scrolled");
                }
            });
        </script>

        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            document.getElementById("logoutBtn").addEventListener("click", function(e) {
                e.preventDefault();

                Swal.fire({
                    title: 'Are you sure you want to logout?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, logout',
                    cancelButtonText: 'Cancel',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = './logout.php';
                    }
                });
            });
        </script>


</body>

</html>