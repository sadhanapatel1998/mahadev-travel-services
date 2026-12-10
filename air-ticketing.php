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
            <p class="lead">Personalised flight itinerary options with clear layover, baggage, and fare-rule comparisons before you confirm.</p>
        </div>
    </section>

    <section class="section-pad bg-ivory">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-lg-7">
                    <span class="section-eyebrow">Flight Booking Assistance</span>
                    <h2 class="fw-bold mb-3">Compare Routes Without Guesswork</h2>
                    <p>
                        Choosing the right flight is about more than the lowest headline fare. Baggage allowances, connection times, airport terminals, and cancellation or date-change rules can make a big difference—especially for family holidays or international connections.
                    </p>
                    <p>
                        Share your departure city, destination, preferred dates, and passenger count. Our team will check available domestic and international airline options and send you clear choices to review before confirming.
                    </p>
                    <div class="d-flex flex-wrap gap-2 mt-2">
                        <button
                            type="button"
                            class="btn btn-saffron btn-lg"
                            data-bs-toggle="modal"
                            data-bs-target="#enquiryModal"
                            data-service="Air Ticketing"
                        >
                            <i class="bi bi-airplane me-2" aria-hidden="true"></i>Request a Flight Quote
                        </button>
                        <a href="domestic-flight-tickets.php" class="btn btn-outline-navy btn-lg">Domestic Flights</a>
                        <a href="international-flight-tickets.php" class="btn btn-outline-navy btn-lg">International Flights</a>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="mts-card p-4 bg-white">
                        <h3 class="h5 fw-bold mb-3">What We Help Coordinate</h3>
                        <ul class="list-unstyled d-grid gap-3 mb-0">
                            <li class="d-flex gap-3">
                                <i class="bi bi-arrow-left-right text-saffron fs-5 flex-shrink-0" aria-hidden="true"></i>
                                <div>
                                    <strong>One-Way, Return &amp; Multi-City:</strong> Practical routing across domestic Indian sectors and international hubs.
                                </div>
                            </li>
                            <li class="d-flex gap-3">
                                <i class="bi bi-luggage text-saffron fs-5 flex-shrink-0" aria-hidden="true"></i>
                                <div>
                                    <strong>Baggage &amp; Fare Rules:</strong> Clear breakdown of cabin/check-in baggage limits and rescheduling terms.
                                </div>
                            </li>
                            <li class="d-flex gap-3">
                                <i class="bi bi-people text-saffron fs-5 flex-shrink-0" aria-hidden="true"></i>
                                <div>
                                    <strong>Family &amp; Group Travel:</strong> Coordinated seating and itinerary planning for multiple travellers.
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-pad bg-white border-top border-bottom">
        <div class="container">
            <div class="mb-4">
                <span class="section-eyebrow">Popular Sectors</span>
                <h2 class="fw-bold mb-1">Frequently Requested Flight Routes</h2>
                <p class="text-muted mb-0">Select any route below to prefill your flight quote enquiry.</p>
            </div>

            <div class="row g-4">
                <?php foreach ($flightRoutes as $item): ?>
                    <div class="col-md-6 col-lg-4">
                        <article class="mts-card h-100 p-4 d-flex flex-column">
                            <span class="badge bg-navy align-self-start mb-2"><?= htmlspecialchars($item['category'], ENT_QUOTES, 'UTF-8') ?></span>
                            <h3 class="h5 fw-bold mb-2"><?= htmlspecialchars($item['route'], ENT_QUOTES, 'UTF-8') ?></h3>
                            <p class="text-muted small mb-4 flex-grow-1"><?= htmlspecialchars($item['notes'], ENT_QUOTES, 'UTF-8') ?></p>
                            <button
                                type="button"
                                class="btn btn-outline-navy btn-sm align-self-start"
                                data-bs-toggle="modal"
                                data-bs-target="#enquiryModal"
                                data-service="Air Ticketing"
                                data-destination="<?= htmlspecialchars($item['route'], ENT_QUOTES, 'UTF-8') ?>"
                            >
                                Request a Flight Quote
                            </button>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section-pad bg-ivory-alt">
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
