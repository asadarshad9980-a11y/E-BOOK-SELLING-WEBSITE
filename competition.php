<?php
session_start();
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "admin_db";

$conn = mysqli_connect($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch books
$sql = "SELECT id, book_name, price, description, image, stock FROM books";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>BookNest</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" />

    <style>
    body {
        font-family: Arial, sans-serif;
        background: #fafafa;
    }

    .card {
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        overflow: hidden;
        transition: transform 0.3s ease;
        display: flex;
        flex-direction: column;
        height: auto;

        width: 280px;

    }

    .card:hover {
        transform: scale(1.05);
    }

    .card img {
        width: 100%;
        height: 300px;
        object-fit: cover;
        background-color: #fff;
    }


    .card .content {
        padding: 15px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }

    .book_name {
        font-size: 22px;
        font-weight: bold;
        margin-bottom: 8px;
        color: #333;
    }

    .price-stock {
        font-weight: bold;
        font-size: 16px;
        color: #2a9d8f;
        margin-bottom: 10px;
    }

    .card button {
        background: black;
        color: white;
        border: none;
        border-radius: 4px;
        padding: 10px;
        cursor: pointer;
        font-size: 16px;
        width: 100%;
    }

    .card button:hover {
        background: red !important;
    }

    .out-of-stock {
        background: #ccc !important;
        cursor: not-allowed !important;
    }

    .show-desc-btn {
        background-color: black;
        color: white;
        border: none;
        border-radius: 4px;
        padding: 10px;
        font-size: 16px;
        width: 100%;
        text-align: center;
        text-decoration: none;
        display: inline-block;
        transition: background 0.3s ease;
    }

    .show-desc-btn:hover {
        background: red;
        color: white;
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

    <?php include_once("./navbar.php"); ?>

    <!-- Header Section -->
    <div class="bg-dark text-white mt-0 position-relative" style="margin-top: 60px">
        <img src="../user/imgs/headerimg.jpg" alt="Card image"
            style="height: 200px; width: 100%; object-fit: cover; filter: blur(8px);" class="rounded-0">
        <div class="custom-overlay">
            <h2 style="font-family: 'Times New Roman', Times, serif;" class="overlay-subtitle">OUR EBOOK COLLECTION</h2>
        </div>
    </div>

    <!-- Book Cards -->
    <div class="container mt-5">
        <div class="row justify-content-center g-5">
            <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo '<div class="col-12 col-sm-6 col-md-4 col-lg-3 d-flex justify-content-center mb-4">';
                    echo '<div class="card">';
                    echo '<img src="../uploads/' . htmlspecialchars($row['image']) . '" alt="' . htmlspecialchars($row['book_name']) . '">';
                    echo '<div class="content">';
                    echo '<div class="book_name">' . htmlspecialchars($row['book_name']) . '</div>';
                    echo '<div class="price-stock">Price: Rs.' . number_format($row['price'], 2) . '</div>';
                    if ($row['stock'] > 0) {
                        echo '<form class="add-to-cart-form mt-auto">';
                        echo '<input type="hidden" name="book_id" value="' . $row['id'] . '">';
                        echo '<button type="submit">Add to Cart</button>';
                        echo '</form>';
                    } else {
                        echo '<button class="out-of-stock" disabled>Out of Stock</button>';
                    }
                    echo '<a href="./detailspage.php?pid=' . $row['id'] . '" class="show-desc-btn mt-2">Show Description</a>';
                    echo '</div>';
                    echo '</div>';
                    echo '</div>';
                }
            } else {
                echo "<p>No books available right now.</p>";
            }
            $conn->close();
            ?>
        </div>
    </div>

    <!-- Add to Cart Script -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.add-to-cart-form').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                const formData = new FormData(form);
                fetch('add_to_cart.php', {
                        method: 'POST',
                        body: formData
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.status === 'success') {
                            const cartCountElement = document.getElementById('cart-count');
                            if (cartCountElement) {
                                cartCountElement.textContent = data.count;
                            }
                        }
                    })
                    .catch(error => console.error('Error:', error));
            });
        });
    });
    </script>
    <?php
    include_once("./footer.php");
    ?>
</body>

</html>