<?php
ob_start();
require_once __DIR__ . '/includes/data.php';

$pageTitle = 'Hotel Booking Assistance | Mahadev Travel Services';
$metaDescription = 'Get curated domestic and international hotel booking options tailored to your budget, location, and family needs from Mahadev Travel Services.';
$activeMenu = 'hotel-booking';

$hotelDestinations = [
    ['city' => 'Dubai & Abu Dhabi', 'type' => 'International', 'notes' => 'City-centre business hotels, Marina stays, and family resorts near major attractions.'],
    ['city' => 'Thailand (Bangkok & Phuket)', 'type' => 'International', 'notes' => 'Beachfront resorts in Phuket and centrally located hotels in Bangkok.'],
    ['city' => 'Bali (Ubud & Seminyak)', 'type' => 'International', 'notes' => 'Private pool villas, Ubud retreats, and coastal resort stays.'],
    ['city' => 'Singapore & Malaysia', 'type' => 'International', 'notes' => 'Well-connected stays near MRT stations and family-friendly districts.'],
    ['city' => 'Kerala & Goa', 'type' => 'Domestic', 'notes' => 'Backwater houseboats, hill resorts in Munnar, and North/South Goa beach stays.'],
    ['city' => 'Himachal, Kashmir & Rajasthan', 'type' => 'Domestic', 'notes' => 'Mountain cottages, Srinagar houseboats, and heritage palace-style hotels.'],
];
?>
<main id="main-content">
    <section class="page-banner">
        <div class="container">
            <nav class="breadcrumb-banner mb-2" aria-label="Breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Hotel Booking</li>
                </ol>
            </nav>
            <h1>Hotel Booking Assistance</h1>
            <p class="lead">Curated stay options matched to your destination, neighbourhood preference, meal plan, and budget.</p>
        </div>
    </section>

    <section class="section-pad bg-ivory">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-lg-7">
                    <span class="section-eyebrow">Accommodation Planning</span>
                    <h2 class="fw-bold mb-3">Stays Selected for Location and Comfort</h2>
                    <p>
                        Whether you are travelling for a family vacation, a short business visit, or a multi-city tour, choosing the right neighbourhood and room category saves time and improves your entire trip.
                    </p>
                    <p>
                        Tell us your destination, check-in and check-out dates, room count, and preferred category. We shortlist suitable hotel options and confirm availability and rates personally before booking.
                    </p>
                    <button
                        type="button"
                        class="btn btn-saffron btn-lg mt-2"
                        data-bs-toggle="modal"
                        data-bs-target="#enquiryModal"
                        data-service="Hotel Booking Assistance"
                    >
                        <i class="bi bi-building me-2" aria-hidden="true"></i>Request Hotel Options
                    </button>
                </div>

                <div class="col-lg-5">
                    <div class="mts-card p-4 bg-white">
                        <h3 class="h5 fw-bold mb-3">Accommodation Categories We Assist With</h3>
                        <ul class="list-unstyled d-grid gap-3 mb-0">
                            <li class="d-flex gap-3">
                                <i class="bi bi-geo-alt-fill text-saffron fs-5 flex-shrink-0" aria-hidden="true"></i>
                                <div>
                                    <strong>City-Centre &amp; Transit Hotels:</strong> Convenient access to business hubs, metro stations, and airports.
                                </div>
                            </li>
                            <li class="d-flex gap-3">
                                <i class="bi bi-house-heart-fill text-saffron fs-5 flex-shrink-0" aria-hidden="true"></i>
                                <div>
                                    <strong>Family Resorts &amp; Leisure Stays:</strong> Comfortable rooms, breakfast/meal plans, and extra-bed coordination.
                                </div>
                            </li>
                            <li class="d-flex gap-3">
                                <i class="bi bi-calendar-check-fill text-saffron fs-5 flex-shrink-0" aria-hidden="true"></i>
                                <div>
                                    <strong>Visa-Ready Confirmations:</strong> Hotel booking coordination aligned with your travel itinerary.
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="rht-detail-card mt-5">
                <h2 class="rht-detail-card-title">
                    <i class="bi bi-house-heart" aria-hidden="true"></i>
                    <span>Accommodation Options</span>
                </h2>
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="rht-option-box">
                            <span class="rht-option-tier rht-tier-standard">Standard</span>
                            <p class="small text-muted mb-0">3-Star comfortable hotels &amp; well-connected city stays.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="rht-option-box">
                            <span class="rht-option-tier rht-tier-deluxe">Deluxe</span>
                            <p class="small text-muted mb-0">4-Star hotels &amp; resorts with spacious rooms and breakfast.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="rht-option-box">
                            <span class="rht-option-tier rht-tier-premium">Premium</span>
                            <p class="small text-muted mb-0">5-Star luxury hotels, private villas, or signature resort stays.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-pad bg-white border-top border-bottom">
        <div class="container">
            <div class="mb-4">
                <span class="section-eyebrow">Popular Stay Hubs</span>
                <h2 class="fw-bold mb-1">Destinations We Arrange Stays For</h2>
                <p class="text-muted mb-0">Choose a destination below to request tailored hotel options for your dates.</p>
            </div>

            <div class="row g-4">
                <?php foreach ($hotelDestinations as $stay): ?>
                    <div class="col-md-6 col-lg-4">
                        <article class="mts-card h-100 p-4 d-flex flex-column">
                            <span class="badge bg-navy align-self-start mb-2"><?= htmlspecialchars($stay['type'], ENT_QUOTES, 'UTF-8') ?></span>
                            <h3 class="h5 fw-bold mb-2"><?= htmlspecialchars($stay['city'], ENT_QUOTES, 'UTF-8') ?></h3>
                            <p class="text-muted small mb-4 flex-grow-1"><?= htmlspecialchars($stay['notes'], ENT_QUOTES, 'UTF-8') ?></p>
                            <button
                                type="button"
                                class="btn btn-outline-navy btn-sm align-self-start"
                                data-bs-toggle="modal"
                                data-bs-target="#enquiryModal"
                                data-service="Hotel Booking Assistance"
                                data-destination="<?= htmlspecialchars($stay['city'], ENT_QUOTES, 'UTF-8') ?>"
                            >
                                Request Hotel Options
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
                        <h2 class="h3 fw-bold mb-2">Looking for Hotel Recommendations?</h2>
                        <p class="mb-0 text-white-50">
                            Share your city, travel dates, and budget range—we will send curated stay options for you to review.
                        </p>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <button
                            type="button"
                            class="btn btn-saffron btn-lg"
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
    </section>
</main>
<?php
$content = ob_get_clean();
require __DIR__ . '/layout.php';
?>
