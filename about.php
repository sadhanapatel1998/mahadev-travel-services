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
        </div>
    </section>


    <!-- About Mahadev Split Section -->
    <section class="section-pad bg-white about-showcase-section" aria-labelledby="home-about-heading">
        <div class="container">
            <div class="row align-items-stretch g-4 g-lg-5">
                <div class="col-lg-6 d-flex flex-column justify-content-center" data-aos-anim="slide-right">
                    <span class="eyebrow-left mb-2">About Mahadev</span>
                    <h2 id="home-about-heading" class="display-6 fw-bold mb-3">Your Trusted Travel Partner</h2>
                    <p class="mb-3">
                        Mahadev Travel Services helps individuals, families, and groups plan domestic and international
                        journeys with personal guidance—covering tourist visas, air ticketing, hotel booking, tour
                        packages, and passport assistance.
                    </p>
                    <p class="text-muted small mb-4">
                        Instead of automated portals with hidden conditions, our team works directly with you over phone
                        or WhatsApp to shortlist routes, prepare document checklists, customise sample itineraries, and
                        confirm current availability and pricing before you book.
                    </p>

                    <div class="about-highlights-grid mb-4">
                        <div class="about-highlight-item">
                            <i class="bi bi-check-circle-fill text-saffron-hover" aria-hidden="true"></i>
                            <span>Tourist Visa Checklists &amp; Form Guidance</span>
                        </div>
                        <div class="about-highlight-item">
                            <i class="bi bi-check-circle-fill text-saffron-hover" aria-hidden="true"></i>
                            <span>Domestic &amp; International Air Ticketing</span>
                        </div>
                        <div class="about-highlight-item">
                            <i class="bi bi-check-circle-fill text-saffron-hover" aria-hidden="true"></i>
                            <span>Customisable Holiday Itineraries &amp; Stays</span>
                        </div>
                        <div class="about-highlight-item">
                            <i class="bi bi-check-circle-fill text-saffron-hover" aria-hidden="true"></i>
                            <span>Fresh &amp; Renewal Passport Support</span>
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-sm-4">
                            <div class="about-feature-pill h-100">
                                <span class="about-mini-icon" aria-hidden="true">
                                    <img src="assets/image/about/icon-1.png" alt="Reliable Support Icon">
                                </span>
                                <span class="small fw-bold text-navy lh-sm">Reliable Support</span>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="about-feature-pill h-100">
                                <span class="about-mini-icon" aria-hidden="true">
                                    <img src="assets/image/about/icon-2.png" alt="Personalised Planning Icon">
                                </span>
                                <span class="small fw-bold text-navy lh-sm">Personalised Planning</span>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="about-feature-pill h-100">
                                <span class="about-mini-icon" aria-hidden="true">
                                    <img src="assets/image/about/icon-3.png" alt="Hassle-Free Travel Icon">
                                </span>
                                <span class="small fw-bold text-navy lh-sm">Hassle-Free Travel</span>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <a href="about.php" class="btn btn-saffron">
                            Know More About Us <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
                        </a>
                        <button type="button" class="btn btn-outline-navy" data-bs-toggle="modal"
                            data-bs-target="#enquiryModal" data-service="General Travel Enquiry">
                            Plan Your Trip
                        </button>
                    </div>
                </div>

                <div class="col-lg-6 d-flex" data-aos-anim="slide-left">
                    <div class="about-photo-wrapper w-100">
                        <div class="about-photo-backdrop" aria-hidden="true"></div>
                        <div class="about-curved-frame">
                            <img src="assets/image/about/about-img.jpg"
                                alt="Traveller exploring scenic islands with camera and travel map"
                                class="about-curved-img" loading="lazy">
                        </div>
                        <!-- <div class="about-floating-badge">
                            <span class="about-badge-dot" aria-hidden="true">
                                <i class="bi bi-compass-fill"></i>
                            </span>
                            <div>
                                <span class="d-block fw-bold text-navy small lh-1 mb-1">End-to-End Guidance</span>
                                <span class="d-block text-muted" style="font-size: 0.74rem;">Visas &bull; Flights &bull; Hotels &bull; Tours</span>
                            </div>
                        </div> -->
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- <section class="section-pad bg-ivory">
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
    </section> -->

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
                        <p class="small text-muted mb-0">Use the Get a Quote button or Contact page to share your
                            service, destination, and travel dates.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="mts-card h-100 p-4">
                        <span class="step-number mb-3">2</span>
                        <h3 class="h6 fw-bold">Requirement Review</h3>
                        <p class="small text-muted mb-0">We review passenger counts, preferred hotel standards, flight
                            timings, or visa/passport document needs.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="mts-card h-100 p-4">
                        <span class="step-number mb-3">3</span>
                        <h3 class="h6 fw-bold">Custom Options &amp; Quote</h3>
                        <p class="small text-muted mb-0">You receive curated itinerary, flight, or hotel options along
                            with current availability and pricing.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="mts-card h-100 p-4">
                        <span class="step-number mb-3">4</span>
                        <h3 class="h6 fw-bold">Direct Confirmation</h3>
                        <p class="small text-muted mb-0">Once you approve the plan, our team confirms bookings manually
                            and stays reachable for travel support.</p>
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