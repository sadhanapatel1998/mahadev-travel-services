<?php
ob_start();
require_once __DIR__ . '/includes/data.php';

$pageTitle = 'Domestic Flight Tickets | Mahadev Travel Services';
$metaDescription = 'Domestic flight ticket booking assistance across major Indian cities with clear fare-rule, baggage, and schedule comparisons from Mahadev Travel Services.';
$activeMenu = 'air-ticketing';

$domesticRoutes = [
    ['route' => 'Delhi ↔ Mumbai', 'notes' => 'Morning, afternoon, and evening non-stop options across major Indian carriers.'],
    ['route' => 'Delhi ↔ Goa / Kerala', 'notes' => 'Holiday-friendly connections aligned with hotel check-in and resort transfers.'],
    ['route' => 'Mumbai ↔ Bangalore / Hyderabad', 'notes' => 'Business and family travel options with baggage & rescheduling clarity.'],
    ['route' => 'Delhi ↔ Srinagar / Leh', 'notes' => 'Seasonal mountain sector guidance including morning departure planning.'],
];
?>
<main id="main-content">
    <section class="page-banner">
        <div class="container">
            <nav class="breadcrumb-banner mb-2" aria-label="Breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item"><a href="air-ticketing.php">Air Ticketing</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Domestic Flight Tickets</li>
                </ol>
            </nav>
            <h1>Domestic Flight Tickets</h1>
            <p class="lead">Personalised domestic air ticketing assistance across major Indian cities and regional hubs.</p>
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
                            <a href="domestic-flight-tickets.php" class="list-group-item list-group-item-action rounded border fw-semibold bg-navy text-white" aria-current="page">
                                Domestic Flight Tickets
                            </a>
                            <a href="international-flight-tickets.php" class="list-group-item list-group-item-action rounded border fw-semibold text-navy bg-ivory">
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
                            src="<?= htmlspecialchars(mts_asset_image('assets/image/flights/domestic-flights.jpg', 'https://images.unsplash.com/photo-1436491865332-7a61a109cc05?auto=format&fit=crop&w=1200&q=80'), ENT_QUOTES, 'UTF-8') ?>"
                            alt="Commercial passenger airplane wing above clouds during a domestic flight"
                            class="package-detail-hero-img mb-4"
                        >

                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
                            <h2 class="h3 fw-bold mb-0">Domestic Flight Tickets</h2>
                            <button
                                type="button"
                                class="btn btn-saffron"
                                data-bs-toggle="modal"
                                data-bs-target="#enquiryModal"
                                data-service="Air Ticketing"
                                data-destination="Domestic Flight Tickets"
                            >
                                <i class="bi bi-headset me-1" aria-hidden="true"></i>Get Consultation
                            </button>
                        </div>

                        <p class="text-muted">
                            Planning a family vacation, business trip, or weekend getaway within India? Finding the right domestic flight involves comparing departure timings, layover durations, baggage allowances, and cancellation or rescheduling rules—not just the base fare.
                        </p>
                        <p class="text-muted">
                            Mahadev Travel Services helps you compare practical flight options across major Indian routes connecting Delhi, Mumbai, Bangalore, Hyderabad, Chennai, Kolkata, Goa, Kochi, Srinagar, and regional airports. Share your travel dates and passenger count, and we will confirm current fares and availability personally over phone or WhatsApp before booking.
                        </p>

                        <div class="p-4 rounded-3 bg-ivory border-start border-4 border-warning mt-4">
                            <h3 class="h5 fw-bold mb-3">Why Enquire for Domestic Flights With Us?</h3>
                            <ul class="list-unstyled d-grid gap-2 mb-0 small">
                                <li class="d-flex gap-2">
                                    <i class="bi bi-check-circle-fill text-saffron mt-1" aria-hidden="true"></i>
                                    <span>Side-by-side comparison of direct and connecting domestic flights</span>
                                </li>
                                <li class="d-flex gap-2">
                                    <i class="bi bi-check-circle-fill text-saffron mt-1" aria-hidden="true"></i>
                                    <span>Clear cabin &amp; check-in baggage allowance details before confirmation</span>
                                </li>
                                <li class="d-flex gap-2">
                                    <i class="bi bi-check-circle-fill text-saffron mt-1" aria-hidden="true"></i>
                                    <span>Coordinated multi-passenger itineraries for families and groups</span>
                                </li>
                                <li class="d-flex gap-2">
                                    <i class="bi bi-check-circle-fill text-saffron mt-1" aria-hidden="true"></i>
                                    <span>Personal assistance for date-change or fare-rule questions</span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="row g-3">
                        <?php foreach ($domesticRoutes as $item): ?>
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
