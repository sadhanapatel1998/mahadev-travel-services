<?php
ob_start();
require_once __DIR__ . '/includes/data.php';

$pageTitle = 'Hotel Booking Assistance | Mahadev Travel Services';
$metaDescription = 'Get curated domestic and international hotel booking options tailored to your budget, location, and family needs from Mahadev Travel Services.';
$activeMenu = 'hotel-booking';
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
