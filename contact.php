<?php
/**
 * Hamro Pustak - Contact Us
 */
require_once 'includes/db.php';
require_once 'includes/auth.php';
$page_title = "Contact Us";
$page_description = "Get in touch with Hamro Pustak Pasal in Birgunj. Call us, WhatsApp us, or visit our store for all your books and stationery needs.";
require_once 'includes/header.php';

$success = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Basic contact form logic - normally would send email or save to DB
    $success = true;
}
?>

<div class="contact-page py-5 bg-white">
    <div class="container py-lg-5">
        <div class="row g-5">
            <!-- Contact Info -->
            <div class="col-lg-5">
                <div class="pe-lg-4">
                    <h1 class="display-5 fw-bold mb-4">Get in Touch</h1>
                    <p class="text-muted fs-5 mb-5">Have a question or looking for a specific book? We'd love to hear from you. Send us a message and we'll respond as soon as possible.</p>
                    
                    <div class="contact-info-list d-grid gap-4">
                        <div class="d-flex align-items-center gap-3">
                            <div class="icon-box bg-primary-subtle rounded-circle p-3 text-primary">
                                <i class="bi bi-geo-alt fs-4"></i>
                            </div>
                            <div>
                                <div class="fw-bold">Our Location</div>
                                <div class="text-muted small">Ranighat-9, Birgunj 44300, Parsa, Nepal</div>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-center gap-3">
                            <div class="icon-box bg-success-subtle rounded-circle p-3 text-success">
                                <i class="bi bi-whatsapp fs-4"></i>
                            </div>
                            <div>
                                <div class="fw-bold">WhatsApp</div>
                                <div class="text-muted small">+<?php echo SHOP_WHATSAPP_NUMBER; ?></div>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-center gap-3">
                            <div class="icon-box bg-info-subtle rounded-circle p-3 text-info">
                                <i class="bi bi-envelope fs-4"></i>
                            </div>
                            <div>
                                <div class="fw-bold">Email Us</div>
                                <div class="text-muted small">info@hamropustak.com</div>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-center gap-3">
                            <div class="icon-box bg-warning-subtle rounded-circle p-3 text-warning">
                                <i class="bi bi-clock fs-4"></i>
                            </div>
                            <div>
                                <div class="fw-bold">Working Hours</div>
                                <div class="text-muted small">Sun - Fri: 8:00 AM - 8:00 PM</div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-5">
                        <h5 class="fw-bold mb-3">Follow Us</h5>
                        <div class="d-flex gap-2">
                            <a href="#" class="btn btn-outline-primary btn-sm rounded-circle"><i class="bi bi-facebook"></i></a>
                            <a href="#" class="btn btn-outline-danger btn-sm rounded-circle"><i class="bi bi-instagram"></i></a>
                            <a href="#" class="btn btn-outline-info btn-sm rounded-circle"><i class="bi bi-twitter"></i></a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="col-lg-7">
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="card-body p-4 p-md-5">
                        <?php if ($success): ?>
                            <div class="alert alert-success border-0 p-4 rounded-4 mb-0 text-center">
                                <i class="bi bi-check-circle display-4 mb-3 d-block"></i>
                                <h4 class="fw-bold">Message Sent!</h4>
                                <p class="mb-0">Thank you for reaching out. We'll get back to you shortly.</p>
                                <button class="btn btn-success mt-4 rounded-pill px-4" onclick="location.reload()">Send Another</button>
                            </div>
                        <?php else: ?>
                            <h4 class="fw-bold mb-4">Send us a message</h4>
                            <form method="POST">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">Your Name</label>
                                        <input type="text" name="name" class="form-control rounded-3" placeholder="John Doe" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">Email Address</label>
                                        <input type="email" name="email" class="form-control rounded-3" placeholder="john@example.com" required>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label small fw-bold">Subject</label>
                                        <input type="text" name="subject" class="form-control rounded-3" placeholder="I'm looking for a book..." required>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label small fw-bold">Message</label>
                                        <textarea name="message" class="form-control rounded-3" rows="5" placeholder="How can we help you?" required></textarea>
                                    </div>
                                    <div class="col-12 pt-2">
                                        <button type="submit" class="btn btn-primary w-100 rounded-pill py-3 fw-bold shadow">
                                            Send Message
                                        </button>
                                    </div>
                                </div>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.icon-box {
    width: 56px;
    height: 56px;
    display: flex;
    align-items: center;
    justify-content: center;
}
.form-control:focus {
    box-shadow: 0 0 0 4px rgba(0, 123, 255, 0.1);
}
</style>

<?php require_once 'includes/footer.php'; ?>