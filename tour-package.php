<?php
ob_start();
require_once __DIR__ . '/includes/data.php';

$activeMenu = 'tour-packages';
$slug = isset($_GET['slug']) ? trim((string) $_GET['slug']) : '';

$selectedPackage = null;
if ($slug !== '') {
    foreach ($tourPackages as $pkg) {
        if ($pkg['slug'] === $slug) {
            $selectedPackage = $pkg;
            break;
        }
    }
}

if ($selectedPackage === null) {
    http_response_code(404);
    $pageTitle = 'Package Not Found | Mahadev Travel Services';
    $metaDescription = 'The requested tour package could not be found. Browse all available sample tour packages from Mahadev Travel Services.';
    $metaRobots = 'noindex, nofollow';
    ?>
    <main id="main-content">
        <section class="page-banner">
            <div class="container">
                <nav class="breadcrumb-banner mb-2" aria-label="Breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                        <li class="breadcrumb-item"><a href="tour-packages.php">Tour Packages</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Not Found</li>
                    </ol>
                </nav>
                <h1>Tour Package Not Found</h1>
            </div>
        </section>

        <section class="section-pad bg-ivory">
            <div class="container">
                <div class="mts-card p-4 p-md-5 text-center mx-auto" style="max-width: 42rem;">
                    <div class="service-icon-box mx-auto mb-3" aria-hidden="true">
                        <i class="bi bi-compass"></i>
                    </div>
                    <h2 class="h3 fw-bold mb-2">Sorry, This Package Link Is Unavailable</h2>
                    <p class="text-muted mb-4">
                        The package slug may be missing or outdated. You can browse our current sample tour packages or send
                        us a custom enquiry for any destination.
                    </p>
                    <div class="d-flex flex-wrap justify-content-center gap-2">
                        <a href="tour-packages.php" class="btn btn-navy">Browse Tour Packages</a>
                        <button type="button" class="btn btn-saffron" data-bs-toggle="modal" data-bs-target="#enquiryModal"
                            data-service="Domestic and International Tour Packages">
                            Request Custom Itinerary
                        </button>
                        <a href="index.php" class="btn btn-outline-navy">Back to Home</a>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <?php
} else {
    $pageTitle = $selectedPackage['name'] . ' | Mahadev Travel Services';
    $metaDescription = $selectedPackage['summary'];
    $metaKeywords = $selectedPackage['name'] . ', ' . $selectedPackage['destination'] . ', ' . $selectedPackage['category'] . ' Tour Package, Mahadev Travel Services';
    $ogImage = $selectedPackage['image'];
    $prefillDestination = $selectedPackage['name'] . ' (' . $selectedPackage['destination'] . ')';
    ?>
    <main id="main-content">
        <section class="page-banner">
            <div class="container">
                <nav class="breadcrumb-banner mb-2" aria-label="Breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                        <li class="breadcrumb-item"><a href="tour-packages.php">Tour Packages</a></li>
                        <li class="breadcrumb-item active" aria-current="page">
                            <?= htmlspecialchars($selectedPackage['name'], ENT_QUOTES, 'UTF-8') ?></li>
                    </ol>
                </nav>
                <h1><?= htmlspecialchars($selectedPackage['name'], ENT_QUOTES, 'UTF-8') ?></h1>
            </div>
        </section>

        <section class="section-pad bg-ivory">
            <div class="container">
                <div class="row g-4">
                    <div class="col-lg-8">
                        <img src="<?= htmlspecialchars($selectedPackage['image'], ENT_QUOTES, 'UTF-8') ?>"
                            alt="<?= htmlspecialchars($selectedPackage['image_alt'], ENT_QUOTES, 'UTF-8') ?>"
                            class="package-detail-hero-img shadow-sm mb-4">

                        <?php if (!empty($selectedPackage['is_sample'])): ?>
                            <div class="alert alert-info d-flex align-items-start gap-2 mb-4" role="note">
                                <i class="bi bi-info-circle-fill flex-shrink-0 mt-1" aria-hidden="true"></i>
                                <div>
                                    <strong>Sample Itinerary:</strong> This is a sample tour outline. Dates, hotel categories,
                                    sightseeing pace, and inclusions can be tailored to your requirements.
                                </div>
                            </div>
                        <?php endif; ?>

                        <div class="mts-card p-4 mb-4">
                            <h2 class="h4 fw-bold mb-2">Overview</h2>
                            <p class="mb-0"><?= htmlspecialchars($selectedPackage['summary'], ENT_QUOTES, 'UTF-8') ?></p>
                        </div>

                        <div class="mts-card p-4 mb-4">
                            <h2 class="h4 fw-bold mb-4">Day-Wise Sample Itinerary</h2>
                            <div>
                                <?php foreach ($selectedPackage['itinerary'] as $dayItem): ?>
                                    <div class="itinerary-step">
                                        <span
                                            class="badge bg-navy mb-1"><?= htmlspecialchars($dayItem['day'], ENT_QUOTES, 'UTF-8') ?></span>
                                        <h3 class="h6 fw-bold mb-1">
                                            <?= htmlspecialchars($dayItem['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                                        <p class="text-muted small mb-0">
                                            <?= htmlspecialchars($dayItem['description'], ENT_QUOTES, 'UTF-8') ?></p>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div class="row g-4">
                            <div class="col-md-6 col-lg-12 col-xl-6">
                                <div class="pkg-info-card pkg-inc-card h-100">
                                    <div
                                        class="pkg-info-header d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="pkg-info-icon pkg-icon-inc" aria-hidden="true">
                                                <i class="bi bi-check2-circle"></i>
                                            </span>
                                            <h2 class="h5 fw-bold text-navy mb-0">Sample Inclusions</h2>
                                        </div>
                                        <span class="pkg-info-tag tag-inc">Included</span>
                                    </div>
                                    <ul class="list-unstyled pkg-info-list mb-0 small">
                                        <?php foreach ($selectedPackage['inclusions'] as $inc): ?>
                                            <li>
                                                <i class="bi bi-check-circle-fill text-success flex-shrink-0 mt-1"
                                                    aria-hidden="true"></i>
                                                <span><?= htmlspecialchars($inc, ENT_QUOTES, 'UTF-8') ?></span>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-12 col-xl-6">
                                <div class="pkg-info-card pkg-exc-card h-100">
                                    <div
                                        class="pkg-info-header d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="pkg-info-icon pkg-icon-exc" aria-hidden="true">
                                                <i class="bi bi-dash-circle"></i>
                                            </span>
                                            <h2 class="h5 fw-bold text-navy mb-0">Typically Excluded</h2>
                                        </div>
                                        <span class="pkg-info-tag tag-exc">Not Included</span>
                                    </div>
                                    <ul class="list-unstyled pkg-info-list mb-0 small">
                                        <?php foreach ($selectedPackage['exclusions'] as $exc): ?>
                                            <li>
                                                <i class="bi bi-dash-circle-fill text-warning flex-shrink-0 mt-1"
                                                    aria-hidden="true"></i>
                                                <span><?= htmlspecialchars($exc, ENT_QUOTES, 'UTF-8') ?></span>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="pkg-accom-card mt-4">
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="pkg-info-icon pkg-icon-accom" aria-hidden="true">
                                        <i class="bi bi-house-heart-fill"></i>
                                    </span>
                                    <div>
                                        <h2 class="h5 fw-bold text-navy mb-0">Accommodation Options</h2>
                                        <span class="small text-muted">Available hotel categories for this itinerary</span>
                                    </div>
                                </div>
                                <span class="pkg-info-tag tag-accom">Customisable Stays</span>
                            </div>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <div class="pkg-tier-box tier-standard h-100">
                                        <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                                            <span class="pkg-tier-badge">Standard</span>
                                            <span class="pkg-tier-stars" aria-label="3 Star">
                                                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                                    class="bi bi-star-fill"></i>
                                            </span>
                                        </div>
                                        <p class="small text-muted mb-0">3-Star comfortable hotels &amp; well-connected city
                                            stays.</p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="pkg-tier-box tier-deluxe h-100">
                                        <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                                            <span class="pkg-tier-badge">Deluxe</span>
                                            <span class="pkg-tier-stars" aria-label="4 Star">
                                                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                                    class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                                            </span>
                                        </div>
                                        <p class="small text-muted mb-0">4-Star hotels &amp; resorts with spacious rooms and
                                            breakfast.</p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="pkg-tier-box tier-premium h-100">
                                        <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                                            <span class="pkg-tier-badge">Premium</span>
                                            <span class="pkg-tier-stars" aria-label="5 Star">
                                                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                                    class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                                    class="bi bi-star-fill"></i>
                                            </span>
                                        </div>
                                        <p class="small text-muted mb-0">5-Star luxury hotels, private villas, or signature
                                            resort stays.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <aside class="mts-card p-4 sticky-top" style="top: 6rem;">
                            <span class="section-eyebrow">Package Summary</span>
                            <h2 class="h4 fw-bold mb-3">
                                <?= htmlspecialchars($selectedPackage['name'], ENT_QUOTES, 'UTF-8') ?></h2>

                            <dl class="row small mb-4">
                                <dt class="col-5 text-muted">Destination</dt>
                                <dd class="col-7 fw-semibold">
                                    <?= htmlspecialchars($selectedPackage['destination'], ENT_QUOTES, 'UTF-8') ?></dd>

                                <dt class="col-5 text-muted">Duration</dt>
                                <dd class="col-7 fw-semibold">
                                    <?= htmlspecialchars($selectedPackage['duration'], ENT_QUOTES, 'UTF-8') ?></dd>

                                <dt class="col-5 text-muted">Category</dt>
                                <dd class="col-7 fw-semibold">
                                    <?= htmlspecialchars($selectedPackage['category'], ENT_QUOTES, 'UTF-8') ?></dd>

                                <dt class="col-5 text-muted">Pricing</dt>
                                <dd class="col-7 fw-bold text-saffron">
                                    <?= htmlspecialchars($selectedPackage['price_label'] ?: 'Request a Quote', ENT_QUOTES, 'UTF-8') ?>
                                </dd>
                            </dl>

                            <button type="button" class="btn btn-saffron w-100 mb-3" data-bs-toggle="modal"
                                data-bs-target="#enquiryModal" data-service="Domestic and International Tour Packages"
                                data-destination="<?= htmlspecialchars($prefillDestination, ENT_QUOTES, 'UTF-8') ?>">
                                Enquire About This Package
                            </button>

                            <a href="tour-packages.php" class="btn btn-outline-navy w-100">
                                <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Back to All Packages
                            </a>
                        </aside>
                    </div>
                </div>
            </div>
        </section>

        <section class="section-pad bg-white" aria-labelledby="related-packages-heading" data-slider-wrapper>
            <div class="container">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <span class="section-eyebrow">More Sample Itineraries</span>
                        <h2 id="related-packages-heading" class="h3 fw-bold mb-0">Explore Other Tour Packages</h2>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <button type="button" class="btn btn-outline-navy btn-sm btn-slider-circle" data-slider-prev
                            aria-label="Previous packages">
                            <i class="bi bi-chevron-left" aria-hidden="true"></i>
                        </button>
                        <button type="button" class="btn btn-outline-navy btn-sm btn-slider-circle" data-slider-next
                            aria-label="Next packages">
                            <i class="bi bi-chevron-right" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>

                <div class="mts-slider-track">
                    <?php foreach ($tourPackages as $otherPkg): ?>
                        <?php
                        if ($otherPkg['slug'] === $selectedPackage['slug']) {
                            continue;
                        }
                        $isIntlOther = (($otherPkg['category'] ?? '') === 'International');
                        ?>
                        <div class="mts-slider-slide">
                            <article class="pkg-showcase-card h-100 d-flex flex-column">
                                <div class="pkg-showcase-media">
                                    <a href="tour-package.php?slug=<?= urlencode($otherPkg['slug']) ?>" class="d-block h-100">
                                        <img src="<?= htmlspecialchars($otherPkg['image'], ENT_QUOTES, 'UTF-8') ?>"
                                            alt="<?= htmlspecialchars($otherPkg['image_alt'], ENT_QUOTES, 'UTF-8') ?>"
                                            class="pkg-showcase-img" loading="lazy">
                                    </a>
                                    <span class="pkg-cat-pill <?= $isIntlOther ? 'pill-intl' : 'pill-dom' ?>">
                                        <i class="bi <?= $isIntlOther ? 'bi-globe2' : 'bi-geo-alt-fill' ?> me-1"
                                            aria-hidden="true"></i>
                                        <?= htmlspecialchars($otherPkg['category'], ENT_QUOTES, 'UTF-8') ?>
                                    </span>
                                    <?php if (!empty($otherPkg['is_sample'])): ?>
                                        <span class="pkg-sample-pill">Sample Package</span>
                                    <?php endif; ?>
                                    <span class="pkg-duration-pill">
                                        <i class="bi bi-clock-fill text-saffron-light me-1" aria-hidden="true"></i>
                                        <?= htmlspecialchars($otherPkg['duration'], ENT_QUOTES, 'UTF-8') ?>
                                    </span>
                                </div>

                                <div class="pkg-showcase-body d-flex flex-column flex-grow-1">
                                    <div class="pkg-dest-kicker mb-1">
                                        <i class="bi bi-geo-alt-fill text-saffron-hover me-1" aria-hidden="true"></i>
                                        <span><?= htmlspecialchars($otherPkg['destination'], ENT_QUOTES, 'UTF-8') ?></span>
                                    </div>
                                    <h3 class="h5 fw-bold text-navy mb-2">
                                        <a href="tour-package.php?slug=<?= urlencode($otherPkg['slug']) ?>"
                                            class="text-decoration-none text-navy pkg-title-link">
                                            <?= htmlspecialchars($otherPkg['name'], ENT_QUOTES, 'UTF-8') ?>
                                        </a>
                                    </h3>
                                    <p class="text-muted small mb-4 flex-grow-1 pkg-card-summary">
                                        <?= htmlspecialchars($otherPkg['summary'], ENT_QUOTES, 'UTF-8') ?>
                                    </p>
                                    <div
                                        class="pkg-showcase-footer d-flex flex-wrap justify-content-between align-items-center gap-2 pt-3">
                                        <button type="button"
                                            class="btn btn-link p-0 text-decoration-none fw-bold text-navy small"
                                            data-bs-toggle="modal" data-bs-target="#enquiryModal"
                                            data-service="Domestic and International Tour Packages"
                                            data-destination="<?= htmlspecialchars($otherPkg['name'], ENT_QUOTES, 'UTF-8') ?>">
                                            <i class="bi bi-tag-fill text-saffron-hover me-1"
                                                aria-hidden="true"></i><?= htmlspecialchars($otherPkg['price_label'] ?: 'Request a Quote', ENT_QUOTES, 'UTF-8') ?>
                                        </button>
                                        <a href="tour-package.php?slug=<?= urlencode($otherPkg['slug']) ?>"
                                            class="btn btn-saffron btn-sm">
                                            <span>View Details</span>
                                            <i class="bi bi-arrow-right" aria-hidden="true"></i>
                                        </a>
                                    </div>
                                </div>
                            </article>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    </main>
    <?php
}

$content = ob_get_clean();
require __DIR__ . '/layout.php';
?>