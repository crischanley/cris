<?php
session_start();
include '../connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'admin') {
    header("Location: ../index.php");
    exit;
}

if (isset($_POST['status']) && isset($_POST['order_id'])) {
    $order_id = intval($_POST['order_id']);
    $status = trim($_POST['status']);

    $allowed_statuses = ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];
    if (in_array($status, $allowed_statuses)) {
        $stmt = $con->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $order_id);

        if ($stmt->execute()) {
            $_SESSION['success_message'] = "Order status updated successfully!";
        } else {
            $_SESSION['error_message'] = "Failed to update order status.";
        }

        $stmt->close();
    } else {
        $_SESSION['error_message'] = "Invalid order status.";
    }

    header("Location: order_details.php?id=" . $order_id);
    exit;
} else {
    header("Location: manage_orders.php");
    exit;
}
?>
