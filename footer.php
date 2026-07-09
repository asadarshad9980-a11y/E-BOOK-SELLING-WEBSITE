<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "admin_db";

$conn = mysqli_connect($servername, $username, $password, $dbname);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_GET['pid'])) {
    $pid = intval($_GET['pid']);
    $query = "SELECT * FROM books WHERE id = $pid";
    $result = mysqli_query($conn, $query);

    if ($parseData = mysqli_fetch_assoc($result)) {
        // OK
    } else {
        echo "<h4 class='text-center mt-5 text-danger'>Book not found!</h4>";
        exit;
    }
} else {
    echo "<h4 class='text-center mt-5 text-danger'>Invalid book ID!</h4>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>BookNest</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
    img {
        max-height: 500px;
        max-width: 100%;
        object-fit: contain;
        border-radius: 10px;
    }

    h2 {
        font-weight: bold;
        margin-bottom: 15px;
    }

    p {
        font-size: 16px;
    }

    button,
    a.btn {
        border-radius: 25px;
        padding: 10px 25px;
        font-size: 16px;
    }

    button:hover,
    a.btn:hover {
        transform: scale(1.03);
        transition: all 0.2s ease-in-out;
    }
    </style>
</head>

<body>
    <?php include_once('./navbar.php'); ?>

    <div style="margin-top: 100px; margin-bottom: 100px;" class="container py-5">
        <div class="row align-items-start g-4">
            <!-- Image -->
            <div class="col-md-4 text-center">
                <img src="../uploads/<?php echo htmlspecialchars($parseData['image']); ?>" alt="Book Image">
            </div>

            <!-- Details -->
            <div class="col-md-8">
                <h2><?php echo htmlspecialchars($parseData['book_name']); ?></h2>
                <p><strong>Description:</strong><br><?php echo nl2br(htmlspecialchars($parseData['description'])); ?>
                </p>
                <p><strong>Price:</strong> Rs <?php echo htmlspecialchars($parseData['price']); ?></p>
                <p><strong>Stock:</strong>
                    <?php echo ($parseData['stock'] > 0) ? $parseData['stock'] : "<span class='text-danger'>Out of Stock</span>"; ?>
                </p>

                <!-- Add to Cart -->
                <div class="d-flex flex-wrap align-items-center gap-2 mt-3">
                    <?php if ($parseData['stock'] > 0): ?>
                    <form class="add-to-cart-form m-0">
                        <input type="hidden" name="book_id" value="<?php echo $parseData['id']; ?>">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-cart-plus me-2"></i>Add to Cart
                        </button>
                    </form>
                    <?php else: ?>
                    <button class="btn btn-secondary" disabled>Out of Stock</button>
                    <?php endif; ?>

                    <a href="buybook.php" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1"></i>Back to Books
                    </a>
                </div>

            </div>
        </div>
    </div>

    <!-- Scripts at the end -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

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
                            const cartCount = document.getElementById('cart-count');
                            if (cartCount) {
                                cartCount.textContent = data.count;
                            }
                        }
                    })
                    .catch(error => console.error('Error:', error));
            });
        });
    });
    </script>
    <?php
    include_once('./footer.php');
    ?>
</body>

</html>