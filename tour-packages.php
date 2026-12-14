<?php
ob_start();
require_once __DIR__ . '/includes/data.php';

$pageTitle = 'Tour Packages | Mahadev Travel Services';
$metaDescription = 'Browse sample domestic and international tour packages from Mahadev Travel Services. Request a personalised quote for your preferred travel dates.';
$activeMenu = 'tour-packages';

$requestedCategory = isset($_GET['category']) ? trim((string)$_GET['category']) : 'All';
if (!in_array($requestedCategory, ['All', 'Domestic', 'International'], true)) {
    $requestedCategory = 'All';
}

$totalCount = count($tourPackages);
$domesticCount = count(array_filter($tourPackages, static fn($p) => ($p['category'] ?? '') === 'Domestic'));
$internationalCount = count(array_filter($tourPackages, static fn($p) => ($p['category'] ?? '') === 'International'));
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

            <div class="mts-pkg-toolbar p-3 p-lg-3 mb-4">
                <div class="d-flex flex-column flex-xl-row align-items-stretch align-items-xl-center justify-content-between gap-3">
                    <div class="d-flex flex-wrap gap-2" role="group" aria-label="Filter tour packages by category">
                        <button type="button" class="btn btn-sm <?= $requestedCategory === 'All' ? 'btn-navy' : 'btn-outline-navy' ?>" data-package-filter="All" aria-pressed="<?= $requestedCategory === 'All' ? 'true' : 'false' ?>">
                            All Packages (<?= $totalCount ?>)
                        </button>
                        <button type="button" class="btn btn-sm <?= $requestedCategory === 'International' ? 'btn-navy' : 'btn-outline-navy' ?>" data-package-filter="International" aria-pressed="<?= $requestedCategory === 'International' ? 'true' : 'false' ?>">
                            International (<?= $internationalCount ?>)
                        </button>
                        <button type="button" class="btn btn-sm <?= $requestedCategory === 'Domestic' ? 'btn-navy' : 'btn-outline-navy' ?>" data-package-filter="Domestic" aria-pressed="<?= $requestedCategory === 'Domestic' ? 'true' : 'false' ?>">
                            Domestic (<?= $domesticCount ?>)
                        </button>
                    </div>

                    <div class="d-flex flex-column flex-sm-row align-items-stretch align-items-sm-center gap-2 flex-xl-grow-1 justify-content-xl-end">
                        <div class="mts-pkg-search flex-grow-1">
                            <label for="packageSearchInput" class="visually-hidden">Search tour packages</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-saffron-hover" aria-hidden="true"></i></span>
                                <input
                                    type="search"
                                    id="packageSearchInput"
                                    class="form-control border-start-0"
                                    placeholder="Search destination (e.g., Dubai, Paris, Goa)..."
                                >
                            </div>
                        </div>

                        <button
                            type="button"
                            class="btn btn-saffron btn-sm flex-shrink-0"
                            data-bs-toggle="modal"
                            data-bs-target="#enquiryModal"
                            data-service="Domestic and International Tour Packages"
                        >
                            <i class="bi bi-chat-dots-fill" aria-hidden="true"></i>
                            <span>Request Custom Package</span>
                        </button>
                    </div>
                </div>
            </div>

            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4" id="packagesGrid">
                <?php foreach ($tourPackages as $pkg): ?>
                    <?php
                        $isHiddenInitial = ($requestedCategory !== 'All' && $pkg['category'] !== $requestedCategory);
                        $searchText = strtolower($pkg['name'] . ' ' . $pkg['destination'] . ' ' . $pkg['category']);
                        $isIntlPkg = ($pkg['category'] === 'International');
                    ?>
                    <div
                        class="col<?= $isHiddenInitial ? ' d-none' : '' ?>"
                        data-package-category="<?= htmlspecialchars($pkg['category'], ENT_QUOTES, 'UTF-8') ?>"
                        data-package-search="<?= htmlspecialchars($searchText, ENT_QUOTES, 'UTF-8') ?>"
                    >
                        <article class="pkg-showcase-card h-100 d-flex flex-column">
                            <div class="pkg-showcase-media">
                                <a href="tour-package.php?slug=<?= urlencode($pkg['slug']) ?>" class="d-block h-100">
                                    <img
                                        src="<?= htmlspecialchars($pkg['image'], ENT_QUOTES, 'UTF-8') ?>"
                                        alt="<?= htmlspecialchars($pkg['image_alt'], ENT_QUOTES, 'UTF-8') ?>"
                                        class="pkg-showcase-img"
                                        loading="lazy"
                                    >
                                </a>
                                <span class="pkg-cat-pill <?= $isIntlPkg ? 'pill-intl' : 'pill-dom' ?>">
                                    <i class="bi <?= $isIntlPkg ? 'bi-globe2' : 'bi-geo-alt-fill' ?> me-1" aria-hidden="true"></i>
                                    <?= htmlspecialchars($pkg['category'], ENT_QUOTES, 'UTF-8') ?>
                                </span>
                                <?php if (!empty($pkg['is_sample'])): ?>
                                    <span class="pkg-sample-pill">Sample Package</span>
                                <?php endif; ?>
                                <span class="pkg-duration-pill">
                                    <i class="bi bi-clock-fill text-saffron-light me-1" aria-hidden="true"></i>
                                    <?= htmlspecialchars($pkg['duration'], ENT_QUOTES, 'UTF-8') ?>
                                </span>
                            </div>

                            <div class="pkg-showcase-body d-flex flex-column flex-grow-1">
                                <div class="pkg-dest-kicker mb-1">
                                    <i class="bi bi-geo-alt-fill text-saffron-hover me-1" aria-hidden="true"></i>
                                    <span><?= htmlspecialchars($pkg['destination'], ENT_QUOTES, 'UTF-8') ?></span>
                                </div>
                                <h2 class="h5 fw-bold text-navy mb-2">
                                    <a href="tour-package.php?slug=<?= urlencode($pkg['slug']) ?>" class="text-decoration-none text-navy pkg-title-link">
                                        <?= htmlspecialchars($pkg['name'], ENT_QUOTES, 'UTF-8') ?>
                                    </a>
                                </h2>
                                <p class="text-muted small mb-4 flex-grow-1 pkg-card-summary">
                                    <?= htmlspecialchars($pkg['summary'], ENT_QUOTES, 'UTF-8') ?>
                                </p>
                                <div class="pkg-showcase-footer d-flex flex-wrap justify-content-between align-items-center gap-2 pt-3">
                                    <button
                                        type="button"
                                        class="btn btn-link p-0 text-decoration-none fw-bold text-navy small"
                                        data-bs-toggle="modal"
                                        data-bs-target="#enquiryModal"
                                        data-service="Domestic and International Tour Packages"
                                        data-destination="<?= htmlspecialchars($pkg['name'], ENT_QUOTES, 'UTF-8') ?>"
                                    >
                                        <i class="bi bi-tag-fill text-saffron-hover me-1" aria-hidden="true"></i><?= htmlspecialchars($pkg['price_label'] ?: 'Request a Quote', ENT_QUOTES, 'UTF-8') ?>
                                    </button>
                                    <a href="tour-package.php?slug=<?= urlencode($pkg['slug']) ?>" class="btn btn-saffron btn-sm">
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
$content = ob_get_clean();
require __DIR__ . '/layout.php';
?>
