<?php
// index.php - Dynamic Landing Page with Smart Search
session_start();
require_once 'config/database.php';

$database = new Database();
$db = $database->getConnection();

function getSetting($key, $db) {
    try {
        $query = "SELECT setting_value FROM website_settings WHERE setting_key = :key";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':key', $key);
        $stmt->execute();
        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            return $row['setting_value'];
        }
    } catch (Exception $e) {
        return '';
    }
    return '';
}

// Fetch all adventures for filter
$allAdventures = [];

// Fetch trekking packages with error handling
try {
    $query = "SELECT id, name, 'trekking' as category, difficulty, duration, price_min as price, 
              price_min as minPrice, price_max as maxPrice, featured_image as image, 
              short_description as description, difficulty as challenges, 'Trekking' as badge, slug
              FROM trekking_packages WHERE status = 'active'";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $treks = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach($treks as $t) {
        $allAdventures[] = $t;
    }
} catch (Exception $e) {}

// Fetch tours
try {
    $query = "SELECT id, name, 'tour' as category, 'easy' as difficulty, duration, price_min as price,
              price_min as minPrice, price_max as maxPrice, featured_image as image,
              short_description as description, 'Cultural Experience' as challenges, 'Tour' as badge, slug
              FROM tours WHERE status = 'active'";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $tours = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach($tours as $t) {
        $allAdventures[] = $t;
    }
} catch (Exception $e) {}

// Fetch adventures
try {
    $query = "SELECT id, name, 'adventure' as category, difficulty, duration, price_min as price,
              price_min as minPrice, price_max as maxPrice, featured_image as image,
              short_description as description, requirements as challenges, 'Adventure' as badge, slug
              FROM adventures WHERE status = 'active'";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $advs = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach($advs as $a) {
        $allAdventures[] = $a;
    }
} catch (Exception $e) {}

// Fetch international packages
try {
    $query = "SELECT id, name, 'international' as category, difficulty, duration, price_min as price,
              price_min as minPrice, price_max as maxPrice, featured_image as image,
              short_description as description, country as challenges, 'International' as badge, slug, country
              FROM international_packages WHERE status = 'active'";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $international = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach($international as $i) {
        $allAdventures[] = $i;
    }
} catch (Exception $e) {}

// Build searchable items for smart search
$searchableItems = [];
foreach($allAdventures as $adv) {
    $searchableItems[] = [
        'id' => isset($adv['id']) ? $adv['id'] : 0,
        'name' => isset($adv['name']) ? $adv['name'] : '',
        'type' => isset($adv['category']) ? $adv['category'] : '',
        'category' => isset($adv['badge']) ? $adv['badge'] : '',
        'slug' => isset($adv['slug']) ? $adv['slug'] : ''
    ];
}

// Featured packages (first 8)
$featuredTreks = array_slice($allAdventures, 0, 8);

// Fetch testimonials
$testimonials = [];
try {
    $query = "SELECT * FROM testimonials WHERE status = 'approved' ORDER BY display_order ASC LIMIT 6";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $testimonials = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {}

// Fetch gallery images for homepage
$galleryImages = [];
try {
    $query = "SELECT * FROM galleries WHERE status = 'active' AND featured = 1 ORDER BY sort_order ASC LIMIT 6";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $galleryImages = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {}

// Fetch team members for homepage
$teamMembers = [];
try {
    $query = "SELECT * FROM team_members WHERE status = 'active' ORDER BY display_order ASC LIMIT 4";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $teamMembers = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {}

// Hero videos from settings
$heroVideosSetting = getSetting('home_hero_videos', $db);
$heroVideos = json_decode($heroVideosSetting, true);
if(!$heroVideos || empty($heroVideos)) {
    $heroVideos = [
        "https://player.vimeo.com/external/394747668.hd.mp4?s=6acd2d3e7b7e2b7e9a1b3c5d6e7f8a9b&profile_id=174",
        "https://player.vimeo.com/external/394747669.hd.mp4?s=3e2f1a2b3c4d5e6f7a8b9c0d1e2f3a4b&profile_id=174"
    ];
}

// Fetch all dynamic content from settings
$siteName = getSetting('site_name', $db) ?: 'Access the Himalayas';
$siteDescription = getSetting('site_description', $db) ?: 'Best Trekking Company in Nepal - Access the Himalayas offers authentic Himalayan adventures, Everest Base Camp Trek, Annapurna Circuit, and cultural tours with expert local guides.';
$siteKeywords = getSetting('site_keywords', $db) ?: 'nepal trekking, everest base camp, annapurna trek, himalayan adventure, nepal tour, best trekking company nepal';
$heroTitle = getSetting('home_hero_title', $db) ?: 'Access the Himalayas';
$heroSubtitle = getSetting('home_hero_subtitle', $db) ?: 'Experience the Himalayas with Local Experts';
$heroButtonText = getSetting('home_hero_button_text', $db) ?: 'Explore Treks';
$heroButtonLink = getSetting('home_hero_button_link', $db) ?: 'packages.php';
$sectionTitle1 = getSetting('home_section1_title', $db) ?: 'Find Your Perfect Adventure';
$sectionSubtitle1 = getSetting('home_section1_subtitle', $db) ?: 'Customize your Himalayan journey with our smart search';
$sectionTitle2 = getSetting('home_section2_title', $db) ?: 'Featured Expeditions';
$sectionSubtitle2 = getSetting('home_section2_subtitle', $db) ?: 'Our most celebrated Himalayan journeys';
$sectionTitle3 = getSetting('home_section3_title', $db) ?: 'Traveler Stories';
$sectionSubtitle3 = getSetting('home_section3_subtitle', $db) ?: 'Real voices from the Himalayas';
$sectionTitle4 = getSetting('home_section4_title', $db) ?: 'Why Choose Us';
$sectionSubtitle4 = getSetting('home_section4_subtitle', $db) ?: 'Uncompromising quality, local heart, Himalayan spirit';
$sectionTitle5 = getSetting('home_section5_title', $db) ?: 'Visual Journey';
$sectionSubtitle5 = getSetting('home_section5_subtitle', $db) ?: 'Explore the Himalayas through our lens';
$sectionTitle6 = getSetting('home_section6_title', $db) ?: 'Meet Our Expert Guides';
$sectionSubtitle6 = getSetting('home_section6_subtitle', $db) ?: 'Local sherpas with decades of mountain experience';

$contactPhone = getSetting('contact_phone', $db) ?: '+977 9864535410';
$contactEmail = getSetting('contact_email', $db) ?: 'accessthehimalayas@gmail.com';
$contactAddress = getSetting('contact_address', $db) ?: 'Thamel, Kathmandu, Nepal';
$facebookUrl = getSetting('facebook_url', $db) ?: '#';
$instagramUrl = getSetting('instagram_url', $db) ?: '#';
$twitterUrl = getSetting('twitter_url', $db) ?: '#';
$youtubeUrl = getSetting('youtube_url', $db) ?: '#';
$footerText = getSetting('footer_text', $db) ?: 'Crafting legendary Himalayan journeys since 2006';
$footerCopyright = getSetting('footer_copyright', $db) ?: 'Access the Himalayas — Himalayan Spirit';

// Why choose us items
$whyChooseUs = [
    ['icon' => 'fa-hiking', 'title' => getSetting('why_us_1_title', $db) ?: 'Expert Sherpa Guides', 'desc' => getSetting('why_us_1_desc', $db) ?: 'Decades of mountain experience'],
    ['icon' => 'fa-shield-alt', 'title' => getSetting('why_us_2_title', $db) ?: 'Safety Priority', 'desc' => getSetting('why_us_2_desc', $db) ?: 'Medical kits & oxygen support'],
    ['icon' => 'fa-hand-holding-heart', 'title' => getSetting('why_us_3_title', $db) ?: 'Community Value', 'desc' => getSetting('why_us_3_desc', $db) ?: 'Supporting local villages'],
    ['icon' => 'fa-mountain', 'title' => getSetting('why_us_4_title', $db) ?: 'Authentic Routes', 'desc' => getSetting('why_us_4_desc', $db) ?: 'Less crowded trails']
];

// Check if we have any adventures for demo data
if(empty($allAdventures)) {
    $allAdventures = [
        [
            'id' => 1, 'name' => 'Everest Base Camp Trek', 'category' => 'trekking', 'difficulty' => 'moderate',
            'duration' => '14 days', 'price' => 1450,
            'image' => 'https://images.unsplash.com/photo-1544735716-2f4d584ddf55?q=80&w=1170&auto=format',
            'description' => 'The classic trek to the foot of the world\'s highest mountain.',
            'badge' => 'Trekking', 'slug' => 'everest-base-camp-trek', 'challenges' => 'High altitude adventure'
        ],
        [
            'id' => 2, 'name' => 'Annapurna Circuit Trek', 'category' => 'trekking', 'difficulty' => 'moderate',
            'duration' => '16 days', 'price' => 1250,
            'image' => 'https://images.unsplash.com/photo-1589182373726-e4f658ab50f0?q=80&w=687&auto=format',
            'description' => 'Diverse landscapes around Annapurna massif.',
            'badge' => 'Trekking', 'slug' => 'annapurna-circuit-trek', 'challenges' => 'Cross Thorong La Pass'
        ],
        [
            'id' => 3, 'name' => 'Kathmandu Valley Tour', 'category' => 'tour', 'difficulty' => 'easy',
            'duration' => '5 days', 'price' => 450,
            'image' => 'https://images.unsplash.com/photo-1548512647-8f6b9b9b5b9c?q=80&w=1170&auto=format',
            'description' => 'Explore UNESCO World Heritage sites.',
            'badge' => 'Tour', 'slug' => 'kathmandu-valley-tour', 'challenges' => 'Cultural exploration'
        ],
        [
            'id' => 4, 'name' => 'White Water Rafting', 'category' => 'adventure', 'difficulty' => 'moderate',
            'duration' => '2 days', 'price' => 150,
            'image' => 'https://images.unsplash.com/photo-1551634979-2b11f8c946fe?q=80&w=1170&auto=format',
            'description' => 'Thrilling rafting on Trishuli River.',
            'badge' => 'Adventure', 'slug' => 'white-water-rafting', 'challenges' => 'Class III-IV rapids'
        ]
    ];
    $searchableItems = [];
    foreach($allAdventures as $adv) {
        $searchableItems[] = [
            'id' => $adv['id'], 'name' => $adv['name'], 'type' => $adv['category'],
            'category' => $adv['badge'], 'slug' => $adv['slug']
        ];
    }
    $featuredTreks = $allAdventures;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($siteName); ?> | Best Trekking & Expedition Company in Nepal</title>
    <meta name="description" content="<?php echo htmlspecialchars($siteDescription); ?>">
    <meta name="keywords" content="<?php echo htmlspecialchars($siteKeywords); ?>">
    <meta name="author" content="Access the Himalayas">
    <meta name="robots" content="index, follow">
    <meta property="og:title" content="<?php echo htmlspecialchars($siteName); ?> | Nepal Trekking Company">
    <meta property="og:description" content="<?php echo htmlspecialchars($siteDescription); ?>">
    <meta property="og:type" content="website">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="canonical" href="https://accessthehimalayas.com/">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; overflow-x: hidden; background: #fff; }
        
        .navbar { background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px); border-bottom: 1px solid rgba(0,0,0,0.05); transition: all 0.3s ease; }
        .navbar.scrolled { background: rgba(10, 20, 35, 0.95); backdrop-filter: blur(10px); border-bottom: 1px solid rgba(255,255,255,0.1); }
        .navbar.scrolled .nav-link, .navbar.scrolled .logo-text, .navbar.scrolled .logo-text span { color: white !important; }
        .navbar.scrolled .nav-link::after { background: #f59e0b; }
        
        .nav-link { position: relative; transition: color 0.2s; font-weight: 500; padding: 8px 0; }
        .nav-link::after { content: ''; position: absolute; bottom: -2px; left: 0; width: 0; height: 2px; background: #d97706; transition: width 0.3s ease; }
        .nav-link:hover::after, .nav-link.active::after { width: 100%; }
    
        
        .hero-video-swiper .swiper-slide { position: relative; overflow: hidden; }
        .hero-video-swiper .swiper-slide video { width: 100%; height: 100%; object-fit: cover; transform: scale(1.02); transition: transform 8s ease; }
        .swiper-slide-active video { transform: scale(1.08); }
        
        /* Smart Search Container with Button */
        .smart-search-wrapper {
            position: relative;
            max-width: 600px;
            margin: 0 auto;
        }
        .smart-search-container {
            display: flex;
            align-items: center;
            background: white;
            border: 2px solid #e2e8f0;
            border-radius: 50px;
            transition: all 0.3s;
        }
        .smart-search-container:focus-within {
            border-color: #d97706;
            box-shadow: 0 0 0 3px rgba(217, 119, 6, 0.1);
        }
        .smart-search-input {
            flex: 1;
            padding: 14px 20px;
            font-size: 1rem;
            background: transparent;
            border: none;
            outline: none;
            border-radius: 50px;
        }
        .search-btn {
            background: #d97706;
            border: none;
            border-radius: 50px;
            padding: 10px 20px;
            margin: 4px;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
            color: white;
            font-weight: 500;
        }
        .search-btn:hover {
            background: #b45309;
            transform: scale(1.02);
        }
        .search-suggestions {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: white;
            border-radius: 12px;
            margin-top: 8px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            z-index: 50;
            max-height: 320px;
            overflow-y: auto;
            display: none;
        }
        .search-suggestions.active { display: block; }
        .suggestion-item { padding: 12px 20px; cursor: pointer; transition: background 0.2s; border-bottom: 1px solid #f1f5f9; display: flex; align-items: center; gap: 12px; }
        .suggestion-item:hover { background: #fef3c7; }
        .suggestion-name { font-weight: 500; flex: 1; }
        .suggestion-type { font-size: 0.7rem; color: #d97706; background: #fef3c7; padding: 2px 8px; border-radius: 20px; }
        
        .filter-card { background: white; border-radius: 16px; box-shadow: 0 20px 35px -12px rgba(0,0,0,0.1); transition: all 0.4s ease; }
        .result-card { transition: all 0.5s cubic-bezier(0.2, 0.9, 0.4, 1.1); }
        
        .trek-card, .service-card, .gallery-item, .team-card { transition: all 0.3s ease; background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .trek-card:hover, .service-card:hover, .gallery-item:hover, .team-card:hover { transform: translateY(-5px); box-shadow: 0 20px 30px -12px rgba(0,0,0,0.12); }
        .gallery-item img { transition: transform 0.4s ease; }
        .gallery-item:hover img { transform: scale(1.05); }
        
        select, input { border-radius: 50px !important; background-color: #f9fafb; border: 1px solid #e2e8f0; padding: 10px 16px; outline: none; transition: all 0.2s; width: 100%; }
        select:focus, input:focus { border-color: #d97706; box-shadow: 0 0 0 3px rgba(217, 119, 6, 0.1); }
        
        .btn-primary { background: #d97706; color: white; padding: 10px 24px; border-radius: 50px; font-weight: 600; transition: all 0.3s; cursor: pointer; border: none; }
        .btn-primary:hover { background: #b45309; transform: translateY(-2px); }
        .btn-outline { border: 2px solid #e2e8f0; background: white; padding: 10px 24px; border-radius: 50px; font-weight: 500; transition: all 0.3s; cursor: pointer; }
        .btn-outline:hover { border-color: #d97706; color: #d97706; }
        
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes fadeOutLeft { from { opacity: 1; transform: translateX(0); } to { opacity: 0; transform: translateX(-30px); } }
        @keyframes fadeInRight { from { opacity: 0; transform: translateX(30px); } to { opacity: 1; transform: translateX(0); } }
        
        .animate-fade-up { animation: fadeInUp 0.6s ease forwards; }
        
        @media (max-width: 768px) {
            .dropdown-menu { position: relative; top: 0; background: transparent; box-shadow: none; padding-left: 20px; }
            .dropdown:hover .dropdown-menu { opacity: 1; visibility: visible; transform: translateY(0); }
            .search-btn span { display: none; }
            .search-btn { padding: 10px 16px; }
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar fixed top-0 left-0 w-full z-50 transition-all duration-300" id="navbar">
    <div class="container mx-auto px-6 lg:px-10 py-3 flex justify-between items-center">
        <a href="index.php" class="flex items-center gap-2 font-bold text-xl tracking-tight">
            <span class="logo-text">ACCESS THE<span class="text-amber-600"> HIMALAYAS</span></span>
        </a>
        
        <ul class="hidden lg:flex items-center space-x-6">
            <li><a href="index.php" class="nav-link text-gray-800 active">Home</a></li>
                <a href="packages.php" class="nav-link flex items-center gap-1">Packages </a>

            </li>
            <li><a href="blog.php" class="nav-link">Blog</a></li>
            <li><a href="gallery.php" class="nav-link">Gallery</a></li>
                <a href="about.php" class="nav-link flex items-center gap-1">About </a>
        
            </li>
            <li><a href="contact.php" class="nav-link">Contact</a></li>
            <li>
                <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $contactPhone); ?>" target="_blank" class="flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-full transition text-sm">
                    <i class="fab fa-whatsapp"></i> <span><?php echo $contactPhone; ?></span>
                </a>
            </li>
        </ul>
        
        <button class="lg:hidden text-2xl" id="mobileMenuBtn"><i class="fas fa-bars"></i></button>
    </div>
    
    <div id="mobileMenu" class="fixed inset-0 bg-black/95 backdrop-blur-xl z-40 hidden flex-col justify-center items-center gap-6 text-white text-xl">
        <a href="index.php">Home</a>
        <div class="text-center">
            <div class="text-amber-500 mb-2">Packages</div>
            <div class="flex flex-col gap-3 text-sm">
                <a href="packages.php?step=categories&country=nepal&category=trekking">Trekking Packages</a>
                <a href="packages.php?step=categories&country=nepal&category=tour">Tour Packages</a>
                <a href="packages.php?step=categories&country=nepal&category=adventure">Adventure Activities</a>
            </div>
        </div>
        <a href="blog.php">Blog</a>
        <a href="gallery.php">Gallery</a>
        <a href="about.php">About</a>
        <a href="contact.php">Contact</a>
        <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $contactPhone); ?>" target="_blank" class="bg-green-600 px-6 py-3 rounded-full"><i class="fab fa-whatsapp mr-2"></i> WhatsApp</a>
    </div>
</nav>

<!-- Hero Video Section -->
<section class="relative w-full h-screen overflow-hidden">
    <div class="swiper hero-video-swiper w-full h-full">
        <div class="swiper-wrapper">
            <?php foreach($heroVideos as $vid): ?>
            <div class="swiper-slide">
                <video autoplay muted loop playsinline class="w-full h-full object-cover">
                    <source src="<?php echo $vid; ?>" type="video/mp4">
                </video>
                <div class="absolute inset-0 bg-gradient-to-b from-black/40 via-black/20 to-black/70 z-10"></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <div class="absolute inset-0 z-20 flex flex-col justify-center items-center text-center px-6">
        <div class="max-w-4xl">
            <h1 class="text-5xl md:text-7xl font-bold text-white tracking-tight drop-shadow-2xl"><?php echo htmlspecialchars($heroTitle); ?></h1>
            <p class="text-white/90 text-lg md:text-2xl mt-6 max-w-2xl mx-auto"><?php echo htmlspecialchars($heroSubtitle); ?></p>
            <div class="flex gap-5 justify-center mt-10 flex-wrap">
                <a href="<?php echo $heroButtonLink; ?>" class="px-8 py-3 bg-amber-600 hover:bg-amber-700 rounded-full text-white font-semibold shadow-xl transition transform hover:scale-105"><?php echo htmlspecialchars($heroButtonText); ?></a>
                <a href="contact.php" class="px-8 py-3 bg-white/20 backdrop-blur-md border border-white/40 rounded-full text-white font-semibold hover:bg-white/30 transition">Contact Us</a>
            </div>
        </div>
    </div>
</section>

<!-- Find Your Perfect Adventure Section -->
<section class="py-20 px-6 bg-gradient-to-b from-slate-50 to-white">
    <div class="container mx-auto max-w-5xl">
        <div class="text-center mb-10">
            <h2 class="text-4xl md:text-5xl font-bold"><?php echo htmlspecialchars($sectionTitle1); ?></h2>
            <p class="text-gray-500 mt-2"><?php echo htmlspecialchars($sectionSubtitle1); ?></p>
        </div>
        
        <!-- Smart Search Bar with Button -->
        <div class="smart-search-wrapper mb-8">
            <div class="smart-search-container">
                <input type="text" id="smartSearchInput" class="smart-search-input" placeholder="Search treks, tours, adventures... Everest, Annapurna, Langtang..." autocomplete="off">
                <button id="smartSearchBtn" class="search-btn">
                    <i class="fas fa-search"></i>
                    <span>Search</span>
                </button>
            </div>
            <div id="smartSearchSuggestions" class="search-suggestions"></div>
        </div>
        
        <!-- Filter Form -->
        <div class="filter-card p-8" id="filterForm">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
                <div>
                    <label class="block font-semibold mb-2 text-gray-700 text-sm">Activity Type</label>
                    <select id="filterCategory" class="w-full">
                        <option value="all">All Activities</option>
                        <option value="trekking">Trekking</option>
                        <option value="tour">Cultural Tours</option>
                        <option value="adventure">Adventure Sports</option>
                        <option value="international">International Tours</option>
                    </select>
                </div>
                <div>
                    <label class="block font-semibold mb-2 text-gray-700 text-sm">Difficulty Level</label>
                    <select id="filterDifficulty" class="w-full">
                        <option value="all">All Levels</option>
                        <option value="easy">Easy</option>
                        <option value="moderate">Moderate</option>
                        <option value="challenging">Challenging</option>
                        <option value="strenuous">Strenuous</option>
                    </select>
                </div>
                <div>
                    <label class="block font-semibold mb-2 text-gray-700 text-sm">Duration</label>
                    <select id="filterDuration" class="w-full">
                        <option value="all">Any Duration</option>
                        <option value="short">1-6 days</option>
                        <option value="medium">7-13 days</option>
                        <option value="long">14+ days</option>
                    </select>
                </div>
                <div>
                    <label class="block font-semibold mb-2 text-gray-700 text-sm">Max Price (USD)</label>
                    <select id="filterPrice" class="w-full">
                        <option value="all">No Limit</option>
                        <option value="500">Under $500</option>
                        <option value="1000">Under $1000</option>
                        <option value="2000">Under $2000</option>
                        <option value="3000">Under $3000</option>
                    </select>
                </div>
            </div>
            <div class="flex gap-4 mt-8 justify-center">
                <button id="applyFilters" class="btn-primary">Find My Trip</button>
                <button id="resetFilters" class="btn-outline">Reset Filters</button>
            </div>
        </div>
        
        <!-- Result Card -->
        <div id="filterResult" class="mt-8 hidden result-card">
            <div class="bg-white rounded-2xl overflow-hidden shadow-xl flex flex-col md:flex-row border border-gray-100">
                <img id="resultImage" src="" class="md:w-2/5 h-80 object-cover" alt="">
                <div class="p-7 flex flex-col justify-between flex-1">
                    <div>
                        <span id="resultBadge" class="text-amber-600 font-semibold text-sm uppercase tracking-wide"></span>
                        <h3 id="resultName" class="text-2xl md:text-3xl font-bold mt-1"></h3>
                        <p id="resultDesc" class="text-gray-600 mt-3 leading-relaxed"></p>
                        <div class="flex flex-wrap gap-3 mt-5">
                            <span id="resultDuration" class="bg-gray-100 px-4 py-2 rounded-full text-sm"><i class="far fa-clock mr-1"></i></span>
                            <span id="resultDifficulty" class="bg-gray-100 px-4 py-2 rounded-full text-sm"><i class="fas fa-mountain mr-1"></i></span>
                            <span id="resultPrice" class="text-amber-700 font-bold text-2xl"></span>
                        </div>
                        <div id="resultChallenges" class="mt-4 p-3 bg-amber-50 rounded-xl text-sm"></div>
                    </div>
                    <div class="flex gap-4 mt-6">
                        <button id="bookNowBtn" class="btn-primary">Book This Adventure →</button>
                        <button id="resetFromResult" class="btn-outline">Search Again</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Expeditions Section -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-6">
        <div class="text-center mb-12">
            <h2 class="text-4xl md:text-5xl font-bold"><?php echo htmlspecialchars($sectionTitle2); ?></h2>
            <p class="text-gray-500 mt-2"><?php echo htmlspecialchars($sectionSubtitle2); ?></p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php foreach($featuredTreks as $trek): ?>
            <div class="trek-card">
                <div class="h-56 overflow-hidden relative">
                    <img src="<?php echo isset($trek['image']) && $trek['image'] ? $trek['image'] : 'https://images.unsplash.com/photo-1544735716-2f4d584ddf55?q=80&w=1170&auto=format'; ?>" class="w-full h-full object-cover transition duration-500 hover:scale-105" alt="<?php echo htmlspecialchars($trek['name'] ?? ''); ?>">
                    <div class="absolute top-3 left-3 bg-black/60 text-white text-xs px-2 py-1 rounded-full"><?php echo ucfirst($trek['difficulty'] ?? 'Adventure'); ?></div>
                </div>
                <div class="p-5">
                    <div class="flex justify-between items-start">
                        <h3 class="text-lg font-bold line-clamp-1"><?php echo htmlspecialchars($trek['name'] ?? ''); ?></h3>
                        <span class="text-amber-600 font-bold">$<?php echo $trek['price'] ?? 0; ?></span>
                    </div>
                    <p class="text-gray-500 text-sm mt-1"><?php echo $trek['duration'] ?? ''; ?></p>
                    <p class="text-gray-600 text-sm mt-2 line-clamp-2"><?php echo isset($trek['description']) ? substr($trek['description'], 0, 80) : ''; ?>...</p>
                    <a href="package-detail.php?type=<?php echo $trek['category'] ?? ''; ?>&id=<?php echo $trek['id'] ?? 0; ?>&slug=<?php echo $trek['slug'] ?? ''; ?>" class="mt-4 text-amber-600 font-semibold text-sm inline-flex items-center gap-1 hover:gap-2 transition-all">View details <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-12">
            <a href="packages.php" class="inline-block bg-gray-900 text-white px-8 py-3 rounded-full hover:bg-amber-700 transition">View All Packages →</a>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<?php if(!empty($testimonials)): ?>
<section class="py-20 bg-gray-50">
    <div class="container mx-auto px-6">
        <h2 class="text-4xl font-bold text-center mb-2"><?php echo htmlspecialchars($sectionTitle3); ?></h2>
        <p class="text-center text-gray-500 mb-12"><?php echo htmlspecialchars($sectionSubtitle3); ?></p>
        <div class="swiper testimonial-swiper relative">
            <div class="swiper-wrapper">
                <?php foreach($testimonials as $testimonial): ?>
                <div class="swiper-slide">
                    <div class="bg-white rounded-2xl p-6 shadow-md hover:shadow-lg transition">
                        <div class="flex items-center gap-4 mb-4">
                            <img src="<?php echo isset($testimonial['image']) && $testimonial['image'] ? $testimonial['image'] : 'https://randomuser.me/api/portraits/women/68.jpg'; ?>" class="w-14 h-14 rounded-full object-cover" alt="<?php echo htmlspecialchars($testimonial['name'] ?? ''); ?>">
                            <div>
                                <h4 class="font-bold"><?php echo htmlspecialchars($testimonial['name'] ?? ''); ?></h4>
                                <p class="text-xs text-gray-400"><?php echo htmlspecialchars($testimonial['location'] ?? ''); ?></p>
                                <div class="text-yellow-400 text-sm">
                                    <?php for($i=0; $i<($testimonial['rating'] ?? 5); $i++) echo '<i class="fas fa-star"></i>'; ?>
                                </div>
                            </div>
                        </div>
                        <p class="text-gray-700 italic">"<?php echo htmlspecialchars($testimonial['content'] ?? ''); ?>"</p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="swiper-pagination"></div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Why Choose Us Section -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-6 text-center max-w-6xl">
        <h2 class="text-4xl font-bold"><?php echo htmlspecialchars($sectionTitle4); ?></h2>
        <p class="text-gray-500 mt-3 mb-12"><?php echo htmlspecialchars($sectionSubtitle4); ?></p>
        <div class="grid md:grid-cols-4 gap-6">
            <?php foreach($whyChooseUs as $item): ?>
            <div class="service-card p-6 text-center">
                <div class="w-16 h-16 bg-amber-100 rounded-full flex items-center justify-center mx-auto text-2xl text-amber-600"><i class="fas <?php echo $item['icon']; ?>"></i></div>
                <h3 class="text-xl font-bold mt-4"><?php echo htmlspecialchars($item['title']); ?></h3>
                <p class="text-gray-500 mt-2 text-sm"><?php echo htmlspecialchars($item['desc']); ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Gallery Preview Section -->
<?php if(!empty($galleryImages)): ?>
<section class="py-20 bg-gray-50">
    <div class="container mx-auto px-6">
        <h2 class="text-4xl font-bold text-center mb-4"><?php echo htmlspecialchars($sectionTitle5); ?></h2>
        <p class="text-center text-gray-500 mb-12"><?php echo htmlspecialchars($sectionSubtitle5); ?></p>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
            <?php foreach(array_slice($galleryImages, 0, 6) as $image): ?>
            <div class="gallery-item cursor-pointer" onclick="window.location.href='gallery.php'">
                <img src="<?php echo isset($image['image_url']) ? $image['image_url'] : ''; ?>" alt="<?php echo htmlspecialchars($image['title'] ?? ''); ?>" class="w-full h-40 object-cover">
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-10">
            <a href="gallery.php" class="text-amber-600 font-semibold hover:underline inline-flex items-center gap-1">View Full Gallery <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Team Section -->
<?php if(!empty($teamMembers)): ?>
<section class="py-20 bg-white">
    <div class="container mx-auto px-6">
        <h2 class="text-4xl font-bold text-center mb-4"><?php echo htmlspecialchars($sectionTitle6); ?></h2>
        <p class="text-center text-gray-500 mb-12"><?php echo htmlspecialchars($sectionSubtitle6); ?></p>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php foreach($teamMembers as $member): ?>
            <div class="team-card text-center p-6">
                <img src="<?php echo isset($member['image']) ? $member['image'] : ''; ?>" alt="<?php echo htmlspecialchars($member['name'] ?? ''); ?>" class="w-32 h-32 rounded-full object-cover mx-auto mb-4">
                <h3 class="text-xl font-bold"><?php echo htmlspecialchars($member['name'] ?? ''); ?></h3>
                <p class="text-amber-600 text-sm"><?php echo htmlspecialchars($member['position'] ?? ''); ?></p>
                <p class="text-gray-500 text-sm mt-2"><?php echo htmlspecialchars($member['bio'] ?? ''); ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Footer -->
<footer class="relative bg-gray-900 text-white pt-16 pb-8">
    <div class="container mx-auto px-6">
        <div class="grid md:grid-cols-4 gap-10">
            <div>
                <h3 class="font-bold text-xl mb-3">ACCESS THE<span class="text-amber-500"> HIMALAYAS</span></h3>
                <p class="text-sm text-gray-400"><?php echo htmlspecialchars($footerText); ?></p>
                <div class="flex gap-4 mt-5">
                    <a href="<?php echo $facebookUrl; ?>" class="text-gray-400 hover:text-amber-500 transition"><i class="fab fa-facebook-f"></i></a>
                    <a href="<?php echo $instagramUrl; ?>" class="text-gray-400 hover:text-amber-500 transition"><i class="fab fa-instagram"></i></a>
                    <a href="<?php echo $twitterUrl; ?>" class="text-gray-400 hover:text-amber-500 transition"><i class="fab fa-twitter"></i></a>
                    <a href="<?php echo $youtubeUrl; ?>" class="text-gray-400 hover:text-amber-500 transition"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
            <div>
                <h4 class="font-bold text-lg mb-4">Expeditions</h4>
                <ul class="space-y-2 text-sm text-gray-400">
                    <li><a href="package-detail.php?type=trekking&id=1&slug=everest-base-camp-trek" class="hover:text-amber-500 transition">Everest Base Camp</a></li>
                    <li><a href="package-detail.php?type=trekking&id=2&slug=annapurna-circuit-trek" class="hover:text-amber-500 transition">Annapurna Circuit</a></li>
                    <li><a href="package-detail.php?type=trekking&id=3&slug=manaslu-trek" class="hover:text-amber-500 transition">Manaslu Trek</a></li>
                    <li><a href="package-detail.php?type=trekking&id=4&slug=langtang-valley-trek" class="hover:text-amber-500 transition">Langtang Valley</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-bold text-lg mb-4">Company</h4>
                <ul class="space-y-2 text-sm text-gray-400">
                    <li><a href="about.php" class="hover:text-amber-500 transition">About Us</a></li>
                    <li><a href="team.php" class="hover:text-amber-500 transition">Our Guides</a></li>
                    <li><a href="legal.php" class="hover:text-amber-500 transition">Legal Documents</a></li>
                    <li><a href="blog.php" class="hover:text-amber-500 transition">Blog</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-bold text-lg mb-4">Contact</h4>
                <ul class="space-y-2 text-sm text-gray-400">
                    <li><i class="fas fa-phone-alt mr-2 w-5"></i> <?php echo $contactPhone; ?></li>
                    <li><i class="fab fa-whatsapp mr-2 w-5"></i> <?php echo $contactPhone; ?></li>
                    <li><i class="fas fa-envelope mr-2 w-5"></i> <?php echo $contactEmail; ?></li>
                    <li><i class="fas fa-map-marker-alt mr-2 w-5"></i> <?php echo $contactAddress; ?></li>
                </ul>
            </div>
        </div>
        <div class="border-t border-gray-800 mt-10 pt-6 text-center text-xs text-gray-500">
            © <?php echo date('Y'); ?> <?php echo htmlspecialchars($footerCopyright); ?> | <a href="privacy.php" class="hover:text-amber-500">Privacy Policy</a> | <a href="terms.php" class="hover:text-amber-500">Terms of Service</a>
        </div>
    </div>
</footer>

<script>
// Mobile menu toggle
const mobileBtn = document.getElementById('mobileMenuBtn');
const mobileMenu = document.getElementById('mobileMenu');
if(mobileBtn) {
    mobileBtn.addEventListener('click', function() {
        mobileMenu.classList.toggle('hidden');
    });
}
if(mobileMenu) {
    mobileMenu.addEventListener('click', function(e) {
        if(e.target === this) this.classList.add('hidden');
    });
}

// Navbar scroll effect
window.addEventListener('scroll', function() {
    const navbar = document.getElementById('navbar');
    if(window.scrollY > 50) {
        navbar.classList.add('scrolled');
    } else {
        navbar.classList.remove('scrolled');
    }
});

// Initialize Swipers
if(document.querySelector('.hero-video-swiper')) {
    new Swiper('.hero-video-swiper', {
        loop: true,
        autoplay: { delay: 5000, disableOnInteraction: false },
        effect: 'fade',
        fadeEffect: { crossFade: true },
        speed: 1200
    });
}

if(document.querySelector('.testimonial-swiper')) {
    new Swiper('.testimonial-swiper', {
        slidesPerView: 1,
        spaceBetween: 20,
        loop: true,
        autoplay: { delay: 4000 },
        pagination: { el: '.swiper-pagination', clickable: true },
        breakpoints: { 640: { slidesPerView: 2 }, 1024: { slidesPerView: 3 } }
    });
}

// Adventures data for filter
const allAdventures = <?php echo json_encode($allAdventures); ?>;
const searchableItems = <?php echo json_encode($searchableItems); ?>;

// Smart Search Functionality
const smartSearchInput = document.getElementById('smartSearchInput');
const smartSearchBtn = document.getElementById('smartSearchBtn');
const smartSuggestionsDiv = document.getElementById('smartSearchSuggestions');

function highlightText(text, query) {
    if(!query) return text;
    const regex = new RegExp(`(${query.replace(/[.*+?^${}()|[\]\\]/g, '\\$&')})`, 'gi');
    return text.replace(regex, '<mark class="bg-amber-200 text-amber-800 rounded px-0.5">$1</mark>');
}

function showSmartSuggestions(items) {
    if(items.length === 0 || !smartSuggestionsDiv) {
        if(smartSuggestionsDiv) smartSuggestionsDiv.classList.remove('active');
        return;
    }
    smartSuggestionsDiv.innerHTML = items.map(item => `
        <div class="suggestion-item" data-type="${item.type}" data-id="${item.id}" data-slug="${item.slug || ''}">
            <span class="suggestion-name">${highlightText(item.name, smartSearchInput ? smartSearchInput.value : '')}</span>
            <span class="suggestion-type">${item.category}</span>
        </div>
    `).join('');
    smartSuggestionsDiv.classList.add('active');
    
    document.querySelectorAll('.suggestion-item').forEach(el => {
        el.addEventListener('click', function() {
            const type = this.dataset.type;
            const id = this.dataset.id;
            const slug = this.dataset.slug;
            window.location.href = `package-detail.php?type=${type}&id=${id}&slug=${slug}`;
        });
    });
}

function performSearch() {
    const query = smartSearchInput ? smartSearchInput.value.toLowerCase().trim() : '';
    if(query.length < 2) return;
    
    const filtered = searchableItems.filter(item => 
        item.name && item.name.toLowerCase().includes(query)
    );
    
    if(filtered.length > 0) {
        const firstResult = filtered[0];
        window.location.href = `package-detail.php?type=${firstResult.type}&id=${firstResult.id}&slug=${firstResult.slug || ''}`;
    }
}

if(smartSearchInput && smartSuggestionsDiv) {
    smartSearchInput.addEventListener('input', function(e) {
        const query = e.target.value.toLowerCase().trim();
        if(query.length < 2) {
            smartSuggestionsDiv.classList.remove('active');
            return;
        }
        
        const filtered = searchableItems.filter(item => 
            item.name && item.name.toLowerCase().includes(query)
        ).slice(0, 8);
        
        showSmartSuggestions(filtered);
    });
    
    if(smartSearchBtn) {
        smartSearchBtn.addEventListener('click', performSearch);
    }
    
    smartSearchInput.addEventListener('keypress', function(e) {
        if(e.key === 'Enter') {
            performSearch();
        }
    });
    
    document.addEventListener('click', function(e) {
        if(smartSearchInput && smartSuggestionsDiv && !smartSearchInput.contains(e.target) && !smartSuggestionsDiv.contains(e.target)) {
            smartSuggestionsDiv.classList.remove('active');
        }
    });
}

// Filter functionality
const filterCategory = document.getElementById('filterCategory');
const filterDifficulty = document.getElementById('filterDifficulty');
const filterDuration = document.getElementById('filterDuration');
const filterPrice = document.getElementById('filterPrice');
const applyBtn = document.getElementById('applyFilters');
const resetBtn = document.getElementById('resetFilters');
const resetFromResult = document.getElementById('resetFromResult');
const filterResult = document.getElementById('filterResult');
const bookNowBtn = document.getElementById('bookNowBtn');

function filterAdventures() {
    if(!filterCategory || !filterDifficulty || !filterDuration || !filterPrice) return;
    
    const category = filterCategory.value;
    const difficulty = filterDifficulty.value;
    const duration = filterDuration.value;
    const maxPrice = filterPrice.value !== 'all' ? parseInt(filterPrice.value) : null;
    
    let filtered = allAdventures.filter(adv => {
        if(category !== 'all' && adv.category !== category) return false;
        if(difficulty !== 'all' && adv.difficulty !== difficulty) return false;
        if(duration !== 'all') {
            const durStr = (adv.duration || '').toLowerCase();
            if(duration === 'short' && !(durStr.includes('1-') || durStr.includes('2-') || durStr.includes('3-') || durStr.includes('4-') || durStr.includes('5-'))) return false;
            if(duration === 'medium' && !(durStr.includes('7-') || durStr.includes('8-') || durStr.includes('10-') || durStr.includes('12-'))) return false;
            if(duration === 'long' && !(durStr.includes('14-') || durStr.includes('18-') || durStr.includes('20+'))) return false;
        }
        if(maxPrice !== null && (adv.price || 0) > maxPrice) return false;
        return true;
    });
    
    if(filtered.length === 0 && allAdventures.length > 0) filtered = [allAdventures[0]];
    if(filtered.length === 0) return;
    
    const result = filtered[0];
    
    const filterCard = document.querySelector('.filter-card');
    if(filterCard) {
        filterCard.style.animation = 'fadeOutLeft 0.3s ease forwards';
        
        setTimeout(() => {
            filterCard.style.display = 'none';
            
            const resultImage = document.getElementById('resultImage');
            const resultBadge = document.getElementById('resultBadge');
            const resultName = document.getElementById('resultName');
            const resultDesc = document.getElementById('resultDesc');
            const resultDurationSpan = document.getElementById('resultDuration');
            const resultDifficultySpan = document.getElementById('resultDifficulty');
            const resultPriceSpan = document.getElementById('resultPrice');
            const resultChallengesDiv = document.getElementById('resultChallenges');
            
            if(resultImage) resultImage.src = result.image || 'https://images.unsplash.com/photo-1544735716-2f4d584ddf55?q=80&w=1170&auto=format';
            if(resultBadge) resultBadge.innerHTML = result.badge || result.category || 'Adventure';
            if(resultName) resultName.innerHTML = result.name || '';
            if(resultDesc) resultDesc.innerHTML = result.description || '';
            if(resultDurationSpan) resultDurationSpan.innerHTML = '<i class="far fa-clock mr-1"></i> ' + (result.duration || '');
            if(resultDifficultySpan) resultDifficultySpan.innerHTML = '<i class="fas fa-mountain mr-1"></i> ' + (result.difficulty || 'Moderate');
            if(resultPriceSpan) resultPriceSpan.innerHTML = '$' + (result.price || 0);
            if(resultChallengesDiv) resultChallengesDiv.innerHTML = '<strong class="text-amber-700">Experience:</strong> ' + (result.challenges || 'Amazing Himalayan adventure');
            
            if(filterResult) {
                filterResult.classList.remove('hidden');
                filterResult.style.animation = 'fadeInRight 0.5s ease forwards';
                filterResult.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        }, 300);
    }
    
    if(bookNowBtn) {
        bookNowBtn.onclick = function() {
            window.location.href = `package-detail.php?type=${result.category || ''}&id=${result.id || 0}&slug=${result.slug || ''}`;
        };
    }
}

function resetFilters() {
    if(filterCategory) filterCategory.value = 'all';
    if(filterDifficulty) filterDifficulty.value = 'all';
    if(filterDuration) filterDuration.value = 'all';
    if(filterPrice) filterPrice.value = 'all';
    
    if(filterResult) filterResult.classList.add('hidden');
    
    const filterCard = document.querySelector('.filter-card');
    if(filterCard) {
        filterCard.style.display = 'block';
        filterCard.style.animation = 'fadeInRight 0.5s ease forwards';
    }
    
    window.scrollTo({ top: document.querySelector('#filterForm') ? document.querySelector('#filterForm').offsetTop - 100 : 0, behavior: 'smooth' });
}

if(applyBtn) applyBtn.addEventListener('click', filterAdventures);
if(resetBtn) resetBtn.addEventListener('click', resetFilters);
if(resetFromResult) resetFromResult.addEventListener('click', resetFilters);

// GSAP animations
if(typeof gsap !== 'undefined') {
    gsap.fromTo('.trek-card', 
        { opacity: 0, y: 30 }, 
        { opacity: 1, y: 0, duration: 0.5, stagger: 0.1, delay: 0.2 }
    );
}
</script>
</body>
</html>