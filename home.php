<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BookNest</title>
    <!-- CSS and Fonts -->
    <link rel="stylesheet" href="style.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400..700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" />

    <style>
    /* FOOTER CSS STARTS */


    .footer {
        position: relative;
        margin-top: 45px;
        padding-top: 90px;
        background: black;
        color: #ffffff;
    }

    .footer .footer-contact,
    .footer .footer-link,
    .footer .newsletter {
        position: relative;
        margin-bottom: 45px;
    }

    .footer h2 {
        position: relative;
        margin-bottom: 20px;
        padding-bottom: 10px;
        font-size: 30px;
        font-weight: 600;
        color: #fdbe33;
        width: max-content;
        font-family: 'Dancing Script';
    }

    .footer h2::after {
        position: absolute;
        content: "";
        background: #fdbe33;
        left: 0;
        bottom: 0;
        width: 100%;
        height: 2px;

    }

    .footer .footer-link a {
        display: block;
        margin-bottom: 10px;
        color: #ffffff;
        transition: .3s;
        text-decoration: none;
    }

    .footer .footer-link a::before {
        position: relative;
        content: "\f105";
        font-family: "Font Awesome 5 Free";
        font-weight: 900;
        margin-right: 10px;
    }

    .footer .footer-link a:hover {
        color: #fdbe33;
        letter-spacing: 1px;
    }

    .footer .footer-contact p i {
        width: 25px;
    }

    .footer .footer-social {
        position: relative;
        margin-top: 20px;
    }

    .footer .footer-social a {
        display: inline-block;
        width: 40px;
        height: 40px;
        padding: 7px 0;
        text-align: center;
        border: 1px solid rgba(256, 256, 256, .3);
        border-radius: 60px;
        transition: .6s ease;
    }

    .footer .footer-social a i {

        color: #ffffff;
    }

    .footer .footer-social a:hover {
        background: #fdbe33;
        border-color: #fdbe33;
    }

    .footer .footer-social a:hover i {
        color: #030f27;
    }

    .footer .newsletter .form {
        position: relative;
        max-width: 400px;
        margin: 0 auto;
    }

    .footer .newsletter input {
        height: 50px;
        border: 2px solid #121518;
        border-radius: 7px;
    }

    .footer .newsletter .btn {
        position: absolute;
        top: 5px;
        right: 5px;
        height: 40px;
        padding: 8px 10px;
        font-size: 14px;
        font-weight: 500;
        text-transform: uppercase;
        color: #fdbe33;
        background: #121518;
        border-radius: 10px;
        border: 2px solid black;
        transition: .3s;
    }

    .footer .newsletter .btn:hover {
        color: #121518;
        background: #fdbe33;
    }

    .footer .footer-menu .f-menu {
        position: relative;
        padding: 15px 0;
        font-size: 0;
        text-align: center;

    }

    .footer .footer-menu .f-menu a {
        color: #ffffff;
        font-size: 16px;
        margin-right: 15px;
        padding-right: 15px;
        border-right: 1px solid grey
    }

    .footer .footer-menu .f-menu a:hover {
        color: #fdbe33;
    }

    .footer .footer-menu .f-menu a:last-child {
        margin-right: 0;
        padding-right: 0;
        border-right: none;
    }


    .footer .copyright {
        padding: 30px 15px;
    }

    .footer .copyright p {
        margin: auto;
        text-align: left;
    }



    .footer .copyright p a {
        color: #fdbe33;
        font-weight: 500;
        letter-spacing: 1px;
        text-decoration: none;
    }

    .footer .copyright p a:hover {
        color: #ffffff;
    }


    /* FOOTER CSS END */
    </style>
</head>

<body>
    <!-- Footer Section -->
    <div class="footer wow fadeIn" data-wow-delay="0.3s">
        <div class="container">
            <div class="row">
                <!-- Contact Info -->
                <div class="col-md-6 col-lg-3">
                    <div class="footer-contact">
                        <h2 style="font-family:Dancing Script;">Contact Us</h2>
                        <p><i class="fa fa-map-marker-alt"></i>DHA Phase-1, Karachi, Pakistan</p>
                        <p><i class="fa fa-phone-alt"></i>+92-300-1234567</p>
                        <p><i class="fa fa-envelope"></i>booknest.store@gmail.com</p>
                        <div class="footer-social">
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-facebook-f"></i></a>
                            <a href="#"><i class="fab fa-linkedin-in"></i></a>
                            <a href="#"><i class="fab fa-instagram"></i></a>
                            <a href="#"><i class="fab fa-youtube"></i></a>
                        </div>
                    </div>
                </div>

                <!-- Services -->
                <div class="col-md-6 col-lg-3">
                    <div class="footer-link">
                        <h2 style="font-family:Dancing Script;">Our Categories</h2>
                        <a href="#">Fiction & Literature</a>
                        <a href="#">Academic Books</a>
                        <a href="#">Self-Help</a>
                        <a href="#">Biographies</a>
                        <a href="#">Technology & Coding</a>
                    </div>
                </div>

                <!-- Useful Links -->
                <div class="col-md-6 col-lg-3">
                    <div class="footer-link">
                        <h2 style="font-family:Dancing Script;">Useful Links</h2>
                        <a href="#">About Us</a>
                        <a href="#">Contact Us</a>
                        <a href="#">Our Team</a>
                        <a href="#">E-Book Collection</a>
                    </div>
                </div>

                <!-- Newsletter -->
                <div class="col-md-6 col-lg-3">
                    <div class="newsletter">
                        <h2 style="font-family:Dancing Script;">Newsletter</h2>
                        <p>
                            Get updates on new releases, exclusive discounts, and top reading picks. Join our reader
                            family!
                        </p>
                        <div class="form">
                            <input class="form-control" placeholder="Enter your email...">
                            <button class="btn">Subscribe</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer Bottom Menu -->
        <div class="container footer-menu">
            <div class="f-menu">
                <a href="#">Terms of Use</a>
                <a href="#">Privacy Policy</a>
                <a href="#">Cookie Policy</a>
                <a href="#">Help</a>
                <a href="#">FAQs</a>
            </div>
        </div>

        <!-- Copyright -->
        <div class="container copyright">
            <div class="row">
                <div class="col-md-6">
                    <p>&copy; <a href="#">BookNest</a>, All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </div>




    </div>
    </div>
    </div>
    <!-- Footer End -->

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js"></script>

</body>

</html>