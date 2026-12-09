<?php
ob_start();
require_once __DIR__ . '/includes/data.php';

$pageTitle = 'Privacy Policy | Mahadev Travel Services';
$metaDescription = 'Read the Privacy Policy for Mahadev Travel Services explaining how enquiry details are used for travel assistance.';
$activeMenu = '';
?>
<main id="main-content">
    <section class="page-banner">
        <div class="container">
            <nav class="breadcrumb-banner mb-2" aria-label="Breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Privacy Policy</li>
                </ol>
            </nav>
            <h1>Privacy Policy</h1>
            <p class="lead">How Mahadev Travel Services handles information shared through travel enquiries.</p>
        </div>
    </section>

    <section class="section-pad bg-ivory">
        <div class="container">
            <div class="mts-card p-4 p-md-5 bg-white">
                <h2 class="h4 fw-bold mb-3">1. Information We Collect</h2>
                <p class="text-muted">
                    When you submit an enquiry through our website forms, you provide your name, mobile number, selected travel service, destination preference, and travel message. This website does not collect online payments, passwords, or automated user accounts.
                </p>

                <h2 class="h4 fw-bold mt-4 mb-3">2. How Your Details Are Used</h2>
                <p class="text-muted">
                    Your enquiry details are formatted into a WhatsApp message so you can review and send them directly to our team. We use this information solely to respond to your request for tourist visa guidance, air ticketing options, hotel recommendations, tour package quotes, or passport assistance.
                </p>

                <h2 class="h4 fw-bold mt-4 mb-3">3. Third-Party Services</h2>
                <p class="text-muted">
                    Submitting an enquiry opens WhatsApp in your browser or app, where your communication is governed by WhatsApp’s own terms and privacy practices. We do not sell or rent your contact details to third-party marketers.
                </p>

                <h2 class="h4 fw-bold mt-4 mb-3">4. Questions About Your Data</h2>
                <p class="text-muted mb-0">
                    If you have any questions about this policy or wish to update or remove enquiry details previously shared with us, please reach out via our <a href="contact.php" class="text-navy fw-semibold">Contact Us</a> page.
                </p>
            </div>
        </div>
    </section>
</main>
<?php
$content = ob_get_clean();
require __DIR__ . '/layout.php';
?>
