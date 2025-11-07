<?php
session_start();
include 'header.php';
$pageTitle = "Contact Us";
?>

<div class="container mt-5 pt-4">
    <h2 class="text-center mb-4 text-primary">
        <i class="bi bi-envelope-fill me-2"></i>Contact Us
    </h2>

    <div class="row">
        <!-- Contact Form -->
        <div class="col-lg-8 mb-4">
            <div class="card shadow-sm border-0 p-4">
                <h5 class="fw-bold mb-3">Send Us a Message</h5>

                <!-- Alerts -->
                <?php if(isset($_SESSION['contact_success'])): ?>
                    <div class="alert alert-success">
                        <?= htmlspecialchars($_SESSION['contact_success']); unset($_SESSION['contact_success']); ?>
                    </div>
                <?php endif; ?>
                <?php if(isset($_SESSION['contact_error'])): ?>
                    <div class="alert alert-danger">
                        <?= htmlspecialchars($_SESSION['contact_error']); unset($_SESSION['contact_error']); ?>
                    </div>
                <?php endif; ?>

                <form action="contact_submit.php" method="POST">
                    <div class="mb-3">
                        <label for="name" class="form-label">Your Name</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="message" class="form-label">Message</label>
                        <textarea class="form-control" id="message" name="message" rows="6" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-send me-1"></i> Send Message
                    </button>
                </form>
            </div>
        </div>

        <!-- Right Sidebar Panel -->
        <div class="col-lg-4 position-relative">
            <div class="contact-panel shadow-sm p-4 rounded <?= isset($_SESSION['animate_panel']) ? 'animate-panel' : '' ?>">
                <h5 class="fw-bold mb-3">Contact Info</h5>
                <p><i class="bi bi-telephone-fill me-2"></i>+63 912 345 6789</p>
                <p><i class="bi bi-envelope-fill me-2"></i>support@e-mart.com</p>
                <p><i class="bi bi-geo-alt-fill me-2"></i>123 E-Mart Street, Manila, PH</p>

                <h6 class="mt-4 fw-bold">Follow Us</h6>
                <div class="d-flex gap-2 mt-2">
                    <a href="#" class="btn btn-outline-primary btn-sm"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="btn btn-outline-info btn-sm"><i class="bi bi-twitter"></i></a>
                    <a href="#" class="btn btn-outline-danger btn-sm"><i class="bi bi-instagram"></i></a>
                </div>

                <!-- Floating Icon -->
                <div class="floating-icon">
                    <i class="bi bi-chat-dots-fill fs-2 text-primary"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.contact-panel {
    background: #ffffff;
    border-left: 4px solid #007bff;
    transform: translateX(100%);
    opacity: 0;
    transition: transform 0.7s ease, opacity 0.7s ease;
}
.contact-panel.show {
    transform: translateX(0);
    opacity: 1;
}

/* Flash animation when message is sent */
.contact-panel.animate-panel {
    animation: flashPanel 1s ease-in-out 2;
}

@keyframes flashPanel {
    0%,100% { box-shadow: 0 4px 10px rgba(0,0,0,0.2); }
    50% { box-shadow: 0 0 25px #00c6a7; }
}

/* Floating Icon */
.floating-icon {
    position: absolute;
    top: -20px;
    right: -20px;
    animation: float 2s ease-in-out infinite;
    cursor: pointer;
}
@keyframes float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-10px); }
}
</style>

<script>
// Animate right panel on load
window.addEventListener('DOMContentLoaded', () => {
    const panel = document.querySelector('.contact-panel');
    setTimeout(() => panel.classList.add('show'), 100);

    // Remove animation class after it finishes
    setTimeout(() => panel.classList.remove('animate-panel'), 2500);
});
</script>

<?php
unset($_SESSION['animate_panel']);
include 'footer.php';
