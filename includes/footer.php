<?php
$siteName = $businessInfo['name'] ?? 'Mahadev Travel Services';
$siteDesc = $businessInfo['description'] ?? '';
$phone = trim((string)($businessInfo['phone'] ?? ''));
$whatsappRaw = trim((string)($businessInfo['whatsapp'] ?? ''));
$whatsappDigits = preg_replace('/\D+/', '', $whatsappRaw);
$email = trim((string)($businessInfo['email'] ?? ''));
$address = trim((string)($businessInfo['address'] ?? ''));
$officeHours = trim((string)($businessInfo['office_hours'] ?? ''));
$hasContactInfo = ($phone !== '' || $whatsappDigits !== '' || $email !== '' || $address !== '' || $officeHours !== '');
$isWhatsappConfigured = ($whatsappDigits !== '');
?>
    <footer class="site-footer text-light pt-5 pb-4 mt-auto">
        <div class="container">
            <div class="row g-4 pb-4 border-bottom border-light border-opacity-10">
                <div class="col-lg-4 col-md-6">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="brand-mark brand-mark-footer" aria-hidden="true">
                            <?php if (file_exists(__DIR__ . '/../assets/image/logo/mahadev-logo.png')): ?>
                                <img src="assets/image/logo/mahadev-logo.png" alt="" class="brand-mark-img">
                            <?php elseif (file_exists(__DIR__ . '/../assets/images/logo.jpg')): ?>
                                <img src="assets/images/logo.jpg" alt="" class="brand-mark-img">
                            <?php else: ?>
                                <svg viewBox="0 0 64 64" width="34" height="34" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="32" cy="36" r="15" stroke="#e5c158" stroke-width="2.2"/>
                                    <ellipse cx="32" cy="36" rx="7" ry="15" stroke="#e5c158" stroke-width="1.6"/>
                                    <line x1="17" y1="36" x2="47" y2="36" stroke="#e5c158" stroke-width="1.6"/>
                                    <path d="M16 19C14 31 16 53 32 54C48 53 50 31 48 19" stroke="#c99b3b" stroke-width="3" stroke-linecap="round"/>
                                    <path d="M32 6L35 16L43 20L35 21L34 27L32 25L30 27L29 21L21 20L29 16L32 6Z" fill="#e5c158"/>
                                </svg>
                            <?php endif; ?>
                        </span>
                        <span class="h5 mb-0 text-white fw-bold"><?= htmlspecialchars($siteName, ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                    <p class="footer-muted mb-3">
                        <?= htmlspecialchars($siteDesc, ENT_QUOTES, 'UTF-8') ?>
                    </p>
                    <button
                        type="button"
                        class="btn btn-saffron btn-sm"
                        data-bs-toggle="modal"
                        data-bs-target="#enquiryModal"
                        data-service="General Travel Enquiry"
                    >
                        <i class="bi bi-chat-dots-fill me-1" aria-hidden="true"></i>Get a Quote
                    </button>
                </div>

                <div class="col-lg-2 col-md-6">
                    <h2 class="h6 text-uppercase text-saffron fw-bold mb-3">Quick Links</h2>
                    <ul class="list-unstyled footer-links mb-0">
                        <?php foreach ($navLinks as $link): ?>
                            <li class="mb-2">
                                <a href="<?= htmlspecialchars($link['url'], ENT_QUOTES, 'UTF-8') ?>">
                                    <?= htmlspecialchars($link['label'], ENT_QUOTES, 'UTF-8') ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h2 class="h6 text-uppercase text-saffron fw-bold mb-3">Our Services</h2>
                    <ul class="list-unstyled footer-links mb-0">
                        <?php foreach ($services as $service): ?>
                            <li class="mb-2">
                                <a href="<?= htmlspecialchars($service['url'], ENT_QUOTES, 'UTF-8') ?>">
                                    <?= htmlspecialchars($service['title'], ENT_QUOTES, 'UTF-8') ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h2 class="h6 text-uppercase text-saffron fw-bold mb-3">Contact Details</h2>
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
                                    <a href="https://wa.me/<?= htmlspecialchars($whatsappDigits, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer">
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
                                    <span><?= htmlspecialchars($address, ENT_QUOTES, 'UTF-8') ?></span>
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
                            Contact phone, WhatsApp, email, and office address will appear here once configured in <code>includes/data.php</code>.
                        </p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center pt-3 gap-2 small footer-muted">
                <p class="mb-0">&copy; <?= date('Y') ?> <?= htmlspecialchars($siteName, ENT_QUOTES, 'UTF-8') ?>. All rights reserved.</p>
                <div class="d-flex flex-wrap gap-3 align-items-center">
                    <a href="faq.php" class="footer-muted text-decoration-none">FAQs</a>
                    <a href="privacy-policy.php" class="footer-muted text-decoration-none">Privacy Policy</a>
                    <a href="terms-and-conditions.php" class="footer-muted text-decoration-none">Terms &amp; Conditions</a>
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
                        <p class="small mb-0 text-white-50">Share your travel details and review your enquiry before sending via WhatsApp.</p>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <?php if (!$isWhatsappConfigured): ?>
                        <div class="alert alert-warning d-flex align-items-start gap-2 mb-3" role="alert">
                            <i class="bi bi-exclamation-triangle-fill flex-shrink-0 mt-1" aria-hidden="true"></i>
                            <div>
                                <strong>WhatsApp Enquiry Unavailable:</strong> The agency WhatsApp number has not been configured in <code>includes/data.php</code> yet. You can still validate your form details below, and WhatsApp sending will activate as soon as a number is added.
                            </div>
                        </div>
                    <?php endif; ?>

                    <form
                        id="modalEnquiryForm"
                        class="js-whatsapp-enquiry-form"
                        data-whatsapp="<?= htmlspecialchars($whatsappDigits, ENT_QUOTES, 'UTF-8') ?>"
                        novalidate
                    >
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="modalEnquiryName" class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
                                <input
                                    type="text"
                                    class="form-control"
                                    id="modalEnquiryName"
                                    name="name"
                                    autocomplete="name"
                                    placeholder="Enter your full name"
                                    required
                                >
                                <div class="invalid-feedback">Please enter your full name.</div>
                            </div>

                            <div class="col-md-6">
                                <label for="modalEnquiryMobile" class="form-label fw-semibold">Mobile Number <span class="text-danger">*</span></label>
                                <input
                                    type="tel"
                                    class="form-control"
                                    id="modalEnquiryMobile"
                                    name="mobile"
                                    autocomplete="tel"
                                    inputmode="tel"
                                    placeholder="e.g., +91 98765 43210"
                                    required
                                >
                                <div class="invalid-feedback">Please enter a valid mobile number (7 to 15 digits).</div>
                            </div>

                            <div class="col-md-6">
                                <label for="modalEnquiryService" class="form-label fw-semibold">Service Required <span class="text-danger">*</span></label>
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
                                <label for="modalEnquiryDestination" class="form-label fw-semibold">Destination / Package</label>
                                <input
                                    type="text"
                                    class="form-control"
                                    id="modalEnquiryDestination"
                                    name="destination"
                                    placeholder="e.g., Dubai, Kerala, Schengen"
                                >
                            </div>

                            <div class="col-12">
                                <label for="modalEnquiryMessage" class="form-label fw-semibold">Message &amp; Travel Dates <span class="text-danger">*</span></label>
                                <textarea
                                    class="form-control"
                                    id="modalEnquiryMessage"
                                    name="message"
                                    rows="3"
                                    placeholder="Share preferred travel dates, number of travellers, or specific questions..."
                                    required
                                ></textarea>
                                <div class="invalid-feedback">Please enter a brief message about your travel enquiry.</div>
                            </div>
                        </div>

                        <div class="js-form-status mt-3" aria-live="polite"></div>

                        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mt-4">
                            <span class="small text-muted">
                                <i class="bi bi-shield-check me-1 text-navy" aria-hidden="true"></i>You will review the message in WhatsApp before sending.
                            </span>
                            <button
                                type="submit"
                                class="btn btn-saffron px-4"
                                <?= !$isWhatsappConfigured ? 'disabled aria-disabled="true"' : '' ?>
                            >
                                <i class="bi bi-whatsapp me-2" aria-hidden="true"></i>Continue to WhatsApp
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>
