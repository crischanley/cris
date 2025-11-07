<?php
require_once '../connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Invalid request method.']);
    exit;
}

$order_id = filter_input(INPUT_POST, 'order_id', FILTER_VALIDATE_INT);
$status = filter_input(INPUT_POST, 'status', FILTER_SANITIZE_STRING);

if (!$order_id || !$status) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid or missing order_id or status.']);
    exit;
}

$allowed_statuses = ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];
if (!in_array($status, $allowed_statuses)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid status value.']);
    exit;
}

$stmt = $con->prepare("UPDATE orders SET status = ? WHERE id = ?");
$stmt->bind_param("si", $status, $order_id);
$stmt->execute();

// Include SweetAlert popup after success
if ($stmt->affected_rows > 0) {
    echo '
    <!DOCTYPE html>
    <html>
    <head>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </head>
    <body>
        <script>
            Swal.fire({
                title: "Success!",
                text: "Order status updated successfully.",
                icon: "success",
                confirmButtonText: "OK"
            }).then(() => {
                window.location.href = "order_details.php?id=' . $order_id . '";
            });
        </script>
    </body>
    </html>
    ';
} else {
    echo '
    <!DOCTYPE html>
    <html>
    <head>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </head>
    <body>
        <script>
            Swal.fire({
                title: "Notice",
                text: "Order not found or no changes made.",
                icon: "info",
                confirmButtonText: "OK"
            }).then(() => {
                window.location.href = "order_details.php?id=' . $order_id . '";
            });
        </script>
    </body>
    </html>
    ';
}

$stmt->close();
$con->close();
?>
