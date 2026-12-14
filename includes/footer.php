<?php
$siteName = $businessInfo['name'] ?? 'Mahadev Travel Services';
$siteDesc = $businessInfo['description'] ?? '';
$phone = trim((string) ($businessInfo['phone'] ?? ''));
$whatsappRaw = trim((string) ($businessInfo['whatsapp'] ?? ''));
$whatsappDigits = preg_replace('/\D+/', '', $whatsappRaw);
$email = trim((string) ($businessInfo['email'] ?? ''));
$address = trim((string) ($businessInfo['address'] ?? ''));
$officeHours = trim((string) ($businessInfo['office_hours'] ?? ''));
$facebookUrl = trim((string) ($businessInfo['facebook'] ?? ''));
$instagramUrl = trim((string) ($businessInfo['instagram'] ?? ''));
$hasContactInfo = ($phone !== '' || $whatsappDigits !== '' || $email !== '' || $address !== '' || $officeHours !== '');
$isWhatsappConfigured = ($whatsappDigits !== '');
$hasFooterLogoFile = file_exists(__DIR__ . '/../assets/image/logo/mahadev-logo.png');
?>
<footer class="site-footer text-light pt-5 pb-4 mt-auto">
    <div class="container">
        <div class="row g-4 pb-4 border-bottom border-light border-opacity-10">
            <div class="col-lg-4 col-md-6">
                <a href="index.php" class="d-inline-block text-decoration-none mb-3">
                    <img src="assets/image/logo/mahadev-logo.png" alt="Mahadev Travels Services Logo"
                         class="footer-logo-img">
                </a>
                <p class="footer-muted mb-3">
                    <?= htmlspecialchars($siteDesc, ENT_QUOTES, 'UTF-8') ?>
                </p>
                <div class="d-flex flex-wrap align-items-center gap-3">
                    <button type="button" class="btn btn-saffron btn-sm" data-bs-toggle="modal"
                        data-bs-target="#enquiryModal" data-service="General Travel Enquiry">
                        <i class="bi bi-chat-dots-fill" aria-hidden="true"></i>
                        <span>Get a Quote</span>
                    </button>
                    <?php if ($facebookUrl !== '' || $instagramUrl !== ''): ?>
                        <div class="mts-social-links d-flex align-items-center gap-2" aria-label="Social Media">
                            <?php if ($facebookUrl !== ''): ?>
                                <a href="<?= htmlspecialchars($facebookUrl, ENT_QUOTES, 'UTF-8') ?>" target="_blank"
                                    rel="noopener noreferrer" class="mts-social-btn mts-social-fb footer-social-btn"
                                    aria-label="Follow <?= htmlspecialchars($siteName, ENT_QUOTES, 'UTF-8') ?> on Facebook"
                                    title="Facebook">
                                    <i class="bi bi-facebook" aria-hidden="true"></i>
                                </a>
                            <?php endif; ?>
                            <?php if ($instagramUrl !== ''): ?>
                                <a href="<?= htmlspecialchars($instagramUrl, ENT_QUOTES, 'UTF-8') ?>" target="_blank"
                                    rel="noopener noreferrer" class="mts-social-btn mts-social-ig footer-social-btn"
                                    aria-label="Follow <?= htmlspecialchars($siteName, ENT_QUOTES, 'UTF-8') ?> on Instagram"
                                    title="Instagram">
                                    <i class="bi bi-instagram" aria-hidden="true"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-lg-2 col-md-6">
                <h2 class="footer-col-heading">Quick Links</h2>
                <ul class="list-unstyled footer-links mb-0">
                    <?php foreach ($navLinks as $link): ?>
                        <li>
                            <a href="<?= htmlspecialchars($link['url'], ENT_QUOTES, 'UTF-8') ?>">
                                <?= htmlspecialchars($link['label'], ENT_QUOTES, 'UTF-8') ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="col-lg-3 col-md-6">
                <h2 class="footer-col-heading">Our Services</h2>
                <ul class="list-unstyled footer-links mb-0">
                    <?php foreach ($services as $service): ?>
                        <li>
                            <a href="<?= htmlspecialchars($service['url'], ENT_QUOTES, 'UTF-8') ?>">
                                <?= htmlspecialchars($service['title'], ENT_QUOTES, 'UTF-8') ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="col-lg-3 col-md-6">
                <h2 class="footer-col-heading">Contact Details</h2>
                <?php if ($hasContactInfo): ?>
                    <ul class="list-unstyled footer-contact mb-0">
                        <?php if ($phone !== ''): ?>
                            <li class="mb-2 d-flex gap-2">
                                <i class="bi bi-telephone-fill text-saffron flex-shrink-0 mt-1" aria-hidden="true"></i>
                                <a href="tel:<?= htmlspecialchars(preg_replace('/\s+/', '', $phone), ENT_QUOTES, 'UTF-8') ?>">
                                    <?= htmlspecialchars($phone, ENT_QUOTES, 'UTF-8') ?>
                                </a>
                            </li>
                        <?php endif; ?>
                        <?php if ($whatsappDigits !== ''): ?>
                            <li class="mb-2 d-flex gap-2">
                                <i class="bi bi-whatsapp text-saffron flex-shrink-0 mt-1" aria-hidden="true"></i>
                                <a href="https://wa.me/<?= htmlspecialchars($whatsappDigits, ENT_QUOTES, 'UTF-8') ?>"
                                    target="_blank" rel="noopener noreferrer">
                                    WhatsApp: <?= htmlspecialchars($whatsappRaw, ENT_QUOTES, 'UTF-8') ?>
                                </a>
                            </li>
                        <?php endif; ?>
                        <?php if ($email !== ''): ?>
                            <li class="mb-2 d-flex gap-2">
                                <i class="bi bi-envelope-fill text-saffron flex-shrink-0 mt-1" aria-hidden="true"></i>
                                <a href="mailto:<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>">
                                    <?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>
                                </a>
                            </li>
                        <?php endif; ?>
                        <?php if ($address !== ''): ?>
                            <li class="mb-2 d-flex gap-2">
                                <i class="bi bi-geo-alt-fill text-saffron flex-shrink-0 mt-1" aria-hidden="true"></i>
                                <a href="https://maps.app.goo.gl/K5zC1y4DYFpQdDwf9"
                                    target="_blank"><?= htmlspecialchars($address, ENT_QUOTES, 'UTF-8') ?></a>
                            </li>
                        <?php endif; ?>
                        <?php if ($officeHours !== ''): ?>
                            <li class="mb-0 d-flex gap-2">
                                <i class="bi bi-clock-fill text-saffron flex-shrink-0 mt-1" aria-hidden="true"></i>
                                <span><?= htmlspecialchars($officeHours, ENT_QUOTES, 'UTF-8') ?></span>
                            </li>
                        <?php endif; ?>
                    </ul>
                <?php else: ?>
                    <p class="footer-muted small mb-0">
                        Contact phone, WhatsApp, email, and office address will appear here once configured in
                        <code>includes/data.php</code>.
                    </p>
                <?php endif; ?>
            </div>
        </div>

        <div
            class="d-flex flex-column flex-md-row justify-content-between align-items-center pt-3 gap-2 small footer-muted">
            <p class="mb-0 text-white">
                &copy; <?= date('Y') ?> <?= htmlspecialchars($siteName, ENT_QUOTES, 'UTF-8') ?>.
                All rights reserved. Developed by
                <a href="https://hoverbusinessservices.com/" class="text-white text-decoration-underline"
                    target="_blank" rel="noopener noreferrer">Hover Business Services LLP</a>.
            </p>
            <div class="d-flex flex-wrap gap-3 align-items-center">
                <a href="https://maps.app.goo.gl/K5zC1y4DYFpQdDwf9" class="footer-legal-link" target="_blank"
                    rel="noopener noreferrer">
                    View on Google
                </a>
                <!-- <a href="faq.php" class="footer-legal-link">FAQs</a>
                    <a href="privacy-policy.php" class="footer-legal-link">Privacy Policy</a>
                    <a href="terms-and-conditions.php" class="footer-legal-link">Terms &amp; Conditions</a> -->
            </div>
        </div>
    </div>
</footer>

<!-- Shared Enquiry Modal -->
<div class="modal fade" id="enquiryModal" tabindex="-1" aria-labelledby="enquiryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-navy text-white">
                <div>
                    <h2 class="modal-title h5 mb-1" id="enquiryModalLabel">Request a Travel Quote</h2>
                    <p class="small mb-0 text-white-50">Share your travel details and review your enquiry before sending
                        via WhatsApp.</p>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <?php if (!$isWhatsappConfigured): ?>
                    <div class="alert alert-warning d-flex align-items-start gap-2 mb-3" role="alert">
                        <i class="bi bi-exclamation-triangle-fill flex-shrink-0 mt-1" aria-hidden="true"></i>
                        <div>
                            <strong>WhatsApp Enquiry Unavailable:</strong> The agency WhatsApp number has not been
                            configured in <code>includes/data.php</code> yet. You can still validate your form details
                            below, and WhatsApp sending will activate as soon as a number is added.
                        </div>
                    </div>
                <?php endif; ?>

                <form id="modalEnquiryForm" class="js-whatsapp-enquiry-form"
                    data-whatsapp="<?= htmlspecialchars($whatsappDigits, ENT_QUOTES, 'UTF-8') ?>"
                    toolname="submit_travel_quote_enquiry"
                    tooldescription="Prepare a WhatsApp travel quote enquiry with name, mobile number, required service, destination, and travel message."
                    novalidate>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="modalEnquiryName" class="form-label fw-semibold">Full Name <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="modalEnquiryName" name="name"
                                autocomplete="name" placeholder="Enter your full name" required>
                            <div class="invalid-feedback">Please enter your full name.</div>
                        </div>

                        <div class="col-md-6">
                            <label for="modalEnquiryMobile" class="form-label fw-semibold">Mobile Number <span
                                    class="text-danger">*</span></label>
                            <div class="input-group has-validation">
                                <span class="input-group-text fw-semibold text-navy bg-ivory">+91</span>
                                <input type="text" class="form-control" id="modalEnquiryMobile" name="mobile"
                                    autocomplete="tel-national" inputmode="numeric" maxlength="10"
                                    pattern="[6-9][0-9]{9}" placeholder="9876543210" required>
                                <div class="invalid-feedback">Please enter a valid 10-digit Indian mobile number</div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label for="modalEnquiryService" class="form-label fw-semibold">Service Required <span
                                    class="text-danger">*</span></label>
                            <select class="form-select" id="modalEnquiryService" name="service" required>
                                <option value="">Select a service...</option>
                                <?php foreach ($enquiryServiceOptions as $option): ?>
                                    <option value="<?= htmlspecialchars($option, ENT_QUOTES, 'UTF-8') ?>">
                                        <?= htmlspecialchars($option, ENT_QUOTES, 'UTF-8') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback">Please select the service you need.</div>
                        </div>

                        <div class="col-md-6">
                            <label for="modalEnquiryDestination" class="form-label fw-semibold">Destination /
                                Package</label>
                            <input type="text" class="form-control" id="modalEnquiryDestination" name="destination"
                                placeholder="e.g., Dubai, Kerala, Schengen">
                        </div>

                        <div class="col-12">
                            <label for="modalEnquiryMessage" class="form-label fw-semibold">Message &amp; Travel Dates
                                <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="modalEnquiryMessage" name="message" rows="3"
                                placeholder="Share preferred travel dates, number of travellers, or specific questions..."
                                required></textarea>
                            <div class="invalid-feedback">Please enter a brief message about your travel enquiry.</div>
                        </div>
                    </div>

                    <div class="js-form-status mt-3" aria-live="polite"></div>

                    <div
                        class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mt-4">
                        <span class="small text-muted">
                            <i class="bi bi-shield-check me-1 text-navy" aria-hidden="true"></i>You will review the
                            message in WhatsApp before sending.
                        </span>
                        <button type="submit" class="btn btn-saffron px-4" <?= !$isWhatsappConfigured ? 'disabled aria-disabled="true"' : '' ?>>
                            <i class="bi bi-whatsapp me-2" aria-hidden="true"></i>Continue to WhatsApp
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php if ($phone !== '' || $whatsappDigits !== ''): ?>
    <div class="mts-floating-actions" aria-label="Quick Contact Actions">
        <?php if ($phone !== ''): ?>
            <a href="tel:<?= htmlspecialchars(preg_replace('/\s+/', '', $phone), ENT_QUOTES, 'UTF-8') ?>"
                class="mts-float-btn mts-float-call" aria-label="Call <?= htmlspecialchars($siteName, ENT_QUOTES, 'UTF-8') ?>"
                title="Call Us: <?= htmlspecialchars($phone, ENT_QUOTES, 'UTF-8') ?>">
                <i class="bi bi-telephone-fill" aria-hidden="true"></i>
            </a>
        <?php endif; ?>
        <?php if ($whatsappDigits !== ''): ?>
            <a href="https://wa.me/<?= htmlspecialchars($whatsappDigits, ENT_QUOTES, 'UTF-8') ?>" target="_blank"
                rel="noopener noreferrer" class="mts-float-btn mts-float-whatsapp"
                aria-label="Chat on WhatsApp with <?= htmlspecialchars($siteName, ENT_QUOTES, 'UTF-8') ?>"
                title="WhatsApp Us: <?= htmlspecialchars($whatsappRaw, ENT_QUOTES, 'UTF-8') ?>">
                <i class="bi bi-whatsapp" aria-hidden="true"></i>
            </a>
        <?php endif; ?>
        <button type="button" id="scrollToTopBtn" class="mts-float-btn mts-float-top" aria-label="Scroll to top"
            title="Back to Top">
            <i class="bi bi-arrow-up" aria-hidden="true"></i>
        </button>
    </div>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous">
</script>
<script src="assets/js/main.js"></script>
</body>

</html>