<?php
ob_start();
require_once __DIR__ . '/includes/data.php';

$pageTitle = 'Mahadev Travel Services | Visas, Air Ticketing, Hotels & Tour Packages';
$metaDescription = 'Plan your domestic and international travel with Mahadev Travel Services. Personal assistance for tourist visas, air ticketing, hotel booking, tour packages, and passports.';
$activeMenu = 'home';

$featuredPackages = array_filter($tourPackages, static function ($pkg) {
    return !empty($pkg['featured']);
});

$internationalPackages = array_filter($tourPackages, static function ($pkg) {
    return ($pkg['category'] ?? '') === 'International';
});

$domesticPackages = array_filter($tourPackages, static function ($pkg) {
    return ($pkg['category'] ?? '') === 'Domestic';
});

$popularFlightRoutes = [
    ['route' => 'Delhi / Mumbai → Dubai', 'type' => 'International'],
    ['route' => 'Delhi / Mumbai → London', 'type' => 'International'],
    ['route' => 'Delhi / Bangalore → Singapore', 'type' => 'International'],
    ['route' => 'Delhi / Mumbai → Bangkok', 'type' => 'International'],
    ['route' => 'Delhi → Goa / Kerala', 'type' => 'Domestic'],
    ['route' => 'Mumbai → Srinagar / Jaipur', 'type' => 'Domestic'],
];

$heroSlides = [
    [
        'image'    => 'assets/image/hero/dubai-image.jpg',
        'alt'      => 'Dubai skyline illuminated at sunset',
        'title'    => 'Tourist Visa, Air Ticketing & Holiday Packages',
    ],
    [
        'image'    => 'assets/image/hero/indonesia-image.jpg',
        'alt'      => 'Golden hour ocean coastline and sandy beach destination ',
        'title'    => 'International Tour Packages & Visa Guidance',
    ],
    [
        'image'    => 'assets/image/hero/tajmahal-image.jpg',
        'alt'      => 'Taj Mahal in Agra with its reflecting pool and gardens',
        'title'    => 'Domestic Tours, Hotel Booking & Passport Help',
    ],
];
?>
<main id="main-content">
    <section class="hero-section">
        <div id="heroTravelCarousel" class="carousel slide carousel-fade" data-bs-interval="false">
            <div class="carousel-indicators">
                <?php foreach ($heroSlides as $idx => $slide): ?>
                    <button
                        type="button"
                        data-bs-target="#heroTravelCarousel"
                        data-bs-slide-to="<?= $idx ?>"
                        class="<?= $idx === 0 ? 'active' : '' ?>"
                        <?= $idx === 0 ? 'aria-current="true"' : '' ?>
                        aria-label="Slide <?= $idx + 1 ?>"
                    ></button>
                <?php endforeach; ?>
            </div>

            <div class="carousel-inner">
                <?php foreach ($heroSlides as $idx => $slide): ?>
                    <div class="carousel-item hero-carousel-item hero-image-only <?= $idx === 0 ? 'active' : '' ?>">
                        <img
                            src="<?= htmlspecialchars($slide['image'], ENT_QUOTES, 'UTF-8') ?>"
                            alt="<?= htmlspecialchars($slide['alt'], ENT_QUOTES, 'UTF-8') ?>"
                            class="hero-only-img"
                            <?= $idx === 0 ? 'fetchpriority="high"' : 'loading="lazy"' ?>
                        >
                        <div class="hero-title-scrim">
                            <div class="container">
                                <h2
                                    class="hero-type-title mb-0"
                                    data-type-text="<?= htmlspecialchars($slide['title'], ENT_QUOTES, 'UTF-8') ?>"
                                >
                                <?= $idx === 0 ? '' : htmlspecialchars($slide['title'], ENT_QUOTES, 'UTF-8') ?></h2>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <button class="carousel-control-prev" type="button" data-bs-target="#heroTravelCarousel" data-bs-slide="prev" aria-label="Previous slide">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#heroTravelCarousel" data-bs-slide="next" aria-label="Next slide">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
            </button>
        </div>
    </section>

    <!-- Quick Travel Enquiry Bar -->
    <section class="pb-4 bg-ivory" aria-label="Quick travel enquiry">
        <div class="container">
            <div class="hero-quick-bar p-3 p-lg-4" data-aos-anim="zoom-in">
                <form id="heroQuickEnquiryForm" class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label for="quickEnquiryService" class="form-label fw-semibold small text-navy mb-1">What do you need help with?</label>
                        <select id="quickEnquiryService" class="form-select">
                            <?php foreach ($enquiryServiceOptions as $option): ?>
                                <option value="<?= htmlspecialchars($option, ENT_QUOTES, 'UTF-8') ?>">
                                    <?= htmlspecialchars($option, ENT_QUOTES, 'UTF-8') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-5">
                        <label for="quickEnquiryDestination" class="form-label fw-semibold small text-navy mb-1">Destination or Route</label>
                        <input
                            type="text"
                            id="quickEnquiryDestination"
                            class="form-control"
                            placeholder="e.g., Dubai, Kerala, Europe, Delhi to Bangkok"
                        >
                    </div>
                    <div class="col-md-3 d-grid">
                        <button type="submit" class="btn btn-saffron">
                            <i class="bi bi-send-fill me-1" aria-hidden="true"></i>Enquire Now
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- Five Core Services -->
    <section class="section-pad bg-ivory" aria-labelledby="services-heading">
        <div class="container">
            <div class="text-center mb-5">
                <span class="section-eyebrow">What We Assist With</span>
                <h1 id="services-heading" class="h2 fw-bold mb-2">Five Dedicated Travel Services</h1>
                <p class="text-muted mx-auto" style="max-width: 42rem;">
                    From international visa documentation to curated holidays across India and abroad, explore our core services below.
                </p>
            </div>

            <div class="row g-4 justify-content-center">
                <?php foreach ($services as $service): ?>
                    <div class="col-md-6 col-lg-4">
                        <article class="mts-card h-100 p-4 d-flex flex-column">
                            <div class="service-icon-box mb-3" aria-hidden="true">
                                <i class="bi <?= htmlspecialchars($service['icon'], ENT_QUOTES, 'UTF-8') ?>"></i>
                            </div>
                            <h3 class="h5 fw-bold mb-2">
                                <?= htmlspecialchars($service['title'], ENT_QUOTES, 'UTF-8') ?>
                            </h3>
                            <p class="text-muted mb-4 flex-grow-1">
                                <?= htmlspecialchars($service['summary'], ENT_QUOTES, 'UTF-8') ?>
                            </p>
                            <div class="d-flex flex-wrap gap-2 mt-auto">
                                <a href="<?= htmlspecialchars($service['url'], ENT_QUOTES, 'UTF-8') ?>" class="btn btn-outline-navy btn-sm">
                                    Learn More
                                </a>
                                <button
                                    type="button"
                                    class="btn btn-saffron btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#enquiryModal"
                                    data-service="<?= htmlspecialchars($service['title'], ENT_QUOTES, 'UTF-8') ?>"
                                >
                                    <?= htmlspecialchars($service['cta_label'], ENT_QUOTES, 'UTF-8') ?>
                                </button>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- About / Introduction Split Section -->
    <section class="section-pad bg-white border-top border-bottom" aria-labelledby="home-about-heading">
        <div class="container">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-lg-5" data-aos-anim="slide-right">
                    <img
                        src="https://images.unsplash.com/photo-1488646953014-85cb44e25828?auto=format&fit=crop&w=1000&q=80"
                        alt="Travel planning map, passport, and camera prepared for a journey"
                        class="about-split-img"
                        loading="lazy"
                    >
                </div>
                <div class="col-lg-7" data-aos-anim="slide-left">
                    <span class="section-eyebrow">About Mahadev Travel Services</span>
                    <h2 id="home-about-heading" class="fw-bold mb-3">Personal Travel Planning Without Automated Guesswork</h2>
                    <p class="text-muted">
                        Planning an international trip or family holiday involves coordinating visas, flight connections, suitable hotels, and valid passport paperwork. We work on a direct, enquiry-based model so you receive practical guidance from a real team before confirming any booking.
                    </p>
                    <div class="row g-3 my-3">
                        <div class="col-sm-6">
                            <div class="d-flex gap-2 align-items-start">
                                <i class="bi bi-check-circle-fill text-saffron mt-1" aria-hidden="true"></i>
                                <span class="small"><strong>Clear Checklists:</strong> Organised document guidance for tourist visas and passports.</span>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="d-flex gap-2 align-items-start">
                                <i class="bi bi-check-circle-fill text-saffron mt-1" aria-hidden="true"></i>
                                <span class="small"><strong>Custom Itineraries:</strong> Sample tour packages tailored to your pace and dates.</span>
                            </div>
                        </div>
                    </div>
                    <a href="about.php" class="btn btn-navy mt-2">
                        Read More About Us
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Tour Packages Slider -->
    <section class="section-pad bg-ivory-alt" aria-labelledby="featured-packages-heading" data-slider-wrapper>
        <div class="container">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
                <div>
                    <span class="section-eyebrow">Sample Itineraries</span>
                    <h2 id="featured-packages-heading" class="fw-bold mb-1">Featured Tour Packages</h2>
                    <p class="text-muted mb-0">
                        Sample domestic and international itineraries. Contact us for custom dates, hotel categories, and confirmed quotes.
                    </p>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="btn btn-outline-navy btn-sm rounded-circle" data-slider-prev aria-label="Previous packages">
                        <i class="bi bi-chevron-left" aria-hidden="true"></i>
                    </button>
                    <button type="button" class="btn btn-outline-navy btn-sm rounded-circle" data-slider-next aria-label="Next packages">
                        <i class="bi bi-chevron-right" aria-hidden="true"></i>
                    </button>
                    <a href="tour-packages.php" class="btn btn-navy ms-1">
                        View All Packages
                    </a>
                </div>
            </div>

            <div class="mts-slider-track">
                <?php foreach ($tourPackages as $pkg): ?>
                    <div class="mts-slider-slide">
                        <article class="mts-card h-100 d-flex flex-column">
                            <div class="package-card-media">
                                <img
                                    src="<?= htmlspecialchars($pkg['image'], ENT_QUOTES, 'UTF-8') ?>"
                                    alt="<?= htmlspecialchars($pkg['image_alt'], ENT_QUOTES, 'UTF-8') ?>"
                                    loading="lazy"
                                >
                                <span class="package-badge-top"><?= htmlspecialchars($pkg['category'], ENT_QUOTES, 'UTF-8') ?></span>
                                <?php if (!empty($pkg['is_sample'])): ?>
                                    <span class="package-sample-badge">Sample Itinerary</span>
                                <?php endif; ?>
                            </div>
                            <div class="p-4 d-flex flex-column flex-grow-1">
                                <div class="small text-muted mb-1">
                                    <i class="bi bi-clock me-1 text-saffron" aria-hidden="true"></i><?= htmlspecialchars($pkg['duration'], ENT_QUOTES, 'UTF-8') ?>
                                    &bull;
                                    <i class="bi bi-geo-alt ms-1 me-1 text-saffron" aria-hidden="true"></i><?= htmlspecialchars($pkg['destination'], ENT_QUOTES, 'UTF-8') ?>
                                </div>
                                <h3 class="h5 fw-bold mb-2">
                                    <?= htmlspecialchars($pkg['name'], ENT_QUOTES, 'UTF-8') ?>
                                </h3>
                                <p class="text-muted small mb-4 flex-grow-1">
                                    <?= htmlspecialchars($pkg['summary'], ENT_QUOTES, 'UTF-8') ?>
                                </p>
                                <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                                    <span class="fw-bold text-navy small">
                                        <?= htmlspecialchars($pkg['price_label'] ?: 'Request a Quote', ENT_QUOTES, 'UTF-8') ?>
                                    </span>
                                    <a href="tour-package.php?slug=<?= urlencode($pkg['slug']) ?>" class="btn btn-saffron btn-sm">
                                        View Details
                                    </a>
                                </div>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Package Services Directory (International & Domestic) -->
            <div class="row g-4 mt-4">
                <div class="col-lg-7">
                    <div class="mts-card p-4 h-100 bg-white">
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                            <h3 class="h5 fw-bold mb-0">
                                <i class="bi bi-globe-americas text-saffron me-2" aria-hidden="true"></i>International Tour Packages
                            </h3>
                            <a href="tour-packages.php?category=International" class="small fw-semibold text-navy text-decoration-none">View All</a>
                        </div>
                        <div class="row g-2">
                            <?php foreach ($internationalPackages as $pkg): ?>
                                <div class="col-sm-6">
                                    <a href="tour-package.php?slug=<?= urlencode($pkg['slug']) ?>" class="d-flex align-items-center justify-content-between p-2 rounded border text-decoration-none text-navy small fw-semibold bg-ivory">
                                        <span><i class="bi bi-geo-alt-fill text-saffron me-1" aria-hidden="true"></i><?= htmlspecialchars($pkg['name'], ENT_QUOTES, 'UTF-8') ?></span>
                                        <i class="bi bi-chevron-right text-muted" aria-hidden="true"></i>
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="mts-card p-4 h-100 bg-white">
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                            <h3 class="h5 fw-bold mb-0">
                                <i class="bi bi-map text-saffron me-2" aria-hidden="true"></i>Domestic Tour Packages
                            </h3>
                            <a href="tour-packages.php?category=Domestic" class="small fw-semibold text-navy text-decoration-none">View All</a>
                        </div>
                        <div class="d-grid gap-2">
                            <?php foreach ($domesticPackages as $pkg): ?>
                                <a href="tour-package.php?slug=<?= urlencode($pkg['slug']) ?>" class="d-flex align-items-center justify-content-between p-2 rounded border text-decoration-none text-navy small fw-semibold bg-ivory">
                                    <span><i class="bi bi-geo-alt-fill text-saffron me-1" aria-hidden="true"></i><?= htmlspecialchars($pkg['name'], ENT_QUOTES, 'UTF-8') ?></span>
                                    <span class="badge bg-navy"><?= htmlspecialchars($pkg['duration'], ENT_QUOTES, 'UTF-8') ?></span>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Flight Tickets & Hotel Booking Highlights -->
    <section class="section-pad bg-white border-top border-bottom" aria-labelledby="flights-hotels-heading">
        <div class="container">
            <div class="row g-4 align-items-stretch">
                <div class="col-lg-7">
                    <div class="mts-card p-4 h-100 bg-ivory">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                            <div>
                                <span class="section-eyebrow">Air Ticketing</span>
                                <h2 id="flights-hotels-heading" class="h4 fw-bold mb-0">Popular Flight Routes</h2>
                            </div>
                            <a href="air-ticketing.php" class="btn btn-outline-navy btn-sm">Flight Assistance</a>
                        </div>
                        <div class="row g-2">
                            <?php foreach ($popularFlightRoutes as $flight): ?>
                                <div class="col-sm-6">
                                    <div class="p-3 bg-white rounded border d-flex flex-column justify-content-between h-100">
                                        <div class="mb-2">
                                            <span class="badge bg-navy mb-1"><?= htmlspecialchars($flight['type'], ENT_QUOTES, 'UTF-8') ?></span>
                                            <div class="fw-bold text-navy small"><?= htmlspecialchars($flight['route'], ENT_QUOTES, 'UTF-8') ?></div>
                                        </div>
                                        <button
                                            type="button"
                                            class="btn btn-saffron btn-sm align-self-start"
                                            data-bs-toggle="modal"
                                            data-bs-target="#enquiryModal"
                                            data-service="Air Ticketing"
                                            data-destination="<?= htmlspecialchars($flight['route'], ENT_QUOTES, 'UTF-8') ?>"
                                        >
                                            Request Fare Quote
                                        </button>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="mts-card p-4 h-100 bg-ivory d-flex flex-column justify-content-between">
                        <div>
                            <span class="section-eyebrow">Accommodation &amp; Passports</span>
                            <h2 class="h4 fw-bold mb-2">Hotel Booking &amp; Passport Support</h2>
                            <p class="text-muted small mb-3">
                                Coordinate family resorts, city-centre hotels, and visa-ready stay confirmations alongside fresh or renewal passport checklists.
                            </p>
                            <ul class="list-unstyled d-grid gap-2 small mb-4">
                                <li class="d-flex gap-2">
                                    <i class="bi bi-building-check text-saffron mt-1" aria-hidden="true"></i>
                                    <span>Budget, 4-star, and luxury hotel options tailored to your location</span>
                                </li>
                                <li class="d-flex gap-2">
                                    <i class="bi bi-file-earmark-check text-saffron mt-1" aria-hidden="true"></i>
                                    <span>Fresh passport application &amp; renewal documentation guidance</span>
                                </li>
                                <li class="d-flex gap-2">
                                    <i class="bi bi-whatsapp text-saffron mt-1" aria-hidden="true"></i>
                                    <span>Manual confirmation of availability and rates before booking</span>
                                </li>
                            </ul>
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="hotel-booking.php" class="btn btn-navy btn-sm">Hotel Booking</a>
                            <a href="passport-assistance.php" class="btn btn-outline-navy btn-sm">Passport Help</a>
                            <button
                                type="button"
                                class="btn btn-saffron btn-sm"
                                data-bs-toggle="modal"
                                data-bs-target="#enquiryModal"
                                data-service="Hotel Booking Assistance"
                            >
                                Request Hotel Options
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Explore Tourist Visa Countries Strip -->
    <section class="section-pad bg-ivory" aria-labelledby="visa-strip-heading">
        <div class="container">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
                <div>
                    <span class="section-eyebrow">Visa Documentation Support</span>
                    <h2 id="visa-strip-heading" class="fw-bold mb-1">Explore Tourist Visa Destinations</h2>
                    <p class="text-muted mb-0">Select a country to request a document checklist or view our full tourist visa guide.</p>
                </div>
                <a href="tourist-visa.php" class="btn btn-outline-navy">
                    All Visa Guidance
                </a>
            </div>

            <div class="row g-3">
                <?php foreach ($touristVisaCountries as $country): ?>
                    <div class="col-6 col-md-4 col-lg-3">
                        <div class="visa-pill-card p-3 h-100 d-flex flex-column justify-content-between">
                            <div class="d-flex align-items-center gap-2 mb-3">
                                <img
                                    src="https://flagcdn.com/w80/<?= htmlspecialchars($country['flag_code'], ENT_QUOTES, 'UTF-8') ?>.png"
                                    alt="<?= htmlspecialchars($country['name'], ENT_QUOTES, 'UTF-8') ?> flag"
                                    class="visa-flag-img"
                                    loading="lazy"
                                >
                                <div>
                                    <h3 class="h6 fw-bold mb-0"><?= htmlspecialchars($country['name'], ENT_QUOTES, 'UTF-8') ?></h3>
                                    <span class="small text-muted"><?= htmlspecialchars($country['visa_type'], ENT_QUOTES, 'UTF-8') ?></span>
                                </div>
                            </div>
                            <button
                                type="button"
                                class="btn btn-outline-navy btn-sm w-100"
                                data-bs-toggle="modal"
                                data-bs-target="#enquiryModal"
                                data-service="Tourist Visa Assistance"
                                data-destination="<?= htmlspecialchars($country['name'], ENT_QUOTES, 'UTF-8') ?>"
                            >
                                Enquire
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Final Enquiry CTA -->
    <section class="section-pad pt-0 bg-ivory" aria-labelledby="home-enquiry-heading">
        <div class="container">
            <div class="cta-band p-4 p-lg-5">
                <div class="row align-items-center g-4">
                    <div class="col-lg-8">
                        <span class="section-eyebrow text-warning">Ready to Plan?</span>
                        <h2 id="home-enquiry-heading" class="fw-bold mb-2">Request a Personalised Quote for Your Next Trip</h2>
                        <p class="mb-0 text-white-50">
                            Share your preferred destination, travel dates, or documentation requirement. Our team reviews every enquiry manually and follows up with clear options.
                        </p>
                    </div>
                    <div class="col-lg-4 d-flex flex-wrap gap-2 justify-content-lg-end">
                        <button
                            type="button"
                            class="btn btn-saffron btn-lg"
                            data-bs-toggle="modal"
                            data-bs-target="#enquiryModal"
                            data-service="General Travel Enquiry"
                        >
                            Get a Quote
                        </button>
                        <a href="contact.php" class="btn btn-outline-light btn-lg">
                            Contact Us
                        </a>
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
