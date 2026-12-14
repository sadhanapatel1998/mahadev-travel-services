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
        </div>
    </section>

    <section class="section-pad bg-ivory overflow-hidden">
        <div class="container">
            <div class="row g-4 g-lg-5 align-items-center">
                <div class="col-lg-6" data-aos-anim="slide-right">
                    <span class="eyebrow-left mb-2">Application Guidance</span>
                    <h2 class="fw-bold mb-3">Fresh Passports &amp; Renewals Made Clear</h2>
                    <p class="mb-3">
                        Whether you are applying for your first passport, renewing an expiring booklet, or updating details before an upcoming trip, having accurate documents ready before your Passport Seva Kendra appointment avoids unnecessary rescheduling.
                    </p>
                    <p class="text-muted mb-4">
                        Mahadev Travel Services provides practical assistance with application form details, document checklists, and appointment preparation so your submission is organised.
                    </p>

                    <div class="d-flex flex-wrap gap-2">
                        <button
                            type="button"
                            class="btn btn-saffron"
                            data-bs-toggle="modal"
                            data-bs-target="#enquiryModal"
                            data-service="Passport Assistance"
                        >
                            <i class="bi bi-file-earmark-check" aria-hidden="true"></i>
                            <span>Get Passport Assistance</span>
                            <i class="bi bi-arrow-right" aria-hidden="true"></i>
                        </button>
                        <a href="contact.php" class="btn btn-outline-navy">Contact Our Team</a>
                    </div>
                </div>

                <div class="col-lg-6" data-aos-anim="slide-left">
                    <div class="air-hero-stage">
                        <div class="air-hero-backdrop" aria-hidden="true"></div>
                        <div class="air-hero-frame">
                            <img
                                src="assets/image/service/passport.jpg"
                                alt="Indian passport booklet and travel stamps prepared for international travel"
                                class="air-hero-img"
                                loading="lazy"
                            >
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-pad bg-white border-top border-bottom">
        <div class="container">
            <div class="row g-4 align-items-stretch">
                <div class="col-lg-7 d-flex flex-column gap-4">
                    <div>
                        <span class="eyebrow-left mb-1">Passport Services</span>
                        <h2 class="h3 fw-bold mb-1">How We Assist With Your Application</h2>
                        <p class="text-muted mb-0">Clear support for new applicants, renewals, and minor or family applications.</p>
                    </div>

                    <div class="row g-4">
                        <div class="col-md-6" data-aos-anim="fade-up">
                            <article class="passport-type-card type-fresh h-100 d-flex flex-column">
                                <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                                    <span class="passport-type-icon icon-fresh" aria-hidden="true">
                                        <i class="bi bi-person-vcard-fill"></i>
                                    </span>
                                    <span class="passport-type-badge">New Booklet</span>
                                </div>
                                <h3 class="h5 fw-bold text-navy mb-2">Fresh Passport Application</h3>
                                <p class=" text-muted mb-4 flex-grow-1">
                                    Guidance on identity proof, current address proof, date-of-birth documentation, and appointment slot preparation.
                                </p>
                                <button
                                    type="button"
                                    class="btn btn-outline-navy btn-sm align-self-start"
                                    data-bs-toggle="modal"
                                    data-bs-target="#enquiryModal"
                                    data-service="Passport Assistance"
                                    data-destination="Fresh Passport Application"
                                >
                                    <span>Enquire for Fresh Passport</span>
                                    <i class="bi bi-arrow-right" aria-hidden="true"></i>
                                </button>
                            </article>
                        </div>

                        <div class="col-md-6" data-aos-anim="fade-up">
                            <article class="passport-type-card type-renewal h-100 d-flex flex-column">
                                <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                                    <span class="passport-type-icon icon-renewal" aria-hidden="true">
                                        <i class="bi bi-arrow-repeat"></i>
                                    </span>
                                    <span class="passport-type-badge">Re-Issue</span>
                                </div>
                                <h3 class="h5 fw-bold text-navy mb-2">Passport Renewal / Re-issue</h3>
                                <p class=" text-muted mb-4 flex-grow-1">
                                    Support for expiring passports, exhausted pages, or personal detail updates so your travel plans stay on schedule.
                                </p>
                                <button
                                    type="button"
                                    class="btn btn-outline-navy btn-sm align-self-start"
                                    data-bs-toggle="modal"
                                    data-bs-target="#enquiryModal"
                                    data-service="Passport Assistance"
                                    data-destination="Passport Renewal / Re-issue"
                                >
                                    <span>Enquire for Renewal</span>
                                    <i class="bi bi-arrow-right" aria-hidden="true"></i>
                                </button>
                            </article>
                        </div>
                    </div>

                    <div class="passport-steps-box" data-aos-anim="fade-up">
                        <div class="row g-3">
                            <div class="col-6 col-sm-3">
                                <div class="passport-step-item">
                                    <span class="passport-step-num">01</span>
                                    <strong class="d-block small text-navy">Share Need</strong>
                                    <span class="text-muted" style="font-size: 0.76rem;">Fresh or renewal</span>
                                </div>
                            </div>
                            <div class="col-6 col-sm-3">
                                <div class="passport-step-item">
                                    <span class="passport-step-num">02</span>
                                    <strong class="d-block small text-navy">Doc Checklist</strong>
                                    <span class="text-muted" style="font-size: 0.76rem;">Verify proofs</span>
                                </div>
                            </div>
                            <div class="col-6 col-sm-3">
                                <div class="passport-step-item">
                                    <span class="passport-step-num">03</span>
                                    <strong class="d-block small text-navy">Form Review</strong>
                                    <span class="text-muted" style="font-size: 0.76rem;">Accurate details</span>
                                </div>
                            </div>
                            <div class="col-6 col-sm-3">
                                <div class="passport-step-item">
                                    <span class="passport-step-num">04</span>
                                    <strong class="d-block small text-navy">Slot Prep</strong>
                                    <span class="text-muted" style="font-size: 0.76rem;">PSK visit ready</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5" data-aos-anim="fade-up">
                    <div class="pkg-info-card passport-doc-card h-100 d-flex flex-column justify-content-between">
                        <div>
                            <div class="pkg-info-header d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="pkg-info-icon pkg-icon-accom" aria-hidden="true">
                                        <i class="bi bi-folder-check"></i>
                                    </span>
                                    <h3 class="h5 fw-bold text-navy mb-0">Standard Supporting Documents</h3>
                                </div>
                                <span class="pkg-info-tag tag-accom">Checklist</span>
                            </div>
                            <ul class="list-unstyled pkg-info-list mb-4">
                                <li>
                                    <i class="bi bi-check2-circle text-saffron-hover flex-shrink-0 mt-1" aria-hidden="true"></i>
                                    <span>Proof of present address (e.g., Aadhaar, utility bill, or bank passbook as applicable)</span>
                                </li>
                                <li>
                                    <i class="bi bi-check2-circle text-saffron-hover flex-shrink-0 mt-1" aria-hidden="true"></i>
                                    <span>Proof of date of birth (birth certificate, PAN card, or school leaving certificate)</span>
                                </li>
                                <li>
                                    <i class="bi bi-check2-circle text-saffron-hover flex-shrink-0 mt-1" aria-hidden="true"></i>
                                    <span>Existing passport (original and self-attested copy for renewals / re-issue)</span>
                                </li>
                                <li>
                                    <i class="bi bi-check2-circle text-saffron-hover flex-shrink-0 mt-1" aria-hidden="true"></i>
                                    <span>Additional annexures if applying for minors or specific categories</span>
                                </li>
                            </ul>
                        </div>

                        <button
                            type="button"
                            class="btn btn-saffron w-100"
                            data-bs-toggle="modal"
                            data-bs-target="#enquiryModal"
                            data-service="Passport Assistance"
                        >
                            <span>Get Passport Assistance</span>
                            <i class="bi bi-arrow-right" aria-hidden="true"></i>
                        </button>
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
                        <h2 class="h3 fw-bold mb-2">Need Help Preparing Your Passport Paperwork?</h2>
                        <p class="mb-0 text-white-50">
                            Message our team with whether you need a fresh passport or renewal, and we will guide you on the required documents.
                        </p>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <button
                            type="button"
                            class="btn btn-saffron"
                            data-bs-toggle="modal"
                            data-bs-target="#enquiryModal"
                            data-service="Passport Assistance"
                        >
                            <span>Get Passport Assistance</span>
                            <i class="bi bi-arrow-right" aria-hidden="true"></i>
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
