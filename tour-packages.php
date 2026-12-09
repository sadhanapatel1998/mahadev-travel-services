<?php
ob_start();
require_once __DIR__ . '/includes/data.php';

$pageTitle = 'Tour Packages | Mahadev Travel Services';
$metaDescription = 'Browse sample domestic and international tour packages from Mahadev Travel Services. Request a personalised quote for your preferred travel dates.';
$activeMenu = 'tour-packages';
?>
<main id="main-content">
    <section class="page-banner">
        <div class="container">
            <nav class="breadcrumb-banner mb-2" aria-label="Breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Tour Packages</li>
                </ol>
            </nav>
            <h1>Domestic &amp; International Tour Packages</h1>
            <p class="lead">Explore sample holiday itineraries. Every package can be customised for your travel dates, group size, and hotel preference.</p>
        </div>
    </section>

    <section class="section-pad bg-ivory">
        <div class="container">
            <div class="alert alert-info d-flex align-items-start gap-2 mb-4" role="note">
                <i class="bi bi-info-circle-fill flex-shrink-0 mt-1" aria-hidden="true"></i>
                <div>
                    <strong>Sample Packages:</strong> The itineraries below are sample packages for planning reference. Availability, hotel categories, and final pricing are confirmed manually on enquiry.
                </div>
            </div>

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div class="btn-group" role="group" aria-label="Filter tour packages by category">
                    <button type="button" class="btn btn-navy" data-package-filter="All" aria-pressed="true">All Packages</button>
                    <button type="button" class="btn btn-outline-navy" data-package-filter="Domestic" aria-pressed="false">Domestic</button>
                    <button type="button" class="btn btn-outline-navy" data-package-filter="International" aria-pressed="false">International</button>
                </div>

                <button
                    type="button"
                    class="btn btn-saffron"
                    data-bs-toggle="modal"
                    data-bs-target="#enquiryModal"
                    data-service="Domestic and International Tour Packages"
                >
                    <i class="bi bi-chat-dots-fill me-1" aria-hidden="true"></i>Request Custom Package
                </button>
            </div>

            <div class="row g-4">
                <?php foreach ($tourPackages as $pkg): ?>
                    <div class="col-md-6 col-lg-4" data-package-category="<?= htmlspecialchars($pkg['category'], ENT_QUOTES, 'UTF-8') ?>">
                        <article class="mts-card h-100 d-flex flex-column">
                            <div class="package-card-media">
                                <img
                                    src="<?= htmlspecialchars($pkg['image'], ENT_QUOTES, 'UTF-8') ?>"
                                    alt="<?= htmlspecialchars($pkg['image_alt'], ENT_QUOTES, 'UTF-8') ?>"
                                    loading="lazy"
                                >
                                <span class="package-badge-top"><?= htmlspecialchars($pkg['category'], ENT_QUOTES, 'UTF-8') ?></span>
                                <?php if (!empty($pkg['is_sample'])): ?>
                                    <span class="package-sample-badge">Sample Package</span>
                                <?php endif; ?>
                            </div>
                            <div class="p-4 d-flex flex-column flex-grow-1">
                                <div class="small text-muted mb-1">
                                    <i class="bi bi-clock me-1 text-saffron" aria-hidden="true"></i><?= htmlspecialchars($pkg['duration'], ENT_QUOTES, 'UTF-8') ?>
                                    &bull;
                                    <i class="bi bi-geo-alt ms-1 me-1 text-saffron" aria-hidden="true"></i><?= htmlspecialchars($pkg['destination'], ENT_QUOTES, 'UTF-8') ?>
                                </div>
                                <h2 class="h5 fw-bold mb-2">
                                    <?= htmlspecialchars($pkg['name'], ENT_QUOTES, 'UTF-8') ?>
                                </h2>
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
        </div>
    </section>
</main>
<?php
$content = ob_get_clean();
require __DIR__ . '/layout.php';
?>
