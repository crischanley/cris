<?php
session_start();
header('Content-Type: application/json');

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Helper to format cart data
function getCartData() {
    $cartItems = [];
    $totalCount = 0;

    foreach ($_SESSION['cart'] as $productId => $item) {
        $cartItems[] = [
            'product_id' => $productId,
            'name'       => $item['name'],
            'price'      => (float)$item['price'],
            'quantity'   => (int)$item['quantity']
        ];
        $totalCount += $item['quantity'];
    }

    return [
        'items' => $cartItems,
        'total_count' => $totalCount
    ];
}

// === FETCH CART ===
if (isset($_POST['fetch_cart'])) {
    echo json_encode(['cart' => getCartData()]);
    exit;
}

// === ADD TO CART ===
if (isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    $name       = $_POST['name'];
    $price      = (float)$_POST['price'];
    $quantity   = (int)$_POST['quantity'];

    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]['quantity'] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = [
            'name' => $name,
            'price' => $price,
            'quantity' => $quantity
        ];
    }

    echo json_encode(['cart' => getCartData()]);
    exit;
}

// === REMOVE ITEM ===
if (isset($_POST['remove_item'])) {
    $product_id = $_POST['product_id'];
    unset($_SESSION['cart'][$product_id]);
    echo json_encode(['cart' => getCartData()]);
    exit;
}

// === CLEAR CART ===
if (isset($_POST['clear_cart'])) {
    $_SESSION['cart'] = [];
    echo json_encode(['cart' => getCartData()]);
    exit;
}

// Default response
echo json_encode(['cart' => getCartData()]);
?>
