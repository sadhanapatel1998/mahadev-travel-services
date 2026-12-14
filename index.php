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
    ['route' => 'Delhi → Dubai', 'type' => 'International'],
    ['route' => 'Delhi → Singapore', 'type' => 'International'],
    ['route' => 'Mumbai → Bangkok', 'type' => 'International'],
    ['route' => 'Delhi → London', 'type' => 'International'],
    ['route' => 'Bengaluru → Dubai', 'type' => 'International'],
    ['route' => 'Chennai → Singapore', 'type' => 'International'],
];


$heroSlides = [
    [
        'image' => 'assets/image/hero/dubai-image.jpg',
        'alt' => 'Dubai skyline illuminated at sunset',
        'title' => 'Tourist Visa, Air Ticketing & Holiday Packages',
    ],
    [
        'image' => 'assets/image/hero/indonesia-image.jpg',
        'alt' => 'Golden hour ocean coastline and sandy beach destination ',
        'title' => 'International Tour Packages & Visa Guidance',
    ],
    [
        'image' => 'assets/image/hero/tajmahal-image.jpg',
        'alt' => 'Taj Mahal in Agra with its reflecting pool and gardens',
        'title' => 'Domestic Tours, Hotel Booking & Passport Help',
    ],
];
?>
<main id="main-content">
    <section class="hero-section">
        <div id="heroTravelCarousel" class="carousel slide carousel-fade" data-bs-interval="false">
            <div class="carousel-indicators">
                <?php foreach ($heroSlides as $idx => $slide): ?>
                <button type="button" data-bs-target="#heroTravelCarousel" data-bs-slide-to="<?= $idx ?>"
                    class="<?= $idx === 0 ? 'active' : '' ?>" <?= $idx === 0 ? 'aria-current="true"' : '' ?>
                    aria-label="Slide <?= $idx + 1 ?>"></button>
                <?php endforeach; ?>
            </div>

            <div class="carousel-inner">
                <?php foreach ($heroSlides as $idx => $slide): ?>
                <div class="carousel-item hero-carousel-item hero-image-only <?= $idx === 0 ? 'active' : '' ?>">
                    <img src="<?= htmlspecialchars($slide['image'], ENT_QUOTES, 'UTF-8') ?>"
                        alt="<?= htmlspecialchars($slide['alt'], ENT_QUOTES, 'UTF-8') ?>" class="hero-only-img"
                        <?= $idx === 0 ? 'fetchpriority="high"' : 'loading="lazy"' ?>>
                    <div class="hero-title-scrim">
                        <div class="container">
                            <h2 class="hero-type-title mb-0"
                                data-type-text="<?= htmlspecialchars($slide['title'], ENT_QUOTES, 'UTF-8') ?>">
                                <?= $idx === 0 ? '' : htmlspecialchars($slide['title'], ENT_QUOTES, 'UTF-8') ?>
                            </h2>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <button class="carousel-control-prev" type="button" data-bs-target="#heroTravelCarousel"
                data-bs-slide="prev" aria-label="Previous slide">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#heroTravelCarousel"
                data-bs-slide="next" aria-label="Next slide">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
            </button>
        </div>
    </section>

    <!-- Quick Travel Enquiry Bar -->
    <section class="" aria-label="Quick travel enquiry">
        <div class="container">
            <div class="hero-quick-bar p-3 p-lg-4" data-aos-anim="zoom-in">
                <form
                    id="heroQuickEnquiryForm"
                    class="row g-3 align-items-end"
                    toolname="quick_travel_enquiry"
                    tooldescription="Select a travel service and destination to open the Mahadev Travel Services quote enquiry form."
                >
                    <div class="col-md-4">
                        <label for="quickEnquiryService"
                            class="form-label fw-semibold small text-navy mb-1">Service</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white text-saffron-hover border-end-0"><i
                                    class="bi bi-briefcase" aria-hidden="true"></i></span>
                            <select id="quickEnquiryService" class="form-select border-start-0">
                                <?php foreach ($enquiryServiceOptions as $option): ?>
                                <option value="<?= htmlspecialchars($option, ENT_QUOTES, 'UTF-8') ?>">
                                    <?= htmlspecialchars($option, ENT_QUOTES, 'UTF-8') ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <label for="quickEnquiryDestination"
                            class="form-label fw-semibold small text-navy mb-1">Destination</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white text-saffron-hover border-end-0"><i
                                    class="bi bi-geo-alt" aria-hidden="true"></i></span>
                            <input type="text" id="quickEnquiryDestination" class="form-control border-start-0"
                                placeholder="e.g., Dubai, Kerala, Europe, Delhi to Bangkok">
                        </div>
                    </div>
                    <div class="col-md-3 d-grid">
                        <button type="submit" class="btn btn-saffron">
                            Enquire Now <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- Five Dedicated Travel Services -->
    <section class="section-pad" aria-labelledby="services-heading">
        <div class="container">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
                <div>
                    <span class="eyebrow-left mb-1">Five Dedicated Travel Services</span>
                    <h1 id="services-heading" class="h2 fw-bold mb-1">Complete Travel Solutions in One Place</h1>
                    <p class="text-muted mb-0">
                        From visas and flights to hotels and tour packages, we take care of every detail of your journey.
                    </p>
                </div>
                <div class="flex-shrink-0">
                    <button type="button" class="btn btn-saffron rounded-pill px-4" data-bs-toggle="modal"
                        data-bs-target="#enquiryModal" data-service="General Travel Enquiry">
                        Get a Quote <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
                    </button>
                </div>
            </div>

            <?php
            $serviceCoverPhotos = [
                'tourist-visa' => 'assets/image/service/visa.jpg',
                'air-ticketing' => 'assets/image/service/flight.jpg',
                'hotel-booking' => 'assets/image/service/hotels.jpg',
                'tour-packages' => 'assets/image/service/tour-packages.jpg',
                'passport-assistance' => 'assets/image/service/passport.jpg',
            ];
            ?>

            <div data-slider-wrapper>
                <div class="services-responsive-track mts-slider-track">
                    <?php foreach (array_values($services) as $idx => $service): ?>
                    <?php $coverUrl = $serviceCoverPhotos[$service['id']] ?? 'https://images.unsplash.com/photo-1488646953014-85cb44e25828?auto=format&fit=crop&w=700&q=80'; ?>
                    <div class="service-card-col mts-slider-slide">
                        <a href="<?= htmlspecialchars($service['url'], ENT_QUOTES, 'UTF-8') ?>"
                            class="service-showcase-card text-decoration-none d-flex flex-column h-100"
                            data-aos-anim="fade-up">
                            <div class="service-showcase-media">
                                <img src="<?= htmlspecialchars($coverUrl, ENT_QUOTES, 'UTF-8') ?>"
                                    alt="<?= htmlspecialchars($service['title'], ENT_QUOTES, 'UTF-8') ?>"
                                    class="service-showcase-img" loading="lazy"><span class="service-arch-badge" aria-hidden="true">0<?= $idx + 1 ?></span>
                            </div>
                            <div
                                class="service-showcase-footer flex-grow-1 d-flex align-items-center justify-content-between gap-2">
                                <h2 class="service-showcase-title mb-0">
                                    <?= htmlspecialchars($service['title'], ENT_QUOTES, 'UTF-8') ?>
                                </h2>
                                <span class="service-arch-arrow flex-shrink-0" aria-hidden="true"><i class="bi bi-arrow-up-right"></i></span>
                            </div>
                        </a>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div class="d-flex d-lg-none justify-content-center align-items-center gap-2 mt-3">
                    <button type="button" class="btn btn-outline-navy btn-slider-circle" data-slider-prev
                        aria-label="Previous travel service">
                        <i class="bi bi-chevron-left" aria-hidden="true"></i>
                    </button>
                    <button type="button" class="btn btn-outline-navy btn-slider-circle" data-slider-next
                        aria-label="Next travel service">
                        <i class="bi bi-chevron-right" aria-hidden="true"></i>
                    </button>
                </div>
            </div>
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

    <!-- International Tour Packages Slider (Dark Bg + Image + Overlay) -->
    <section class="section-pad intl-dark-section" aria-labelledby="featured-packages-heading" data-slider-wrapper>
        <img src="<?= htmlspecialchars(mts_asset_image('assets/image/packages/international/dubai-tour-package.jpg', 'https://images.unsplash.com/photo-1512453979798-5ea266f8880c?auto=format&fit=crop&w=1600&q=80'), ENT_QUOTES, 'UTF-8') ?>"
            alt="" class="intl-dark-bg-img" aria-hidden="true" loading="lazy">
        <div class="intl-dark-overlay" aria-hidden="true"></div>
        <div class="container position-relative z-2">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
                <div>
                    <span class="eyebrow-left eyebrow-left-light mb-1">International Tour Packages</span>
                    <h2 id="featured-packages-heading" class="fw-bold text-white mb-1">Explore International Tour
                        Packages</h2>
                    <p class="text-white-50 mb-0">
                        Curated sample international itineraries across Dubai, Thailand, Bali, Europe, Singapore, and
                        beyond.
                    </p>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="btn btn-outline-light btn-sm btn-slider-circle" data-slider-prev
                        aria-label="Previous packages">
                        <i class="bi bi-chevron-left" aria-hidden="true"></i>
                    </button>
                    <button type="button" class="btn btn-outline-light btn-sm btn-slider-circle" data-slider-next
                        aria-label="Next packages">
                        <i class="bi bi-chevron-right" aria-hidden="true"></i>
                    </button>
                    <a href="tour-packages.php?category=International" class="btn btn-saffron btn-sm ms-1">
                        View All <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
                    </a>
                </div>
            </div>

            <div class="mts-slider-track intl-poster-track">
                <?php foreach ($internationalPackages as $pkg): ?>
                <?php
                    $destRaw = (string) ($pkg['destination'] ?? '');
                    $destParts = array_map('trim', explode(',', $destRaw));
                    $countryLabel = end($destParts);
                    if (stripos($pkg['slug'], 'dubai') !== false) {
                        $countryLabel = 'Dubai';
                    } elseif (stripos($pkg['slug'], 'paris') !== false) {
                        $countryLabel = 'Paris';
                    } elseif (stripos($pkg['slug'], 'london') !== false) {
                        $countryLabel = 'London';
                    }
                    ?>
                <div class="mts-slider-slide intl-poster-slide">
                    <a href="tour-package.php?slug=<?= urlencode($pkg['slug']) ?>"
                        class="intl-poster-card text-decoration-none">
                        <div class="intl-poster-media">
                            <img src="<?= htmlspecialchars($pkg['image'], ENT_QUOTES, 'UTF-8') ?>"
                                alt="<?= htmlspecialchars($countryLabel, ENT_QUOTES, 'UTF-8') ?>"
                                class="intl-poster-img" loading="lazy">
                            <div class="intl-poster-overlay">
                                <div class="intl-poster-pill">
                                    <span
                                        class="intl-poster-name"><?= htmlspecialchars($countryLabel, ENT_QUOTES, 'UTF-8') ?></span>
                                    <span class="intl-poster-arrow" aria-hidden="true"><i
                                            class="bi bi-arrow-up-right"></i></span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- International & Domestic Two-Column Directory (Separate Section) -->
    <section class="section-pad bg-white border-top border-bottom" aria-labelledby="package-directory-heading">
        <div class="container">
            <div class="text-center mb-5">
                <span class="eyebrow-lined">Curated Holiday Collections</span>
                <h2 id="package-directory-heading" class="fw-bold mb-2">International &amp; Domestic Tour Packages</h2>
                <p class="text-muted mx-auto mb-0" style="max-width: 42rem;">
                    Browse our most-requested international getaways and scenic Indian holiday circuits at a glance.
                </p>
            </div>

            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="mts-card pkg-dir-card h-100 bg-white overflow-hidden">
                        <div
                            class="pkg-dir-header pkg-dir-header-intl d-flex justify-content-between align-items-center gap-2">
                            <h3 class="h5 fw-bold text-white mb-0 d-flex align-items-center gap-2">
                                <span class="pkg-dir-icon pkg-dir-icon-intl" aria-hidden="true">
                                    <i class="bi bi-globe-americas"></i>
                                </span>
                                <span>International Tour Packages</span>
                            </h3>
                            <a href="tour-packages.php?category=International"
                                class="btn btn-saffron btn-sm rounded-pill flex-shrink-0">
                                View All <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
                            </a>
                        </div>
                        <div class="p-3 p-md-4 d-flex flex-column gap-3">
                            <?php foreach (array_slice($internationalPackages, 0, 4) as $pkg): ?>
                            <a href="tour-package.php?slug=<?= urlencode($pkg['slug']) ?>"
                                class="pkg-mini-row text-decoration-none">
                                <div class="pkg-mini-thumb-wrap">
                                    <img src="<?= htmlspecialchars($pkg['image'], ENT_QUOTES, 'UTF-8') ?>"
                                        alt="<?= htmlspecialchars($pkg['image_alt'], ENT_QUOTES, 'UTF-8') ?>"
                                        class="pkg-mini-thumb" loading="lazy">
                                </div>
                                <div class="flex-grow-1 min-w-0">
                                    <div class="pkg-mini-title text-truncate mb-1">
                                        <?= htmlspecialchars($pkg['name'], ENT_QUOTES, 'UTF-8') ?>
                                    </div>
                                    <div class="pkg-mini-meta d-flex flex-wrap align-items-center gap-2">
                                        <span class="pkg-mini-badge"><i class="bi bi-clock me-1"
                                                aria-hidden="true"></i><?= htmlspecialchars($pkg['duration'], ENT_QUOTES, 'UTF-8') ?></span>
                                        <span class="text-truncate"><i
                                                class="bi bi-geo-alt-fill me-1 text-saffron-hover"
                                                aria-hidden="true"></i><?= htmlspecialchars($pkg['destination'], ENT_QUOTES, 'UTF-8') ?></span>
                                    </div>
                                </div>
                                <span class="pkg-mini-arrow flex-shrink-0" aria-hidden="true">
                                    <i class="bi bi-arrow-right"></i>
                                </span>
                            </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="mts-card pkg-dir-card h-100 bg-white overflow-hidden">
                        <div
                            class="pkg-dir-header pkg-dir-header-dom d-flex justify-content-between align-items-center gap-2">
                            <h3 class="h5 fw-bold mb-0 d-flex align-items-center gap-2">
                                <span class="pkg-dir-icon pkg-dir-icon-dom" aria-hidden="true">
                                    <i class="bi bi-bank"></i>
                                </span>
                                <span>Domestic Tour Packages</span>
                            </h3>
                            <a href="tour-packages.php?category=Domestic"
                                class="btn btn-navy btn-sm rounded-pill flex-shrink-0">
                                View All <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
                            </a>
                        </div>
                        <div class="p-3 p-md-4 d-flex flex-column gap-3">
                            <?php foreach (array_slice($domesticPackages, 0, 4) as $pkg): ?>
                            <a href="tour-package.php?slug=<?= urlencode($pkg['slug']) ?>"
                                class="pkg-mini-row text-decoration-none">
                                <div class="pkg-mini-thumb-wrap">
                                    <img src="<?= htmlspecialchars($pkg['image'], ENT_QUOTES, 'UTF-8') ?>"
                                        alt="<?= htmlspecialchars($pkg['image_alt'], ENT_QUOTES, 'UTF-8') ?>"
                                        class="pkg-mini-thumb" loading="lazy">
                                </div>
                                <div class="flex-grow-1 min-w-0">
                                    <div class="pkg-mini-title text-truncate mb-1">
                                        <?= htmlspecialchars($pkg['name'], ENT_QUOTES, 'UTF-8') ?>
                                    </div>
                                    <div class="pkg-mini-meta d-flex flex-wrap align-items-center gap-2">
                                        <span class="pkg-mini-badge"><i class="bi bi-clock me-1"
                                                aria-hidden="true"></i><?= htmlspecialchars($pkg['duration'], ENT_QUOTES, 'UTF-8') ?></span>
                                        <span class="text-truncate"><i
                                                class="bi bi-geo-alt-fill me-1 text-saffron-hover"
                                                aria-hidden="true"></i><?= htmlspecialchars($pkg['destination'], ENT_QUOTES, 'UTF-8') ?></span>
                                    </div>
                                </div>
                                <span class="pkg-mini-arrow flex-shrink-0" aria-hidden="true">
                                    <i class="bi bi-arrow-right"></i>
                                </span>
                            </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- Explore Tourist Visa Destinations (Package Countries Continuous Marquee) -->
    <?php
    $packageCountriesMarquee = [
        ['name' => 'Dubai (UAE)', 'flag_code' => 'ae'],
        ['name' => 'Thailand', 'flag_code' => 'th'],
        ['name' => 'Indonesia (Bali)', 'flag_code' => 'id'],
        ['name' => 'Bhutan', 'flag_code' => 'bt'],
        ['name' => 'France (Paris)', 'flag_code' => 'fr'],
        ['name' => 'United Kingdom', 'flag_code' => 'gb'],
        ['name' => 'Italy', 'flag_code' => 'it'],
        ['name' => 'Germany', 'flag_code' => 'de'],
        ['name' => 'Mauritius', 'flag_code' => 'mu'],
        ['name' => 'Vietnam', 'flag_code' => 'vn'],
        ['name' => 'China', 'flag_code' => 'cn'],
        ['name' => 'Singapore', 'flag_code' => 'sg'],
    ]; 
    ?>

    <section class="section-pad visa-gold-section" aria-labelledby="visa-strip-heading">
        <img src="<?= htmlspecialchars(mts_asset_image('assets/image/hero/tajmahal-image.jpg', 'https://images.unsplash.com/photo-1524492412937-b28074a5d7da?auto=format&fit=crop&w=1600&q=80'), ENT_QUOTES, 'UTF-8') ?>"
            alt="" class="visa-gold-bg-img" aria-hidden="true" loading="lazy">
        <div class="visa-gold-overlay" aria-hidden="true"></div>
        <div class="container text-center mb-4 position-relative z-2">
            <span class="eyebrow-lined eyebrow-lined-light">Explore Tourist Visa Destinations</span>
            <h2 id="visa-strip-heading" class="fw-bold text-white mb-1">Explore Tourist Visa Destinations</h2>
            <p class="text-white-50 mb-0">Get clear visa checklist guidance for the international destinations in our
                tour
                packages.</p>
        </div>

        <div class="container position-relative z-2">
            <div class="visa-marquee-wrapper">
                <div class="visa-marquee-track">
                    <div class="visa-marquee-group">
                        <?php foreach ($packageCountriesMarquee as $country): ?>
                        <?php $flagSrc = mts_asset_image('assets/image/flags/' . $country['flag_code'] . '.png', 'https://flagcdn.com/w80/' . $country['flag_code'] . '.png'); ?>
                        <button type="button" class="visa-flag-tile" data-bs-toggle="modal"
                            data-bs-target="#enquiryModal" data-service="Tourist Visa Assistance"
                            data-destination="<?= htmlspecialchars($country['name'], ENT_QUOTES, 'UTF-8') ?>">
                            <img src="<?= htmlspecialchars($flagSrc, ENT_QUOTES, 'UTF-8') ?>"
                                alt="<?= htmlspecialchars($country['name'], ENT_QUOTES, 'UTF-8') ?> flag"
                                class="visa-tile-flag" loading="lazy">
                            <span
                                class="visa-tile-name"><?= htmlspecialchars($country['name'], ENT_QUOTES, 'UTF-8') ?></span>
                        </button>
                        <?php endforeach; ?>
                    </div>
                    <div class="visa-marquee-group" aria-hidden="true">
                        <?php foreach ($packageCountriesMarquee as $country): ?>
                        <?php $flagSrc = mts_asset_image('assets/image/flags/' . $country['flag_code'] . '.png', 'https://flagcdn.com/w80/' . $country['flag_code'] . '.png'); ?>
                        <button type="button" class="visa-flag-tile" tabindex="-1" data-bs-toggle="modal"
                            data-bs-target="#enquiryModal" data-service="Tourist Visa Assistance"
                            data-destination="<?= htmlspecialchars($country['name'], ENT_QUOTES, 'UTF-8') ?>">
                            <img src="<?= htmlspecialchars($flagSrc, ENT_QUOTES, 'UTF-8') ?>" alt=""
                                class="visa-tile-flag" loading="lazy">
                            <span
                                class="visa-tile-name"><?= htmlspecialchars($country['name'], ENT_QUOTES, 'UTF-8') ?></span>
                        </button>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Traveller Testimonials Slider (4 Cards on Large Screens) -->
    <section class="section-pad bg-ivory pb-0" aria-labelledby="testimonials-heading" data-slider-wrapper>
        <div class="container">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
                <div>
                    <span class="eyebrow-left mb-1">Traveller Stories</span>
                    <h2 id="testimonials-heading" class="fw-bold mb-1">What Our Travellers Say</h2>
                    <p class="text-muted mb-0">
                        Sample feedback from travellers we have assisted with visas, flights, hotels, and holiday
                        packages.
                    </p>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="btn btn-outline-navy btn-sm btn-slider-circle" data-slider-prev
                        aria-label="Previous testimonials">
                        <i class="bi bi-chevron-left" aria-hidden="true"></i>
                    </button>
                    <button type="button" class="btn btn-outline-navy btn-sm btn-slider-circle" data-slider-next
                        aria-label="Next testimonials">
                        <i class="bi bi-chevron-right" aria-hidden="true"></i>
                    </button>
                </div>
            </div>

            <div class="mts-slider-track testimonial-slider-track">
                <?php foreach ($testimonials as $item): ?>
                <div class="mts-slider-slide testimonial-slide">
                    <article class="mts-card testimonial-postcard h-100 d-flex flex-column">
                        <div class="testimonial-card-top">
                            <div class="d-flex align-items-center gap-3">
                                <span class="testimonial-avatar-ring" aria-hidden="true">
                                    <?= htmlspecialchars($item['initials'], ENT_QUOTES, 'UTF-8') ?>
                                </span>
                                <div class="min-w-0">
                                    <div class="testimonial-author-name text-truncate">
                                        <?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?>
                                    </div>
                                    <span class="testimonial-service-pill text-truncate">
                                        <i class="bi bi-compass me-1"
                                            aria-hidden="true"></i><?= htmlspecialchars($item['service'], ENT_QUOTES, 'UTF-8') ?>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="testimonial-card-body p-4 d-flex flex-column flex-grow-1 position-relative">
                            <span class="testimonial-watermark-quote" aria-hidden="true">&ldquo;</span>
                            <p class="testimonial-quote-text mb-4 flex-grow-1 position-relative z-1">
                                <?= htmlspecialchars($item['quote'], ENT_QUOTES, 'UTF-8') ?>
                            </p>

                            <div class="d-flex justify-content-between align-items-center pt-3 border-top mt-auto">
                                <div class="testimonial-stars" aria-label="5 out of 5 stars">
                                    <i class="bi bi-star-fill" aria-hidden="true"></i>
                                    <i class="bi bi-star-fill" aria-hidden="true"></i>
                                    <i class="bi bi-star-fill" aria-hidden="true"></i>
                                    <i class="bi bi-star-fill" aria-hidden="true"></i>
                                    <i class="bi bi-star-fill" aria-hidden="true"></i>
                                </div>
                                <span class="small fw-semibold text-muted" style="font-size: 0.72rem;">Sample
                                    Review</span>
                            </div>
                        </div>
                    </article>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Contained Boarding-Pass Style Quote CTA Card -->
    <section class="section-pad bg-ivory" aria-labelledby="home-enquiry-heading">
        <div class="container">
            <div class="cta-boarding-pass" data-aos-anim="zoom-in">
                <div class="row g-0 align-items-stretch">
                    <!-- Left Navy Pass Body -->
                    <div class="col-lg-8 cta-pass-main p-4 p-md-5 d-flex flex-column justify-content-center">
                        <div class="cta-pass-meta d-flex flex-wrap align-items-center gap-2 mb-3">
                            <span class="cta-pass-tag">
                                <i class="bi bi-airplane-fill me-1" aria-hidden="true"></i>Mahadev Travel Pass
                            </span>
                            <span class="cta-pass-route text-white-50 small">
                                Visas &bull; Flights &bull; Hotels &bull; Tours &bull; Passports
                            </span>
                        </div>
                        <h2 id="home-enquiry-heading" class="h2 fw-bold text-white mb-2">
                            Request a Personalised Quote for Your Next Trip
                        </h2>
                        <p class="text-white-50 mb-0" style="max-width: 38rem;">
                            Tell us your destination, travel dates, and requirements. Our team reviews every enquiry
                            manually and follows up with tailored options.
                        </p>
                    </div>

                    <!-- Right Gold Boarding-Stub Action Panel -->
                    <div class="col-lg-4 cta-pass-stub p-4 p-md-5 d-flex flex-column justify-content-center">
                        <span class="cta-stub-kicker mb-2">Direct Enquiry Desk</span>
                        <p class="small text-navy fw-semibold mb-3">
                            Review your travel details &amp; send directly on WhatsApp or via Contact form.
                        </p>
                        <div class="d-grid gap-2">
                            <button type="button" class="btn btn-navy rounded-pill" data-bs-toggle="modal"
                                data-bs-target="#enquiryModal" data-service="General Travel Enquiry">
                                Get a Quote <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
                            </button>
                            <a href="contact.php" class="btn btn-outline-navy rounded-pill cta-btn-outline-lightbg">
                                Contact Us
                            </a>
                        </div>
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