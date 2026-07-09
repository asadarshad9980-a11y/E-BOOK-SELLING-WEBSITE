<?php
include_once("./navbar.php");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BookNest</title>
    <style>
    /* team CSS STARTS */

    .team {
        padding: 60px 0;
        background-color: #f8f9fa;
    }

    .team-item {
        position: relative;
        overflow: hidden;
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .team-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
    }

    .team-img img {
        width: 100%;
        height: auto;
        object-fit: contain;
    }


    .team-text {
        padding: 20px;
        text-align: center;
    }

    .team-text h2 {
        font-size: 1.2rem;
        font-weight: 600;
        color: #343a40;
    }

    .team-text p {
        color: #6c757d;
        margin-bottom: 0;
    }

    .team-social {
        position: absolute;
        top: 10px;
        right: -50px;
        display: flex;
        flex-direction: column;
        gap: 10px;
        transition: right 0.4s ease;
    }

    .team-item:hover .team-social {
        right: 10px;
    }

    .team-social a {
        width: 35px;
        height: 35px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #343a40;
        color: #fff;
        border-radius: 50%;
        transition: background 0.3s;
    }

    .team-social a:hover {
        background: #dc3545;
    }

    /* team CSS ENDS */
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
    <div class="bg-dark text-white mt-0 position-relative" style="margin-top: 60px">
        <img src="../user/imgs/headerimg.jpg" alt="Card image"
            style="height: 200px; width: 100%; object-fit: cover; filter: blur(8px);" class="rounded-0">

        <div class="custom-overlay">
            <h2 style="font-family: 'Times New Roman', Times, serif;" class="overlay-subtitle"> OUR AUTHORS</h2>
        </div>
    </div>

    <section class="team">
        <div class="container">
            <div class="text-center mb-5">
                <h2 style="font-family: 'Dancing Script', cursive;">Meet the <span class="text-danger">Authors</span>
                </h2>
                <p class="text-muted fs-5">Creative minds behind your favorite reads</p>
            </div>
            <div class="row g-4">
                <?php

                $team = [
                    ["img" => "author-1.jpg", "name" => "Emily Carter", "role" => "Fiction Author"],
                    ["img" => "author-2.jpg", "name" => "Michael Adams", "role" => "Editor-in-Chief"],
                    ["img" => "author-3.jpg", "name" => "Natalie Moore", "role" => "Poetry Writer"],
                    ["img" => "author-4.jpg", "name" => "James Dunn", "role" => "Cover Illustrator"],
                    ["img" => "author-5.jpg", "name" => "Clara Smith", "role" => "Content Strategist"],
                    ["img" => "author-6.jpg", "name" => "Liam Green", "role" => "Technical Writer"],
                    ["img" => "author-7.jpg", "name" => "Sophie Bennett", "role" => "Children’s Book Author"],
                    ["img" => "author-8.jpg", "name" => "Oliver Gray", "role" => "Publishing Consultant"]
                ];



                foreach ($team as $member) {
                    echo '<div class="col-lg-3 col-md-6">';
                    echo '<div class="team-item">';
                    echo '<div class="team-img">';
                    echo '<img src="./imgs/' . $member["img"] . '" alt="' . $member["name"] . '">';
                    echo '</div>';
                    echo '<div class="team-text">';
                    echo '<h2>' . $member["name"] . '</h2>';
                    echo '<p>' . $member["role"] . '</p>';
                    echo '</div>';
                    echo '<div class="team-social">';
                    echo '<a href="https://twitter.com/emilycarter" target="_blank"><i class="fab fa-twitter"></i></a>';
                    echo '<a href="https://facebook.com/emily.carter" target="_blank"><i class="fab fa-facebook-f"></i></a>';
                    echo '<a href="https://linkedin.com/in/emilycarter" target="_blank"><i class="fab fa-linkedin-in"></i></a>';
                    echo '<a href="https://instagram.com/emilywrites" target="_blank"><i class="fab fa-instagram"></i></a>';

                    echo '</div>';
                    echo '</div>';
                    echo '</div>';
                }
                ?>
            </div>
        </div>
    </section>


    <?php
    include_once("./footer.php");
    ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>