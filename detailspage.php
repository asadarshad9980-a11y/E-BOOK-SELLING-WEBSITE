<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AutoWorld</title>
    <!-- CSS and Fonts -->
    <link rel="stylesheet" href="./style.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" />

    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400..700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js"></script>

    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/@emailjs/browser@4/dist/email.min.js">
    </script>
    <style>
        .position-relative {
            position: relative;
        }

        .custom-overlay {
            position: absolute;
            top: 0;
            left: 0;
            height: 100%;
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .overlay-subtitle {
            font-size: 40px;
            color: white;
            font-weight: bold;
            text-shadow: 2px 2px 6px rgba(0, 0, 0, 0.6);
        }
    </style>
</head>

<body>
    <?php
    include_once("./navbar.php");
    ?>
    <!-- HEADER END -->
    <div class="bg-dark text-white mt-0 position-relative" style="margin-top: 60px">
        <img src="../user/imgs/headerimg.jpg" alt="Card image"
            style="height: 200px; width: 100%; object-fit: cover; filter: blur(8px);" class="rounded-0">

        <div class="custom-overlay">
            <h2 style="font-family: 'Times New Roman', Times, serif;" class="overlay-subtitle">CONTACT US</h2>
        </div>
    </div>


    <header style="font-size: 20px;" class="contact-header mt-5">

        <p>We're here to help! Reach out with any questions or inquiries.</p>
    </header>


    <div class="container my-5">
        <div class="row g-4">
            <!-- Contact Information Section -->
            <div class="col-lg-6"
                style="background-color: #fff; box-shadow: 0px 5px 15px rgba(0, 0, 0, 0.1); border-radius: 15px; padding: 35px;">

                <h2 class="text-center mb-3" style="font-family: 'Dancing Script', cursive; font-size: 2.7rem;">
                    <span style="color: red;">Contact</span> Information
                </h2>
                <hr class="w-50 mx-auto mb-4">

                <ul class="list-unstyled" style="font-size: 17px; line-height: 2.1;">
                    <li style="border-bottom: 1px solid #eee; padding: 10px 0;">
                        <i class="fas fa-building text-danger" style="width: 25px;"></i>
                        <strong>Company Name:</strong> <span class="text-muted">BookNest</span>
                    </li>

                    <li style="border-bottom: 1px solid #eee; padding: 10px 0;">
                        <i class="fas fa-map-marker-alt text-danger" style="width: 25px;"></i>
                        <strong>Address:</strong> <span class="text-muted">Main Headquarter, Karachi, Pakistan</span>
                    </li>

                    <li style="border-bottom: 1px solid #eee; padding: 10px 0;">
                        <i class="fas fa-phone-alt text-danger" style="width: 25px;"></i>
                        <strong>Phone:</strong> <span class="text-muted">+92-300-1234567

                        </span>
                    </li>

                    <li style="border-bottom: 1px solid #eee; padding: 10px 0;">
                        <i class="fas fa-envelope text-danger" style="width: 25px;"></i>
                        <strong>Email:</strong> <span class="text-muted">booknest.store@gmail.com

                        </span>
                    </li>

                    <li style="border-bottom: 1px solid #eee; padding: 10px 0;">
                        <i class="fas fa-clock text-danger" style="width: 25px;"></i>
                        <strong>Support Hours:</strong><br>
                        <span class="ms-4 text-muted">Mon–Fri: 9:00 AM – 6:00 PM</span><br>
                        <span class="ms-4 text-muted">Sat: 10:00 AM – 4:00 PM</span>
                    </li>

                    <li style="padding: 10px 0;">
                        <i class="fas fa-globe text-danger" style="width: 25px;"></i>
                        <strong>Website:</strong> <span class="text-muted">24/7 Online Support</span>
                    </li>
                </ul>
            </div>


            <!-- Contact Form Section -->
            <div class="col-lg-6">
                <div class="contact-form p-4"
                    style="background-color: #ffffff; box-shadow: 0px 8px 20px rgba(0, 0, 0, 0.1); border-radius: 15px;">

                    <h2 class="text-center mb-3" style="font-family: 'Dancing Script', cursive; font-size: 2.5rem;">
                        <span style="color: red;">Send</span> Us a Message
                    </h2>
                    <hr class="w-50 mx-auto mb-4">

                    <form id="contact-form" action="./sendemail.php" method="POST">
                        <div class="mb-3">
                            <label for="name" class="form-label fw-bold">Your Name</label>
                            <input type="text" name="name" class="form-control shadow-sm rounded-3" id="name"
                                placeholder="Enter your full name" required>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label fw-bold">Email Address</label>
                            <input type="email" name="email" class="form-control shadow-sm rounded-3" id="email"
                                placeholder="Enter your email address" required>
                        </div>

                        <div class="mb-3">
                            <label for="phone" class="form-label fw-bold">Phone Number</label>
                            <input type="text" name="phone" class="form-control shadow-sm rounded-3" id="phone"
                                placeholder="e.g., +92 300 1234567 (optional)">
                        </div>

                        <div class="mb-3">
                            <label for="message" class="form-label fw-bold">Your Message</label>
                            <textarea name="message" class="form-control shadow-sm rounded-3" id="message" rows="4"
                                placeholder="Write your message here..." required></textarea>
                        </div>

                        <div class="d-grid">
                            <button type="submit" name="sendmail" class="btn btn-danger py-2 rounded-pill fw-bold">
                                <i class="fas fa-paper-plane me-2"></i> Submit
                            </button>
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>



    <div class="row justify-content-center my-5 px-3">
        <div class="col-lg-10">
            <div class="card shadow rounded-3">
                <div class="card-body">
                    <h2 class="text-center mb-2" style="font-family: 'Dancing Script', cursive; font-size: 2.5rem;">
                        <span style="color: red;">Our</span> Location
                    </h2>
                    <hr class="w-25 m-auto mt-0 mb-4">
                    <div class="rounded-3 overflow-hidden" style="height: 350px;">
                        <iframe src="https://www.google.com/maps?q=Karachi+Pakistan&output=embed" allowfullscreen=""
                            loading="lazy" style="border:0; width:100%; height:100%;"
                            title="Our Location – Karachi, Pakistan">
                        </iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>


    </div>
    <?php
    include_once("./footer.php");
    ?>


    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>