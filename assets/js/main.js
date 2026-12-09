/**
 * Mahadev Travel Services - Client-side interactions
 * Handles:
 *  1. Enquiry modal prefill (service + destination/package)
 *  2. Shared validation & WhatsApp enquiry link generation for modal and contact forms
 *  3. Optional category filtering on Tour Packages page
 */
(function () {
    'use strict';

    /**
     * Prefill modal fields when opened from a service card, page CTA, or package detail button.
     */
    function initEnquiryModalPrefill() {
        var enquiryModal = document.getElementById('enquiryModal');
        if (!enquiryModal) {
            return;
        }

        enquiryModal.addEventListener('show.bs.modal', function (event) {
            var trigger = event.relatedTarget;
            if (!trigger) {
                return;
            }

            var serviceSelect = document.getElementById('modalEnquiryService');
            var destinationInput = document.getElementById('modalEnquiryDestination');
            var statusContainer = enquiryModal.querySelector('.js-form-status');
            var form = document.getElementById('modalEnquiryForm');

            if (form) {
                form.classList.remove('was-validated');
            }
            if (statusContainer) {
                statusContainer.innerHTML = '';
            }

            var presetService = trigger.getAttribute('data-service') || '';
            var presetDestination = trigger.getAttribute('data-destination') || '';

            if (serviceSelect && presetService) {
                var matched = false;
                for (var i = 0; i < serviceSelect.options.length; i++) {
                    if (serviceSelect.options[i].value === presetService) {
                        serviceSelect.selectedIndex = i;
                        matched = true;
                        break;
                    }
                }
                if (!matched) {
                    serviceSelect.selectedIndex = 0;
                }
            }

            if (destinationInput) {
                destinationInput.value = presetDestination;
            }
        });
    }

    /**
     * Validate mobile number (7 to 15 digits after stripping formatting characters).
     */
    function isValidMobile(value) {
        var digits = value.replace(/\D+/g, '');
        return digits.length >= 7 && digits.length <= 15;
    }

    /**
     * Build a structured WhatsApp enquiry message.
     */
    function buildWhatsappUrl(whatsappDigits, payload) {
        var lines = [
            'Hello Mahadev Travel Services,',
            'I would like to make a travel enquiry:',
            '',
            'Name: ' + payload.name,
            'Mobile: ' + payload.mobile,
            'Service: ' + payload.service
        ];

        if (payload.destination) {
            lines.push('Destination / Package: ' + payload.destination);
        }

        lines.push('Message: ' + payload.message);

        return 'https://wa.me/' + encodeURIComponent(whatsappDigits) + '?text=' + encodeURIComponent(lines.join('\n'));
    }

    /**
     * Attach validation and WhatsApp submission behaviour to all enquiry forms
     * (both the shared modal form and the Contact Us page form).
     */
    function initEnquiryForms() {
        var forms = document.querySelectorAll('.js-whatsapp-enquiry-form');
        if (!forms.length) {
            return;
        }

        forms.forEach(function (form) {
            var mobileInput = form.querySelector('input[name="mobile"]');
            if (mobileInput) {
                mobileInput.addEventListener('input', function () {
                    if (mobileInput.value.trim() === '' || isValidMobile(mobileInput.value)) {
                        mobileInput.setCustomValidity('');
                    } else {
                        mobileInput.setCustomValidity('Please enter a valid mobile number (7 to 15 digits).');
                    }
                });
            }

            form.addEventListener('submit', function (event) {
                event.preventDefault();

                var statusContainer = form.querySelector('.js-form-status');
                if (statusContainer) {
                    statusContainer.innerHTML = '';
                }

                if (mobileInput) {
                    if (!isValidMobile(mobileInput.value)) {
                        mobileInput.setCustomValidity('Please enter a valid mobile number (7 to 15 digits).');
                    } else {
                        mobileInput.setCustomValidity('');
                    }
                }

                if (!form.checkValidity()) {
                    form.classList.add('was-validated');
                    var firstInvalid = form.querySelector(':invalid');
                    if (firstInvalid) {
                        firstInvalid.focus();
                    }
                    return;
                }

                form.classList.add('was-validated');

                var whatsappDigits = (form.getAttribute('data-whatsapp') || '').replace(/\D+/g, '');
                if (!whatsappDigits) {
                    if (statusContainer) {
                        statusContainer.innerHTML =
                            '<div class="alert alert-warning mb-0" role="alert">' +
                            '<strong>WhatsApp Unavailable:</strong> The agency WhatsApp number is not configured in <code>includes/data.php</code> yet.' +
                            '</div>';
                    }
                    return;
                }

                var payload = {
                    name: (form.querySelector('[name="name"]').value || '').trim(),
                    mobile: (form.querySelector('[name="mobile"]').value || '').trim(),
                    service: (form.querySelector('[name="service"]').value || '').trim(),
                    destination: (form.querySelector('[name="destination"]').value || '').trim(),
                    message: (form.querySelector('[name="message"]').value || '').trim()
                };

                var whatsappUrl = buildWhatsappUrl(whatsappDigits, payload);
                window.open(whatsappUrl, '_blank', 'noopener,noreferrer');

                if (statusContainer) {
                    var alertBox = document.createElement('div');
                    alertBox.className = 'alert alert-success mb-0';
                    alertBox.setAttribute('role', 'status');

                    var strong = document.createElement('strong');
                    strong.textContent = 'Enquiry ready in WhatsApp: ';
                    alertBox.appendChild(strong);

                    var textNode = document.createTextNode('Please review and send your message in the opened WhatsApp tab. ');
                    alertBox.appendChild(textNode);

                    var fallbackLink = document.createElement('a');
                    fallbackLink.href = whatsappUrl;
                    fallbackLink.target = '_blank';
                    fallbackLink.rel = 'noopener noreferrer';
                    fallbackLink.className = 'alert-link';
                    fallbackLink.textContent = 'Open WhatsApp again';
                    alertBox.appendChild(fallbackLink);

                    statusContainer.appendChild(alertBox);
                }
            });
        });
    }

    /**
     * Progressive-enhancement category filter on Tour Packages page.
     */
    function initPackageFilters() {
        var filterButtons = document.querySelectorAll('[data-package-filter]');
        var packageItems = document.querySelectorAll('[data-package-category]');
        if (!filterButtons.length || !packageItems.length) {
            return;
        }

        filterButtons.forEach(function (button) {
            button.addEventListener('click', function () {
                var selected = button.getAttribute('data-package-filter');

                filterButtons.forEach(function (btn) {
                    var isCurrent = btn === button;
                    btn.classList.toggle('btn-navy', isCurrent);
                    btn.classList.toggle('btn-outline-navy', !isCurrent);
                    btn.setAttribute('aria-pressed', isCurrent ? 'true' : 'false');
                });

                packageItems.forEach(function (item) {
                    var itemCat = item.getAttribute('data-package-category');
                    var shouldShow = (selected === 'All' || itemCat === selected);
                    item.classList.toggle('d-none', !shouldShow);
                });
            });
        });
    }

    /**
     * Quick enquiry bar on the homepage: opens the shared modal with chosen service & destination.
     */
    function initHeroQuickBar() {
        var quickForm = document.getElementById('heroQuickEnquiryForm');
        var modalEl = document.getElementById('enquiryModal');
        if (!quickForm || !modalEl || typeof bootstrap === 'undefined') {
            return;
        }

        quickForm.addEventListener('submit', function (event) {
            event.preventDefault();
            var quickService = document.getElementById('quickEnquiryService');
            var quickDestination = document.getElementById('quickEnquiryDestination');
            var modalService = document.getElementById('modalEnquiryService');
            var modalDestination = document.getElementById('modalEnquiryDestination');

            if (modalService && quickService && quickService.value) {
                modalService.value = quickService.value;
            }
            if (modalDestination && quickDestination) {
                modalDestination.value = quickDestination.value.trim();
            }

            var modalInstance = bootstrap.Modal.getOrCreateInstance(modalEl);
            modalInstance.show();
        });
    }

    /**
     * Site-wide WOW / iOS-spring scroll animations (zoom-in, zoom-out, slide-left, slide-right, fade-up).
     */
    function initScrollAnimations() {
        var reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (reducedMotion || typeof IntersectionObserver === 'undefined') {
            return;
        }

        // Assign varied default effects to key components across all pages if not explicitly set
        var autoGroups = [
            { selector: '.mts-card', effects: ['zoom-in', 'fade-up', 'zoom-out'] },
            { selector: '.visa-pill-card', effects: ['zoom-in'] },
            { selector: '.visa-country-row', effects: ['slide-left'] },
            { selector: '.itinerary-step', effects: ['slide-left'] },
            { selector: '.cta-band', effects: ['zoom-in'] },
            { selector: '.accordion-item', effects: ['fade-up'] }
        ];

        autoGroups.forEach(function (group) {
            var items = document.querySelectorAll(group.selector);
            items.forEach(function (el, idx) {
                if (!el.hasAttribute('data-aos-anim')) {
                    el.setAttribute('data-aos-anim', group.effects[idx % group.effects.length]);
                }
                if (!el.style.getPropertyValue('--anim-delay')) {
                    el.style.setProperty('--anim-delay', ((idx % 4) * 75) + 'ms');
                }
            });
        });

        var targets = document.querySelectorAll('[data-aos-anim]');
        if (!targets.length) {
            return;
        }

        var observer = new IntersectionObserver(function (entries, obs) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-animated');
                    obs.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -35px 0px'
        });

        targets.forEach(function (el) {
            observer.observe(el);
        });
    }

    /**
     * Horizontal card slider controls (Prev / Next buttons).
     */
    function initHorizontalSliders() {
        var wrappers = document.querySelectorAll('[data-slider-wrapper]');
        if (!wrappers.length) {
            return;
        }

        wrappers.forEach(function (wrapper) {
            var track = wrapper.querySelector('.mts-slider-track');
            var prevBtn = wrapper.querySelector('[data-slider-prev]');
            var nextBtn = wrapper.querySelector('[data-slider-next]');
            if (!track) {
                return;
            }

            var getStep = function () {
                var firstSlide = track.querySelector('.mts-slider-slide');
                return firstSlide ? firstSlide.getBoundingClientRect().width + 24 : 320;
            };

            if (prevBtn) {
                prevBtn.addEventListener('click', function () {
                    track.scrollBy({ left: -getStep(), behavior: 'smooth' });
                });
            }

            if (nextBtn) {
                nextBtn.addEventListener('click', function () {
                    track.scrollBy({ left: getStep(), behavior: 'smooth' });
                });
            }
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        initEnquiryModalPrefill();
        initEnquiryForms();
        initPackageFilters();
        initHeroQuickBar();
        initScrollAnimations();
        initHorizontalSliders();
    });
})();
