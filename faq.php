<?php
/**
 * Hamro Pustak - FAQ
 */
require_once 'includes/db.php';
require_once 'includes/auth.php';
require_once 'includes/header.php';
?>

<div class="faq-page py-5 bg-white">
    <div class="container py-lg-5">
        <div class="text-center mb-5">
            <h1 class="display-4 fw-bold mb-3">Frequently Asked Questions</h1>
            <p class="text-muted fs-5">Everything you need to know about our shop and services.</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="accordion accordion-flush" id="faqAccordion">
                    <!-- General -->
                    <div class="mb-4">
                        <h4 class="fw-bold mb-3 border-bottom pb-2">General</h4>
                        <div class="accordion-item border rounded-3 overflow-hidden mb-2">
                            <h2 class="accordion-header">
                                <button class="accordion-button fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#q1">
                                    Where is your store located?
                                </button>
                            </h2>
                            <div id="q1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-muted">
                                    Our physical store is located at Ranighat-9, Birgunj 44300, Parsa District, Nepal. You can find us near the gateway to Nepal.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item border rounded-3 overflow-hidden mb-2">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#q2">
                                    What are your opening hours?
                                </button>
                            </h2>
                            <div id="q2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-muted">
                                    We are open Sunday through Friday from 8:00 AM to 8:00 PM. We are closed on Saturdays.
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Delivery -->
                    <div class="mb-4">
                        <h4 class="fw-bold mb-3 border-bottom pb-2">Delivery & Shipping</h4>
                        <div class="accordion-item border rounded-3 overflow-hidden mb-2">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#q3">
                                    Do you deliver outside Birgunj?
                                </button>
                            </h2>
                            <div id="q3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-muted">
                                    Yes, we offer nationwide delivery across Nepal. Delivery within Birgunj is typically within 24 hours, while outside locations may take 3-5 business days.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item border rounded-3 overflow-hidden mb-2">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#q4">
                                    What are the delivery charges?
                                </button>
                            </h2>
                            <div id="q4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-muted">
                                    We often offer free delivery within Birgunj for orders over a certain amount. For other locations, a standard shipping fee is applied based on the package weight and destination.
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Orders -->
                    <div class="mb-4">
                        <h4 class="fw-bold mb-3 border-bottom pb-2">Orders & Payments</h4>
                        <div class="accordion-item border rounded-3 overflow-hidden mb-2">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#q5">
                                    How can I track my order?
                                </button>
                            </h2>
                            <div id="q5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-muted">
                                    You can track your order using the "My Orders" section in your profile, or by using the tracking link in our WhatsApp messages.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item border rounded-3 overflow-hidden mb-2">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#q6">
                                    What payment methods do you accept?
                                </button>
                            </h2>
                            <div id="q6" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-muted">
                                    Currently, we accept Cash on Delivery (COD) and direct WhatsApp orders. Online payments via eSewa and Khalti are coming soon.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="mt-5 pt-5 border-top text-center">
            <h4 class="fw-bold mb-3">Still have questions?</h4>
            <p class="text-muted mb-4">Can't find the answer you're looking for? Please contact our friendly team.</p>
            <div class="d-flex justify-content-center gap-3">
                <a href="contact.php" class="btn btn-primary rounded-pill px-5 fw-bold">Contact Us</a>
                <a href="https://wa.me/<?php echo SHOP_WHATSAPP_NUMBER; ?>" class="btn btn-success rounded-pill px-5 fw-bold">
                    <i class="bi bi-whatsapp me-2"></i> WhatsApp
                </a>
            </div>
        </div>
    </div>
</div>

<style>
.accordion-button:not(.collapsed) {
    background-color: var(--bs-primary-bg-subtle);
    color: var(--bs-primary-text-emphasis);
    box-shadow: none;
}
.accordion-button:focus {
    box-shadow: none;
    border-color: rgba(0,0,0,0.125);
}
</style>

<?php require_once 'includes/footer.php'; ?>
