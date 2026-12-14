<?php
/**
 * Central data store for Mahadev Travel Services.
 * Produces no HTML output.
 */

$businessInfo = [
    'name' => 'Mahadev Travel Services',
    'short_name' => 'Mahadev Travel',
    'site_url' => 'https://mahadevtravelservices.com',
    'tagline' => 'Thoughtful Travel Planning for Visas, Flights, Hotels, Passports & Curated Tours',
    'description' => 'Mahadev Travel Services is an enquiry-based travel agency helping individuals, families, and groups plan domestic and international journeys with personal guidance.',
    // Sample placeholder contact details (replace with verified client details before launch).
    'phone' => '+919899565432',
    'whatsapp' => '919899565432',
    'email' => 'mahadevtravelservices82@gmail.com',
    'address' => 'A-3, plot no.24, Sector 23, New Delhi, Delhi 110077',
    'office_hours' => 'Mon - Sat: 10:00 AM - 7:00 PM',
    'facebook' => 'https://www.facebook.com/mahadevtravelservices/',
    'instagram' => 'https://www.instagram.com/mahadevtravelservices/',
];

$navLinks = [
    [
        'key' => 'home',
        'label' => 'Home',
        'url' => 'index.php',
    ],
    [
        'key' => 'about',
        'label' => 'About Us',
        'url' => 'about.php',
    ],
    [
        'key' => 'tourist-visa',
        'label' => 'Tourist Visa',
        'url' => 'tourist-visa.php',
    ],
    [
        'key' => 'air-ticketing',
        'label' => 'Air Ticketing',
        'url' => 'air-ticketing.php',
    ],
    // [
    //     'key' => 'hotel-booking',
    //     'label' => 'Hotel Booking',
    //     'url' => 'hotel-booking.php',
    // ],
    [
        'key' => 'tour-packages',
        'label' => 'Tour Packages',
        'url' => 'tour-packages.php',
    ],
    [
        'key' => 'passport-assistance',
        'label' => 'Passport Assistance',
        'url' => 'passport-assistance.php',
    ],
    [
        'key' => 'contact',
        'label' => 'Contact Us',
        'url' => 'contact.php',
    ],
];

$services = [
    [
        'id' => 'tourist-visa',
        'title' => 'Tourist Visa Assistance',
        'short_title' => 'Tourist Visa',
        'url' => 'tourist-visa.php',
        'img' => 'assets/image/service-icon/visa.png',
        'icon' => 'bi-passport',
        'summary' => 'Hassle-free tourist visa assistance for your international travel.',
        'cta_label' => 'Enquire for Visa',
    ],
    [
        'id' => 'air-ticketing',
        'title' => 'Air Ticketing',
        'short_title' => 'Air Ticketing',
        'url' => 'air-ticketing.php',
        'img' => 'assets/image/service-icon/flight.png',
        'icon' => 'bi-airplane',
        'summary' => 'Convenient and competitive air ticket booking for global routes.',
        'cta_label' => 'Request Flight Quote',
    ],
    [
        'id' => 'hotel-booking',
        'title' => 'Hotel Booking Assistance',
        'short_title' => 'Hotel Booking',
        'url' => 'hotel-booking.php',
        'img' => 'assets/image/service-icon/hotel.png',
        'icon' => 'bi-building',
        'summary' => 'Handpicked hotels with comfort, value and great locations.',
        'cta_label' => 'Request Hotel Options',
    ],
    [
        'id' => 'tour-packages',
        'title' => 'Domestic & International Tour Packages',
        'short_title' => 'Tour Packages',
        'url' => 'tour-packages.php',
        'img' => 'assets/image/service-icon/earth.png',
        'icon' => 'bi-globe-asia-australia',
        'summary' => 'Curated tour packages for India and across the world.',
        'cta_label' => 'Explore Packages',
    ],
    [
        'id' => 'passport-assistance',
        'title' => 'Passport Assistance',
        'short_title' => 'Passport Assistance',
        'url' => 'passport-assistance.php',
        'img' => 'assets/image/service-icon/passport.png',
        'icon' => 'bi-file-earmark-check',
        'summary' => 'Guidance and support for new passport, renewal and related services.',
        'cta_label' => 'Get Passport Help',
    ],
];





$enquiryServiceOptions = [
    'Tourist Visa Assistance',
    'Air Ticketing',
    'Hotel Booking Assistance',
    'Domestic and International Tour Packages',
    'Passport Assistance',
    'General Travel Enquiry',
];

/**
 * Sample traveller testimonials (replace with verified client reviews before launch).
 */
$testimonials = [
    [
        'name'     => 'Rajesh Sharma',
        'initials' => 'RS',
        'service'  => 'Dubai Tour Package',
        'quote'    => 'Smooth itinerary planning for our family trip to Dubai. Hotel options and airport transfers were clearly explained before we confirmed.',
    ],
    [
        'name'     => 'Priya Verma',
        'initials' => 'PV',
        'service'  => 'Tourist Visa Assistance',
        'quote'    => 'The document checklist for our Schengen visa was organised and easy to follow. Every question was answered patiently on WhatsApp.',
    ],
    [
        'name'     => 'Amit Patel',
        'initials' => 'AP',
        'service'  => 'Kerala Holiday Package',
        'quote'    => 'Great coordination for Munnar, Thekkady, and Alleppey houseboat stays. Everything matched what was discussed during enquiry.',
    ],
    [
        'name'     => 'Neha Kapoor',
        'initials' => 'NK',
        'service'  => 'International Air Ticketing',
        'quote'    => 'Helpful comparison of flight timings and baggage limits for our Singapore trip. Saved us a lot of time comparing options.',
    ],
    [
        'name'     => 'Suresh Nair',
        'initials' => 'SN',
        'service'  => 'Passport Assistance',
        'quote'    => 'Clear guidance on renewal paperwork and appointment preparation. Made the entire process straightforward and stress-free.',
    ],
    [
        'name'     => 'Anjali Gupta',
        'initials' => 'AG',
        'service'  => 'Thailand Tour Package',
        'quote'    => 'Loved how flexible the Phuket and Bangkok itinerary was. Our hotel preferences were taken into account right from the first call.',
    ],
];

$touristVisaCountries = [
    [
        'name' => 'Canada',
        'flag_code' => 'ca',
        'visa_type' => 'Visitor Visa (TRV)',
        'notes' => 'Guidance for IRCC application forms, travel history, financial proof, and biometric appointment scheduling.',
    ],
    [
        'name' => 'Australia',
        'flag_code' => 'au',
        'visa_type' => 'Visitor Visa (Subclass 600)',
        'notes' => 'Document checklist for online ImmiAccount filing, employment/business proof, and itinerary support.',
    ],
    [
        'name' => 'USA',
        'flag_code' => 'us',
        'visa_type' => 'B1/B2 Tourist Visa',
        'notes' => 'Assistance with DS-160 form preparation, fee/appointment guidance, and supporting interview documentation.',
    ],
    [
        'name' => 'Singapore',
        'flag_code' => 'sg',
        'visa_type' => 'Tourist Visa',
        'notes' => 'Form 14A preparation, photo specification checks, flight/hotel alignment, and supporting financial records.',
    ],
    [
        'name' => 'Germany',
        'flag_code' => 'de',
        'visa_type' => 'Schengen Tourist Visa',
        'notes' => 'Schengen checklist covering cover letter, travel insurance, accommodation proof, and VFS appointment prep.',
    ],
    [
        'name' => 'UK',
        'flag_code' => 'gb',
        'visa_type' => 'Standard Visitor Visa',
        'notes' => 'Online application guidance, bank statement & income documentation review, and biometric centre prep.',
    ],
    [
        'name' => 'Brazil',
        'flag_code' => 'br',
        'visa_type' => 'Tourist Visa',
        'notes' => 'Guidance on current Brazil tourist entry requirements, e-visa/consular forms, and travel itinerary proof.',
    ],
    [
        'name' => 'Dubai',
        'flag_code' => 'ae',
        'visa_type' => 'UAE Tourist Visa',
        'notes' => 'Short-term Dubai / UAE tourist visa guidance, passport scan & photo checks, and return ticket alignment.',
    ],
    [
        'name' => 'Egypt',
        'flag_code' => 'eg',
        'visa_type' => 'Tourist Visa / e-Visa',
        'notes' => 'Checklist for Egypt e-Visa or sticker visa documentation, hotel confirmation, and passport validity.',
    ],
];

/**
 * Sample tour packages.
 * Clearly labelled as sample itineraries until final client pricing and schedules are confirmed.
 */
$tourPackages = [
    [
        'slug' => 'dubai-tour-package',
        'name' => 'Dubai City & Desert Highlights',
        'destination' => 'Dubai, UAE',
        'category' => 'International',
        'duration' => '5 Days / 4 Nights',
        'price_label' => 'Request a Quote',
        'is_sample' => true,
        'featured' => true,
        'image' => 'assets/image/international-package/dubai.jpg',
        'image_alt' => 'Dubai Marina waterfront and modern skyscrapers illuminated at sunset',
        'summary' => 'Sample 5-day itinerary covering Dubai Marina, Burj Khalifa observation deck, Desert Safari with BBQ dinner, and Abu Dhabi day excursion.',
        'inclusions' => [
            '4 nights hotel accommodation (category confirmed on enquiry)',
            'Daily breakfast at the hotel',
            'Dubai Marina evening dhow cruise with dinner',
            'Half-day Dubai city sightseeing tour',
            'Desert safari with dune bashing and evening entertainment',
            'Return airport transfers on private or sharing basis',
        ],
        'exclusions' => [
            'International airfare (available on separate quote)',
            'UAE tourist visa fees (assistance available)',
            'Tourism Dirham fee payable directly at hotel',
            'Personal expenses and optional activities',
        ],
        'itinerary' => [
            [
                'day' => 'Day 1',
                'title' => 'Arrival in Dubai & Marina Dhow Cruise',
                'description' => 'Meet and greet at Dubai International Airport, transfer to your hotel for check-in, and enjoy an evening dhow cruise along Dubai Marina.',
            ],
            [
                'day' => 'Day 2',
                'title' => 'Dubai City Tour & Burj Khalifa',
                'description' => 'Guided city sightseeing covering Jumeirah Mosque, Al Fahidi district, and photo stops, followed by evening visit to Dubai Mall and Burj Khalifa.',
            ],
            [
                'day' => 'Day 3',
                'title' => 'Desert Safari Adventure',
                'description' => 'Morning at leisure for shopping or relaxation. Afternoon departure for 4x4 desert dune bashing, camel ride, and traditional camp dinner.',
            ],
            [
                'day' => 'Day 4',
                'title' => 'Abu Dhabi Excursion (Optional) or Leisure',
                'description' => 'Full-day optional excursion to Sheikh Zayed Grand Mosque and Yas Island, or explore Miracle Garden and Global Village in season.',
            ],
            [
                'day' => 'Day 5',
                'title' => 'Departure',
                'description' => 'Breakfast at the hotel, check-out, and scheduled transfer to the airport for your return flight.',
            ],
        ],
    ],
    [
        'slug' => 'kerala-backwaters-escape',
        'name' => 'Kerala Hills & Backwaters Escape',
        'destination' => 'Munnar, Thekkady & Alleppey, India',
        'category' => 'Domestic',
        'duration' => '6 Days / 5 Nights',
        'price_label' => 'Request a Quote',
        'is_sample' => true,
        'featured' => true,
        'image' => 'assets/image/domestic/kerala.jpg',
        'image_alt' => 'Traditional wooden houseboat cruising along palm-lined Kerala backwaters at golden hour',
        'summary' => 'Sample domestic getaway blending misty Munnar tea gardens, Periyar wildlife surroundings in Thekkady, and a serene Alleppey houseboat stay.',
        'inclusions' => [
            '5 nights accommodation across Cochin, Munnar, Thekkady, and Alleppey',
            'Daily breakfast and houseboat meals during backwater stay',
            'Private air-conditioned vehicle for transfers and sightseeing',
            'Driver allowance, tolls, and parking charges',
        ],
        'exclusions' => [
            'Domestic flights or train tickets (available on request)',
            'Monument entry tickets and boating fees',
            'Lunches and dinners at hotels unless specified',
        ],
        'itinerary' => [
            [
                'day' => 'Day 1',
                'title' => 'Arrival in Cochin & Transfer to Munnar',
                'description' => 'Pickup from Cochin airport or railway station and scenic drive past Cheeyappara waterfalls to the hill station of Munnar.',
            ],
            [
                'day' => 'Day 2',
                'title' => 'Munnar Sightseeing',
                'description' => 'Visit Eravikulam National Park, Mattupetty Dam, Echo Point, and local tea museum.',
            ],
            [
                'day' => 'Day 3',
                'title' => 'Munnar to Thekkady',
                'description' => 'Drive through spice plantations to Thekkady. Optional Periyar Lake boat ride and evening cultural show.',
            ],
            [
                'day' => 'Day 4',
                'title' => 'Thekkady to Alleppey Houseboat',
                'description' => 'Proceed to Alleppey and board a traditional houseboat for an afternoon cruise through tranquil backwater canals.',
            ],
            [
                'day' => 'Day 5',
                'title' => 'Alleppey to Cochin',
                'description' => 'Disembark after breakfast and drive to Cochin for Fort Kochi, Chinese fishing nets, and local shopping.',
            ],
            [
                'day' => 'Day 6',
                'title' => 'Departure from Cochin',
                'description' => 'Transfer to Cochin airport or railway station for your onward journey.',
            ],
        ],
    ],
    [
        'slug' => 'thailand-island-explorer',
        'name' => 'Bangkok & Phuket Island Explorer',
        'destination' => 'Bangkok & Phuket, Thailand',
        'category' => 'International',
        'duration' => '6 Days / 5 Nights',
        'price_label' => 'Request a Quote',
        'is_sample' => true,
        'featured' => true,
        'image' => 'assets/image/international-package/thailand.jpg',
        'image_alt' => 'Turquoise sea, limestone cliffs, and a traditional longtail boat in southern Thailand',
        'summary' => 'Sample Thailand holiday pairing Phuket beaches and Phi Phi Island excursions with Bangkok temples and vibrant city markets.',
        'inclusions' => [
            '3 nights stay in Phuket and 2 nights stay in Bangkok',
            'Daily breakfast at hotels',
            'Phi Phi Island day tour by speedboat with lunch',
            'Bangkok half-day temple and city tour',
            'Airport and inter-city ground transfers',
        ],
        'exclusions' => [
            'International and domestic Thailand flights',
            'Thailand visa or arrival formalities if applicable',
            'National park entry fee payable locally on island tours',
        ],
        'itinerary' => [
            [
                'day' => 'Day 1',
                'title' => 'Arrive in Phuket',
                'description' => 'Airport pickup in Phuket, hotel check-in, and evening free to explore Patong or local beaches.',
            ],
            [
                'day' => 'Day 2',
                'title' => 'Phi Phi Island Day Excursion',
                'description' => 'Full-day island hopping tour with snorkelling stops, scenic bays, and buffet lunch.',
            ],
            [
                'day' => 'Day 3',
                'title' => 'Phuket City Highlights',
                'description' => 'Half-day Phuket tour covering viewpoints, Old Phuket Town, and Big Buddha.',
            ],
            [
                'day' => 'Day 4',
                'title' => 'Phuket to Bangkok',
                'description' => 'Transfer to Phuket airport for flight to Bangkok; check in and enjoy an evening river cruise or night market.',
            ],
            [
                'day' => 'Day 5',
                'title' => 'Bangkok Temples & Shopping',
                'description' => 'Guided visit to iconic Bangkok temples followed by free time at Pratunam or Siam shopping districts.',
            ],
            [
                'day' => 'Day 6',
                'title' => 'Departure from Bangkok',
                'description' => 'Breakfast and transfer to Suvarnabhumi or Don Mueang airport.',
            ],
        ],
    ],
    [
        'slug' => 'himachal-scenic-retreat',
        'name' => 'Shimla & Manali Scenic Retreat',
        'destination' => 'Shimla & Manali, India',
        'category' => 'Domestic',
        'duration' => '6 Days / 5 Nights',
        'price_label' => 'Request a Quote',
        'is_sample' => true,
        'featured' => false,
        'image' => 'assets/image/domestic/himachal.jpg',
        'image_alt' => 'Snow-capped Himalayan peaks and pine valleys in Himachal Pradesh at sunrise',
        'summary' => 'Sample mountain circuit covering Shimla Mall Road, Kufri, Kullu Valley, Solang Valley, and Manali town.',
        'inclusions' => [
            '5 nights hotel stay (2 nights Shimla, 3 nights Manali)',
            'Daily breakfast and dinner at the hotel',
            'Private cab from Delhi or Chandigarh and return',
            'Local sightseeing as per itinerary',
        ],
        'exclusions' => [
            'Adventure activities in Solang Valley or Rohtang Pass permits',
            'Heater charges if opted at hotels',
            'Lunches and personal expenses',
        ],
        'itinerary' => [
            [
                'day' => 'Day 1',
                'title' => 'Delhi / Chandigarh to Shimla',
                'description' => 'Scenic uphill drive to Shimla, hotel check-in, and evening stroll along The Ridge and Mall Road.',
            ],
            [
                'day' => 'Day 2',
                'title' => 'Kufri & Shimla Local Tour',
                'description' => 'Morning excursion to Kufri viewpoints and Jakhoo Temple area.',
            ],
            [
                'day' => 'Day 3',
                'title' => 'Shimla to Manali via Kullu',
                'description' => 'Drive along the Beas River valley through Sundernagar and Kullu before reaching Manali.',
            ],
            [
                'day' => 'Day 4',
                'title' => 'Solang Valley Excursion',
                'description' => 'Day trip to Solang Valley for mountain views and optional seasonal snow activities.',
            ],
            [
                'day' => 'Day 5',
                'title' => 'Manali Local Sightseeing',
                'description' => 'Visit Hadimba Devi Temple, Vashisht hot springs, Tibetan Monastery, and Old Manali.',
            ],
            [
                'day' => 'Day 6',
                'title' => 'Return Journey',
                'description' => 'Drive back to Chandigarh or Delhi for onward departure.',
            ],
        ],
    ],
    [
        'slug' => 'bali-cultural-getaway',
        'name' => 'Bali Beaches & Ubud Cultural Getaway',
        'destination' => 'Ubud & Kuta/Seminyak, Bali',
        'category' => 'International',
        'duration' => '6 Days / 5 Nights',
        'price_label' => 'Request a Quote',
        'is_sample' => true,
        'featured' => false,
        'image' => 'assets/image/international-package/bali.jpg',
        'image_alt' => 'Lush green terraced rice paddies and traditional Balinese temple gate in Ubud, Bali',
        'summary' => 'Sample Bali itinerary featuring Ubud rice terraces, Kintamani volcano views, Tanah Lot sunset, and Nusa Penida day trip options.',
        'inclusions' => [
            '5 nights accommodation with daily breakfast',
            'Private airport transfers in Bali',
            'Ubud & Kintamani full-day sightseeing tour',
            'Tanah Lot sunset temple visit',
        ],
        'exclusions' => [
            'International airfare to Denpasar (DPS)',
            'Indonesia Visa on Arrival fee',
            'Optional watersports and Nusa Penida ferry upgrades',
        ],
        'itinerary' => [
            [
                'day' => 'Day 1',
                'title' => 'Arrival in Bali',
                'description' => 'Meet at Ngurah Rai International Airport and transfer to your hotel in Seminyak or Kuta.',
            ],
            [
                'day' => 'Day 2',
                'title' => 'Water Sports & Uluwatu Sunset',
                'description' => 'Morning beach visit at Tanjung Benoa followed by Uluwatu cliff temple sunset.',
            ],
            [
                'day' => 'Day 3',
                'title' => 'Nusa Penida Island Day Trip (Optional)',
                'description' => 'Fast boat excursion to West Nusa Penida viewpoints or leisure day at the beach.',
            ],
            [
                'day' => 'Day 4',
                'title' => 'Transfer to Ubud & Kintamani Tour',
                'description' => 'Visit Tegalalang rice terraces, coffee plantation, and Mount Batur viewpoint before Ubud check-in.',
            ],
            [
                'day' => 'Day 5',
                'title' => 'Tanah Lot & Shopping',
                'description' => 'Visit Ubud art market and end the afternoon at the iconic sea temple of Tanah Lot.',
            ],
            [
                'day' => 'Day 6',
                'title' => 'Departure',
                'description' => 'Transfer to Denpasar airport for your flight home.',
            ],
        ],
    ],
    [
        'slug' => 'indonesia-tour-package',
        'name' => 'Indonesia Islands & Cultural Discovery',
        'destination' => 'Jakarta, Yogyakarta & Bali, Indonesia',
        'category' => 'International',
        'duration' => '7 Days / 6 Nights',
        'price_label' => 'Request a Quote',
        'is_sample' => true,
        'featured' => false,
        'image' => 'assets/image/international-package/indonesia.jpg',
        'image_alt' => 'Scenic volcanic landscape and lush greenery in Indonesia',
        'summary' => 'Sample Indonesia tour exploring Yogyakarta heritage temples, scenic volcano viewpoints, and coastal relaxation.',
        'inclusions' => [
            '6 nights hotel accommodation with daily breakfast',
            'Airport and inter-city ground transfers',
            'Guided temple and cultural sightseeing tours',
        ],
        'exclusions' => [
            'International and domestic airfare',
            'Indonesia visa formalities',
            'Personal expenses and optional activities',
        ],
        'itinerary' => [
            ['day' => 'Day 1', 'title' => 'Arrival in Jakarta / Yogyakarta', 'description' => 'Airport pickup, hotel check-in, and evening at leisure.'],
            ['day' => 'Day 2', 'title' => 'Heritage Temples & City Tour', 'description' => 'Guided visit to iconic cultural landmarks and local craft markets.'],
            ['day' => 'Day 3', 'title' => 'Volcano & Highland Excursion', 'description' => 'Full-day scenic excursion to mountain viewpoints and crater lakes.'],
            ['day' => 'Day 4', 'title' => 'Fly to Bali & Beach Check-in', 'description' => 'Transfer to airport for domestic flight to Bali and evening beach leisure.'],
            ['day' => 'Day 5', 'title' => 'Ubud & Cultural Sightseeing', 'description' => 'Visit rice terraces, local temples, and traditional art villages.'],
            ['day' => 'Day 6', 'title' => 'Coastal Leisure & Sunset', 'description' => 'Free day for watersports or spa relaxation followed by sunset tour.'],
            ['day' => 'Day 7', 'title' => 'Departure', 'description' => 'Check-out and airport transfer for your onward flight.'],
        ],
    ],
    [
        'slug' => 'bhutan-tour-package',
        'name' => 'Bhutan Himalayan Kingdom Tour',
        'destination' => 'Thimphu, Punakha & Paro, Bhutan',
        'category' => 'International',
        'duration' => '6 Days / 5 Nights',
        'price_label' => 'Request a Quote',
        'is_sample' => true,
        'featured' => false,
        'image' => 'assets/image/international-package/bhutan.jpg',
        'image_alt' => 'Himalayan monastery perched on mountain cliffs in Bhutan',
        'summary' => 'Sample Bhutan journey covering Thimphu dzongs, Dochula Pass, Punakha valley, and Paro Taktsang viewpoint.',
        'inclusions' => [
            '5 nights hotel accommodation with daily breakfast',
            'Private vehicle for Thimphu, Punakha, and Paro transfers',
            'Sightseeing as per sample itinerary',
        ],
        'exclusions' => [
            'Flights to Paro or Bagdogra transfers',
            'Sustainable Development Fee (SDF) & permit fees as applicable',
            'Monument entry tickets and personal expenses',
        ],
        'itinerary' => [
            ['day' => 'Day 1', 'title' => 'Arrival & Transfer to Thimphu', 'description' => 'Meet at Paro airport or Phuentsholing and drive to Thimphu.'],
            ['day' => 'Day 2', 'title' => 'Thimphu Sightseeing', 'description' => 'Visit Buddha Dordenma, Tashichho Dzong, and local handicraft markets.'],
            ['day' => 'Day 3', 'title' => 'Thimphu to Punakha via Dochula Pass', 'description' => 'Cross Dochula Pass for Himalayan views and visit Punakha Dzong.'],
            ['day' => 'Day 4', 'title' => 'Punakha to Paro', 'description' => 'Scenic drive to Paro and visit Paro Dzong and riverside town.'],
            ['day' => 'Day 5', 'title' => 'Paro Valley / Tiger’s Nest Excursion', 'description' => 'Day excursion to Taktsang Monastery viewpoint and Kyichu Lhakhang.'],
            ['day' => 'Day 6', 'title' => 'Departure', 'description' => 'Breakfast and transfer to Paro airport for your return flight.'],
        ],
    ],
    [
        'slug' => 'paris-tour-package',
        'name' => 'Paris Romantic City & Landmarks',
        'destination' => 'Paris, France',
        'category' => 'International',
        'duration' => '5 Days / 4 Nights',
        'price_label' => 'Request a Quote',
        'is_sample' => true,
        'featured' => false,
        'image' => 'assets/image/international-package/paris.jpg',
        'image_alt' => 'Eiffel Tower and Parisian boulevards at golden hour',
        'summary' => 'Sample Paris itinerary featuring Eiffel Tower, Seine River cruise, Louvre district, and Versailles day trip option.',
        'inclusions' => [
            '4 nights hotel stay in Paris with daily breakfast',
            'Return airport transfers in Paris',
            'City sightseeing tour and Seine River cruise',
        ],
        'exclusions' => [
            'International flights and Schengen tourist visa',
            'Optional Versailles or Disneyland Paris tickets',
            'City hotel taxes and personal expenses',
        ],
        'itinerary' => [
            ['day' => 'Day 1', 'title' => 'Arrival in Paris', 'description' => 'Airport pickup, hotel check-in, and evening stroll along Champs-Élysées.'],
            ['day' => 'Day 2', 'title' => 'Paris City Tour & Eiffel Tower', 'description' => 'Guided city highlights, Eiffel Tower visit, and evening Seine River cruise.'],
            ['day' => 'Day 3', 'title' => 'Louvre & Montmartre', 'description' => 'Explore Louvre courtyard, Notre-Dame area, and artistic Montmartre hill.'],
            ['day' => 'Day 4', 'title' => 'Versailles or Disneyland (Optional)', 'description' => 'Full-day optional excursion or shopping at Galeries Lafayette.'],
            ['day' => 'Day 5', 'title' => 'Departure', 'description' => 'Breakfast and transfer to Paris airport.'],
        ],
    ],
    [
        'slug' => 'london-tour-package',
        'name' => 'London Royal Heritage & City Explorer',
        'destination' => 'London, United Kingdom',
        'category' => 'International',
        'duration' => '5 Days / 4 Nights',
        'price_label' => 'Request a Quote',
        'is_sample' => true,
        'featured' => false,
        'image' => 'assets/image/international-package/london.jpg',
        'image_alt' => 'London Tower Bridge and River Thames skyline',
        'summary' => 'Sample London holiday covering Buckingham Palace, Tower Bridge, London Eye, and optional Windsor or Oxford excursion.',
        'inclusions' => [
            '4 nights hotel accommodation in London with breakfast',
            'Return airport transfers',
            'Hop-on hop-off city tour and Thames river cruise',
        ],
        'exclusions' => [
            'International airfare and UK Standard Visitor Visa',
            'Optional attraction tickets and meals not listed',
        ],
        'itinerary' => [
            ['day' => 'Day 1', 'title' => 'Arrival in London', 'description' => 'Meet at Heathrow or Gatwick airport and transfer to your hotel.'],
            ['day' => 'Day 2', 'title' => 'London Landmarks & London Eye', 'description' => 'See Big Ben, Westminster Abbey, Buckingham Palace, and ride the London Eye.'],
            ['day' => 'Day 3', 'title' => 'Tower of London & River Thames', 'description' => 'Visit Tower Bridge area, Thames cruise, and Covent Garden markets.'],
            ['day' => 'Day 4', 'title' => 'Windsor / Oxford Day Trip (Optional)', 'description' => 'Optional full-day countryside tour or Oxford Street shopping.'],
            ['day' => 'Day 5', 'title' => 'Departure', 'description' => 'Check-out and transfer to airport for your onward flight.'],
        ],
    ],
    [
        'slug' => 'italy-tour-package',
        'name' => 'Classic Italy: Rome, Florence & Venice',
        'destination' => 'Rome, Florence & Venice, Italy',
        'category' => 'International',
        'duration' => '7 Days / 6 Nights',
        'price_label' => 'Request a Quote',
        'is_sample' => true,
        'featured' => false,
        'image' => 'assets/image/international-package/italy.jpg',
        'image_alt' => 'Historic Roman Colosseum and Italian architecture at sunset',
        'summary' => 'Sample Italian circuit linking ancient Rome, Renaissance Florence, and the canals of Venice.',
        'inclusions' => [
            '6 nights hotel accommodation across Rome, Florence, and Venice',
            'Daily breakfast at hotels',
            'Inter-city high-speed train transfers',
        ],
        'exclusions' => [
            'International flights and Schengen tourist visa',
            'City tourist taxes and monument entry tickets',
        ],
        'itinerary' => [
            ['day' => 'Day 1', 'title' => 'Arrive in Rome', 'description' => 'Airport transfer, check-in, and evening walk around Piazza Navona.'],
            ['day' => 'Day 2', 'title' => 'Rome & Vatican Highlights', 'description' => 'Visit Colosseum exterior, Trevi Fountain, and Vatican City district.'],
            ['day' => 'Day 3', 'title' => 'Rome to Florence', 'description' => 'High-speed train to Florence; explore Duomo and Ponte Vecchio.'],
            ['day' => 'Day 4', 'title' => 'Florence & Pisa Excursion', 'description' => 'Optional half-day trip to Leaning Tower of Pisa and Tuscan hills.'],
            ['day' => 'Day 5', 'title' => 'Florence to Venice', 'description' => 'Train to Venice; stroll St. Mark’s Square and Rialto Bridge.'],
            ['day' => 'Day 6', 'title' => 'Venice Islands Tour', 'description' => 'Explore Murano and Burano islands or enjoy a classic gondola ride.'],
            ['day' => 'Day 7', 'title' => 'Departure from Venice', 'description' => 'Transfer to Venice airport for your return flight.'],
        ],
    ],
    [
        'slug' => 'france-tour-package',
        'name' => 'France Highlights: Paris & French Riviera',
        'destination' => 'Paris & Nice, France',
        'category' => 'International',
        'duration' => '6 Days / 5 Nights',
        'price_label' => 'Request a Quote',
        'is_sample' => true,
        'featured' => false,
        'image' => 'assets/image/international-package/france.jpg',
        'image_alt' => 'Scenic Mediterranean coastline of the French Riviera in Nice',
        'summary' => 'Sample France itinerary combining Parisian boulevards with the Mediterranean coast of Nice and Monaco.',
        'inclusions' => [
            '5 nights hotel stay (3 nights Paris, 2 nights Nice)',
            'Daily breakfast and TGV train between Paris and Nice',
            'City orientation tours',
        ],
        'exclusions' => [
            'International flights and Schengen visa',
            'Optional Monaco/Eze excursion and personal expenses',
        ],
        'itinerary' => [
            ['day' => 'Day 1', 'title' => 'Arrival in Paris', 'description' => 'Airport transfer, hotel check-in, and evening leisure.'],
            ['day' => 'Day 2', 'title' => 'Paris Sightseeing', 'description' => 'Guided tour of Eiffel Tower area, Arc de Triomphe, and Seine cruise.'],
            ['day' => 'Day 3', 'title' => 'Paris Leisure & Shopping', 'description' => 'Explore local cafés, museums, and shopping avenues.'],
            ['day' => 'Day 4', 'title' => 'TGV Train to Nice', 'description' => 'Scenic high-speed train south to Nice; stroll Promenade des Anglais.'],
            ['day' => 'Day 5', 'title' => 'French Riviera Excursion', 'description' => 'Optional day trip to Eze village and Monaco coastline.'],
            ['day' => 'Day 6', 'title' => 'Departure from Nice', 'description' => 'Transfer to Nice airport for onward flight.'],
        ],
    ],
    [
        'slug' => 'germany-tour-package',
        'name' => 'Germany Castles & Cities Explorer',
        'destination' => 'Munich, Frankfurt & Berlin, Germany',
        'category' => 'International',
        'duration' => '6 Days / 5 Nights',
        'price_label' => 'Request a Quote',
        'is_sample' => true,
        'featured' => false,
        'image' => 'assets/image/international-package/germany.jpg',
        'image_alt' => 'Historic German town square and Bavarian architecture',
        'summary' => 'Sample Germany tour featuring Munich old town, Bavarian castle excursions, and vibrant Berlin landmarks.',
        'inclusions' => [
            '5 nights hotel stay with daily breakfast',
            'Inter-city rail passes / transfers',
            'Munich & Berlin city sightseeing tours',
        ],
        'exclusions' => [
            'International airfare and Schengen tourist visa',
            'Castle entry tickets and personal expenses',
        ],
        'itinerary' => [
            ['day' => 'Day 1', 'title' => 'Arrive in Munich', 'description' => 'Airport pickup, hotel check-in, and evening walk at Marienplatz.'],
            ['day' => 'Day 2', 'title' => 'Bavarian Castle Excursion', 'description' => 'Day trip toward Neuschwanstein Castle and Alpine foothills.'],
            ['day' => 'Day 3', 'title' => 'Munich to Berlin', 'description' => 'ICE high-speed train to Berlin and evening Kurfürstendamm stroll.'],
            ['day' => 'Day 4', 'title' => 'Berlin Landmarks Tour', 'description' => 'See Brandenburg Gate, Reichstag, Museum Island, and Berlin Wall Memorial.'],
            ['day' => 'Day 5', 'title' => 'Potsdam or Leisure Day', 'description' => 'Optional Potsdam Sanssouci tour or shopping in Berlin.'],
            ['day' => 'Day 6', 'title' => 'Departure', 'description' => 'Airport transfer for your flight home.'],
        ],
    ],
    [
        'slug' => 'mauritius-tour-package',
        'name' => 'Mauritius Island Beaches & Lagoons',
        'destination' => 'North & South Coast, Mauritius',
        'category' => 'International',
        'duration' => '6 Days / 5 Nights',
        'price_label' => 'Request a Quote',
        'is_sample' => true,
        'featured' => false,
        'image' => 'assets/image/international-package/mauritius.jpg',
        'image_alt' => 'Turquoise lagoon and palm-fringed beach in Mauritius',
        'summary' => 'Sample Mauritius beach holiday with Île aux Cerfs island trip, North & South island tours, and resort relaxation.',
        'inclusions' => [
            '5 nights resort accommodation with breakfast and dinner',
            'Return airport transfers in Mauritius',
            'Île aux Cerfs, North Island, and South Island sightseeing tours',
        ],
        'exclusions' => [
            'International airfare',
            'Optional watersports and personal expenses',
        ],
        'itinerary' => [
            ['day' => 'Day 1', 'title' => 'Arrival in Mauritius', 'description' => 'Meet at SSR International Airport and transfer to your beach resort.'],
            ['day' => 'Day 2', 'title' => 'Île aux Cerfs Island Excursion', 'description' => 'Speedboat transfer to Île aux Cerfs for beaches and lagoon views.'],
            ['day' => 'Day 3', 'title' => 'North Island Tour', 'description' => 'Visit Port Louis waterfront, Caudan market, and Pamplemousses Botanical Garden.'],
            ['day' => 'Day 4', 'title' => 'South Island Tour', 'description' => 'Explore Chamarel Seven Coloured Earths, Grand Bassin, and Trou aux Cerfs.'],
            ['day' => 'Day 5', 'title' => 'Resort Leisure Day', 'description' => 'Relax by the beach or enjoy optional catamaran / snorkelling activities.'],
            ['day' => 'Day 6', 'title' => 'Departure', 'description' => 'Breakfast and transfer to Mauritius airport.'],
        ],
    ],
    [
        'slug' => 'vietnam-tour-package',
        'name' => 'Vietnam Heritage & Ha Long Bay',
        'destination' => 'Hanoi, Ha Long Bay & Ho Chi Minh City, Vietnam',
        'category' => 'International',
        'duration' => '6 Days / 5 Nights',
        'price_label' => 'Request a Quote',
        'is_sample' => true,
        'featured' => false,
        'image' => 'assets/image/international-package/vietnam.jpg',
        'image_alt' => 'Limestone karsts and emerald water cruise in Ha Long Bay, Vietnam',
        'summary' => 'Sample Vietnam tour pairing Hanoi Old Quarter, Ha Long Bay cruise, and southern Cu Chi & Mekong highlights.',
        'inclusions' => [
            '5 nights accommodation (hotels + Ha Long Bay cruise)',
            'Daily breakfast and cruise meals',
            'Airport transfers and guided sightseeing',
        ],
        'exclusions' => [
            'International & domestic flights',
            'Vietnam e-Visa fees (assistance available)',
        ],
        'itinerary' => [
            ['day' => 'Day 1', 'title' => 'Arrival in Hanoi', 'description' => 'Airport pickup and evening walk around Hoan Kiem Lake and Old Quarter.'],
            ['day' => 'Day 2', 'title' => 'Hanoi to Ha Long Bay Cruise', 'description' => 'Drive to Ha Long Bay and board an overnight cruise among limestone islands.'],
            ['day' => 'Day 3', 'title' => 'Ha Long Bay to Hanoi & Fly South', 'description' => 'Morning Tai Chi and cave visit, return to Hanoi for flight to Ho Chi Minh City.'],
            ['day' => 'Day 4', 'title' => 'Cu Chi Tunnels & City Tour', 'description' => 'Visit Cu Chi Tunnels and iconic Saigon landmarks.'],
            ['day' => 'Day 5', 'title' => 'Mekong Delta Excursion', 'description' => 'Day trip to Mekong river canals, orchards, and local villages.'],
            ['day' => 'Day 6', 'title' => 'Departure', 'description' => 'Transfer to Tan Son Nhat airport for your return flight.'],
        ],
    ],
    [
        'slug' => 'china-tour-package',
        'name' => 'China Icons: Beijing & Shanghai',
        'destination' => 'Beijing & Shanghai, China',
        'category' => 'International',
        'duration' => '6 Days / 5 Nights',
        'price_label' => 'Request a Quote',
        'is_sample' => true,
        'featured' => false,
        'image' => 'assets/image/international-package/china.jpg',
        'image_alt' => 'The Great Wall of China winding across misty mountain ridges',
        'summary' => 'Sample China itinerary exploring the Great Wall, Forbidden City, bullet train travel, and Shanghai’s Bund skyline.',
        'inclusions' => [
            '5 nights hotel accommodation with daily breakfast',
            'High-speed train between Beijing and Shanghai',
            'Guided Great Wall and city sightseeing',
        ],
        'exclusions' => [
            'International flights and China tourist visa',
            'Monument entry tickets and personal expenses',
        ],
        'itinerary' => [
            ['day' => 'Day 1', 'title' => 'Arrive in Beijing', 'description' => 'Airport transfer, hotel check-in, and evening at leisure.'],
            ['day' => 'Day 2', 'title' => 'Great Wall Excursion', 'description' => 'Full-day tour to the Great Wall and Olympic Park photo stop.'],
            ['day' => 'Day 3', 'title' => 'Forbidden City & Temple of Heaven', 'description' => 'Guided tour of imperial Beijing landmarks and local markets.'],
            ['day' => 'Day 4', 'title' => 'Bullet Train to Shanghai', 'description' => 'High-speed rail to Shanghai; evening walk along The Bund.'],
            ['day' => 'Day 5', 'title' => 'Shanghai City Highlights', 'description' => 'Visit Yu Garden, Nanjing Road, and Pudong skyline viewpoints.'],
            ['day' => 'Day 6', 'title' => 'Departure', 'description' => 'Transfer to Shanghai Pudong airport for your onward flight.'],
        ],
    ],
    [
        'slug' => 'singapore-tour-package',
        'name' => 'Singapore City, Gardens & Sentosa',
        'destination' => 'Singapore',
        'category' => 'International',
        'duration' => '5 Days / 4 Nights',
        'price_label' => 'Request a Quote',
        'is_sample' => true,
        'featured' => false,
        'image' => 'assets/image/international-package/singapore.jpg',
        'image_alt' => 'Marina Bay Sands and Singapore waterfront skyline at twilight',
        'summary' => 'Sample Singapore family holiday covering Gardens by the Bay, Sentosa Island, Night Safari, and Universal Studios options.',
        'inclusions' => [
            '4 nights hotel stay in Singapore with daily breakfast',
            'Return airport transfers',
            'Half-day Singapore city tour and Sentosa Island excursion',
        ],
        'exclusions' => [
            'International airfare and Singapore tourist visa',
            'Optional Universal Studios or attraction upgrades',
        ],
        'itinerary' => [
            ['day' => 'Day 1', 'title' => 'Arrival & Night Safari (Optional)', 'description' => 'Arrive at Changi Airport, check in, and enjoy an optional Night Safari tour.'],
            ['day' => 'Day 2', 'title' => 'Singapore City & Gardens by the Bay', 'description' => 'See Merlion Park, Marina Bay, Chinatown, and Gardens by the Bay conservatories.'],
            ['day' => 'Day 3', 'title' => 'Sentosa Island Fun', 'description' => 'Cable car ride to Sentosa, beach promenade, and Wings of Time evening show.'],
            ['day' => 'Day 4', 'title' => 'Universal Studios or Orchard Shopping', 'description' => 'Full day for theme park fun or shopping along Orchard Road.'],
            ['day' => 'Day 5', 'title' => 'Departure', 'description' => 'Transfer to Changi Airport for your flight home.'],
        ],
    ],
    [
        'slug' => 'goa-beach-holiday',
        'name' => 'Goa Beaches & Heritage Getaway',
        'destination' => 'North & South Goa, India',
        'category' => 'Domestic',
        'duration' => '4 Days / 3 Nights',
        'price_label' => 'Request a Quote',
        'is_sample' => true,
        'featured' => false,
        'image' => 'assets/image/domestic/goa.jpg',
        'image_alt' => 'Palm trees and golden sandy beach coastline in Goa, India',
        'summary' => 'Sample Goa holiday blending North Goa beaches and forts with South Goa’s serene coast and Old Goa churches.',
        'inclusions' => [
            '3 nights resort accommodation with daily breakfast',
            'Return airport or railway station transfers',
            'North & South Goa sightseeing by private cab',
        ],
        'exclusions' => [
            'Flights or train tickets',
            'Watersports and personal expenses',
        ],
        'itinerary' => [
            ['day' => 'Day 1', 'title' => 'Arrival in Goa', 'description' => 'Pickup from Goa airport/station, resort check-in, and evening beach walk.'],
            ['day' => 'Day 2', 'title' => 'North Goa Sightseeing', 'description' => 'Visit Fort Aguada, Calangute, Baga, and Anjuna viewpoints.'],
            ['day' => 'Day 3', 'title' => 'Old Goa & South Goa', 'description' => 'Explore Basilica of Bom Jesus, Dona Paula, and peaceful South Goa beaches.'],
            ['day' => 'Day 4', 'title' => 'Departure', 'description' => 'Check-out and transfer to airport or railway station.'],
        ],
    ],
    [
        'slug' => 'kashmir-valley-paradise',
        'name' => 'Kashmir: Srinagar, Gulmarg & Pahalgam',
        'destination' => 'Srinagar, Gulmarg & Pahalgam, India',
        'category' => 'Domestic',
        'duration' => '6 Days / 5 Nights',
        'price_label' => 'Request a Quote',
        'is_sample' => true,
        'featured' => false,
        'image' => 'assets/image/domestic/kashmir.jpg',
        'image_alt' => 'Traditional wooden shikara boats on Dal Lake surrounded by mountains in Kashmir',
        'summary' => 'Sample Kashmir itinerary featuring Dal Lake shikara ride, Mughal Gardens, Gulmarg meadows, and Pahalgam valley.',
        'inclusions' => [
            '5 nights stay (hotels + 1 night Dal Lake houseboat)',
            'Daily breakfast and dinner',
            'Private cab for transfers and sightseeing',
        ],
        'exclusions' => [
            'Airfare to Srinagar',
            'Gulmarg Gondola tickets and pony rides',
        ],
        'itinerary' => [
            ['day' => 'Day 1', 'title' => 'Arrive in Srinagar & Shikara Ride', 'description' => 'Airport pickup, check in to houseboat/hotel, and evening shikara ride on Dal Lake.'],
            ['day' => 'Day 2', 'title' => 'Srinagar Mughal Gardens', 'description' => 'Visit Nishat Bagh, Shalimar Bagh, and Shankaracharya Temple viewpoint.'],
            ['day' => 'Day 3', 'title' => 'Gulmarg Day Excursion', 'description' => 'Drive to Gulmarg meadows with optional Gondola cable car ride.'],
            ['day' => 'Day 4', 'title' => 'Srinagar to Pahalgam', 'description' => 'Drive past saffron fields to Pahalgam along the Lidder River.'],
            ['day' => 'Day 5', 'title' => 'Pahalgam Sightseeing & Return', 'description' => 'Explore Aru or Betaab Valley and return to Srinagar.'],
            ['day' => 'Day 6', 'title' => 'Departure', 'description' => 'Transfer to Srinagar airport for your return flight.'],
        ],
    ],
    [
        'slug' => 'rajasthan-heritage-tour',
        'name' => 'Royal Rajasthan Heritage Circuit',
        'destination' => 'Jaipur, Jodhpur & Udaipur, India',
        'category' => 'Domestic',
        'duration' => '7 Days / 6 Nights',
        'price_label' => 'Request a Quote',
        'is_sample' => true,
        'featured' => false,
        'image' => 'https://images.unsplash.com/photo-1477587458883-47145ed94245?auto=format&fit=crop&w=1200&q=80',
        'image_alt' => 'Grand sandstone palace overlooking a calm lake in Rajasthan at sunset',
        'summary' => 'Sample heritage journey across Jaipur’s Amber Fort, Jodhpur’s Mehrangarh Fort, and the lakeside palaces of Udaipur.',
        'inclusions' => [
            '6 nights hotel stay (2 Jaipur, 2 Jodhpur, 2 Udaipur)',
            'Daily breakfast at hotels',
            'Private air-conditioned car for entire circuit',
            'All tolls, state taxes, and driver allowance',
        ],
        'exclusions' => [
            'Flights or train fares',
            'Fort and museum entry tickets',
            'Guided monument fees and boat rides',
        ],
        'itinerary' => [
            [
                'day' => 'Day 1',
                'title' => 'Arrival in Jaipur',
                'description' => 'Arrive in Jaipur, check in, and visit Birla Mandir or Chokhi Dhani in the evening.',
            ],
            [
                'day' => 'Day 2',
                'title' => 'Jaipur Forts & Pink City',
                'description' => 'Explore Amber Fort, Jal Mahal, Hawa Mahal, City Palace, and Jantar Mantar.',
            ],
            [
                'day' => 'Day 3',
                'title' => 'Jaipur to Jodhpur',
                'description' => 'Drive to the Blue City of Jodhpur and relax at leisure.',
            ],
            [
                'day' => 'Day 4',
                'title' => 'Jodhpur Heritage Sightseeing',
                'description' => 'Visit Mehrangarh Fort, Jaswant Thada, and Clock Tower bazaar.',
            ],
            [
                'day' => 'Day 5',
                'title' => 'Jodhpur to Udaipur',
                'description' => 'Drive to Udaipur with an optional stop at Ranakpur Jain Temple en route.',
            ],
            [
                'day' => 'Day 6',
                'title' => 'Udaipur Lakes & Palaces',
                'description' => 'Tour City Palace, Saheliyon Ki Bari, and enjoy an evening boat ride on Lake Pichola.',
            ],
            [
                'day' => 'Day 7',
                'title' => 'Departure from Udaipur',
                'description' => 'Transfer to Udaipur airport or railway station.',
            ],
        ],
    ],
];

if (!function_exists('mts_asset_image')) {
    /**
     * Returns the local downloaded image path if it exists in assets/image/,
     * otherwise falls back to the remote URL until download-images.php is run.
     */
    function mts_asset_image(string $localRelPath, string $remoteUrl): string
    {
        $fullPath = __DIR__ . '/../' . ltrim($localRelPath, '/');
        if (is_file($fullPath) && filesize($fullPath) > 0) {
            return $localRelPath;
        }
        return $remoteUrl;
    }
}

foreach ($touristVisaCountries as &$visaCountry) {
    $flagCode = $visaCountry['flag_code'];
    $localFlagPath = 'assets/image/flags/' . $flagCode . '.png';
    $remoteFlagUrl = 'https://flagcdn.com/w80/' . $flagCode . '.png';
    $visaCountry['local_flag'] = $localFlagPath;
    $visaCountry['remote_flag'] = $remoteFlagUrl;
    $visaCountry['flag_image'] = mts_asset_image($localFlagPath, $remoteFlagUrl);
}
unset($visaCountry);

foreach ($tourPackages as &$pkgItem) {
    $subFolder = (($pkgItem['category'] ?? '') === 'Domestic') ? 'domestic' : 'international';
    $localPkgPath = 'assets/image/packages/' . $subFolder . '/' . $pkgItem['slug'] . '.jpg';
    $pkgItem['local_image'] = $localPkgPath;
    $pkgItem['remote_image'] = $pkgItem['image'];
    $pkgItem['image'] = mts_asset_image($localPkgPath, $pkgItem['remote_image']);
}
unset($pkgItem);

if (!function_exists('mts_is_valid_indian_mobile')) {
    /**
     * Validate a 10-digit Indian mobile number starting with 6, 7, 8, or 9.
     */
    function mts_is_valid_indian_mobile(string $mobile): bool
    {
        return preg_match('/^[6-9]\d{9}$/', trim($mobile)) === 1;
    }
}

