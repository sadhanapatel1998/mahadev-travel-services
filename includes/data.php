<?php
/**
 * Central data store for Mahadev Travel Services.
 * Produces no HTML output.
 */

$businessInfo = [
    'name'         => 'Mahadev Travel Services',
    'short_name'   => 'Mahadev Travel',
    'tagline'      => 'Thoughtful Travel Planning for Visas, Flights, Hotels, Passports & Curated Tours',
    'description'  => 'Mahadev Travel Services is an enquiry-based travel agency helping individuals, families, and groups plan domestic and international journeys with personal guidance.',
    // Sample placeholder contact details (replace with verified client details before launch).
    'phone'        => '+91 98765 43210',
    'whatsapp'     => '919876543210',
    'email'        => 'info@mahadevtravelservices.example',
    'address'      => 'Shop No. 12, Sample Travel Arcade, New Delhi - 110001',
    'office_hours' => 'Mon - Sat: 10:00 AM - 7:00 PM',
];

$navLinks = [
    [
        'key'   => 'home',
        'label' => 'Home',
        'url'   => 'index.php',
    ],
    [
        'key'   => 'about',
        'label' => 'About Us',
        'url'   => 'about.php',
    ],
    [
        'key'   => 'tourist-visa',
        'label' => 'Tourist Visa',
        'url'   => 'tourist-visa.php',
    ],
    [
        'key'   => 'air-ticketing',
        'label' => 'Air Ticketing',
        'url'   => 'air-ticketing.php',
    ],
    [
        'key'   => 'hotel-booking',
        'label' => 'Hotel Booking',
        'url'   => 'hotel-booking.php',
    ],
    [
        'key'   => 'tour-packages',
        'label' => 'Tour Packages',
        'url'   => 'tour-packages.php',
    ],
    [
        'key'   => 'passport-assistance',
        'label' => 'Passport Assistance',
        'url'   => 'passport-assistance.php',
    ],
    [
        'key'   => 'contact',
        'label' => 'Contact Us',
        'url'   => 'contact.php',
    ],
];

$services = [
    [
        'id'          => 'tourist-visa',
        'title'       => 'Tourist Visa Assistance',
        'short_title' => 'Tourist Visa',
        'url'         => 'tourist-visa.php',
        'icon'        => 'bi-passport',
        'summary'     => 'Structured document checklists, application form support, and appointment guidance for major international destinations.',
        'cta_label'   => 'Enquire for Visa',
    ],
    [
        'id'          => 'air-ticketing',
        'title'       => 'Air Ticketing',
        'short_title' => 'Air Ticketing',
        'url'         => 'air-ticketing.php',
        'icon'        => 'bi-airplane',
        'summary'     => 'Domestic and international flight itinerary options with clear baggage, layover, and fare-rule comparisons.',
        'cta_label'   => 'Request Flight Quote',
    ],
    [
        'id'          => 'hotel-booking',
        'title'       => 'Hotel Booking Assistance',
        'short_title' => 'Hotel Booking',
        'url'         => 'hotel-booking.php',
        'icon'        => 'bi-building',
        'summary'     => 'Curated accommodation options tailored to your budget, preferred neighbourhoods, and family or group needs.',
        'cta_label'   => 'Request Hotel Options',
    ],
    [
        'id'          => 'tour-packages',
        'title'       => 'Domestic & International Tour Packages',
        'short_title' => 'Tour Packages',
        'url'         => 'tour-packages.php',
        'icon'        => 'bi-globe-asia-australia',
        'summary'     => 'Sample and custom-built holiday itineraries across India and popular international destinations, confirmed personally.',
        'cta_label'   => 'Explore Packages',
    ],
    [
        'id'          => 'passport-assistance',
        'title'       => 'Passport Assistance',
        'short_title' => 'Passport Assistance',
        'url'         => 'passport-assistance.php',
        'icon'        => 'bi-file-earmark-check',
        'summary'     => 'Step-by-step guidance for fresh passport applications, renewals, and required supporting documentation.',
        'cta_label'   => 'Get Passport Help',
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

$touristVisaCountries = [
    [
        'name'      => 'Canada',
        'flag_code' => 'ca',
        'visa_type' => 'Visitor Visa (TRV)',
        'notes'     => 'Guidance for IRCC application forms, travel history, financial proof, and biometric appointment scheduling.',
    ],
    [
        'name'      => 'Australia',
        'flag_code' => 'au',
        'visa_type' => 'Visitor Visa (Subclass 600)',
        'notes'     => 'Document checklist for online ImmiAccount filing, employment/business proof, and itinerary support.',
    ],
    [
        'name'      => 'USA',
        'flag_code' => 'us',
        'visa_type' => 'B1/B2 Tourist Visa',
        'notes'     => 'Assistance with DS-160 form preparation, fee/appointment guidance, and supporting interview documentation.',
    ],
    [
        'name'      => 'Singapore',
        'flag_code' => 'sg',
        'visa_type' => 'Tourist Visa',
        'notes'     => 'Form 14A preparation, photo specification checks, flight/hotel alignment, and supporting financial records.',
    ],
    [
        'name'      => 'Germany',
        'flag_code' => 'de',
        'visa_type' => 'Schengen Tourist Visa',
        'notes'     => 'Schengen checklist covering cover letter, travel insurance, accommodation proof, and VFS appointment prep.',
    ],
    [
        'name'      => 'UK',
        'flag_code' => 'gb',
        'visa_type' => 'Standard Visitor Visa',
        'notes'     => 'Online application guidance, bank statement & income documentation review, and biometric centre prep.',
    ],
    [
        'name'      => 'Brazil',
        'flag_code' => 'br',
        'visa_type' => 'Tourist Visa',
        'notes'     => 'Guidance on current Brazil tourist entry requirements, e-visa/consular forms, and travel itinerary proof.',
    ],
    [
        'name'      => 'Dubai',
        'flag_code' => 'ae',
        'visa_type' => 'UAE Tourist Visa',
        'notes'     => 'Short-term Dubai / UAE tourist visa guidance, passport scan & photo checks, and return ticket alignment.',
    ],
    [
        'name'      => 'Egypt',
        'flag_code' => 'eg',
        'visa_type' => 'Tourist Visa / e-Visa',
        'notes'     => 'Checklist for Egypt e-Visa or sticker visa documentation, hotel confirmation, and passport validity.',
    ],
];

/**
 * Sample tour packages.
 * Clearly labelled as sample itineraries until final client pricing and schedules are confirmed.
 */
$tourPackages = [
    [
        'slug'        => 'dubai-tour-package',
        'name'        => 'Dubai City & Desert Highlights',
        'destination' => 'Dubai, UAE',
        'category'    => 'International',
        'duration'    => '5 Days / 4 Nights',
        'price_label' => 'Request a Quote',
        'is_sample'   => true,
        'featured'    => true,
        'image'       => 'https://images.unsplash.com/photo-1512453979798-5ea266f8880c?auto=format&fit=crop&w=1200&q=80',
        'image_alt'   => 'Dubai Marina waterfront and modern skyscrapers illuminated at sunset',
        'summary'     => 'Sample 5-day itinerary covering Dubai Marina, Burj Khalifa observation deck, Desert Safari with BBQ dinner, and Abu Dhabi day excursion.',
        'inclusions'  => [
            '4 nights hotel accommodation (category confirmed on enquiry)',
            'Daily breakfast at the hotel',
            'Dubai Marina evening dhow cruise with dinner',
            'Half-day Dubai city sightseeing tour',
            'Desert safari with dune bashing and evening entertainment',
            'Return airport transfers on private or sharing basis',
        ],
        'exclusions'  => [
            'International airfare (available on separate quote)',
            'UAE tourist visa fees (assistance available)',
            'Tourism Dirham fee payable directly at hotel',
            'Personal expenses and optional activities',
        ],
        'itinerary'   => [
            [
                'day'         => 'Day 1',
                'title'       => 'Arrival in Dubai & Marina Dhow Cruise',
                'description' => 'Meet and greet at Dubai International Airport, transfer to your hotel for check-in, and enjoy an evening dhow cruise along Dubai Marina.',
            ],
            [
                'day'         => 'Day 2',
                'title'       => 'Dubai City Tour & Burj Khalifa',
                'description' => 'Guided city sightseeing covering Jumeirah Mosque, Al Fahidi district, and photo stops, followed by evening visit to Dubai Mall and Burj Khalifa.',
            ],
            [
                'day'         => 'Day 3',
                'title'       => 'Desert Safari Adventure',
                'description' => 'Morning at leisure for shopping or relaxation. Afternoon departure for 4x4 desert dune bashing, camel ride, and traditional camp dinner.',
            ],
            [
                'day'         => 'Day 4',
                'title'       => 'Abu Dhabi Excursion (Optional) or Leisure',
                'description' => 'Full-day optional excursion to Sheikh Zayed Grand Mosque and Yas Island, or explore Miracle Garden and Global Village in season.',
            ],
            [
                'day'         => 'Day 5',
                'title'       => 'Departure',
                'description' => 'Breakfast at the hotel, check-out, and scheduled transfer to the airport for your return flight.',
            ],
        ],
    ],
    [
        'slug'        => 'kerala-backwaters-escape',
        'name'        => 'Kerala Hills & Backwaters Escape',
        'destination' => 'Munnar, Thekkady & Alleppey, India',
        'category'    => 'Domestic',
        'duration'    => '6 Days / 5 Nights',
        'price_label' => 'Request a Quote',
        'is_sample'   => true,
        'featured'    => true,
        'image'       => 'https://images.unsplash.com/photo-1602216056096-3b40cc0c9944?auto=format&fit=crop&w=1200&q=80',
        'image_alt'   => 'Traditional wooden houseboat cruising along palm-lined Kerala backwaters at golden hour',
        'summary'     => 'Sample domestic getaway blending misty Munnar tea gardens, Periyar wildlife surroundings in Thekkady, and a serene Alleppey houseboat stay.',
        'inclusions'  => [
            '5 nights accommodation across Cochin, Munnar, Thekkady, and Alleppey',
            'Daily breakfast and houseboat meals during backwater stay',
            'Private air-conditioned vehicle for transfers and sightseeing',
            'Driver allowance, tolls, and parking charges',
        ],
        'exclusions'  => [
            'Domestic flights or train tickets (available on request)',
            'Monument entry tickets and boating fees',
            'Lunches and dinners at hotels unless specified',
        ],
        'itinerary'   => [
            [
                'day'         => 'Day 1',
                'title'       => 'Arrival in Cochin & Transfer to Munnar',
                'description' => 'Pickup from Cochin airport or railway station and scenic drive past Cheeyappara waterfalls to the hill station of Munnar.',
            ],
            [
                'day'         => 'Day 2',
                'title'       => 'Munnar Sightseeing',
                'description' => 'Visit Eravikulam National Park, Mattupetty Dam, Echo Point, and local tea museum.',
            ],
            [
                'day'         => 'Day 3',
                'title'       => 'Munnar to Thekkady',
                'description' => 'Drive through spice plantations to Thekkady. Optional Periyar Lake boat ride and evening cultural show.',
            ],
            [
                'day'         => 'Day 4',
                'title'       => 'Thekkady to Alleppey Houseboat',
                'description' => 'Proceed to Alleppey and board a traditional houseboat for an afternoon cruise through tranquil backwater canals.',
            ],
            [
                'day'         => 'Day 5',
                'title'       => 'Alleppey to Cochin',
                'description' => 'Disembark after breakfast and drive to Cochin for Fort Kochi, Chinese fishing nets, and local shopping.',
            ],
            [
                'day'         => 'Day 6',
                'title'       => 'Departure from Cochin',
                'description' => 'Transfer to Cochin airport or railway station for your onward journey.',
            ],
        ],
    ],
    [
        'slug'        => 'thailand-island-explorer',
        'name'        => 'Bangkok & Phuket Island Explorer',
        'destination' => 'Bangkok & Phuket, Thailand',
        'category'    => 'International',
        'duration'    => '6 Days / 5 Nights',
        'price_label' => 'Request a Quote',
        'is_sample'   => true,
        'featured'    => true,
        'image'       => 'https://images.unsplash.com/photo-1552465011-b4e21bf6e79a?auto=format&fit=crop&w=1200&q=80',
        'image_alt'   => 'Turquoise sea, limestone cliffs, and a traditional longtail boat in southern Thailand',
        'summary'     => 'Sample Thailand holiday pairing Phuket beaches and Phi Phi Island excursions with Bangkok temples and vibrant city markets.',
        'inclusions'  => [
            '3 nights stay in Phuket and 2 nights stay in Bangkok',
            'Daily breakfast at hotels',
            'Phi Phi Island day tour by speedboat with lunch',
            'Bangkok half-day temple and city tour',
            'Airport and inter-city ground transfers',
        ],
        'exclusions'  => [
            'International and domestic Thailand flights',
            'Thailand visa or arrival formalities if applicable',
            'National park entry fee payable locally on island tours',
        ],
        'itinerary'   => [
            [
                'day'         => 'Day 1',
                'title'       => 'Arrive in Phuket',
                'description' => 'Airport pickup in Phuket, hotel check-in, and evening free to explore Patong or local beaches.',
            ],
            [
                'day'         => 'Day 2',
                'title'       => 'Phi Phi Island Day Excursion',
                'description' => 'Full-day island hopping tour with snorkelling stops, scenic bays, and buffet lunch.',
            ],
            [
                'day'         => 'Day 3',
                'title'       => 'Phuket City Highlights',
                'description' => 'Half-day Phuket tour covering viewpoints, Old Phuket Town, and Big Buddha.',
            ],
            [
                'day'         => 'Day 4',
                'title'       => 'Phuket to Bangkok',
                'description' => 'Transfer to Phuket airport for flight to Bangkok; check in and enjoy an evening river cruise or night market.',
            ],
            [
                'day'         => 'Day 5',
                'title'       => 'Bangkok Temples & Shopping',
                'description' => 'Guided visit to iconic Bangkok temples followed by free time at Pratunam or Siam shopping districts.',
            ],
            [
                'day'         => 'Day 6',
                'title'       => 'Departure from Bangkok',
                'description' => 'Breakfast and transfer to Suvarnabhumi or Don Mueang airport.',
            ],
        ],
    ],
    [
        'slug'        => 'himachal-scenic-retreat',
        'name'        => 'Shimla & Manali Scenic Retreat',
        'destination' => 'Shimla & Manali, India',
        'category'    => 'Domestic',
        'duration'    => '6 Days / 5 Nights',
        'price_label' => 'Request a Quote',
        'is_sample'   => true,
        'featured'    => false,
        'image'       => 'https://images.unsplash.com/photo-1626621341517-bbf3d9990a23?auto=format&fit=crop&w=1200&q=80',
        'image_alt'   => 'Snow-capped Himalayan peaks and pine valleys in Himachal Pradesh at sunrise',
        'summary'     => 'Sample mountain circuit covering Shimla Mall Road, Kufri, Kullu Valley, Solang Valley, and Manali town.',
        'inclusions'  => [
            '5 nights hotel stay (2 nights Shimla, 3 nights Manali)',
            'Daily breakfast and dinner at the hotel',
            'Private cab from Delhi or Chandigarh and return',
            'Local sightseeing as per itinerary',
        ],
        'exclusions'  => [
            'Adventure activities in Solang Valley or Rohtang Pass permits',
            'Heater charges if opted at hotels',
            'Lunches and personal expenses',
        ],
        'itinerary'   => [
            [
                'day'         => 'Day 1',
                'title'       => 'Delhi / Chandigarh to Shimla',
                'description' => 'Scenic uphill drive to Shimla, hotel check-in, and evening stroll along The Ridge and Mall Road.',
            ],
            [
                'day'         => 'Day 2',
                'title'       => 'Kufri & Shimla Local Tour',
                'description' => 'Morning excursion to Kufri viewpoints and Jakhoo Temple area.',
            ],
            [
                'day'         => 'Day 3',
                'title'       => 'Shimla to Manali via Kullu',
                'description' => 'Drive along the Beas River valley through Sundernagar and Kullu before reaching Manali.',
            ],
            [
                'day'         => 'Day 4',
                'title'       => 'Solang Valley Excursion',
                'description' => 'Day trip to Solang Valley for mountain views and optional seasonal snow activities.',
            ],
            [
                'day'         => 'Day 5',
                'title'       => 'Manali Local Sightseeing',
                'description' => 'Visit Hadimba Devi Temple, Vashisht hot springs, Tibetan Monastery, and Old Manali.',
            ],
            [
                'day'         => 'Day 6',
                'title'       => 'Return Journey',
                'description' => 'Drive back to Chandigarh or Delhi for onward departure.',
            ],
        ],
    ],
    [
        'slug'        => 'bali-cultural-getaway',
        'name'        => 'Bali Beaches & Ubud Cultural Getaway',
        'destination' => 'Ubud & Kuta/Seminyak, Bali',
        'category'    => 'International',
        'duration'    => '6 Days / 5 Nights',
        'price_label' => 'Request a Quote',
        'is_sample'   => true,
        'featured'    => false,
        'image'       => 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=1200&q=80',
        'image_alt'   => 'Lush green terraced rice paddies and traditional Balinese temple gate in Ubud, Bali',
        'summary'     => 'Sample Bali itinerary featuring Ubud rice terraces, Kintamani volcano views, Tanah Lot sunset, and Nusa Penida day trip options.',
        'inclusions'  => [
            '5 nights accommodation with daily breakfast',
            'Private airport transfers in Bali',
            'Ubud & Kintamani full-day sightseeing tour',
            'Tanah Lot sunset temple visit',
        ],
        'exclusions'  => [
            'International airfare to Denpasar (DPS)',
            'Indonesia Visa on Arrival fee',
            'Optional watersports and Nusa Penida ferry upgrades',
        ],
        'itinerary'   => [
            [
                'day'         => 'Day 1',
                'title'       => 'Arrival in Bali',
                'description' => 'Meet at Ngurah Rai International Airport and transfer to your hotel in Seminyak or Kuta.',
            ],
            [
                'day'         => 'Day 2',
                'title'       => 'Water Sports & Uluwatu Sunset',
                'description' => 'Morning beach visit at Tanjung Benoa followed by Uluwatu cliff temple sunset.',
            ],
            [
                'day'         => 'Day 3',
                'title'       => 'Nusa Penida Island Day Trip (Optional)',
                'description' => 'Fast boat excursion to West Nusa Penida viewpoints or leisure day at the beach.',
            ],
            [
                'day'         => 'Day 4',
                'title'       => 'Transfer to Ubud & Kintamani Tour',
                'description' => 'Visit Tegalalang rice terraces, coffee plantation, and Mount Batur viewpoint before Ubud check-in.',
            ],
            [
                'day'         => 'Day 5',
                'title'       => 'Tanah Lot & Shopping',
                'description' => 'Visit Ubud art market and end the afternoon at the iconic sea temple of Tanah Lot.',
            ],
            [
                'day'         => 'Day 6',
                'title'       => 'Departure',
                'description' => 'Transfer to Denpasar airport for your flight home.',
            ],
        ],
    ],
    [
        'slug'        => 'rajasthan-heritage-tour',
        'name'        => 'Royal Rajasthan Heritage Circuit',
        'destination' => 'Jaipur, Jodhpur & Udaipur, India',
        'category'    => 'Domestic',
        'duration'    => '7 Days / 6 Nights',
        'price_label' => 'Request a Quote',
        'is_sample'   => true,
        'featured'    => false,
        'image'       => 'https://images.unsplash.com/photo-1477587458883-47145ed94245?auto=format&fit=crop&w=1200&q=80',
        'image_alt'   => 'Grand sandstone palace overlooking a calm lake in Rajasthan at sunset',
        'summary'     => 'Sample heritage journey across Jaipur’s Amber Fort, Jodhpur’s Mehrangarh Fort, and the lakeside palaces of Udaipur.',
        'inclusions'  => [
            '6 nights hotel stay (2 Jaipur, 2 Jodhpur, 2 Udaipur)',
            'Daily breakfast at hotels',
            'Private air-conditioned car for entire circuit',
            'All tolls, state taxes, and driver allowance',
        ],
        'exclusions'  => [
            'Flights or train fares',
            'Fort and museum entry tickets',
            'Guided monument fees and boat rides',
        ],
        'itinerary'   => [
            [
                'day'         => 'Day 1',
                'title'       => 'Arrival in Jaipur',
                'description' => 'Arrive in Jaipur, check in, and visit Birla Mandir or Chokhi Dhani in the evening.',
            ],
            [
                'day'         => 'Day 2',
                'title'       => 'Jaipur Forts & Pink City',
                'description' => 'Explore Amber Fort, Jal Mahal, Hawa Mahal, City Palace, and Jantar Mantar.',
            ],
            [
                'day'         => 'Day 3',
                'title'       => 'Jaipur to Jodhpur',
                'description' => 'Drive to the Blue City of Jodhpur and relax at leisure.',
            ],
            [
                'day'         => 'Day 4',
                'title'       => 'Jodhpur Heritage Sightseeing',
                'description' => 'Visit Mehrangarh Fort, Jaswant Thada, and Clock Tower bazaar.',
            ],
            [
                'day'         => 'Day 5',
                'title'       => 'Jodhpur to Udaipur',
                'description' => 'Drive to Udaipur with an optional stop at Ranakpur Jain Temple en route.',
            ],
            [
                'day'         => 'Day 6',
                'title'       => 'Udaipur Lakes & Palaces',
                'description' => 'Tour City Palace, Saheliyon Ki Bari, and enjoy an evening boat ride on Lake Pichola.',
            ],
            [
                'day'         => 'Day 7',
                'title'       => 'Departure from Udaipur',
                'description' => 'Transfer to Udaipur airport or railway station.',
            ],
        ],
    ],
];
