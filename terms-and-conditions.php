<?php
ob_start();
require_once __DIR__ . '/includes/data.php';

$pageTitle = 'Terms & Conditions | Mahadev Travel Services';
$metaDescription = 'Review the Terms and Conditions for travel enquiries, sample tour packages, and booking confirmations with Mahadev Travel Services.';
$activeMenu = '';
?>
<main id="main-content">
    <section class="page-banner">
        <div class="container">
            <nav class="breadcrumb-banner mb-2" aria-label="Breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Terms &amp; Conditions</li>
                </ol>
            </nav>
            <h1>Terms &amp; Conditions</h1>
            <p class="lead">General terms governing travel enquiries, sample itineraries, and manual booking confirmations.</p>
        </div>
    </section>

    <section class="section-pad bg-ivory">
        <div class="container">
            <div class="mts-card p-4 p-md-5 bg-white">
                <h2 class="h4 fw-bold mb-3">1. Enquiry-Based Service Model</h2>
                <p class="text-muted">
                    This website provides informational guidance and an enquiry channel for Mahadev Travel Services. Submitting an enquiry does not constitute a confirmed reservation or ticket issuance. All availability, fares, hotel rooms, and package prices are confirmed manually by our team over phone or WhatsApp.
                </p>

                <h2 class="h4 fw-bold mt-4 mb-3">2. Sample Tour Packages &amp; Pricing</h2>
                <p class="text-muted">
                    Tour itineraries displayed on this website are sample outlines for planning reference. Final inclusions, hotel categories, travel dates, and total costs are shared in a personalised quote prior to confirmation.
                </p>

                <h2 class="h4 fw-bold mt-4 mb-3">3. Visa &amp; Passport Assistance</h2>
                <p class="text-muted">
                    We assist travellers with document checklists, form preparation, and appointment guidance. Final visa approval, processing timelines, and passport issuance decisions rest solely with the respective embassy, consulate, or government authority.
                </p>

                <h2 class="h4 fw-bold mt-4 mb-3">4. Changes &amp; Cancellations</h2>
                <p class="text-muted mb-0">
                    Airline fare rules, hotel cancellation policies, and tour supplier terms vary by booking and are communicated clearly before you confirm any reservation.
                </p>
            </div>
        </div>
    </section>
</main>
<?php
$content = ob_get_clean();
require __DIR__ . '/layout.php';
?>
