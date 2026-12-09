<?php
ob_start();
require_once __DIR__ . '/includes/data.php';

$pageTitle = 'Frequently Asked Questions | Mahadev Travel Services';
$metaDescription = 'Answers to common questions about tour packages, tourist visa assistance, flight quotes, hotel bookings, and passport guidance.';
$activeMenu = '';

$faqs = [
    [
        'q' => 'How do I book a tour package or request a quote?',
        'a' => 'Click any "Get a Quote" or "Enquire" button on the website, or visit our Contact Us page. Fill in your name, mobile number, service, destination, and travel dates to open WhatsApp with your pre-filled enquiry.',
    ],
    [
        'q' => 'Are the tour packages on the website fixed or customisable?',
        'a' => 'All listed packages are sample itineraries. We customise hotel categories, trip duration, sightseeing pace, and transfers based on your dates and group size before confirming the final quote.',
    ],
    [
        'q' => 'Why do packages show "Request a Quote" instead of a fixed price?',
        'a' => 'Flight fares, hotel room rates, and seasonal demand change frequently. Confirming prices manually on enquiry ensures you receive accurate, current availability and rates.',
    ],
    [
        'q' => 'Do you guarantee tourist visa approval?',
        'a' => 'No travel agency can guarantee visa approval, as the final decision always rests with the respective embassy or consulate. We help you prepare organised, complete documentation aligned with current checklist requirements.',
    ],
    [
        'q' => 'Can I enquire for flights and hotels separately from a tour package?',
        'a' => 'Yes. You can request standalone domestic or international air ticketing options, hotel booking assistance, tourist visa guidance, or passport application support.',
    ],
];
?>
<main id="main-content">
    <section class="page-banner">
        <div class="container">
            <nav class="breadcrumb-banner mb-2" aria-label="Breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">FAQs</li>
                </ol>
            </nav>
            <h1>Frequently Asked Questions</h1>
            <p class="lead">Quick answers about our enquiry process, sample packages, visas, flights, and passport assistance.</p>
        </div>
    </section>

    <section class="section-pad bg-ivory">
        <div class="container">
            <div class="accordion" id="faqAccordion">
                <?php foreach ($faqs as $idx => $faq): ?>
                    <?php $collapseId = 'faqItem' . $idx; ?>
                    <div class="accordion-item mb-3 border rounded-3 overflow-hidden shadow-sm">
                        <h2 class="accordion-header">
                            <button
                                class="accordion-button <?= $idx === 0 ? '' : 'collapsed' ?> fw-semibold text-navy"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#<?= htmlspecialchars($collapseId, ENT_QUOTES, 'UTF-8') ?>"
                                aria-expanded="<?= $idx === 0 ? 'true' : 'false' ?>"
                                aria-controls="<?= htmlspecialchars($collapseId, ENT_QUOTES, 'UTF-8') ?>"
                            >
                                <?= htmlspecialchars($faq['q'], ENT_QUOTES, 'UTF-8') ?>
                            </button>
                        </h2>
                        <div
                            id="<?= htmlspecialchars($collapseId, ENT_QUOTES, 'UTF-8') ?>"
                            class="accordion-collapse collapse <?= $idx === 0 ? 'show' : '' ?>"
                            data-bs-parent="#faqAccordion"
                        >
                            <div class="accordion-body text-muted">
                                <?= htmlspecialchars($faq['a'], ENT_QUOTES, 'UTF-8') ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="text-center mt-5">
                <button
                    type="button"
                    class="btn btn-saffron btn-lg"
                    data-bs-toggle="modal"
                    data-bs-target="#enquiryModal"
                    data-service="General Travel Enquiry"
                >
                    Still Have a Question? Get a Quote
                </button>
            </div>
        </div>
    </section>
</main>
<?php
$content = ob_get_clean();
require __DIR__ . '/layout.php';
?>
