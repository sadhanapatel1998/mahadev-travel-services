<?php
ob_start();
require_once __DIR__ . '/includes/data.php';

$pageTitle = 'Contact Us | Mahadev Travel Services';
$metaDescription = 'Contact Mahadev Travel Services for tourist visa guidance, air ticketing, hotel booking, tour packages, and passport assistance.';
$activeMenu = 'contact';

$phone = trim((string)($businessInfo['phone'] ?? ''));
$whatsappRaw = trim((string)($businessInfo['whatsapp'] ?? ''));
$whatsappDigits = preg_replace('/\D+/', '', $whatsappRaw);
$email = trim((string)($businessInfo['email'] ?? ''));
$address = trim((string)($businessInfo['address'] ?? ''));
$officeHours = trim((string)($businessInfo['office_hours'] ?? ''));
$hasAnyContact = ($phone !== '' || $whatsappDigits !== '' || $email !== '' || $address !== '' || $officeHours !== '');
$isWhatsappConfigured = ($whatsappDigits !== '');

$contactErrors = [];
$contactFormData = [
    'name' => '',
    'mobile' => '',
    'service' => '',
    'destination' => '',
    'message' => '',
];
$contactServerWhatsappUrl = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $contactFormData['name'] = trim((string)($_POST['name'] ?? ''));
    $contactFormData['mobile'] = trim((string)($_POST['mobile'] ?? ''));
    $contactFormData['service'] = trim((string)($_POST['service'] ?? ''));
    $contactFormData['destination'] = trim((string)($_POST['destination'] ?? ''));
    $contactFormData['message'] = trim((string)($_POST['message'] ?? ''));

    if ($contactFormData['name'] === '') {
        $contactErrors['name'] = 'Please enter your full name.';
    }
    if (!mts_is_valid_indian_mobile($contactFormData['mobile'])) {
        $contactErrors['mobile'] = 'Please enter a valid 10-digit Indian mobile number';
    }
    if ($contactFormData['service'] === '') {
        $contactErrors['service'] = 'Please select the service you need.';
    }
    if ($contactFormData['message'] === '') {
        $contactErrors['message'] = 'Please enter a brief message about your travel enquiry.';
    }

    if ($contactErrors === [] && $isWhatsappConfigured) {
        $waLines = [
            'Hello Mahadev Travel Services,',
            'I would like to make a travel enquiry:',
            '',
            'Name: ' . $contactFormData['name'],
            'Mobile: +91 ' . $contactFormData['mobile'],
            'Service: ' . $contactFormData['service'],
        ];
        if ($contactFormData['destination'] !== '') {
            $waLines[] = 'Destination / Package: ' . $contactFormData['destination'];
        }
        $waLines[] = 'Message: ' . $contactFormData['message'];
        $contactServerWhatsappUrl = 'https://wa.me/' . rawurlencode($whatsappDigits) . '?text=' . rawurlencode(implode("\n", $waLines));
    }
}
?>
<main id="main-content">
    <section class="page-banner">
        <div class="container">
            <nav class="breadcrumb-banner mb-2" aria-label="Breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Contact Us</li>
                </ol>
            </nav>
            <h1>Contact Mahadev Travel Services</h1>
        </div>
    </section>

    <section class="section-pad bg-ivory">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-5">
                    <div class="mts-card p-4 h-100 bg-white">
                        <span class="section-eyebrow">Get in Touch</span>
                        <h2 class="h4 fw-bold mb-3">Agency Contact Details</h2>

                        <?php if ($hasAnyContact): ?>
                            <ul class="list-unstyled d-flex flex-column gap-3 mb-0 contact-details-list">
                                <?php if ($phone !== ''): ?>
                                    <li class="d-flex gap-3">
                                        <span class="service-icon-box flex-shrink-0" aria-hidden="true">
                                            <i class="bi bi-telephone-fill"></i>
                                        </span>
                                        <div>
                                            <strong class="d-block">Call Us</strong>
                                            <a href="tel:<?= htmlspecialchars(preg_replace('/\s+/', '', $phone), ENT_QUOTES, 'UTF-8') ?>" class="text-decoration-none text-navy">
                                                <?= htmlspecialchars($phone, ENT_QUOTES, 'UTF-8') ?>
                                            </a>
                                        </div>
                                    </li>
                                <?php endif; ?>

                                <?php if ($whatsappDigits !== ''): ?>
                                    <li class="d-flex gap-3">
                                        <span class="service-icon-box flex-shrink-0" aria-hidden="true">
                                            <i class="bi bi-whatsapp"></i>
                                        </span>
                                        <div>
                                            <strong class="d-block">WhatsApp</strong>
                                            <a href="https://wa.me/<?= htmlspecialchars($whatsappDigits, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" class="text-decoration-none text-navy">
                                                <?= htmlspecialchars($whatsappRaw, ENT_QUOTES, 'UTF-8') ?>
                                            </a>
                                        </div>
                                    </li>
                                <?php endif; ?>

                                <?php if ($email !== ''): ?>
                                    <li class="d-flex gap-3">
                                        <span class="service-icon-box flex-shrink-0" aria-hidden="true">
                                            <i class="bi bi-envelope-fill"></i>
                                        </span>
                                        <div>
                                            <strong class="d-block">Email</strong>
                                            <a href="mailto:<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>" class="text-decoration-none text-navy">
                                                <?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>
                                            </a>
                                        </div>
                                    </li>
                                <?php endif; ?>

                                <?php if ($address !== ''): ?>
                                    <li class="d-flex gap-3">
                                        <span class="service-icon-box flex-shrink-0" aria-hidden="true">
                                            <i class="bi bi-geo-alt-fill"></i>
                                        </span>
                                        <div>
                                            <strong class="d-block">Office Address</strong>
                                            <span class="text-muted"><?= htmlspecialchars($address, ENT_QUOTES, 'UTF-8') ?></span>
                                        </div>
                                    </li>
                                <?php endif; ?>

                                <?php if ($officeHours !== ''): ?>
                                    <li class="d-flex gap-3">
                                        <span class="service-icon-box flex-shrink-0" aria-hidden="true">
                                            <i class="bi bi-clock-fill"></i>
                                        </span>
                                        <div>
                                            <strong class="d-block">Office Hours</strong>
                                            <span class="text-muted"><?= htmlspecialchars($officeHours, ENT_QUOTES, 'UTF-8') ?></span>
                                        </div>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        <?php else: ?>
                            <div class="alert alert-light border mb-0" role="status">
                                <p class="mb-2 fw-semibold text-navy">Contact Details Pending Configuration</p>
                                <p class="small text-muted mb-0">
                                    Phone, WhatsApp, email, and office address will appear here automatically once configured in <code>includes/data.php</code>.
                                </p>
                            </div>
                        <?php endif; ?>

                        <?php
                        $contactFacebook = trim((string)($businessInfo['facebook'] ?? ''));
                        $contactInstagram = trim((string)($businessInfo['instagram'] ?? ''));
                        ?>
                        <?php if ($contactFacebook !== '' || $contactInstagram !== ''): ?>
                            <div class="mt-4 pt-3 border-top">
                                <strong class="d-block small text-uppercase text-muted mb-2" style="letter-spacing: 0.06em;">Follow Us</strong>
                                <div class="d-flex flex-wrap align-items-center gap-2">
                                    <?php if ($contactFacebook !== ''): ?>
                                        <a href="<?= htmlspecialchars($contactFacebook, ENT_QUOTES, 'UTF-8') ?>"
                                            target="_blank" rel="noopener noreferrer"
                                            class="mts-social-pill mts-social-fb text-decoration-none">
                                            <i class="bi bi-facebook" aria-hidden="true"></i>
                                            <span>Facebook</span>
                                        </a>
                                    <?php endif; ?>
                                    <?php if ($contactInstagram !== ''): ?>
                                        <a href="<?= htmlspecialchars($contactInstagram, ENT_QUOTES, 'UTF-8') ?>"
                                            target="_blank" rel="noopener noreferrer"
                                            class="mts-social-pill mts-social-ig text-decoration-none">
                                            <i class="bi bi-instagram" aria-hidden="true"></i>
                                            <span>Instagram</span>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="mts-card p-4 p-md-5 bg-white">
                        <span class="section-eyebrow">General Enquiry</span>
                        <h2 class="h4 fw-bold mb-2">Send Us Your Travel Requirement</h2>
                        <p class="text-muted small mb-4">
                            Fill in the details below. On submission, WhatsApp will open with your pre-filled enquiry so you can review and send it directly.
                        </p>

                        <?php if (!$isWhatsappConfigured): ?>
                            <div class="alert alert-warning d-flex align-items-start gap-2 mb-4" role="alert">
                                <i class="bi bi-exclamation-triangle-fill flex-shrink-0 mt-1" aria-hidden="true"></i>
                                <div>
                                    <strong>WhatsApp Enquiry Unavailable:</strong> The agency WhatsApp number is not configured in <code>includes/data.php</code> yet. Once a WhatsApp number is added, submitting this form will open WhatsApp with your enquiry details.
                                </div>
                            </div>
                        <?php endif; ?>

                        <form
                            id="contactEnquiryForm"
                            method="post"
                            action="contact.php"
                            class="js-whatsapp-enquiry-form<?= $contactErrors !== [] ? ' was-validated' : '' ?>"
                            data-whatsapp="<?= htmlspecialchars($whatsappDigits, ENT_QUOTES, 'UTF-8') ?>"
                            toolname="contact_travel_enquiry"
                            tooldescription="Submit a travel enquiry to Mahadev Travel Services via WhatsApp with name, mobile number, service, destination, and travel dates."
                            novalidate
                        >
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="contactEnquiryName" class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
                                    <input
                                        type="text"
                                        class="form-control<?= isset($contactErrors['name']) ? ' is-invalid' : '' ?>"
                                        id="contactEnquiryName"
                                        name="name"
                                        autocomplete="name"
                                        value="<?= htmlspecialchars($contactFormData['name'], ENT_QUOTES, 'UTF-8') ?>"
                                        placeholder="Enter your full name"
                                        required
                                    >
                                    <div class="invalid-feedback"><?= htmlspecialchars($contactErrors['name'] ?? 'Please enter your full name.', ENT_QUOTES, 'UTF-8') ?></div>
                                </div>

                                <div class="col-md-6">
                                    <label for="contactEnquiryMobile" class="form-label fw-semibold">Mobile Number <span class="text-danger">*</span></label>
                                    <div class="input-group has-validation">
                                        <span class="input-group-text fw-semibold text-navy bg-ivory">+91</span>
                                        <input
                                            type="text"
                                            class="form-control<?= isset($contactErrors['mobile']) ? ' is-invalid' : '' ?>"
                                            id="contactEnquiryMobile"
                                            name="mobile"
                                            autocomplete="tel-national"
                                            inputmode="numeric"
                                            maxlength="10"
                                            pattern="[6-9][0-9]{9}"
                                            value="<?= htmlspecialchars($contactFormData['mobile'], ENT_QUOTES, 'UTF-8') ?>"
                                            placeholder="9876543210"
                                            required
                                        >
                                        <div class="invalid-feedback"><?= htmlspecialchars($contactErrors['mobile'] ?? 'Please enter a valid 10-digit Indian mobile number', ENT_QUOTES, 'UTF-8') ?></div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label for="contactEnquiryService" class="form-label fw-semibold">Service Required <span class="text-danger">*</span></label>
                                    <select class="form-select" id="contactEnquiryService" name="service" required>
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
                                    <label for="contactEnquiryDestination" class="form-label fw-semibold">Destination / Package</label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        id="contactEnquiryDestination"
                                        name="destination"
                                        placeholder="e.g., Dubai, Kerala, Schengen"
                                    >
                                </div>

                                <div class="col-12">
                                    <label for="contactEnquiryMessage" class="form-label fw-semibold">Message &amp; Travel Dates <span class="text-danger">*</span></label>
                                    <textarea
                                        class="form-control"
                                        id="contactEnquiryMessage"
                                        name="message"
                                        rows="4"
                                        placeholder="Share preferred travel dates, number of travellers, or specific questions..."
                                        required
                                    ></textarea>
                                    <div class="invalid-feedback">Please enter a brief message about your travel enquiry.</div>
                                </div>
                            </div>

                            <div class="js-form-status mt-3" aria-live="polite">
                                <?php if ($contactServerWhatsappUrl !== ''): ?>
                                    <div class="alert alert-success mb-0" role="status">
                                        <strong>Enquiry Ready:</strong>
                                        <a href="<?= htmlspecialchars($contactServerWhatsappUrl, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" class="alert-link">Open WhatsApp to send your enquiry</a>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="mt-4">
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
    </section>

    <!-- Google Map Section -->
    <section class="section-pad bg-white border-top" aria-labelledby="contact-map-heading">
        <div class="container">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
                <div>
                    <span class="eyebrow-left mb-1">Office Location</span>
                    <h2 id="contact-map-heading" class="h3 fw-bold mb-1">Find Us on Google Maps</h2>
                    <?php if ($address !== ''): ?>
                        <p class="text-muted mb-0">
                            <i class="bi bi-geo-alt-fill text-saffron-hover me-1" aria-hidden="true"></i>
                            <?= htmlspecialchars($address, ENT_QUOTES, 'UTF-8') ?>
                        </p>
                    <?php endif; ?>
                </div>
                <div class="flex-shrink-0">
                    <a
                        href="https://www.google.com/maps/search/?api=1&query=Mahadev+Travel+Services&query_place_id=ChIJD7H9YXQbDTkRlDMSGF7_n7c"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="btn btn-outline-navy btn-sm"
                    >
                        <i class="bi bi-map me-1" aria-hidden="true"></i>
                        <span>Open in Google Maps</span>
                        <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>
            </div>

            <div class="contact-map-frame">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3504.272402355862!2d77.0441502!3d28.5615818!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390d1b7461fdb10f%3A0xb79ff05e18123394!2sMahadev%20Travel%20Services!5e0!3m2!1sen!2sin!4v1797232498452!5m2!1sen!2sin"
                    title="Mahadev Travel Services Location on Google Maps"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="strict-origin-when-cross-origin"
                ></iframe>
            </div>
        </div>
    </section>
</main>
<?php
$content = ob_get_clean();
require __DIR__ . '/layout.php';
?>
