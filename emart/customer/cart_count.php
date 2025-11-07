<?php
session_start();

// Return the total quantity in the cart
$cartCount = 0;
if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cartCount += intval($item['quantity']);
    }
}

echo json_encode(['count' => $cartCount]);
