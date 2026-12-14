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
                    <p class="mb-4">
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

    <section class="section-pad about-services-dark-section" aria-labelledby="about-services-heading">
        <div class="container position-relative z-2">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
                <div>
                    <span class="eyebrow-left eyebrow-left-light mb-1">What We Offer</span>
                    <h2 id="about-services-heading" class="fw-bold text-white mb-1">Five Core Travel Services Under One
                        Roof</h2>
                    <p class="text-white-50 mb-0">
                        Explore dedicated assistance for every part of your domestic or international trip.
                    </p>
                </div>
                <div class="flex-shrink-0">
                    <button type="button" class="btn btn-saffron" data-bs-toggle="modal" data-bs-target="#enquiryModal"
                        data-service="General Travel Enquiry">
                        <span>Get a Quote</span>
                        <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </button>
                </div>
            </div>

            <?php
            $servicePngCandidates = [
                'tourist-visa' => ['assets/image/service/visa.png', 'assets/image/service/tourist-visa.png'],
                'air-ticketing' => ['assets/image/service/flight.png', 'assets/image/service/air-ticketing.png'],
                'hotel-booking' => ['assets/image/service/hotel.png', 'assets/image/service/hotels.png', 'assets/image/service/hotel-booking.png'],
                'tour-packages' => ['assets/image/service/earth.png', 'assets/image/service/tour-packages.png'],
                'passport-assistance' => ['assets/image/service/passport.png', 'assets/image/service/passport-assistance.png'],
            ];
            ?>
            <div class="row row-cols-2 row-cols-lg-5 g-3 justify-content-center">
                <?php $serviceList = array_values($services);
                $lastServiceIdx = count($serviceList) - 1; ?>
                <?php foreach ($serviceList as $idx => $service): ?>
                    <?php
                    $servicePngPath = '';
                    $candidates = $servicePngCandidates[$service['id']] ?? [];
                    if (!empty($service['img'])) {
                        $candidates[] = $service['img'];
                    }
                    foreach ($candidates as $candidatePath) {
                        if (file_exists(__DIR__ . '/' . $candidatePath)) {
                            $servicePngPath = $candidatePath;
                            break;
                        }
                    }
                    ?>
                    <div class="col<?= $idx === $lastServiceIdx ? ' about-service-last-col' : '' ?>"
                        data-aos-anim="fade-up">
                        <article class="about-service-card about-service-accent-<?= $idx % 5 ?> h-100 d-flex flex-column">
                            <div class="about-service-top">
                                <span class="about-service-icon-pedestal" aria-hidden="true">
                                    <?php if ($servicePngPath !== ''): ?>
                                        <img src="<?= htmlspecialchars($servicePngPath, ENT_QUOTES, 'UTF-8') ?>" alt=""
                                            class="about-service-png">
                                    <?php else: ?>
                                        <i class="bi <?= htmlspecialchars($service['icon'], ENT_QUOTES, 'UTF-8') ?>"></i>
                                    <?php endif; ?>
                                </span>
                                <span class="about-service-watermark" aria-hidden="true">0<?= $idx + 1 ?></span>
                            </div>
                            <div class="about-service-body d-flex flex-column flex-grow-1">
                                <span class="about-service-kicker">Service 0<?= $idx + 1 ?></span>
                                <h3 class="h6 fw-bold text-white mb-2">
                                    <?= htmlspecialchars($service['title'], ENT_QUOTES, 'UTF-8') ?>
                                </h3>
                                <p class="about-service-desc small mb-3 flex-grow-1">
                                    <?= htmlspecialchars($service['summary'], ENT_QUOTES, 'UTF-8') ?>
                                </p>
                                <div
                                    class="about-service-actions d-flex flex-wrap align-items-center justify-content-between gap-2 pt-2">
                                    <a href="<?= htmlspecialchars($service['url'], ENT_QUOTES, 'UTF-8') ?>"
                                        class="about-service-link text-decoration-none">
                                        <span>Details</span>
                                        <i class="bi bi-arrow-right" aria-hidden="true"></i>
                                    </a>
                                    <button type="button" class="btn btn-saffron btn-sm" data-bs-toggle="modal"
                                        data-bs-target="#enquiryModal"
                                        data-service="<?= htmlspecialchars($service['title'], ENT_QUOTES, 'UTF-8') ?>">
                                        Enquire
                                    </button>
                                </div>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Who We Help Section -->
    <section class="section-pad bg-white overflow-hidden" aria-labelledby="who-we-help-heading">
        <div class="container">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-lg-6" data-aos-anim="slide-right">
                    <div class="who-help-stage">
                        <div class="who-help-backdrop" aria-hidden="true"></div>
                        <div class="who-help-media">
                            <?php $whoHelpImg = file_exists(__DIR__ . 'assets/image/about/about-2.jpg') ? 'assets/image/about/about-2.jpg' : 'assets/image/about/about-2.jpg'; ?>
                            <img src="<?= htmlspecialchars($whoHelpImg, ENT_QUOTES, 'UTF-8') ?>"
                                alt="Travel planner reviewing itinerary brochures and maps at a desk"
                                class="who-help-img" loading="lazy">
                        </div>
                        <div class="who-help-float-tag">
                            <span class="who-help-float-dot" aria-hidden="true"><i
                                    class="bi bi-compass-fill"></i></span>
                            <span class="small fw-bold text-navy">Personalised Travel Support</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6" data-aos-anim="slide-left">
                    <div class="mb-3">
                        <span class="eyebrow-left eyebrow-left-light mb-1">Traveller Profiles</span>
                        <h2 id="about-services-heading" class="fw-bold mb-1">Who We Help</h2>
                        <p class="mb-0">
                            We support different types of travelers with personalised planning and the right travel
                            options
                            for their needs.
                        </p>
                    </div>

                    <div class="who-help-list">
                        <div class="who-help-item who-card-blue">
                            <span class="who-help-icon who-icon-blue" aria-hidden="true">
                                <i class="bi bi-person"></i>
                            </span>
                            <div class="flex-grow-1">
                                <h3 class="h5 fw-bold text-navy mb-1">Solo Travellers</h3>
                                <p class="text-muted mb-0">Flexible, well-planned trips with reliable support.</p>
                            </div>
                        </div>
                        <div class="who-help-item who-card-gold">
                            <span class="who-help-icon who-icon-gold" aria-hidden="true">
                                <i class="bi bi-heart"></i>
                            </span>
                            <div class="flex-grow-1">
                                <h3 class="h5 fw-bold text-navy mb-1">Families &amp; Couples</h3>
                                <p class="text-muted mb-0">Comfortable, well-paced itineraries for a relaxed
                                    travel experience.</p>
                            </div>
                        </div>
                        <div class="who-help-item who-card-teal">
                            <span class="who-help-icon who-icon-teal" aria-hidden="true">
                                <i class="bi bi-people"></i>
                            </span>
                            <div class="flex-grow-1">
                                <h3 class="h5 fw-bold text-navy mb-1">Groups &amp; Friends</h3>
                                <p class=" text-muted mb-0">Coordinated travel planning that keeps everyone on the
                                    same page.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Frequently Asked Questions Section -->
    <section class="section-pad bg-sand-tint" aria-labelledby="about-faq-heading">
        <div class="container">
            <div class="row align-items-stretch g-4 g-lg-5">
                <div class="col-lg-4" data-aos-anim="fade-up">
                    <div class="about-faq-intro-card h-100 d-flex flex-column justify-content-between">
                        <div>
                            <span class="about-faq-eyebrow mb-2">Need Clarity?</span>
                            <h2 id="about-faq-heading" class="about-faq-heading mb-3">Frequently Asked Questions</h2>
                            <p class="about-faq-sub mb-4">
                                Quick answers to common questions to help you plan with confidence.
                            </p>
                        </div>
                        <div>
                            <button type="button" class="btn btn-saffron w-100" data-bs-toggle="modal"
                                data-bs-target="#enquiryModal" data-service="General Travel Enquiry">
                                <span>Get a Quote</span>
                                <i class="bi bi-arrow-right" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="col-lg-8 d-flex align-items-center" data-aos-anim="fade-up">
                    <div class="accordion about-faq-accordion w-100" id="aboutFaqAccordion">
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#aboutFaqOne" aria-expanded="false" aria-controls="aboutFaqOne">
                                    <span class="about-faq-num" aria-hidden="true">01</span>
                                    <span>What should I share in my enquiry?</span>
                                </button>
                            </h3>
                            <div id="aboutFaqOne" class="accordion-collapse collapse"
                                data-bs-parent="#aboutFaqAccordion">
                                <div class="accordion-body">
                                    Share your name, mobile number, required service, destination, preferred travel
                                    dates, and number of travellers.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#aboutFaqTwo" aria-expanded="false" aria-controls="aboutFaqTwo">
                                    <span class="about-faq-num" aria-hidden="true">02</span>
                                    <span>Can I customise my itinerary?</span>
                                </button>
                            </h3>
                            <div id="aboutFaqTwo" class="accordion-collapse collapse"
                                data-bs-parent="#aboutFaqAccordion">
                                <div class="accordion-body">
                                    Yes. All listed packages are sample itineraries that can be customised for hotel
                                    category, trip duration, sightseeing pace, and transfers.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#aboutFaqThree" aria-expanded="false" aria-controls="aboutFaqThree">
                                    <span class="about-faq-num" aria-hidden="true">03</span>
                                    <span>When is my booking confirmed?</span>
                                </button>
                            </h3>
                            <div id="aboutFaqThree" class="accordion-collapse collapse"
                                data-bs-parent="#aboutFaqAccordion">
                                <div class="accordion-body">
                                    Once you approve the shared quote and itinerary, our team manually verifies
                                    availability and confirms your booking directly by phone or WhatsApp.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#aboutFaqFour" aria-expanded="false" aria-controls="aboutFaqFour">
                                    <span class="about-faq-num" aria-hidden="true">04</span>
                                    <span>Can I book just a flight or hotel?</span>
                                </button>
                            </h3>
                            <div id="aboutFaqFour" class="accordion-collapse collapse"
                                data-bs-parent="#aboutFaqAccordion">
                                <div class="accordion-body">
                                    Yes. You can request flight tickets or hotel accommodation separately.
                                    Share your destination, travel dates, and preferences so our team can
                                    suggest suitable options.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- <section class="section-pad bg-white" aria-label="Travel enquiry call to action">
        <div class="container">
            <div
                class="cta-band p-4 p-lg-5 d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-4">
                <div>
                    <span class="section-eyebrow text-saffron-light mb-1">Personal Travel Assistance</span>
                    <h2 class="h3 fw-bold mb-2">Ready to Plan Your Next Journey?</h2>
                    <p class="mb-0 text-white-50">
                        Share your destination, travel dates, or visa requirements and our team will reply with tailored
                        options.
                    </p>
                </div>
                <div class="d-flex flex-wrap gap-3 flex-shrink-0">
                    <button type="button" class="btn btn-saffron" data-bs-toggle="modal" data-bs-target="#enquiryModal"
                        data-service="General Travel Enquiry">
                        <span>Get a Quote</span>
                        <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </button>
                    <a href="tour-packages.php" class="btn btn-outline-light rounded-pill px-4">
                        Explore Tour Packages
                    </a>
                </div>
            </div>
        </div>
    </section> -->
</main>
<?php
$content = ob_get_clean();
require __DIR__ . '/layout.php';
?>