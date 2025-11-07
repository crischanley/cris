<?php
session_start();
include '../connect.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'customer') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized.']);
    exit();
}

$user_id = $_SESSION['user_id'];

if (!isset($_POST['order_id'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
    exit();
}

$order_id = intval($_POST['order_id']);

// Update order status if it's pending
$stmt = $conn->prepare("UPDATE orders SET status='Cancelled' WHERE id=? AND user_id=? AND status='Pending'");
$stmt->bind_param("ii", $order_id, $user_id);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    echo json_encode(['success' => true, 'message' => "Order #$order_id has been cancelled."]);
} else {
    echo json_encode(['success' => false, 'message' => "Unable to cancel order. It may already be processed or cancelled."]);
}

$stmt->close();
