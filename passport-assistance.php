<?php
ob_start();
require_once __DIR__ . '/includes/data.php';

$pageTitle = 'Passport Assistance | Mahadev Travel Services';
$metaDescription = 'Get guidance for fresh passport applications, passport renewals, and document checklists from Mahadev Travel Services.';
$activeMenu = 'passport-assistance';
?>
<main id="main-content">
    <section class="page-banner">
        <div class="container">
            <nav class="breadcrumb-banner mb-2" aria-label="Breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Passport Assistance</li>
                </ol>
            </nav>
            <h1>Passport Assistance</h1>
            <p class="lead">Clear guidance for fresh passport applications, renewals, and document preparation.</p>
        </div>
    </section>

    <section class="section-pad bg-ivory">
        <div class="container">
            <div class="row g-4 align-items-start">
                <div class="col-lg-7">
                    <span class="section-eyebrow">Application Guidance</span>
                    <h2 class="fw-bold mb-3">Fresh Passports &amp; Renewals Made Clear</h2>
                    <p>
                        Whether you are applying for your first passport, renewing an expiring booklet, or updating details before an upcoming trip, having accurate documents ready before your Passport Seva Kendra appointment avoids unnecessary rescheduling.
                    </p>
                    <p>
                        Mahadev Travel Services provides practical assistance with application form details, document checklists, and appointment preparation so your submission is organised.
                    </p>

                    <div class="row g-3 mt-2">
                        <div class="col-md-6">
                            <div class="mts-card p-4 h-100">
                                <h3 class="h5 fw-bold mb-2">Fresh Passport Application</h3>
                                <p class="small text-muted mb-0">
                                    Guidance on identity proof, current address proof, date-of-birth documentation, and appointment slot preparation.
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mts-card p-4 h-100">
                                <h3 class="h5 fw-bold mb-2">Passport Renewal / Re-issue</h3>
                                <p class="small text-muted mb-0">
                                    Support for expiring passports, exhausted pages, or personal detail updates so your travel plans stay on schedule.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="mts-card p-4 bg-white">
                        <h3 class="h5 fw-bold mb-3">Standard Supporting Documents</h3>
                        <ul class="list-unstyled d-grid gap-2 small mb-4">
                            <li class="d-flex gap-2">
                                <i class="bi bi-check2-circle text-saffron mt-1" aria-hidden="true"></i>
                                <span>Proof of present address (e.g., Aadhaar, utility bill, or bank passbook as applicable)</span>
                            </li>
                            <li class="d-flex gap-2">
                                <i class="bi bi-check2-circle text-saffron mt-1" aria-hidden="true"></i>
                                <span>Proof of date of birth (birth certificate, PAN card, or school leaving certificate)</span>
                            </li>
                            <li class="d-flex gap-2">
                                <i class="bi bi-check2-circle text-saffron mt-1" aria-hidden="true"></i>
                                <span>Existing passport (original and self-attested copy for renewals / re-issue)</span>
                            </li>
                            <li class="d-flex gap-2">
                                <i class="bi bi-check2-circle text-saffron mt-1" aria-hidden="true"></i>
                                <span>Additional annexures if applying for minors or specific categories</span>
                            </li>
                        </ul>

                        <button
                            type="button"
                            class="btn btn-saffron w-100 btn-lg"
                            data-bs-toggle="modal"
                            data-bs-target="#enquiryModal"
                            data-service="Passport Assistance"
                        >
                            Get Passport Assistance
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
