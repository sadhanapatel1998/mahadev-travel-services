# Mahadev Travel Services

A responsive, content-driven, enquiry-based multi-page travel agency website built with **plain PHP**, **HTML5**, **Bootstrap 5**, **custom CSS**, and **vanilla JavaScript**.

## Project Structure

```text
mahadev-travel-services/
├── index.php                  # Home page (hero, 5 services, featured packages, enquiry CTA)
├── about.php                  # About Us & how the team helps travellers plan and enquire
├── tourist-visa.php           # Tourist visa assistance, checklists & destination enquiry CTAs
├── air-ticketing.php          # Domestic & international flight booking assistance
├── hotel-booking.php          # Hotel booking assistance
├── tour-packages.php          # Tour package listing with category filters
├── tour-package.php           # Reusable package detail page (?slug=...) with 404 handling
├── passport-assistance.php    # Fresh passport & renewal guidance
├── contact.php                # Dynamic contact details & general enquiry form
├── layout.php                 # Shared layout wrapper rendering $content between header & footer
├── includes/
│   ├── data.php               # Business details, navigation links, services & sample packages
│   ├── header.php             # Document head, skip link, dynamic utility bar & primary navigation
│   └── footer.php             # Shared footer, dynamic contact block, shared enquiry modal & scripts
├── assets/
│   ├── css/style.css          # Deep navy, warm saffron, and ivory theme styles
│   └── js/main.js             # Modal prefill, validation, WhatsApp link builder & package filters
└── README.md
```

## Architecture & Key Features

- **Shared PHP Layout (`layout.php`)**: Every public page buffers its `<main id="main-content">` markup into `$content` via `ob_start()` / `ob_get_clean()` and renders through `layout.php`.
- **Flat Navigation**: Exact 8-link order (`Home | About Us | Tourist Visa | Air Ticketing | Hotel Booking | Tour Packages | Passport Assistance | Contact Us`) with active link highlighting, mobile hamburger menu, and a separate **Get a Quote** button.
- **Dynamic Contact Details (`includes/data.php`)**: Phone, WhatsApp, email, address, and office hours are rendered only when configured in `$businessInfo`.
- **WhatsApp Enquiry Flow**: The shared enquiry modal (`#enquiryModal`) and Contact page form (`#contactEnquiryForm`) validate required fields, prefill service/package context from CTAs, and open `https://wa.me/...` with a URL-encoded message. When `$businessInfo['whatsapp']` is empty, a clear unavailable state is displayed.
- **Sample Tour Packages & 404 Handling**: `tour-package.php?slug=...` renders day-wise itineraries and inclusions from `$tourPackages`, and returns HTTP `404` with a friendly error page through `layout.php` when the slug is missing or invalid.

## Configuration

1. Place this folder inside your PHP web server document root (for example, `c:\xampp\htdocs\dashboard\mahadev-travel-services`).
2. Open `includes/data.php` and update `$businessInfo`:
   - `phone`: Display phone number (e.g., `'+91 98765 43210'`)
   - `whatsapp`: Digits with country code (e.g., `'919876543210'`) to activate the WhatsApp enquiry forms
   - `email`, `address`, and `office_hours`: Populated automatically wherever rendered
3. Replace the sample entries in `$tourPackages` with confirmed client packages and pricing when ready.
