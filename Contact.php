<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BookNest</title>

    <!-- Bootstrap & Custom CSS -->
    <link rel="stylesheet" href="./style.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@500&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" />

    <style>
    body {
        font-family: 'Segoe UI', sans-serif;
        background-color: #f5f5f5;
    }

    .section-title {
        font-family: 'Dancing Script', cursive;
        font-size: 40px;
    }

    .rule-box {
        background-color: #fff;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        margin-bottom: 35px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .rule-box:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
    }

    .rule-box h3 {
        font-weight: bold;
        margin-bottom: 15px;
    }

    .rule-box ul {
        padding-left: 20px;
    }

    .btn-submit {
        background-color: black !important;
        color: white !important;
        padding: 14px 36px;
        font-size: 18px;
        border-radius: 35px;
        text-decoration: none;
        transition: all 0.3s ease-in-out;
    }

    .btn-submit:hover {
        background-color: red !important;
        color: white !important;
        transform: scale(1.05);
    }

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

    <?php include_once('./navbar.php'); ?>

    <!-- Header Section (DO NOT TOUCH) -->
    <div class="bg-dark text-white mt-0 position-relative" style="margin-top: 60px">
        <img src="../user/imgs/headerimg.jpg" alt="Card image"
            style="height: 200px; width: 100%; object-fit: cover; filter: blur(8px);" class="rounded-0">
        <div class="custom-overlay">
            <h2 style="font-family: 'Times New Roman', Times, serif;" class="overlay-subtitle">COMPETITIONS</h2>
        </div>
    </div>

    <!-- Competition Info -->
    <div class="container my-5">
        <div class="rule-box border-start border-primary border-5 ps-4">
            <h3 class="text-primary">📝 Competition Types</h3>
            <ul>
                <li>Essay Writing Competition</li>
                <li>Story Writing Competition</li>
            </ul>
            <p class="text-muted">Open to all registered users. Selected entries get published in our next journal.</p>
        </div>

        <div class="rule-box border-start border-success border-5 ps-4">
            <h3 class="text-success">⏱ Timed Essay Writing (For Children)</h3>
            <ul>
                <li>Topics are shown when you open the essay page</li>
                <li>3-hour timer starts automatically</li>
                <li>No submission allowed after time ends</li>
            </ul>
            <p class="text-muted">Top essays win books & their names are published on the homepage.</p>
        </div>

        <div class="rule-box border-start border-warning border-5 ps-4">
            <h3 class="text-warning">🎁 Prizes & Rewards</h3>
            <ul>
                <li>Top stories & essays get published</li>
                <li>Winners receive general knowledge / grammar / essay books</li>
                <li>Names of winners shown on homepage</li>
                <li>No participation fee required</li>
            </ul>
        </div>

        <div class="text-center mt-4">
            <a href="./submit_competition.php" class="btn btn-submit">Participate Now</a>
        </div>
    </div>

    <?php include_once('./footer.php'); ?>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>