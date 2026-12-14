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
            var openOffcanvas = document.querySelector('.offcanvas-xl.show');
            if (openOffcanvas && typeof bootstrap !== 'undefined') {
                var offcanvasInstance = bootstrap.Offcanvas.getInstance(openOffcanvas);
                if (offcanvasInstance) {
                    offcanvasInstance.hide();
                }
            }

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
     * Validate a 10-digit Indian mobile number starting with 6, 7, 8, or 9.
     */
    function isValidMobile(value) {
        return /^[6-9]\d{9}$/.test(value.trim());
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
            'Mobile: +91 ' + payload.mobile,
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
                    var digitsOnly = mobileInput.value.replace(/\D+/g, '').slice(0, 10);
                    if (mobileInput.value !== digitsOnly) {
                        mobileInput.value = digitsOnly;
                    }
                    if (digitsOnly === '' || isValidMobile(digitsOnly)) {
                        mobileInput.setCustomValidity('');
                    } else {
                        mobileInput.setCustomValidity('Please enter a valid 10-digit Indian mobile number');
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
                    mobileInput.value = mobileInput.value.replace(/\D+/g, '').slice(0, 10);
                    if (!isValidMobile(mobileInput.value)) {
                        mobileInput.setCustomValidity('Please enter a valid 10-digit Indian mobile number');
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
     * Progressive-enhancement category + keyword filter on Tour Packages page.
     */
    function initPackageFilters() {
        var filterButtons = document.querySelectorAll('[data-package-filter]');
        var packageItems = document.querySelectorAll('[data-package-category]');
        var searchInput = document.getElementById('packageSearchInput');
        if (!filterButtons.length || !packageItems.length) {
            return;
        }

        var activeCategory = 'All';
        filterButtons.forEach(function (btn) {
            if (btn.getAttribute('aria-pressed') === 'true') {
                activeCategory = btn.getAttribute('data-package-filter') || 'All';
            }
        });

        function applyFilters() {
            var query = searchInput ? searchInput.value.trim().toLowerCase() : '';
            packageItems.forEach(function (item) {
                var itemCat = item.getAttribute('data-package-category') || '';
                var itemSearch = item.getAttribute('data-package-search') || '';
                var matchesCat = (activeCategory === 'All' || itemCat === activeCategory);
                var matchesSearch = (query === '' || itemSearch.indexOf(query) !== -1);
                item.classList.toggle('d-none', !(matchesCat && matchesSearch));
            });
        }

        filterButtons.forEach(function (button) {
            button.addEventListener('click', function () {
                activeCategory = button.getAttribute('data-package-filter') || 'All';

                filterButtons.forEach(function (btn) {
                    var isCurrent = btn === button;
                    btn.classList.toggle('btn-navy', isCurrent);
                    btn.classList.toggle('btn-outline-navy', !isCurrent);
                    btn.setAttribute('aria-pressed', isCurrent ? 'true' : 'false');
                });

                applyFilters();
            });
        });

        if (searchInput) {
            searchInput.addEventListener('input', applyFilters);
        }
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
            { selector: '.mts-card, .service-showcase-card', effects: ['zoom-in', 'fade-up', 'zoom-out'] },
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
     * Horizontal card slider controls (Prev / Next buttons + smooth auto-slide).
     */
    function initHorizontalSliders() {
        var wrappers = document.querySelectorAll('[data-slider-wrapper]');
        if (!wrappers.length) {
            return;
        }

        var reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        wrappers.forEach(function (wrapper) {
            var track = wrapper.querySelector('.mts-slider-track');
            var prevBtn = wrapper.querySelector('[data-slider-prev]');
            var nextBtn = wrapper.querySelector('[data-slider-next]');
            if (!track) {
                return;
            }

            var getStep = function () {
                var firstSlide = track.querySelector('.mts-slider-slide');
                if (!firstSlide) {
                    return 280;
                }
                var trackStyles = window.getComputedStyle(track);
                var gap = parseFloat(trackStyles.columnGap || trackStyles.gap) || 16;
                return firstSlide.getBoundingClientRect().width + gap;
            };

            function slideNext() {
                var maxScroll = track.scrollWidth - track.clientWidth;
                if (maxScroll <= 2) {
                    return;
                }
                if (track.scrollLeft >= maxScroll - 8) {
                    track.scrollTo({ left: 0, behavior: 'smooth' });
                } else {
                    track.scrollBy({ left: getStep(), behavior: 'smooth' });
                }
            }

            function slidePrev() {
                var maxScroll = track.scrollWidth - track.clientWidth;
                if (track.scrollLeft <= 8) {
                    track.scrollTo({ left: maxScroll, behavior: 'smooth' });
                } else {
                    track.scrollBy({ left: -getStep(), behavior: 'smooth' });
                }
            }

            if (prevBtn) {
                prevBtn.addEventListener('click', slidePrev);
            }

            if (nextBtn) {
                nextBtn.addEventListener('click', slideNext);
            }

            if (reducedMotion) {
                return;
            }

            var autoTimer = null;

            function startAutoSlide() {
                if (autoTimer) {
                    return;
                }
                autoTimer = setInterval(slideNext, 3200);
            }

            function stopAutoSlide() {
                if (autoTimer) {
                    clearInterval(autoTimer);
                    autoTimer = null;
                }
            }

            wrapper.addEventListener('mouseenter', stopAutoSlide);
            wrapper.addEventListener('mouseleave', startAutoSlide);
            wrapper.addEventListener('focusin', stopAutoSlide);
            wrapper.addEventListener('focusout', startAutoSlide);
            track.addEventListener('touchstart', stopAutoSlide, { passive: true });
            track.addEventListener('touchend', startAutoSlide, { passive: true });

            startAutoSlide();
        });
    }

    /**
     * Mobile offcanvas sub-dropdown accordion toggle (< 1200px).
     * Keeps International & Domestic submenus collapsed by default until tapped.
     */
    function initMobileSubmenus() {
        var parents = document.querySelectorAll('.mts-submenu-parent');
        if (!parents.length) {
            return;
        }

        parents.forEach(function (parent) {
            var trigger = parent.querySelector(':scope > .dropdown-item');
            if (!trigger) {
                return;
            }

            trigger.setAttribute('aria-expanded', 'false');

            trigger.addEventListener('click', function (event) {
                if (window.innerWidth >= 1200) {
                    return;
                }

                event.preventDefault();
                event.stopPropagation();

                var willOpen = !parent.classList.contains('is-open');

                // Close sibling submenus so both aren't open at once
                parents.forEach(function (other) {
                    if (other !== parent) {
                        other.classList.remove('is-open');
                        var otherTrigger = other.querySelector(':scope > .dropdown-item');
                        if (otherTrigger) {
                            otherTrigger.setAttribute('aria-expanded', 'false');
                        }
                    }
                });

                parent.classList.toggle('is-open', willOpen);
                trigger.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
            });
        });
    }

    /**
     * Synchronized hero banner typewriter + auto-slide controller.
     * Types out the active slide's title smoothly, pauses, then advances to the next slide.
     */
    function initHeroTypewriterSlider() {
        var carouselEl = document.getElementById('heroTravelCarousel');
        if (!carouselEl || typeof bootstrap === 'undefined') {
            return;
        }

        var carousel = bootstrap.Carousel.getOrCreateInstance(carouselEl, {
            interval: false,
            ride: false,
            wrap: true
        });

        var reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        var rafId = null;
        var slideTimer = null;

        function clearTimers() {
            if (rafId) {
                cancelAnimationFrame(rafId);
                rafId = null;
            }
            if (slideTimer) {
                clearTimeout(slideTimer);
                slideTimer = null;
            }
        }

        function typeActiveSlide() {
            clearTimers();

            var activeSlide = carouselEl.querySelector('.carousel-item.active');
            if (!activeSlide) {
                return;
            }

            var titleEl = activeSlide.querySelector('.hero-type-title');
            if (!titleEl) {
                return;
            }

            var fullText = titleEl.getAttribute('data-type-text') || '';
            if (reducedMotion) {
                titleEl.textContent = fullText;
                slideTimer = setTimeout(function () {
                    carousel.next();
                }, 4000);
                return;
            }

            // Group characters inside word wrappers so lines break only between words, never mid-word
            titleEl.textContent = '';
            var charSpans = [];
            var words = fullText.split(/(\s+)/);
            words.forEach(function (token) {
                if (/^\s+$/.test(token)) {
                    var spaceSpan = document.createElement('span');
                    spaceSpan.className = 'hero-type-char is-space';
                    spaceSpan.textContent = token;
                    titleEl.appendChild(spaceSpan);
                    charSpans.push(spaceSpan);
                } else if (token.length > 0) {
                    var wordSpan = document.createElement('span');
                    wordSpan.className = 'hero-type-word';
                    for (var j = 0; j < token.length; j++) {
                        var letterSpan = document.createElement('span');
                        letterSpan.className = 'hero-type-char';
                        letterSpan.textContent = token[j];
                        wordSpan.appendChild(letterSpan);
                        charSpans.push(letterSpan);
                    }
                    titleEl.appendChild(wordSpan);
                }
            });

            var cursorEl = document.createElement('span');
            cursorEl.className = 'hero-type-cursor';
            cursorEl.setAttribute('aria-hidden', 'true');
            titleEl.prepend(cursorEl);

            var charIndex = 0;
            var lastTime = performance.now();
            var charInterval = 75;

            function step(now) {
                if (now - lastTime >= charInterval) {
                    lastTime = now;
                    if (charIndex < charSpans.length) {
                        var currentChar = charSpans[charIndex];
                        currentChar.classList.add('is-typed');
                        currentChar.after(cursorEl);
                        charIndex += 1;
                    }
                }

                if (charIndex < charSpans.length) {
                    rafId = requestAnimationFrame(step);
                } else {
                    rafId = null;
                    slideTimer = setTimeout(function () {
                        carousel.next();
                    }, 2200);
                }
            }

            rafId = requestAnimationFrame(step);
        }

        carouselEl.addEventListener('slide.bs.carousel', function () {
            clearTimers();
        });

        carouselEl.addEventListener('slid.bs.carousel', function () {
            typeActiveSlide();
        });

        typeActiveSlide();
    }

    /**
     * Floating Scroll-to-Top button visibility and smooth scroll behaviour.
     */
    function initScrollToTop() {
        var btn = document.getElementById('scrollToTopBtn');
        if (!btn) {
            return;
        }

        var reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        function toggleVisibility() {
            var scrolled = window.scrollY || document.documentElement.scrollTop || 0;
            btn.classList.toggle('is-visible', scrolled > 280);
        }

        window.addEventListener('scroll', toggleVisibility, { passive: true });
        toggleVisibility();

        btn.addEventListener('click', function () {
            window.scrollTo({
                top: 0,
                behavior: reducedMotion ? 'auto' : 'smooth'
            });
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        initEnquiryModalPrefill();
        initEnquiryForms();
        initPackageFilters();
        initHeroQuickBar();
        initScrollAnimations();
        initHorizontalSliders();
        initMobileSubmenus();
        initHeroTypewriterSlider();
        initScrollToTop();
    });
})();
