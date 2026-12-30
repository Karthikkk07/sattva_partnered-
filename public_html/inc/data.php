<?php
// Site settings and Sattva project content (from Sattva brochures, cost sheet and sattvagroup.com). Prototype data - verify before going live.
$cfg = array(
    'site_name'    => 'ARN Capital',
    'tagline'      => 'Sattva Group homes in Bengaluru, guided by ARN Capital',
    'phone'        => '+919845610894',
    'phone_label'  => '+91 98456 10894',
    'whatsapp'     => '919845610894',
    'email'        => 'anand@arninvest.in',
    'notify_email' => 'anand@arninvest.in',
    'notify_enabled' => false,
    'address_lines' => array('P2, 4th Floor, No. 95, Gold Signature,', 'Mosque Road, Frazer Town,', 'Bengaluru, Karnataka - 560005'),
    'hours'        => 'Mon - Sat, 10:00 AM - 6:30 PM',
    // Temporary: ARN Capital does not have its own verified Google Business Profile yet, so the map points to
    // AUM Capital's listing (same building/office). Switch this to ARN's own profile once it's set up and verified.
    'maps_query'   => 'AUM Capital, Fraser Town, Bengaluru',
    'maps_url'     => 'https://maps.app.goo.gl/ZtTZpNmgVYgLdT9W8',
);
if (is_file(__DIR__ . '/../config.local.php')) {
    $cfg = array_replace($cfg, require __DIR__ . '/../config.local.php');
}

$projects = array(
    'sattva-aangane' => array(
        'name'   => 'Sattva Aangane',
        'file'   => 'sattva-aangane',
        'tag'    => 'Framed by Nature',
        'status' => 'New launch',
        'title'  => '3 & 4 BHK Apartments on Old Madras Road, Bangalore | Sattva Aangane | ARN Capital',
        'desc'   => 'Explore premium 3 & 4 BHK luxury apartments at Sattva Aangane on Old Madras Road (NH 75), Bangalore. 10 acres, 80% open space, three-side-open homes, from Rs 2.69 Cr*. Book a site visit with ARN Capital.',
        'keywords' => 'Sattva Aangane, 3 BHK apartments Old Madras Road, 4 BHK apartments Old Madras Road, luxury apartments Bangalore, apartments near Budigere Cross, lakeside apartments Bangalore, Sattva Group apartments, duplex apartments Bangalore',
        'location' => 'Old Madras Road (NH 75), near Budigere Cross, Bengaluru',
        'price'  => 'From Rs 2.69 Cr*',
        'intro'  => 'Premium 3 & 4 BHK luxury residences where architectural elegance meets open space, set beside Cheemasandra Lake.',
        'stats'  => array(
            array('10 Acres', 'Premium development'),
            array('80%', 'Open spaces'),
            array('3.5 Acres', 'Lush greenery'),
            array('977', 'Vaastu-compliant residences'),
        ),
        'configs' => array(
            array('3 BHK', '1,800 - 2,300 sq.ft.', 'From Rs 2.69 Cr*'),
            array('4 BHK', '2,600 - 3,000 sq.ft.', 'On request'),
            array('Signature duplex', 'Private sky terrace', 'On request'),
        ),
        'highlights' => array(
            'Three-side-open residences with zero shared walls and four-sided ventilation',
            'Seven towers, 30 to 42 storeys, with up to 45 m inter-tower spacing',
            '45,000 sq.ft. clubhouse with exclusive sky deck amenities (central clubhouse 40,355 sq.ft.)',
            'Signature duplex residences crowned with private sky terraces',
            'Floor-to-ceiling heights about 14% taller than the standard nine feet',
            'Beside Cheemasandra Lake and four more water bodies; 33.5 m highway buffer',
            'Hedges instead of walls, private gardens for ground-floor homes',
        ),
        'amenities' => array('Temperature-controlled indoor pool', 'Squash and badminton courts', 'Table tennis and snooker', 'Yoga and gym area', 'Steam room', 'AV room and creche', 'Tennis, pickleball and cricket nets', '25 m lap pool and kids pool', 'Jogging and cycling track', 'Pet park', 'Amphitheatre and rooftop lounges', 'Spa and sky lounge in the signature tower'),
        'connectivity' => array(
            array('Auxilium School', '0.5 km'),
            array('Bearys Global Research', '2.7 km'),
            array('Orion Uptown Mall', '3.1 km'),
            array('Hope / Vitals Hospital', '4.2 - 4.3 km'),
            array('Whitefield Railway Station', '7.4 km'),
            array('ITPL', '9.7 km'),
            array('Kempegowda Intl. Airport', '26.8 km'),
        ),
        'map'    => 'https://maps.app.goo.gl/QTmpvEMEtHMQcwUH6?g_st=ic',
        'rera'   => '',
        'note'   => 'Starting price is indicative and subject to change.',
    ),
    'sattva-songbird' => array(
        'name'   => 'Sattva Songbird',
        'file'   => 'sattva-songbird',
        'tag'    => 'A life in harmony with nature',
        'status' => 'Phase 2 pre-launch',
        'title'  => '2 & 3 BHK Flats on Budigere Road | Sattva Songbird Phase II | ARN Capital',
        'desc'   => 'Sattva Songbird Phase II on Budigere Main Road, off Old Madras Road: 2 & 3 BHK apartments from Rs 1.60 Cr*. Pre-launch booking with 5%. Book a site visit with ARN Capital.',
        'keywords' => 'Sattva Songbird, Sattva Songbird Phase 2, 2 BHK flats Budigere Road, 3 BHK flats Budigere Road, apartments near Whitefield, apartments off Old Madras Road, pre-launch apartments Bangalore, Sattva Group flats',
        'location' => 'Budigere Main Road, 300 m from Old Madras Road, Bengaluru',
        'price'  => 'From Rs 1.60 Cr*',
        'intro'  => 'A 16-acre integrated township with expansive open spaces and a complete lifestyle. Phase 2 adds two iconic high-rise towers.',
        'stats'  => array(
            array('16 Acres', 'Total development'),
            array('1,379', 'Homes in Phase 1'),
            array('300+', 'Apartments in Phase 2'),
            array('80%', 'Open spaces'),
        ),
        'configs' => array(
            array('2 BHK (Phase 2)', '1,285 - 1,340 sq.ft.', 'From Rs 1.60 Cr*'),
            array('3 BHK 2T (Phase 2)', '1,564 - 1,660 sq.ft.', 'From Rs 1.90 Cr*'),
            array('3 BHK (Phase 1)', '1,733 - 1,813 sq.ft.', 'From Rs 2.2 Cr*'),
            array('Studio / 1 BHK (Phase 1)', '468 - 756 sq.ft.', 'From Rs 61 L*'),
        ),
        'highlights' => array(
            'Phase 2: 4 acres, 2 iconic towers (Tower 5: 2B + G + 42 floors), completion June 2031',
            'Phase 1: 12 acres, 4 towers plus 58 row houses, completion May 2029',
            'Book with just 5% - pre-launch pricing, limited inventory',
            'Premium Sattva construction quality, Vaastu-compliant design',
            'Spacious balconies and well-ventilated homes with scenic tower views',
            'Ideal for end use and investment',
        ),
        'amenities' => array('4 grand clubhouses (about 1 lakh sq.ft.) in Phase 1', '3 clubhouses in Phase 2 (1 main + 2 satellite)', '5 swimming pools', 'Fully equipped gymnasium', 'Indoor games and multipurpose halls', '80% open spaces and landscaped greens'),
        'connectivity' => array(
            array('Main road frontage', 'Budigere Main Road'),
            array('Whitefield IT corridor', 'Close by'),
            array('ITPL, Bagmane Tech Park, RMZ Infinity', 'Easy access'),
            array('STRR', 'About 15 min'),
            array('Kempegowda Intl. Airport', 'About 40 min'),
            array('Proposed Hoskote Metro', 'Growth driver'),
        ),
        'map'    => 'https://www.google.com/maps/search/?api=1&query=Sattva+Songbird+Budigere+Road+Bengaluru',
        'rera'   => '',
        'note'   => 'Phase 2 is in pre-launch. Prices are indicative and subject to change.',
    ),
    'sattva-city' => array(
        'name'   => 'Sattva City',
        'file'   => 'sattva-city',
        'tag'    => 'A walkable, open urban setting',
        'status' => 'Ongoing',
        'title'  => 'Book 2, 3 & 4 BHK Apartments on Bangalore Airport Road | Sattva City | ARN Capital',
        'desc'   => 'Sattva City: a 50-acre residential project on Bangalore Airport Road (KIA) with 2, 2.5, 3, 3.5 and 4 BHK apartments. See sizes, indicative cost sheet and payment plans. Book with ARN Capital.',
        'keywords' => 'Sattva City, Sattva City Airport Road, apartments on Bangalore Airport Road, 2 BHK apartments near KIA, 3 BHK apartments Devanahalli, 4 BHK apartments Bangalore Airport Road, Sattva City price, Sattva City cost sheet',
        'location' => 'Bangalore International Airport Road (KIA), Bengaluru',
        'price'  => 'From Rs 1.93 Cr* all-in',
        'intro'  => 'A 50-acre township with podium and ground-level amenities, a main clubhouse, satellite clubhouses, lakes, forest trails and sports courts.',
        'stats'  => array(
            array('50 Acres', 'Residential project'),
            array('2 to 4 BHK', 'Apartment sizes'),
            array('3', 'Clubhouses (main + satellite)'),
            array('130+', 'Landscape features'),
        ),
        'configs' => array(
            array('2 BHK', '1,319 sq.ft.', 'Rs 1.93 Cr*'),
            array('2.5 BHK', '1,644 sq.ft.', 'Rs 2.37 Cr*'),
            array('3 BHK', '1,996 sq.ft.', 'Rs 2.92 Cr*'),
            array('3.5 BHK', '2,301 sq.ft.', 'Rs 3.34 Cr*'),
            array('4 BHK', '2,954 sq.ft.', 'Rs 4.46 Cr*'),
        ),
        'highlights' => array(
            'Main clubhouse plus satellite clubhouses',
            'Lap pool, kids pool, jacuzzi and pool pavilions',
            'Miyawaki forest, urban forest boardwalk, lake and waterfront amphitheatre',
            'Pickleball, tennis, futsal, badminton, beach volleyball and net cricket courts',
            'Skate park, adventure park, pet park and senior gardens',
            'Spiritual park, temple and visitor centre',
        ),
        'amenities' => array('Lap pool (7x20 m, 8x23 m, 9x30 m)', 'Kids pool and fountain play', 'Golf putting green', 'Yoga lawn and deck', 'Outdoor gym', 'Giant chess, ludo, snakes and ladders', 'Butterfly, aroma and fragrant gardens', 'Jogging track, skating rink and cycling trail'),
        'connectivity' => array(array('Location', 'Bangalore International Airport Road (KIA)')),
        'map'    => 'https://www.google.com/maps/search/?api=1&query=Sattva+City+Airport+Road+Bengaluru',
        'rera'   => 'PRM/KA/RERA/1251/472/PR/270226/008494',
        'note'   => 'Tentative cost sheet, E & OE. Price subject to change without prior notice.',
    ),
    'sattva-lumina' => array(
        'name'   => 'Sattva Lumina',
        'file'   => 'sattva-lumina',
        'tag'    => 'Life redefined in Yelahanka',
        'status' => 'Ongoing',
        'title'  => 'Studio, 1, 2 & 3 BHK Apartments in Yelahanka | Sattva Lumina | ARN Capital',
        'desc'   => 'Sattva Lumina on Doddaballapura Main Road, Yelahanka: smart studio, 1, 2 & 3 BHK apartments on 13.88 acres overlooking Nagadasanahalli lake, with an in-house retail mall. Book a site visit with ARN Capital.',
        'keywords' => 'Sattva Lumina, apartments in Yelahanka, studio apartments Yelahanka, 1 BHK Yelahanka, 2 BHK apartments Yelahanka, 3 BHK apartments Yelahanka, Doddaballapura Main Road apartments, Sattva Group Yelahanka',
        'location' => 'Doddaballapura Main Road, Yelahanka, Bengaluru',
        'price'  => 'On request',
        'intro'  => 'Nestled on 13.88 acres with 8 residential blocks of high-rise living overlooking Nagadasanahalli lake, with a 25,000 sq.ft. in-house retail mall.',
        'stats'  => array(
            array('13.88 Acres', 'Residential development'),
            array('8', 'Residential blocks'),
            array('G+29', 'Floors'),
            array('45,000 sq.ft.', 'Clubhouse'),
        ),
        'configs' => array(
            array('Studio', 'On request', 'On request'),
            array('1 BHK', 'On request', 'On request'),
            array('2 BHK', 'On request', 'On request'),
            array('3 BHK', 'On request', 'On request'),
        ),
        'highlights' => array(
            '8 residential blocks, G+29 floors, overlooking Nagadasanahalli lake',
            '25,000 sq.ft. in-house retail mall across three floors with cafe and restaurant',
            '45,000 sq.ft. clubhouse (G+3 floors)',
            'Heated swimming pool with jacuzzi',
            'Yoga terrace, meditation pavilion and aerobics room',
            'ATM, convenience store and kiosk on site',
        ),
        'amenities' => array('Heated pool with jacuzzi', 'Gymnasium and health club', 'Party hall and terrace', 'Table tennis and billiards', 'Badminton court', 'Indoor games and golf simulator', 'Creche', "Kids' play area", 'Cricket practice net', 'Outdoor gym on lawn', 'Spa'),
        'connectivity' => array(
            array('Vishwa Vidyapeeth Takshashila', '350 m, 1 min'),
            array('Chiguru Hospital', '500 m, 2 mins'),
            array('Yelahanka Railway Station', '1 km, 5 mins'),
            array('Sai Vidya Institute of Technology', '1.6 km, 7 mins'),
            array('Presidency University', '3.9 km, 11 mins'),
            array('The Galleria Mall', '9.5 km, 20 mins'),
            array('Kempegowda Intl. Airport', '21 km, 35 mins'),
        ),
        'map'    => 'https://maps.app.goo.gl/N3h1A2jTieg7CDdB6?g_st=iwb',
        'rera'   => 'PRM/KA/RERA/1251/472/PR/060924/007009',
        'note'   => 'Prices on request pending the brochure/cost sheet; sizes and configurations tentative, verify before going live.',
    ),
);

// Hero copy and images (extracted from the Sattva brochures).
$extra = array(
    'sattva-aangane' => array(
        'hero' => 'img/aangane/aerial.jpg',
        'headline' => 'Framed by nature',
        'subline' => '3 & 4 BHK luxury residences starting from ₹2.69 Cr*',
        'line2' => 'Three-side-open homes with zero shared walls',
        'gallery' => array('aangane/front' => 'Front elevation', 'aangane/garden' => 'Garden court', 'aangane/pool' => 'Swimming pool', 'aangane/function' => 'Function area', 'aangane/evening' => 'Evening view', 'aangane/kids' => "Kids' play area", 'aangane/living' => 'Living space', 'aangane/kitchen' => 'Kitchen', 'aangane/bedroom' => 'Master bedroom'),
        'plans' => array(),
        'masterplan' => '',
    ),
    'sattva-songbird' => array(
        'hero' => 'img/songbird/cover.jpg',
        'headline' => 'A life in harmony with nature',
        'subline' => '2 & 3 BHK starting from ₹1.60 Cr*',
        'line2' => 'Phase 2 pre-launch: book with just 5%',
        'gallery' => array(),
        'plans' => array('songbird/plan-2bhk-a' => '2 BHK + 2T floor plans', 'songbird/plan-3bhk-a' => '3 BHK + 2T floor plans'),
        'masterplan' => 'songbird/masterplan',
    ),
    'sattva-city' => array(
        'hero' => 'img/city/aerial.jpg',
        'headline' => 'The 50-acre, 15-minute city',
        'subline' => '2, 3 & 4 BHK from ₹1.93 Cr* (all-in, excl. registration)',
        'line2' => 'Shaded by breathing green, minutes from the airport',
        'gallery' => array('city/night' => 'Night view', 'city/fountain' => 'Fountain court', 'city/garden' => 'Garden walk', 'city/lake' => 'Lake deck', 'city/leisure' => 'Central lung space', 'city/lobby' => 'Lobby', 'city/pool-indoor' => 'Indoor pool', 'city/sports-court' => 'Badminton and pickleball', 'city/temple' => 'Temple'),
        'plans' => array(),
        'masterplan' => 'city/masterplan',
    ),
    'sattva-lumina' => array(
        'hero' => 'img/lumina/aerial.jpg',
        'headline' => 'Life redefined in Yelahanka',
        'subline' => 'Studio, 1, 2 & 3 BHK apartments - price on request',
        'line2' => 'Overlooking Nagadasanahalli lake, with an in-house retail mall',
        'gallery' => array('lumina/clubhouse' => 'Clubhouse', 'lumina/living' => 'Living space', 'lumina/clubhouse-terrace' => 'Clubhouse terrace', 'lumina/balcony' => 'Balcony view', 'lumina/cafe' => 'In-house cafe', 'lumina/pool' => 'Clubhouse pool', 'lumina/gym' => 'Gymnasium'),
        'plans' => array(),
        'masterplan' => 'lumina/masterplan',
    ),
);
foreach ($extra as $k => $v) { $projects[$k] = array_merge($projects[$k], $v); }

// Other ongoing Sattva Group projects in Bangalore (source: sattvagroup.com/residential/on-going/bengaluru-on-going/).
// These are not yet built out as full ARN Capital pages; cards link to the official Sattva Group page
// but still route interest through the ARN Capital enquiry form so leads are captured.
// Images are downloaded and served locally because sattvagroup.com blocks hotlinked embeds.
$otherProjects = array(
    array(
        'name' => 'Sattva Amritya',
        'location' => 'South Bangalore, near Electronic City',
        'desc' => 'Premium 1, 2 & 3 BHK apartments in South Bangalore, with connectivity to Electronic City, the Yellow Line Metro and NICE Road.',
        'img' => 'img/other/amritya.webp',
        'link' => 'https://sattvagroup.com/residential/on-going/bengaluru-on-going/sattva-amritya/',
    ),
    array(
        'name' => 'Sattva Ekatra',
        'location' => 'Off Doddaballapur Main Road, North Bangalore',
        'desc' => 'Premium residential plots off Doddaballapur Main Road, North Bangalore, with configurable plot sizes and township amenities.',
        'img' => 'img/other/ekatra.webp',
        'link' => 'https://sattvagroup.com/residential/on-going/bengaluru-on-going/sattva-ekatra/',
    ),
    array(
        'name' => 'Sattva Aeropolis Phase II',
        'location' => 'Near Kempegowda International Airport',
        'desc' => 'Premium studios, 1 and 3 BHK homes near Bangalore International Airport, with modern amenities and long-term investment value.',
        'img' => 'img/other/aeropolis2.webp',
        'link' => 'https://sattvagroup.com/residential/sattva-aeropolis-phase-2/',
    ),
    array(
        'name' => 'Sattva Vasanta Cove',
        'location' => 'Devanahalli, near Kempegowda International Airport',
        'desc' => 'Premium studio and 1 BHK apartments at Devanahalli, near Bangalore Airport, with modern amenities and a spacious clubhouse.',
        'img' => 'img/other/vasanta-cove.webp',
        'link' => 'https://sattvagroup.com/residential/sattva-vasanta-cove/',
    ),
    array(
        'name' => 'Sattva Aaranya',
        'location' => 'Mysore Road, next to Jnanabharathi Metro',
        'desc' => '3 & 4 BHK luxury homes on Mysore Road next to Jnanabharathi Metro, overlooking 600 acres of Bangalore University greenery.',
        'img' => 'img/other/aaranya.webp',
        'link' => 'https://sattvagroup.com/residential/sattva-aaranya/',
    ),
    array(
        'name' => 'Sattva Vasanta Skye',
        'location' => '5 minutes from Kempegowda International Airport',
        'desc' => 'A 16-acre premium residential community five minutes from Bengaluru airport, with three towers set against the Nandi Hills.',
        'img' => 'img/other/vasanta-skye.webp',
        'link' => 'https://sattvagroup.com/residential/sattva-vasanta-skye/',
    ),
    array(
        'name' => 'Sattva Park Cubix - Phase II',
        'location' => '10 minutes from Kempegowda International Airport',
        'desc' => '798 homes across seven towers with 75% greenery, 10 minutes from the airport with easy access to IT parks and shopping centres.',
        'img' => 'img/other/park-cubix2.jpg',
        'link' => 'https://sattvagroup.com/residential/sattva-park-cubix-phase-ii/',
    ),
);

// Completed Sattva Group projects in Bengaluru (source: sattvagroup.com/residential/completed/bengaluru-completed/).
// Shown as a lighter-weight directory since brochures/pricing are no longer current; ARN Capital can still
// help with resale, possession and documentation enquiries on these.
$completedProjects = array(
    array('name' => 'Sattva Senorita', 'location' => 'Bengaluru', 'desc' => 'Spacious 2 & 3 BHK apartments and 4 BHK duplexes.', 'img' => 'img/completed/senorita.jpg', 'link' => 'https://sattvagroup.com/residential/sattva-senorita/'),
    array('name' => 'Sattva Northland', 'location' => 'Hennur Main Road, Bengaluru', 'desc' => 'On the fast-developing Hennur Main Road, en route to the airport.', 'img' => 'img/completed/northland.jpg', 'link' => 'https://sattvagroup.com/residential/sattva-northland/'),
    array('name' => 'Sattva Celesta', 'location' => 'Bengaluru', 'desc' => 'Homes overlooking a placid lake amid green surroundings.', 'img' => 'img/completed/celesta.jpg', 'link' => 'https://sattvagroup.com/residential/sattva-celesta/'),
    array('name' => 'Sattva Cadenza', 'location' => 'Bengaluru', 'desc' => 'Sophisticated design with a landscaped, water-body frontage.', 'img' => 'img/completed/cadenza.jpg', 'link' => 'https://sattvagroup.com/residential/sattva-cadenza/'),
    array('name' => 'Sattva Aspire', 'location' => 'Bengaluru', 'desc' => 'Vaastu-designed homes for everyday living.', 'img' => 'img/completed/aspire.jpg', 'link' => 'https://sattvagroup.com/residential/sattva-aspire/'),
    array('name' => 'Sattva Opus', 'location' => 'Tumkur Road, Bengaluru', 'desc' => 'Luxury 2 & 3 BHK apartments, ready-to-move options available.', 'img' => 'img/completed/opus.jpg', 'link' => 'https://sattvagroup.com/residential/opus/'),
    array('name' => 'Sattva Misty Charm', 'location' => 'Off Kanakapura Main Road, Bengaluru', 'desc' => 'Premium apartments set in a naturally undulating, valley-like landscape.', 'img' => 'img/completed/misty-charm.jpg', 'link' => 'https://sattvagroup.com/residential/misty-charm/'),
);

// Sattva Group's other city offices and project directories. ARN Capital currently assists Bengaluru buyers;
// these are listed for reference/completeness and link straight to the official Sattva Group pages.
$otherCities = array(
    array('city' => 'Hyderabad', 'link' => 'https://sattvagroup.com/residential/hyderabad/'),
    array('city' => 'Pune', 'link' => 'https://sattvagroup.com/residential/on-going/pune-residential/'),
    array('city' => 'Goa', 'link' => 'https://sattvagroup.com/residential/goa/'),
    array('city' => 'Coimbatore', 'link' => 'https://sattvagroup.com/residential/on-going/coimbatore/'),
);

// Sattva City cost sheet (indicative). Values in rupees.
$costSheet = array(
    'sizes' => array('2 BHK', '2.5 BHK', '3 BHK', '3.5 BHK', '4 BHK'),
    'rows'  => array(
        array('Super built-up area (sq.ft.)', array(1319, 1644, 1996, 2301, 2954), false),
        array('Car park value', array(550000, 550000, 1100000, 1100000, 1100000), true),
        array('Basic value', array(17301300, 21428800, 26449200, 30322700, 40683600), true),
        array('Basic value incl. GST (A)', array(18166365, 22500240, 27771660, 31838835, 42717780), true),
        array('Total other charges incl. GST (B)', array(1102516, 1228626, 1470662, 1587726, 1841389), true),
        array('Grand total (A + B), excl. registration', array(19268881, 23728866, 29242322, 33426561, 44559169), true),
    ),
    'notes' => array(
        'Does not include franking charges, stamp duty and registration, payable as per prevailing norms.',
        'GST payable at actuals. Floor rise charges Rs 30 per sq.ft. per floor from the 2nd floor. PLC as applicable.',
        'Booking amount 5% of agreement value + GST. Size may vary floor to floor.',
        'Tentative and subject to change without prior notice. E & OE.',
    ),
    'plan' => array(
        array('Booking amount', '5%'), array('Within 15 days of booking', '5%'), array('On execution of agreement', '10%'),
        array('Foundation, basement and floor-roof milestones', '65%'), array('Internal flooring, doors and windows', '10%'), array('On intimation of possession', '5%'),
    ),
);

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function inr($n) {
    $s = (string)(int)$n;
    $last = substr($s, -3);
    $rest = substr($s, 0, -3);
    if ($rest !== '') { $rest = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $rest) . ','; }
    return 'Rs ' . $rest . $last;
}
