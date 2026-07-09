<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["book_id"])) {
    $book_id = $_POST["book_id"];

    // Initialize cart if not present
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // Add or increase quantity
    if (isset($_SESSION['cart'][$book_id])) {
        $_SESSION['cart'][$book_id]++;
    } else {
        $_SESSION['cart'][$book_id] = 1;
    }

    // Calculate total quantity
    $total_qty = 0;
    foreach ($_SESSION['cart'] as $qty) {
        if (is_numeric($qty)) {
            $total_qty += $qty;
        }
    }

    echo json_encode([
        'status' => 'success',
        'count' => $total_qty
    ]);
} else {
    echo json_encode(['status' => 'error']);
}
