<?php
ob_start();
require_once __DIR__ . '/includes/data.php';

$pageTitle = 'Tourist Visa Assistance | Mahadev Travel Services';
$metaDescription = 'Get tourist visa application guidance for Canada, Australia, USA, Singapore, Germany, UK, Brazil, Dubai, and Egypt from Mahadev Travel Services.';
$activeMenu = 'tourist-visa';
?>
<main id="main-content">
    <section class="page-banner">
        <div class="container">
            <nav class="breadcrumb-banner mb-2" aria-label="Breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Tourist Visa</li>
                </ol>
            </nav>
            <h1>Tourist Visa Assistance</h1>
            <p class="lead">Practical guidance on visa checklists, form preparation, and supporting travel documents for international trips.</p>
        </div>
    </section>

    <section class="section-pad bg-ivory">
        <div class="container">
            <div class="row g-4 align-items-start">
                <div class="col-lg-7">
                    <span class="section-eyebrow">Visa Support</span>
                    <h2 class="fw-bold mb-3">Organised Documentation Before You Apply</h2>
                    <p>
                        Every embassy and consulate follows specific rules for passport validity, financial records, photographs, and travel itineraries. Missing or inconsistent paperwork is one of the most common reasons for application delays.
                    </p>
                    <p>
                        Mahadev Travel Services helps travellers prepare complete, well-structured tourist visa files. Final visa decisions always rest with the respective embassy or consulate, and our role is to guide you through current requirements clearly and accurately.
                    </p>

                    <div class="mts-card p-4 mt-4">
                        <h3 class="h5 fw-bold mb-3">Commonly Requested Tourist Visa Documents</h3>
                        <ul class="list-unstyled d-grid gap-2 mb-0">
                            <li class="d-flex gap-2">
                                <i class="bi bi-check2-circle text-saffron mt-1" aria-hidden="true"></i>
                                <span>Valid passport (typically with at least 6 months validity beyond return date and blank pages)</span>
                            </li>
                            <li class="d-flex gap-2">
                                <i class="bi bi-check2-circle text-saffron mt-1" aria-hidden="true"></i>
                                <span>Recent passport-size photographs matching destination specifications</span>
                            </li>
                            <li class="d-flex gap-2">
                                <i class="bi bi-check2-circle text-saffron mt-1" aria-hidden="true"></i>
                                <span>Completed visa application form and signed cover letter explaining trip purpose</span>
                            </li>
                            <li class="d-flex gap-2">
                                <i class="bi bi-check2-circle text-saffron mt-1" aria-hidden="true"></i>
                                <span>Flight itinerary and hotel booking details (which we can also assist with)</span>
                            </li>
                            <li class="d-flex gap-2">
                                <i class="bi bi-check2-circle text-saffron mt-1" aria-hidden="true"></i>
                                <span>Recent bank statements, income tax returns, or employment / business proof</span>
                            </li>
                            <li class="d-flex gap-2">
                                <i class="bi bi-check2-circle text-saffron mt-1" aria-hidden="true"></i>
                                <span>Travel insurance where required by the destination country</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="mts-card p-4 bg-white">
                        <h3 class="h5 fw-bold mb-3 pb-2 border-bottom">Explore Tourist Visa</h3>
                        <div class="d-grid gap-2 mb-4">
                            <?php foreach ($touristVisaCountries as $country): ?>
                                <div class="visa-country-row">
                                    <div class="d-flex align-items-center gap-3">
                                        <img
                                            src="https://flagcdn.com/w80/<?= htmlspecialchars($country['flag_code'], ENT_QUOTES, 'UTF-8') ?>.png"
                                            alt="<?= htmlspecialchars($country['name'], ENT_QUOTES, 'UTF-8') ?> flag"
                                            class="visa-flag-img"
                                            loading="lazy"
                                        >
                                        <span class="fw-semibold text-navy"><?= htmlspecialchars($country['name'], ENT_QUOTES, 'UTF-8') ?></span>
                                    </div>
                                    <button
                                        type="button"
                                        class="btn btn-outline-navy btn-sm"
                                        data-bs-toggle="modal"
                                        data-bs-target="#enquiryModal"
                                        data-service="Tourist Visa Assistance"
                                        data-destination="<?= htmlspecialchars($country['name'], ENT_QUOTES, 'UTF-8') ?>"
                                    >
                                        Enquire
                                    </button>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <button
                            type="button"
                            class="btn btn-saffron w-100 mb-3"
                            data-bs-toggle="modal"
                            data-bs-target="#enquiryModal"
                            data-service="Tourist Visa Assistance"
                        >
                            <i class="bi bi-passport me-2" aria-hidden="true"></i>Enquire for Another Country
                        </button>
                        <p class="small text-muted mb-0">
                            <i class="bi bi-info-circle me-1 text-navy" aria-hidden="true"></i>
                            Note: Requirements vary by nationality and destination. We confirm applicable guidelines on enquiry.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-pad bg-ivory-alt">
        <div class="container">
            <div class="mb-4">
                <span class="section-eyebrow">Destination Guidance</span>
                <h2 class="fw-bold mb-1">Country-Wise Tourist Visa Assistance</h2>
                <p class="text-muted mb-0">Select any destination below to prefill your tourist visa enquiry.</p>
            </div>

            <div class="row g-4">
                <?php foreach ($touristVisaCountries as $country): ?>
                    <div class="col-md-6 col-lg-4">
                        <article class="mts-card h-100 p-4 d-flex flex-column">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <img
                                    src="https://flagcdn.com/w80/<?= htmlspecialchars($country['flag_code'], ENT_QUOTES, 'UTF-8') ?>.png"
                                    alt="<?= htmlspecialchars($country['name'], ENT_QUOTES, 'UTF-8') ?> flag"
                                    class="visa-flag-img"
                                    loading="lazy"
                                >
                                <div>
                                    <h3 class="h5 fw-bold mb-0"><?= htmlspecialchars($country['name'], ENT_QUOTES, 'UTF-8') ?></h3>
                                    <span class="small text-saffron fw-semibold"><?= htmlspecialchars($country['visa_type'], ENT_QUOTES, 'UTF-8') ?></span>
                                </div>
                            </div>
                            <p class="text-muted small mb-4 flex-grow-1"><?= htmlspecialchars($country['notes'], ENT_QUOTES, 'UTF-8') ?></p>
                            <button
                                type="button"
                                class="btn btn-outline-navy btn-sm align-self-start"
                                data-bs-toggle="modal"
                                data-bs-target="#enquiryModal"
                                data-service="Tourist Visa Assistance"
                                data-destination="<?= htmlspecialchars($country['name'], ENT_QUOTES, 'UTF-8') ?>"
                            >
                                Enquire for <?= htmlspecialchars($country['name'], ENT_QUOTES, 'UTF-8') ?>
                            </button>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>
<?php
$content = ob_get_clean();
require __DIR__ . '/layout.php';
?>
