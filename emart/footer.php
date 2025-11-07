<?php
// -------------------------
// footer.php
// -------------------------

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Determine page type from URL
$currentPath = $_SERVER['PHP_SELF'];
$isAdmin = strpos($currentPath, '/admin/') !== false;
$isCustomer = strpos($currentPath, '/customer/') !== false;

// Set footer label based on user type
if ($isAdmin) {
    $footerLabel = 'E-Mart Admin Panel';
} elseif ($isCustomer) {
    $footerLabel = 'E-Mart Customer Portal';
} else {
    $footerLabel = 'E-Mart Online Store';
}
?>

</div> <!-- Close main container div from header.php -->

<footer class="text-center py-3 mt-5" style="background-color: var(--navbar-bg); color: var(--text-color); transition: background 0.3s, color 0.3s;">
    <small>
        &copy; <?= date('Y'); ?> <?= htmlspecialchars($footerLabel); ?>. All rights reserved.
    </small>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
