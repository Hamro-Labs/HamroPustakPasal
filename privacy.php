<?php
/**
 * Hamro Pustak - Privacy Policy
 */
require_once 'includes/db.php';
require_once 'includes/auth.php';
require_once 'includes/header.php';
?>

<div class="legal-page py-5 bg-light">
    <div class="container py-lg-5">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5">
                    <h1 class="fw-bold mb-4">Privacy Policy</h1>
                    <p class="text-muted mb-5">Last updated: January 18, 2026</p>

                    <div class="legal-content text-muted lh-lg">
                        <section class="mb-5">
                            <h4 class="text-dark fw-bold mb-3">1. Information We Collect</h4>
                            <p>We collect information you provide directly to us when you create an account, place an order, or communicate with us via WhatsApp or email. This may include:</p>
                            <ul>
                                <li>Account information (name, email, phone number, password)</li>
                                <li>Shipping and billing addresses</li>
                                <li>Order history and purchase details</li>
                                <li>Communication history</li>
                            </ul>
                        </section>

                        <section class="mb-5">
                            <h4 class="text-dark fw-bold mb-3">2. How We Use Your Information</h4>
                            <p>We use the information we collect to:</p>
                            <ul>
                                <li>Process and fulfill your orders</li>
                                <li>Manage your account</li>
                                <li>Communicate with you about orders and promotions</li>
                                <li>Improve our services and website experience</li>
                                <li>Comply with legal obligations</li>
                            </ul>
                        </section>

                        <section class="mb-5">
                            <h4 class="text-dark fw-bold mb-3">3. Sharing of Information</h4>
                            <p>We do not sell your personal information to third parties. We may share information with:</p>
                            <ul>
                                <li>Delivery partners to fulfill your orders</li>
                                <li>Payment processors (integrated in the future)</li>
                                <li>Legal authorities if required by law</li>
                            </ul>
                        </section>

                        <section class="mb-5">
                            <h4 class="text-dark fw-bold mb-3">4. Your Rights</h4>
                            <p>You have the right to access, correct, or delete your personal information through your account settings. For further assistance, contact our support team.</p>
                        </section>

                        <section>
                            <h4 class="text-dark fw-bold mb-3">5. Contact Us</h4>
                            <p>If you have any questions about this Privacy Policy, please contact us at:</p>
                            <p class="mb-0 fw-bold">Email: info@hamropustak.com</p>
                            <p class="mb-0 fw-bold">Phone/WhatsApp: +<?php echo SHOP_WHATSAPP_NUMBER; ?></p>
                        </section>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
