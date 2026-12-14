<?php
$siteName = $businessInfo['name'] ?? 'Mahadev Travel Services';
$siteUrl = rtrim((string)($businessInfo['site_url'] ?? 'https://mahadevtravelservices.com'), '/');
$resolvedTitle = $pageTitle ?? $siteName;
$resolvedDescription = $metaDescription ?? ($businessInfo['tagline'] ?? '');
$currentMenu = $activeMenu ?? '';

$defaultKeywordsByMenu = [
    'home' => 'Mahadev Travel Services, travel agency Delhi, tourist visa assistance, air ticketing, hotel booking, tour packages, passport assistance',
    'about' => 'About Mahadev Travel Services, trusted travel agency, personal travel planning, visa and tour experts',
    'tourist-visa' => 'tourist visa assistance, visa checklist guidance, international tourist visa, Dubai visa, Schengen visa, UK visa, USA visa',
    'air-ticketing' => 'domestic air ticketing, international flight tickets, flight quote assistance, baggage clarity, flight booking India',
    'hotel-booking' => 'hotel booking assistance, domestic hotels, international resorts, family hotel stays, Mahadev Travel Services',
    'tour-packages' => 'domestic tour packages, international tour packages, Dubai tour, Thailand tour, Bali tour, Kerala package, Himachal tour',
    'passport-assistance' => 'passport assistance, fresh passport application, passport renewal, Passport Seva Kendra checklist, re-issue passport',
    'contact' => 'contact Mahadev Travel Services, travel enquiry, WhatsApp travel quote, Delhi travel agency office',
];
$resolvedKeywords = $metaKeywords ?? ($defaultKeywordsByMenu[$currentMenu] ?? 'Mahadev Travel Services, tourist visa, air ticketing, hotel booking, tour packages, passport assistance');
$resolvedRobots = $metaRobots ?? 'index, follow';

if (isset($canonicalUrl) && is_string($canonicalUrl) && $canonicalUrl !== '') {
    $resolvedCanonical = $canonicalUrl;
} else {
    $scriptFile = basename((string)($_SERVER['SCRIPT_NAME'] ?? 'index.php'));
    if ($scriptFile === 'index.php') {
        $resolvedCanonical = $siteUrl . '/';
    } else {
        $resolvedCanonical = $siteUrl . '/' . $scriptFile;
        $queryParts = [];
        if ($scriptFile === 'tour-package.php' && !empty($_GET['slug'])) {
            $queryParts['slug'] = (string)$_GET['slug'];
        } elseif ($scriptFile === 'tour-packages.php' && !empty($_GET['category']) && in_array($_GET['category'], ['International', 'Domestic'], true)) {
            $queryParts['category'] = (string)$_GET['category'];
        }
        if ($queryParts !== []) {
            $resolvedCanonical .= '?' . http_build_query($queryParts);
        }
    }
}

$resolvedOgImage = $ogImage ?? ($siteUrl . '/assets/image/logo/mahadev-logo.png');
if (strpos($resolvedOgImage, 'http') !== 0) {
    $resolvedOgImage = $siteUrl . '/' . ltrim($resolvedOgImage, '/');
}

$phone = trim((string)($businessInfo['phone'] ?? ''));
$whatsappRaw = trim((string)($businessInfo['whatsapp'] ?? ''));
$whatsappDigits = preg_replace('/\D+/', '', $whatsappRaw);
$email = trim((string)($businessInfo['email'] ?? ''));
$officeHours = trim((string)($businessInfo['office_hours'] ?? ''));
$facebookUrl = trim((string)($businessInfo['facebook'] ?? ''));
$instagramUrl = trim((string)($businessInfo['instagram'] ?? ''));
$hasLogoFile = file_exists(__DIR__ . '/../assets/image/logo/mahadev-logo.png');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($resolvedTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <meta name="description" content="<?= htmlspecialchars($resolvedDescription, ENT_QUOTES, 'UTF-8') ?>">
    <meta name="keywords" content="<?= htmlspecialchars($resolvedKeywords, ENT_QUOTES, 'UTF-8') ?>">
    <meta name="robots" content="<?= htmlspecialchars($resolvedRobots, ENT_QUOTES, 'UTF-8') ?>">
    <meta name="author" content="<?= htmlspecialchars($siteName, ENT_QUOTES, 'UTF-8') ?>">
    <meta name="publisher" content="<?= htmlspecialchars($siteName, ENT_QUOTES, 'UTF-8') ?>">
    <link rel="canonical" href="<?= htmlspecialchars($resolvedCanonical, ENT_QUOTES, 'UTF-8') ?>">

    <!-- Open Graph / Social Meta -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?= htmlspecialchars($siteName, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:title" content="<?= htmlspecialchars($resolvedTitle, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:description" content="<?= htmlspecialchars($resolvedDescription, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:url" content="<?= htmlspecialchars($resolvedCanonical, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:image" content="<?= htmlspecialchars($resolvedOgImage, ENT_QUOTES, 'UTF-8') ?>">

    <!-- Twitter Card Meta -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= htmlspecialchars($resolvedTitle, ENT_QUOTES, 'UTF-8') ?>">
    <meta name="twitter:description" content="<?= htmlspecialchars($resolvedDescription, ENT_QUOTES, 'UTF-8') ?>">
    <meta name="twitter:image" content="<?= htmlspecialchars($resolvedOgImage, ENT_QUOTES, 'UTF-8') ?>">

    <!-- Standard Favicon -->
    <link rel="icon" type="image/x-icon" href="assets/favicon/favicon.ico">
    <link rel="icon" type="image/png" sizes="16x16" href="assets/favicon/favicon-16x16.png">
    <link rel="icon" type="image/png" sizes="32x32" href="assets/favicon/favicon-32x32.png">
    <link rel="apple-touch-icon" sizes="180x180" href="assets/favicon/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="192x192" href="assets/favicon/android-chrome-192x192.png">
    <link rel="icon" type="image/png" sizes="512x512" href="assets/favicon/android-chrome-512x512.png">
    <link rel="manifest" href="assets/favicon/site.webmanifest">

    <!-- Structured Data (TravelAgency) -->
    <?php
    $schemaData = [
        '@context' => 'https://schema.org',
        '@type' => 'TravelAgency',
        'name' => $siteName,
        'url' => $siteUrl . '/',
        'logo' => $siteUrl . '/assets/image/logo/mahadev-logo.png',
        'description' => $businessInfo['description'] ?? $resolvedDescription,
    ];
    if ($phone !== '') {
        $schemaData['telephone'] = $phone;
    }
    if ($email !== '') {
        $schemaData['email'] = $email;
    }
    if (!empty($businessInfo['address'])) {
        $schemaData['address'] = [
            '@type' => 'PostalAddress',
            'streetAddress' => $businessInfo['address'],
        ];
    }
    $sameAsLinks = array_values(array_filter([$facebookUrl, $instagramUrl]));
    if ($sameAsLinks !== []) {
        $schemaData['sameAs'] = $sameAsLinks;
    }
    ?>
    <script type="application/ld+json">
    <?= json_encode($schemaData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>
    </script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet"
        crossorigin="anonymous">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <a class="skip-link" href="#main-content">Skip to main content</a>

    <div class="site-header-top">
        <!-- Top Bar: Split Curved Midnight-Navy Logo Block + Warm Cream Contact Area -->
        <div class="header-top-bar header-split-bar">
            <div class="header-navy-curve" aria-hidden="true">
                <svg class="header-wave-svg" viewBox="0 0 120 100" preserveAspectRatio="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path d="M0,0 L120,0 C55,0 65,90 15,100 L0,100 Z" fill="#071832" />
                </svg>
            </div>

            <div class="container position-relative z-2">
                <div class="row align-items-center g-2 g-lg-3">
                    <div class="col-12 col-xl-3 d-none d-xl-flex align-items-center justify-content-start">
                        <a class="navbar-brand d-flex align-items-center gap-2 text-decoration-none py-1"
                            href="index.php">
                            <?php if ($hasLogoFile): ?>
                            <img src="assets/image/logo/mahadev-logo.png"
                                alt="<?= htmlspecialchars($siteName, ENT_QUOTES, 'UTF-8') ?> logo"
                                class="header-logo-img">
                            <?php else: ?>
                            <span class="brand-mark" aria-hidden="true">
                                <svg viewBox="0 0 64 64" width="34" height="34" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="32" cy="36" r="15" stroke="#e5c158" stroke-width="2.2" />
                                    <ellipse cx="32" cy="36" rx="7" ry="15" stroke="#e5c158" stroke-width="1.6" />
                                    <line x1="17" y1="36" x2="47" y2="36" stroke="#e5c158" stroke-width="1.6" />
                                    <path d="M16 19C14 31 16 53 32 54C48 53 50 31 48 19" stroke="#c99b3b"
                                        stroke-width="3" stroke-linecap="round" />
                                    <path d="M32 6L35 16L43 20L35 21L34 27L32 25L30 27L29 21L21 20L29 16L32 6Z"
                                        fill="#e5c158" />
                                </svg>
                            </span>
                            <?php endif; ?>
                        </a>

                        <!-- Delicate dotted flight path & airplane visible on desktop -->
                        <svg class="header-flight-trail d-none" viewBox="0 0 150 56" width="140" height="52" fill="none"
                            aria-hidden="true" xmlns="http://www.w3.org/2000/svg">
                            <path d="M6 46 C42 26, 86 42, 130 16" stroke="#c99b3b" stroke-width="1.4"
                                stroke-dasharray="3 4" stroke-linecap="round" opacity="0.85" />
                            <g transform="translate(132, 13) rotate(-22)">
                                <path d="M0 -3 L10 0 L0 3 L2 0 Z" fill="#c99b3b" />
                                <path d="M3 -7 L6 0 L3 7 L4.5 0 Z" fill="#c99b3b" />
                            </g>
                        </svg>
                    </div>

                    <div class="col-12 col-xl-9">
                        <div
                            class="header-contact-group d-flex flex-wrap flex-xl-nowrap align-items-center justify-content-center justify-content-xl-end gap-2 gap-xl-2 gap-xxl-3">
                            <?php if ($phone !== ''): ?>
                            <a href="tel:<?= htmlspecialchars(preg_replace('/\s+/', '', $phone), ENT_QUOTES, 'UTF-8') ?>"
                                class="header-contact-pill text-decoration-none">
                                <span class="header-contact-icon-color icon-call" aria-hidden="true">
                                    <i class="bi bi-telephone-fill"></i>
                                </span>
                                <span class="header-contact-text">
                                    <span class="header-contact-label text-call">Call Us</span>
                                    <span
                                        class="header-contact-value"><?= htmlspecialchars($phone, ENT_QUOTES, 'UTF-8') ?></span>
                                </span>
                            </a>
                            <?php endif; ?>

                            <?php if ($whatsappDigits !== ''): ?>
                            <a href="https://wa.me/<?= htmlspecialchars($whatsappDigits, ENT_QUOTES, 'UTF-8') ?>"
                                target="_blank" rel="noopener noreferrer"
                                class="header-contact-pill text-decoration-none">
                                <span class="header-contact-icon-color icon-whatsapp" aria-hidden="true">
                                    <i class="bi bi-whatsapp"></i>
                                </span>
                                <span class="header-contact-text">
                                    <span class="header-contact-label text-whatsapp">WhatsApp</span>
                                    <span
                                        class="header-contact-value"><?= htmlspecialchars($whatsappRaw, ENT_QUOTES, 'UTF-8') ?></span>
                                </span>
                            </a>
                            <?php endif; ?>

                            <?php if ($officeHours !== ''): ?>
                            <div class="header-contact-pill d-none d-md-flex">
                                <span class="header-contact-icon-color icon-hours" aria-hidden="true">
                                    <i class="bi bi-clock-fill"></i>
                                </span>
                                <span class="header-contact-text">
                                    <span class="header-contact-label text-hours">Office Hours</span>
                                    <span
                                        class="header-contact-value"><?= htmlspecialchars($officeHours, ENT_QUOTES, 'UTF-8') ?></span>
                                </span>
                            </div>
                            <?php endif; ?>

                            <?php if ($phone === '' && $whatsappDigits === '' && $email === ''): ?>
                            <a href="contact.php" class="header-contact-pill text-decoration-none d-none d-md-flex">
                                <span class="header-contact-icon-color icon-call" aria-hidden="true">
                                    <i class="bi bi-headset"></i>
                                </span>
                                <span class="header-contact-text">
                                    <span class="header-contact-label">Travel Desk</span>
                                    <span class="header-contact-value">Enquire Online</span>
                                </span>
                            </a>
                            <?php endif; ?>

                            <?php if ($facebookUrl !== '' || $instagramUrl !== ''): ?>
                            <div class="mts-social-links header-social-links d-flex align-items-center gap-2"
                                aria-label="Social Media">
                                <?php if ($facebookUrl !== ''): ?>
                                <a href="<?= htmlspecialchars($facebookUrl, ENT_QUOTES, 'UTF-8') ?>" target="_blank"
                                    rel="noopener noreferrer" class="mts-social-btn mts-social-fb"
                                    aria-label="Follow <?= htmlspecialchars($siteName, ENT_QUOTES, 'UTF-8') ?> on Facebook"
                                    title="Facebook">
                                    <i class="bi bi-facebook" aria-hidden="true"></i>
                                </a>
                                <?php endif; ?>
                                <?php if ($instagramUrl !== ''): ?>
                                <a href="<?= htmlspecialchars($instagramUrl, ENT_QUOTES, 'UTF-8') ?>" target="_blank"
                                    rel="noopener noreferrer" class="mts-social-btn mts-social-ig"
                                    aria-label="Follow <?= htmlspecialchars($siteName, ENT_QUOTES, 'UTF-8') ?> on Instagram"
                                    title="Instagram">
                                    <i class="bi bi-instagram" aria-hidden="true"></i>
                                </a>
                                <?php endif; ?>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <header class="site-header sticky-top">
        <!-- Bottom Bar: Navigation Links & Get a Quote CTA -->
        <nav class="navbar navbar-expand-xl navbar-dark header-nav-bar" aria-label="Primary Navigation">
            <div class="container">
                <a class="navbar-brand d-xl-none py-0 me-2" href="index.php">
                    <img src="assets/image/logo/mahadev-logo.png"
                        alt="Mahadev Travels Services Logo" class="mobile-nav-logo-img">                
                    </a>

                <div class="d-flex align-items-center gap-2 order-xl-3 ms-auto ms-xl-0">
                    <button type="button" class="btn btn-saffron rounded-pill btn-quote-nav" data-bs-toggle="modal"
                        data-bs-target="#enquiryModal" data-service="General Travel Enquiry">
                        <i class="bi bi-chat-dots-fill me-1" aria-hidden="true"></i>Get a Quote
                    </button>
                    <button class="navbar-toggler border-warning border-opacity-50" type="button"
                        data-bs-toggle="offcanvas" data-bs-target="#primaryNav" aria-controls="primaryNav"
                        aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                </div>

                <div class="offcanvas-xl offcanvas-start order-xl-2 flex-grow-1 mts-mobile-offcanvas" tabindex="-1"
                    id="primaryNav" aria-labelledby="primaryNavLabel">
                    <div class="offcanvas-header border-bottom border-warning border-opacity-25">
                        <a class="navbar-brand py-0" href="index.php" id="primaryNavLabel">
                            <?php if ($hasLogoFile): ?>
                            <img src="assets/image/logo/mahadev-logo.png"
                                alt="<?= htmlspecialchars($siteName, ENT_QUOTES, 'UTF-8') ?> logo"
                                class="mobile-nav-logo-img">
                            <?php else: ?>
                            <span
                                class="fw-bold text-white"><?= htmlspecialchars($siteName, ENT_QUOTES, 'UTF-8') ?></span>
                            <?php endif; ?>
                        </a>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"
                            data-bs-target="#primaryNav" aria-label="Close"></button>
                    </div>
                    <div class="offcanvas-body align-items-xl-center">
                        <ul class="navbar-nav me-xl-auto mb-3 mb-xl-0 gap-xl-1 w-100">
                            <?php
                            $intlDropdownPackages = array_filter($tourPackages ?? [], static fn($p) => ($p['category'] ?? '') === 'International');
                            $domDropdownPackages = array_filter($tourPackages ?? [], static fn($p) => ($p['category'] ?? '') === 'Domestic');
                            ?>
                            <?php foreach ($navLinks as $link): ?>
                            <?php $isActive = ($currentMenu === $link['key']); ?>

                            <?php if ($link['key'] === 'tour-packages'): ?>
                            <li class="nav-item dropdown mts-dropdown">
                                <a class="nav-link dropdown-toggle d-flex align-items-center justify-content-between<?= $isActive ? ' active' : '' ?>"
                                    href="<?= htmlspecialchars($link['url'], ENT_QUOTES, 'UTF-8') ?>"
                                    id="navTourPackages" role="button" data-bs-toggle="dropdown"
                                    data-bs-auto-close="outside" aria-expanded="false"
                                    <?= $isActive ? 'aria-current="page"' : '' ?>>
                                    <span><?= htmlspecialchars($link['label'], ENT_QUOTES, 'UTF-8') ?></span>
                                    <i class="bi bi-chevron-down mts-dd-chevron ms-1" aria-hidden="true"></i>
                                </a>
                                <ul class="dropdown-menu mts-dropdown-menu" aria-labelledby="navTourPackages">
                                    <li class="mts-submenu-parent">
                                        <a class="dropdown-item d-flex justify-content-between align-items-center"
                                            href="tour-packages.php?category=International">
                                            <span>International Tour Packages</span>
                                            <i class="bi bi-chevron-right small ms-2" aria-hidden="true"></i>
                                        </a>
                                        <ul class="dropdown-menu mts-submenu">
                                            <?php foreach ($intlDropdownPackages as $pkg): ?>
                                            <li>
                                                <a class="dropdown-item"
                                                    href="tour-package.php?slug=<?= urlencode($pkg['slug']) ?>">
                                                    <?= htmlspecialchars($pkg['name'], ENT_QUOTES, 'UTF-8') ?>
                                                </a>
                                            </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </li>
                                    <li class="mts-submenu-parent">
                                        <a class="dropdown-item d-flex justify-content-between align-items-center"
                                            href="tour-packages.php?category=Domestic">
                                            <span>Domestic Tour Packages</span>
                                            <i class="bi bi-chevron-right small ms-2" aria-hidden="true"></i>
                                        </a>
                                        <ul class="dropdown-menu mts-submenu">
                                            <?php foreach ($domDropdownPackages as $pkg): ?>
                                            <li>
                                                <a class="dropdown-item"
                                                    href="tour-package.php?slug=<?= urlencode($pkg['slug']) ?>">
                                                    <?= htmlspecialchars($pkg['name'], ENT_QUOTES, 'UTF-8') ?>
                                                </a>
                                            </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </li>
                                    <li>
                                        <hr class="dropdown-divider my-1">
                                    </li>
                                    <li>
                                        <a class="dropdown-item fw-semibold text-navy" href="tour-packages.php">
                                            All Tour Packages
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            <?php elseif ($link['key'] === 'air-ticketing'): ?>
                            <li class="nav-item dropdown mts-dropdown">
                                <a class="nav-link dropdown-toggle d-flex align-items-center justify-content-between<?= $isActive ? ' active' : '' ?>"
                                    href="<?= htmlspecialchars($link['url'], ENT_QUOTES, 'UTF-8') ?>"
                                    id="navAirTicketing" role="button" data-bs-toggle="dropdown"
                                    data-bs-auto-close="outside" aria-expanded="false"
                                    <?= $isActive ? 'aria-current="page"' : '' ?>>
                                    <span><?= htmlspecialchars($link['label'], ENT_QUOTES, 'UTF-8') ?></span>
                                    <i class="bi bi-chevron-down mts-dd-chevron ms-1" aria-hidden="true"></i>
                                </a>
                                <ul class="dropdown-menu mts-dropdown-menu" aria-labelledby="navAirTicketing">
                                    <li>
                                        <a class="dropdown-item" href="domestic-flight-tickets.php">Domestic Flight
                                            Tickets</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="international-flight-tickets.php">International
                                            Flight Tickets</a>
                                    </li>
                                    <li>
                                        <hr class="dropdown-divider my-1">
                                    </li>
                                    <li>
                                        <a class="dropdown-item fw-semibold text-navy" href="air-ticketing.php">All Air
                                            Ticketing Services</a>
                                    </li>
                                </ul>
                            </li>
                            <?php else: ?>
                            <li class="nav-item">
                                <a class="nav-link<?= $isActive ? ' active' : '' ?>"
                                    href="<?= htmlspecialchars($link['url'], ENT_QUOTES, 'UTF-8') ?>"
                                    <?= $isActive ? 'aria-current="page"' : '' ?>>
                                    <?= htmlspecialchars($link['label'], ENT_QUOTES, 'UTF-8') ?>
                                </a>
                            </li>
                            <?php endif; ?>
                            <?php endforeach; ?>
                        </ul>

                        <div class="d-xl-none pt-3 border-top border-warning border-opacity-25">
                            <button type="button" class="btn btn-saffron w-100 rounded-pill mb-3" data-bs-toggle="modal"
                                data-bs-target="#enquiryModal" data-service="General Travel Enquiry">
                                <i class="bi bi-chat-dots-fill me-1" aria-hidden="true"></i>Get a Quote
                            </button>

                            <?php if ($phone !== '' || $whatsappDigits !== '' || $email !== '' || $officeHours !== ''): ?>
                            <div class="mts-offcanvas-contact">
                                <span class="mts-offcanvas-label">Contact Info</span>
                                <ul class="list-unstyled d-grid gap-2 mb-0 mt-2">
                                    <?php if ($phone !== ''): ?>
                                    <li>
                                        <a href="tel:<?= htmlspecialchars(preg_replace('/\s+/', '', $phone), ENT_QUOTES, 'UTF-8') ?>"
                                            class="mts-offcanvas-contact-link">
                                            <i class="bi bi-telephone-fill text-saffron-light" aria-hidden="true"></i>
                                            <span><?= htmlspecialchars($phone, ENT_QUOTES, 'UTF-8') ?></span>
                                        </a>
                                    </li>
                                    <?php endif; ?>
                                    <?php if ($whatsappDigits !== ''): ?>
                                    <li>
                                        <a href="https://wa.me/<?= htmlspecialchars($whatsappDigits, ENT_QUOTES, 'UTF-8') ?>"
                                            target="_blank" rel="noopener noreferrer"
                                            class="mts-offcanvas-contact-link">
                                            <i class="bi bi-whatsapp text-success" aria-hidden="true"></i>
                                            <span><?= htmlspecialchars($whatsappRaw, ENT_QUOTES, 'UTF-8') ?></span>
                                        </a>
                                    </li>
                                    <?php endif; ?>
                                    <?php if ($email !== ''): ?>
                                    <li>
                                        <a href="mailto:<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"
                                            class="mts-offcanvas-contact-link">
                                            <i class="bi bi-envelope-fill text-saffron-light" aria-hidden="true"></i>
                                            <span><?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?></span>
                                        </a>
                                    </li>
                                    <?php endif; ?>
                                    <?php if ($officeHours !== ''): ?>
                                    <li class="mts-offcanvas-contact-link">
                                        <i class="bi bi-clock-fill text-saffron-light" aria-hidden="true"></i>
                                        <span><?= htmlspecialchars($officeHours, ENT_QUOTES, 'UTF-8') ?></span>
                                    </li>
                                    <?php endif; ?>
                                </ul>
                            </div>
                            <?php endif; ?>

                            <?php if ($facebookUrl !== '' || $instagramUrl !== ''): ?>
                            <div
                                class="d-flex align-items-center justify-content-between gap-2 mt-3 pt-3 border-top border-warning border-opacity-25">
                                <span class="mts-offcanvas-label mb-0">Follow Us</span>
                                <div class="d-flex align-items-center gap-2">
                                    <?php if ($facebookUrl !== ''): ?>
                                    <a href="<?= htmlspecialchars($facebookUrl, ENT_QUOTES, 'UTF-8') ?>" target="_blank"
                                        rel="noopener noreferrer" class="mts-social-btn mts-social-fb footer-social-btn"
                                        aria-label="Follow <?= htmlspecialchars($siteName, ENT_QUOTES, 'UTF-8') ?> on Facebook"
                                        title="Facebook">
                                        <i class="bi bi-facebook" aria-hidden="true"></i>
                                    </a>
                                    <?php endif; ?>
                                    <?php if ($instagramUrl !== ''): ?>
                                    <a href="<?= htmlspecialchars($instagramUrl, ENT_QUOTES, 'UTF-8') ?>"
                                        target="_blank" rel="noopener noreferrer"
                                        class="mts-social-btn mts-social-ig footer-social-btn"
                                        aria-label="Follow <?= htmlspecialchars($siteName, ENT_QUOTES, 'UTF-8') ?> on Instagram"
                                        title="Instagram">
                                        <i class="bi bi-instagram" aria-hidden="true"></i>
                                    </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </nav>
    </header>