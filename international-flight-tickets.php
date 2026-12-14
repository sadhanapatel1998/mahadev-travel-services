<?php
ob_start();
require_once __DIR__ . '/includes/data.php';

$pageTitle = 'International Flight Tickets | Mahadev Travel Services';
$metaDescription = 'International flight ticket booking assistance with route, layover, baggage, and visa-aligned itinerary support from Mahadev Travel Services.';
$activeMenu = 'air-ticketing';

$internationalRoutes = [
    ['route' => 'India ↔ Dubai / Abu Dhabi', 'notes' => 'Frequent direct flights and flexible return dates for holidays and business trips.'],
    ['route' => 'India ↔ London / Europe', 'notes' => 'Non-stop and one-stop connections aligned with UK and Schengen travel plans.'],
    ['route' => 'India ↔ Singapore / Thailand / Bali', 'notes' => 'Convenient overnight and daytime departures for Southeast Asia holidays.'],
    ['route' => 'India ↔ USA / Canada / Australia', 'notes' => 'Long-haul route comparisons with clear layover times and baggage limits.'],
];
?>
<main id="main-content">
    <section class="page-banner">
        <div class="container">
            <nav class="breadcrumb-banner mb-2" aria-label="Breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item"><a href="air-ticketing.php">Air Ticketing</a></li>
                    <li class="breadcrumb-item active" aria-current="page">International Flight Tickets</li>
                </ol>
            </nav>
            <h1>International Flight Tickets</h1>
            <p class="lead">Compare global airline routes, transit times, and baggage rules with personalised assistance.</p>
        </div>
    </section>

    <section class="section-pad bg-ivory">
        <div class="container">
            <div class="row g-4 align-items-start">
                <!-- Left Sidebar: Explore Flight Tickets -->
                <div class="col-lg-3 mts-sticky-sidebar">
                    <aside class="mts-card p-3 bg-white">
                        <h2 class="h6 fw-bold text-navy mb-3 pb-2 border-bottom">Explore Flight Tickets</h2>
                        <div class="list-group list-group-flush gap-2">
                            <a href="domestic-flight-tickets.php" class="list-group-item list-group-item-action rounded border fw-semibold text-navy bg-ivory">
                                Domestic Flight Tickets
                            </a>
                            <a href="international-flight-tickets.php" class="list-group-item list-group-item-action rounded border fw-semibold bg-navy text-white" aria-current="page">
                                International Flight Tickets
                            </a>
                            <a href="air-ticketing.php" class="list-group-item list-group-item-action rounded border fw-semibold text-navy bg-ivory">
                                All Air Ticketing Info
                            </a>
                        </div>
                    </aside>
                </div>

                <!-- Right Content Area -->
                <div class="col-lg-9">
                    <div class="mts-card p-4 p-md-5 bg-white mb-4">
                        <img
                            src="<?= htmlspecialchars(mts_asset_image('assets/image/flights/international-flights.jpg', 'https://images.unsplash.com/photo-1569154941061-e231b4725ef1?auto=format&fit=crop&w=1200&q=80'), ENT_QUOTES, 'UTF-8') ?>"
                            alt="International passenger aircraft taking off at sunset"
                            class="package-detail-hero-img mb-4"
                        >

                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
                            <h2 class="h3 fw-bold mb-0">International Flight Tickets</h2>
                            <button
                                type="button"
                                class="btn btn-saffron"
                                data-bs-toggle="modal"
                                data-bs-target="#enquiryModal"
                                data-service="Air Ticketing"
                                data-destination="International Flight Tickets"
                            >
                                <i class="bi bi-headset me-1" aria-hidden="true"></i>Get Consultation
                            </button>
                        </div>

                        <p class="text-muted">
                            Whether you are travelling abroad for tourism, family visits, or business, international airfares require careful attention to transit airports, layover durations, transit visa requirements, and checked baggage limits.
                        </p>
                        <p class="text-muted">
                            Mahadev Travel Services helps you review international flight itineraries across major global destinations including Dubai, London, Europe, Singapore, Thailand, Bali, USA, Canada, and Australia. Every fare and seat availability check is confirmed manually over phone or WhatsApp before you proceed.
                        </p>

                        <div class="p-4 rounded-3 bg-ivory border-start border-4 border-warning mt-4">
                            <h3 class="h5 fw-bold mb-3">Why Enquire for International Flights With Us?</h3>
                            <ul class="list-unstyled d-grid gap-2 mb-0 small">
                                <li class="d-flex gap-2">
                                    <i class="bi bi-check-circle-fill text-saffron mt-1" aria-hidden="true"></i>
                                    <span>Practical comparison of non-stop and one-stop international routes</span>
                                </li>
                                <li class="d-flex gap-2">
                                    <i class="bi bi-check-circle-fill text-saffron mt-1" aria-hidden="true"></i>
                                    <span>Clear checked baggage weight, meal, and fare-rule breakdown</span>
                                </li>
                                <li class="d-flex gap-2">
                                    <i class="bi bi-check-circle-fill text-saffron mt-1" aria-hidden="true"></i>
                                    <span>Flight itinerary coordination alongside your tourist visa &amp; hotel plans</span>
                                </li>
                                <li class="d-flex gap-2">
                                    <i class="bi bi-check-circle-fill text-saffron mt-1" aria-hidden="true"></i>
                                    <span>Manual confirmation of current fares prior to ticket issuance</span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="row g-3">
                        <?php foreach ($internationalRoutes as $item): ?>
                            <div class="col-md-6">
                                <div class="mts-card p-4 h-100 bg-white d-flex flex-column">
                                    <h3 class="h6 fw-bold mb-2"><?= htmlspecialchars($item['route'], ENT_QUOTES, 'UTF-8') ?></h3>
                                    <p class="small text-muted mb-3 flex-grow-1"><?= htmlspecialchars($item['notes'], ENT_QUOTES, 'UTF-8') ?></p>
                                    <button
                                        type="button"
                                        class="btn btn-outline-navy btn-sm align-self-start"
                                        data-bs-toggle="modal"
                                        data-bs-target="#enquiryModal"
                                        data-service="Air Ticketing"
                                        data-destination="<?= htmlspecialchars($item['route'], ENT_QUOTES, 'UTF-8') ?>"
                                    >
                                        Request Fare Quote
                                    </button>
                                </div>
                            </div>
                        <?php endforeach; ?>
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
