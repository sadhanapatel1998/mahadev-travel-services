<?php
ob_start();
require_once __DIR__ . '/includes/data.php';

$pageTitle = 'About Us | Mahadev Travel Services';
$metaDescription = 'Learn how Mahadev Travel Services helps travellers plan tourist visas, flights, hotels, tour packages, and passport applications with personal guidance.';
$activeMenu = 'about';
?>
<main id="main-content">
    <section class="page-banner">
        <div class="container">
            <nav class="breadcrumb-banner mb-2" aria-label="Breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">About Us</li>
                </ol>
            </nav>
            <h1>About Mahadev Travel Services</h1>
            <p class="lead">Personalised, transparent travel planning and documentation assistance built around direct human communication.</p>
        </div>
    </section>

    <section class="section-pad bg-ivory">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-lg-7">
                    <span class="section-eyebrow">Who We Are</span>
                    <h2 class="fw-bold mb-3">A Practical Partner for Every Stage of Your Journey</h2>
                    <p>
                        Planning a domestic holiday or an international trip often involves coordinating multiple moving parts: checking visa documentation, comparing flight routes, selecting suitable hotels, and keeping passport paperwork up to date.
                    </p>
                    <p>
                        <strong>Mahadev Travel Services</strong> brings these five essential travel services together under one roof. Instead of automated booking portals or rigid fixed-cart checkouts, we work on a personal enquiry model so every itinerary, fare option, and document checklist matches your actual travel dates and preferences.
                    </p>
                    <div class="d-flex flex-wrap gap-2 mt-4">
                        <a href="tour-packages.php" class="btn btn-navy">Explore Tour Packages</a>
                        <button
                            type="button"
                            class="btn btn-saffron"
                            data-bs-toggle="modal"
                            data-bs-target="#enquiryModal"
                            data-service="General Travel Enquiry"
                        >
                            Get a Quote
                        </button>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="mts-card p-4 bg-white">
                        <h3 class="h5 fw-bold mb-3">What We Focus On</h3>
                        <ul class="list-unstyled d-grid gap-3 mb-0">
                            <li class="d-flex gap-3">
                                <i class="bi bi-check-circle-fill text-saffron fs-5 flex-shrink-0" aria-hidden="true"></i>
                                <div>
                                    <strong>Clear Guidance:</strong> Step-by-step checklists for tourist visas and passport applications without confusing jargon.
                                </div>
                            </li>
                            <li class="d-flex gap-3">
                                <i class="bi bi-check-circle-fill text-saffron fs-5 flex-shrink-0" aria-hidden="true"></i>
                                <div>
                                    <strong>Flexible Planning:</strong> Sample tour itineraries that can be adjusted for family size, pace, and hotel preferences.
                                </div>
                            </li>
                            <li class="d-flex gap-3">
                                <i class="bi bi-check-circle-fill text-saffron fs-5 flex-shrink-0" aria-hidden="true"></i>
                                <div>
                                    <strong>Manual Confirmation:</strong> Availability and current prices are verified and confirmed directly with you by phone or WhatsApp.
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-pad bg-ivory-alt">
        <div class="container">
            <div class="text-center mb-5">
                <span class="section-eyebrow">How We Work</span>
                <h2 class="fw-bold mb-2">How Our Team Helps You Plan &amp; Enquire</h2>
                <p class="text-muted mx-auto" style="max-width: 40rem;">
                    A straightforward four-step workflow designed to give you clarity before you commit to any booking.
                </p>
            </div>

            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="mts-card h-100 p-4">
                        <span class="step-number mb-3">1</span>
                        <h3 class="h6 fw-bold">Send Your Enquiry</h3>
                        <p class="small text-muted mb-0">Use the Get a Quote button or Contact page to share your service, destination, and travel dates.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="mts-card h-100 p-4">
                        <span class="step-number mb-3">2</span>
                        <h3 class="h6 fw-bold">Requirement Review</h3>
                        <p class="small text-muted mb-0">We review passenger counts, preferred hotel standards, flight timings, or visa/passport document needs.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="mts-card h-100 p-4">
                        <span class="step-number mb-3">3</span>
                        <h3 class="h6 fw-bold">Custom Options &amp; Quote</h3>
                        <p class="small text-muted mb-0">You receive curated itinerary, flight, or hotel options along with current availability and pricing.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="mts-card h-100 p-4">
                        <span class="step-number mb-3">4</span>
                        <h3 class="h6 fw-bold">Direct Confirmation</h3>
                        <p class="small text-muted mb-0">Once you approve the plan, our team confirms bookings manually and stays reachable for travel support.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
<?php
$content = ob_get_clean();
require __DIR__ . '/layout.php';
?>
