<?php
require_once 'includes/config.php';
require_once 'includes/header.php';
?>

<div class="pt-5 mt-5">
    <div class="container py-5">
        <div class="text-center mb-5 fade-in-up">
            <span class="text-primary fw-bold text-uppercase tracking-widest small">Support Center</span>
            <h1 class="display-5 fw-800 text-dark mb-4 mt-2">Frequently Asked Questions</h1>
            <p class="text-muted fs-5 mx-auto" style="max-width: 700px;">
                Find quick answers to common questions about using FlatBooks.
            </p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8 fade-in-up delay-1">
                <div class="accordion accordion-flush glass-panel p-2 shadow-sm rounded-4" id="faqAccordion">
                    
                    <!-- General FAQs -->
                    <div class="accordion-item border-0 bg-transparent">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed bg-transparent fw-bold py-4 px-4 fs-5 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#faq-1">
                                How do I book a flat on FlatBooks?
                            </button>
                        </h2>
                        <div id="faq-1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-muted px-4 pb-4">
                                Booking is simple! Browse through our verified listings, click on a property to see details, and hit the "Request Booking" button. Once the owner approves your request, you can complete the payment and receive your booking confirmation.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item border-0 bg-transparent border-top">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed bg-transparent fw-bold py-4 px-4 fs-5 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#faq-2">
                                Are the listings verified?
                            </button>
                        </h2>
                        <div id="faq-2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-muted px-4 pb-4">
                                Yes! Every property listing on FlatBooks goes through a mandatory review process by our administrative team before it becomes visible to tenants. We verify owner details and property authenticity to ensure a safe experience.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item border-0 bg-transparent border-top">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed bg-transparent fw-bold py-4 px-4 fs-5 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#faq-3">
                                What if the owner rejects my booking?
                            </button>
                        </h2>
                        <div id="faq-3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-muted px-4 pb-4">
                                Owners have the right to accept or reject requests based on availability or other criteria. If a request is rejected, you will be notified immediately, and no payment will be processed. You can continue searching for other properties.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item border-0 bg-transparent border-top">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed bg-transparent fw-bold py-4 px-4 fs-5 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#faq-4">
                                How do payments work?
                            </button>
                        </h2>
                        <div id="faq-4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-muted px-4 pb-4">
                                Once your booking is approved, you can pay the initial rent/deposit through our secure platform (simulated for this version). After payment, a digital invoice is generated which you can download from your dashboard at any time.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item border-0 bg-transparent border-top">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed bg-transparent fw-bold py-4 px-4 fs-5 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#faq-5">
                                Can I list my own property?
                            </button>
                        </h2>
                        <div id="faq-5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-muted px-4 pb-4">
                                Absolutely! Simply register as an "Owner" or update your profile. You can then use the "Add Property" feature to upload photos, set prices, and manage booking requests from interested tenants.
                            </div>
                        </div>
                    </div>

                </div>

                <div class="mt-5 glass-panel p-4 text-center border-0 shadow-sm bg-primary bg-opacity-10">
                    <h5 class="fw-bold mb-2">Still have questions?</h5>
                    <p class="text-muted mb-4">We're here to help you find your perfect home.</p>
                    <a href="contact.php" class="btn btn-primary-custom rounded-pill px-4 py-2">Contact Support <i class="bi bi-arrow-right ms-2"></i></a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
