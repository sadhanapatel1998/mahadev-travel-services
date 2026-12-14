<?php
ob_start();
require_once __DIR__ . '/includes/data.php';

$pageTitle = 'Air Ticketing | Mahadev Travel Services';
$metaDescription = 'Domestic and international air ticketing assistance with route comparisons, baggage clarity, and personalised flight quotes from Mahadev Travel Services.';
$activeMenu = 'air-ticketing';

$flightRoutes = [
    ['route' => 'Delhi / Mumbai → Dubai', 'category' => 'International', 'notes' => 'Direct and connecting options with checked baggage clarity.'],
    ['route' => 'Delhi / Mumbai → London', 'category' => 'International', 'notes' => 'Full-service and multi-carrier options with layover comparison.'],
    ['route' => 'Delhi / Bangalore → Singapore', 'category' => 'International', 'notes' => 'Convenient overnight and daytime departures for families.'],
    ['route' => 'Delhi / Mumbai → Bangkok / Phuket', 'category' => 'International', 'notes' => 'Holiday-friendly timings aligned with hotel check-in.'],
    ['route' => 'Delhi → Goa / Kerala', 'category' => 'Domestic', 'notes' => 'Morning and evening domestic departures across major carriers.'],
    ['route' => 'Mumbai → Srinagar / Leh / Jaipur', 'category' => 'Domestic', 'notes' => 'Return and multi-city domestic itineraries for group or family trips.'],
];
?>
<main id="main-content">
    <section class="page-banner">
        <div class="container">
            <nav class="breadcrumb-banner mb-2" aria-label="Breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Air Ticketing</li>
                </ol>
            </nav>
            <h1>Domestic &amp; International Air Ticketing</h1>
        </div>
    </section>

    <section class="section-pad bg-ivory overflow-hidden">
        <div class="container">
            <div class="row g-4 g-lg-5 align-items-center">
                <div class="col-lg-6" data-aos-anim="slide-right">
                    <span class="eyebrow-left mb-2">Flight Booking Assistance</span>
                    <h2 class="fw-bold mb-3">Compare Routes Without Guesswork</h2>
                    <p class="mb-3">
                        Choosing the right flight is about more than the lowest headline fare. Baggage allowances, connection times, airport terminals, and cancellation or date-change rules can make a big difference—especially for family holidays or international connections.
                    </p>
                    <p class="mb-4">
                        Share your departure city, destination, preferred dates, and passenger count. Our team will check available domestic and international airline options and send you clear choices to review before confirming.
                    </p>

                    <div class="d-flex flex-wrap gap-2">
                        <button
                            type="button"
                            class="btn btn-saffron"
                            data-bs-toggle="modal"
                            data-bs-target="#enquiryModal"
                            data-service="Air Ticketing"
                        >
                            <i class="bi bi-airplane" aria-hidden="true"></i>
                            <span>Request Quote</span>
                        </button>
                        <a href="domestic-flight-tickets.php" class="btn btn-outline-navy">Domestic Flights</a>
                        <a href="international-flight-tickets.php" class="btn btn-outline-navy">International Flights</a>
                    </div>
                </div>

                <div class="col-lg-6" data-aos-anim="slide-left">
                    <div class="air-hero-stage">
                        <div class="air-hero-backdrop" aria-hidden="true"></div>
                        <div class="air-hero-frame">
                            <img
                                src="assets/image/resource/flight-booking.jpg"
                                alt="Commercial passenger airplane wing above clouds at sunrise"
                                class="air-hero-img"
                                loading="lazy"
                            >
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-pad bg-white border-top pb-0">
        <div class="container">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
                <div>
                    <span class="eyebrow-left mb-1">Popular Sectors</span>
                    <h2 class="fw-bold mb-1">Frequently Requested Flight Routes</h2>
                    <p class="text-muted mb-0">Select any route below to prefill your flight quote enquiry.</p>
                </div>
                <div class="flex-shrink-0">
                    <button
                        type="button"
                        class="btn btn-navy"
                        data-bs-toggle="modal"
                        data-bs-target="#enquiryModal"
                        data-service="Air Ticketing"
                    >
                        <span>Custom Route Quote</span>
                        <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </button>
                </div>
            </div>

            <div class="row g-4">
                <?php foreach ($flightRoutes as $idx => $item): ?>
                    <?php $isIntl = ($item['category'] === 'International'); ?>
                    <div class="col-md-6 col-lg-4" data-aos-anim="fade-up">
                        <article class="air-route-card <?= $isIntl ? 'route-intl' : 'route-dom' ?> h-100 d-flex flex-column">
                            <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                                <span class="air-route-pill">
                                    <i class="bi <?= $isIntl ? 'bi-globe2' : 'bi-geo-alt-fill' ?> me-1" aria-hidden="true"></i>
                                    <?= htmlspecialchars($item['category'], ENT_QUOTES, 'UTF-8') ?>
                                </span>
                                <span class="air-route-plane-badge" aria-hidden="true">
                                    <i class="bi bi-airplane-fill"></i>
                                </span>
                            </div>

                            <h3 class="h5 fw-bold text-navy mb-2">
                                <?= htmlspecialchars($item['route'], ENT_QUOTES, 'UTF-8') ?>
                            </h3>

                            <p class="text-muted small mb-4 flex-grow-1">
                                <?= htmlspecialchars($item['notes'], ENT_QUOTES, 'UTF-8') ?>
                            </p>

                            <div class="air-route-footer pt-3 d-flex align-items-center justify-content-between gap-2">
                                <span class="air-route-tag">
                                    <i class="bi bi-luggage text-saffron-hover me-1" aria-hidden="true"></i>Baggage Clarity
                                </span>
                                <button
                                    type="button"
                                    class="btn btn-outline-navy btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#enquiryModal"
                                    data-service="Air Ticketing"
                                    data-destination="<?= htmlspecialchars($item['route'], ENT_QUOTES, 'UTF-8') ?>"
                                >
                                    <span>Get Quote</span>
                                    <i class="bi bi-arrow-right" aria-hidden="true"></i>
                                </button>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section-pad bg-white">
        <div class="container">
            <div class="cta-band p-4 p-lg-5">
                <div class="row align-items-center g-3">
                    <div class="col-lg-8">
                        <h2 class="h3 fw-bold mb-2">Need Flight Options for Upcoming Travel?</h2>
                        <p class="mb-0 text-white-50">
                            Send your route and tentative travel window to receive current flight choices and fares manually confirmed by our team.
                        </p>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <button
                            type="button"
                            class="btn btn-saffron btn-lg"
                            data-bs-toggle="modal"
                            data-bs-target="#enquiryModal"
                            data-service="Air Ticketing"
                        >
                            Request a Flight Quote
                        </button>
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
