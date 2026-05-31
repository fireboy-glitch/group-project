<?php
// packages.php - Complete Dynamic Packages Page with Hierarchical Navigation
session_start();
require_once 'config/database.php';

$database = new Database();
$db = $database->getConnection();

// Get current step from session or URL
$step = isset($_GET['step']) ? $_GET['step'] : 'countries';
$country = isset($_GET['country']) ? $_GET['country'] : '';
$category = isset($_GET['category']) ? $_GET['category'] : '';

// Fetch all trekking packages
$query = "SELECT * FROM trekking_packages WHERE status = 'active' ORDER BY featured DESC, sort_order ASC";
$stmt = $db->prepare($query);
$stmt->execute();
$trekkingPackages = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch all tours
$query = "SELECT * FROM tours WHERE status = 'active' ORDER BY featured DESC, sort_order ASC";
$stmt = $db->prepare($query);
$stmt->execute();
$tourPackages = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch all adventures
$query = "SELECT * FROM adventures WHERE status = 'active' ORDER BY featured DESC, sort_order ASC";
$stmt = $db->prepare($query);
$stmt->execute();
$adventurePackages = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch international packages
$query = "SELECT * FROM international_packages WHERE status = 'active' ORDER BY featured DESC, sort_order ASC";
$stmt = $db->prepare($query);
$stmt->execute();
$internationalPackages = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Build searchable items for JavaScript
$searchableItems = [];

foreach($trekkingPackages as $pkg) {
    $searchableItems[] = [
        'id' => $pkg['id'],
        'name' => $pkg['name'],
        'type' => 'trekking',
        'category' => 'Trekking',
        'slug' => $pkg['slug'],
        'searchKeys' => strtolower($pkg['name'])
    ];
}
foreach($tourPackages as $pkg) {
    $searchableItems[] = [
        'id' => $pkg['id'],
        'name' => $pkg['name'],
        'type' => 'tour',
        'category' => 'Tour',
        'slug' => $pkg['slug']
    ];
}
foreach($adventurePackages as $pkg) {
    $searchableItems[] = [
        'id' => $pkg['id'],
        'name' => $pkg['name'],
        'type' => 'adventure',
        'category' => 'Adventure',
        'slug' => $pkg['slug']
    ];
}
foreach($internationalPackages as $pkg) {
    $searchableItems[] = [
        'id' => $pkg['id'],
        'name' => $pkg['name'],
        'type' => 'international',
        'category' => 'International',
        'slug' => $pkg['slug'],
        'country' => $pkg['country']
    ];
}

// Countries data for display
$countries = [
    ['id' => 'nepal', 'name' => 'Nepal', 'description' => 'Land of the Himalayas & Mount Everest', 'image' => 'https://images.unsplash.com/photo-1544735716-392fe2489ffa?q=80&w=1171&auto=format', 'large' => true],
    ['id' => 'india', 'name' => 'India', 'description' => 'Golden Triangle & Himalayan Ladakh', 'image' => 'https://plus.unsplash.com/premium_photo-1661919589683-f11880119fb7?q=80&w=1170&auto=format', 'large' => false],
    ['id' => 'bhutan', 'name' => 'Bhutan', 'description' => 'Kingdom of the Thunder Dragon', 'image' => 'https://images.unsplash.com/photo-1578556881786-851d4b79cb73?q=80&w=1170&auto=format', 'large' => false],
    ['id' => 'tibet', 'name' => 'Tibet', 'description' => 'Roof of the World', 'image' => 'https://images.unsplash.com/photo-1626359909709-8067b64e1655?q=80&w=1032&auto=format', 'large' => false]
];

// Categories for Nepal
$categories = [
    ['id' => 'trekking', 'name' => 'Trekking', 'description' => 'High altitude Himalayan treks', 'image' => 'https://images.unsplash.com/photo-1589182373726-e4f658ab50f0?q=80&w=687&auto=format'],
    ['id' => 'tour', 'name' => 'Cultural Tours', 'description' => 'Heritage & cultural experiences', 'image' => 'https://images.unsplash.com/photo-1548512647-8f6b9b9b5b9c?q=80&w=1170&auto=format'],
    ['id' => 'adventure', 'name' => 'Adventure Activities', 'description' => 'Thrilling sports & activities', 'image' => 'https://images.unsplash.com/photo-1551634979-2b11f8c946fe?q=80&w=1170&auto=format']
];

// Get packages for current selection
$displayPackages = [];
$pageTitle = "Explore Our Packages";
$pageSubtitle = "Discover authentic Himalayan adventures, cultural journeys, and thrilling activities";

if($step == 'categories' && $country == 'nepal') {
    $pageTitle = "Nepal Adventures";
    $pageSubtitle = "Choose your adventure type in the Himalayas";
} elseif($step == 'packages') {
    if($country == 'nepal') {
        if($category == 'trekking') {
            $displayPackages = $trekkingPackages;
            $pageTitle = "Trekking in Nepal";
            $pageSubtitle = "High altitude Himalayan treks for all experience levels";
        } elseif($category == 'tour') {
            $displayPackages = $tourPackages;
            $pageTitle = "Cultural Tours in Nepal";
            $pageSubtitle = "Explore Nepal's rich heritage and traditions";
        } elseif($category == 'adventure') {
            $displayPackages = $adventurePackages;
            $pageTitle = "Adventure Activities in Nepal";
            $pageSubtitle = "Thrilling experiences in the Himalayas";
        }
    } elseif($country == 'india') {
        $displayPackages = array_filter($internationalPackages, function($p) { return $p['country'] == 'india'; });
        $pageTitle = "India Experiences";
        $pageSubtitle = "Discover the wonders of India";
    } elseif($country == 'bhutan') {
        $displayPackages = array_filter($internationalPackages, function($p) { return $p['country'] == 'bhutan'; });
        $pageTitle = "Bhutan Journeys";
        $pageSubtitle = "The land of the Thunder Dragon";
    } elseif($country == 'tibet') {
        $displayPackages = array_filter($internationalPackages, function($p) { return $p['country'] == 'tibet'; });
        $pageTitle = "Tibet Expeditions";
        $pageSubtitle = "Roof of the World adventures";
    }
}

// Fetch settings
function getSetting($key, $db) {
    $query = "SELECT setting_value FROM website_settings WHERE setting_key = :key";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':key', $key);
    $stmt->execute();
    if($stmt->rowCount() > 0) {
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['setting_value'];
    }
    return '';
}

$contactPhone = getSetting('contact_phone', $db) ?: '+977 9864535410';
$contactEmail = getSetting('contact_email', $db) ?: 'accessthehimalayas@gmail.com';
$contactAddress = getSetting('contact_address', $db) ?: 'Thamel, Kathmandu, Nepal';
$facebookUrl = getSetting('facebook_url', $db) ?: '#';
$instagramUrl = getSetting('instagram_url', $db) ?: '#';
$twitterUrl = getSetting('twitter_url', $db) ?: '#';
$youtubeUrl = getSetting('youtube_url', $db) ?: '#';
$footerText = getSetting('footer_text', $db) ?: 'Crafting legendary Himalayan journeys since 2006';
$footerCopyright = getSetting('footer_copyright', $db) ?: 'Access the Himalayas — Himalayan Spirit';
$siteName = getSetting('site_name', $db) ?: 'Access the Himalayas';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Packages | <?php echo $siteName; ?> - Premium Himalayan Adventures</title>
    <meta name="description" content="Explore our premium Himalayan trekking packages, cultural tours, and adventure activities in Nepal, India, Bhutan, and Tibet. Book your dream adventure today.">
    <meta name="keywords" content="nepal trekking packages, himalayan tours, everest base camp, annapurna trek, bhutan tour, tibet expedition">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; overflow-x: hidden; background: #f8fafc; }
        
        /* Navbar Styles */
        .navbar { background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px); border-bottom: 1px solid rgba(0,0,0,0.05); transition: all 0.3s ease; }
        .navbar.scrolled { background: rgba(10, 20, 35, 0.95); backdrop-filter: blur(10px); border-bottom: 1px solid rgba(255,255,255,0.1); }
        .navbar.scrolled .nav-link, .navbar.scrolled .logo-text, .navbar.scrolled .logo-text span { color: white !important; }
        .navbar.scrolled .nav-link::after { background: #f59e0b; }
        
        .nav-link { position: relative; transition: color 0.2s; font-weight: 500; padding: 8px 0; }
        .nav-link::after { content: ''; position: absolute; bottom: -2px; left: 0; width: 0; height: 2px; background: #d97706; transition: width 0.3s ease; }
        .nav-link:hover::after, .nav-link.active::after { width: 100%; }
        
        /* Country Cards */
        .country-card-large { background: linear-gradient(135deg, #1e293b, #0f172a); border-radius: 20px; overflow: hidden; cursor: pointer; transition: all 0.4s ease; height: 360px; position: relative; }
        .country-card-large:hover { transform: translateY(-8px); box-shadow: 0 25px 40px -12px rgba(0,0,0,0.3); }
        .country-card-small { background: linear-gradient(135deg, #1e293b, #0f172a); border-radius: 16px; overflow: hidden; cursor: pointer; transition: all 0.4s ease; height: 200px; position: relative; }
        .country-card-small:hover { transform: translateY(-6px); box-shadow: 0 20px 30px -10px rgba(0,0,0,0.25); }
        .country-bg { position: absolute; inset: 0; background-size: cover; background-position: center; transition: transform 0.5s ease; }
        .country-card-large:hover .country-bg, .country-card-small:hover .country-bg { transform: scale(1.08); }
        .country-overlay { position: absolute; inset: 0; background: linear-gradient(to top, rgba(0,0,0,0.85) 0%, rgba(0,0,0,0.4) 50%, rgba(0,0,0,0.2) 100%); }
        
        /* Category Cards */
        .category-card { background: white; border-radius: 16px; overflow: hidden; cursor: pointer; transition: all 0.3s ease; border: 1px solid #e2e8f0; }
        .category-card:hover { transform: translateY(-5px); border-color: #d97706; box-shadow: 0 20px 35px -12px rgba(217, 119, 6, 0.2); }
        
        /* Package Cards */
        .package-card { background: white; border-radius: 16px; overflow: hidden; transition: all 0.4s ease; box-shadow: 0 5px 15px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; }
        .package-card:hover { transform: translateY(-8px); box-shadow: 0 25px 40px -15px rgba(0,0,0,0.15); }
        .package-image { height: 220px; overflow: hidden; position: relative; }
        .package-image img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease; }
        .package-card:hover .package-image img { transform: scale(1.05); }
        .badge-difficulty { position: absolute; top: 12px; right: 12px; padding: 4px 12px; border-radius: 30px; font-size: 0.7rem; font-weight: 700; text-transform: uppercase; background: rgba(0,0,0,0.7); backdrop-filter: blur(4px); color: #fbbf24; z-index: 2; }
        .price-tag { font-size: 1.5rem; font-weight: 800; color: #d97706; }
        
        /* Back Button */
        .back-btn { display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.7rem 1.5rem; background: white; border: 2px solid #e2e8f0; border-radius: 50px; cursor: pointer; transition: all 0.3s; font-weight: 600; text-decoration: none; color: #333; }
        .back-btn:hover { border-color: #d97706; color: #d97706; transform: translateX(-5px); }
        
        /* Search Container */
        .search-container { position: relative; max-width: 500px; margin: 0 auto 2rem auto; }
        .search-input { width: 100%; padding: 1rem 1.5rem; border: 2px solid #e2e8f0; border-radius: 60px; font-size: 1rem; transition: all 0.3s; background: white; }
        .search-input:focus { outline: none; border-color: #d97706; box-shadow: 0 0 0 3px rgba(217, 119, 6, 0.1); }
        .search-suggestions { position: absolute; top: 100%; left: 0; right: 0; background: white; border-radius: 12px; margin-top: 8px; box-shadow: 0 10px 30px rgba(0,0,0,0.15); z-index: 50; max-height: 300px; overflow-y: auto; display: none; }
        .search-suggestions.active { display: block; }
        .suggestion-item { padding: 12px 20px; cursor: pointer; transition: background 0.2s; border-bottom: 1px solid #f1f5f9; display: flex; align-items: center; gap: 12px; }
        .suggestion-item:hover { background: #fef3c7; }
        .suggestion-text { font-weight: 500; flex: 1; }
        .suggestion-category { font-size: 0.7rem; color: #d97706; background: #fef3c7; padding: 2px 8px; border-radius: 20px; }
        
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        .animate-fade-up { animation: fadeInUp 0.6s ease forwards; }
        
        @media (max-width: 768px) { 
            .price-tag { font-size: 1.3rem; } 
            .package-image { height: 180px; } 
            .country-card-large { height: 260px; } 
            .country-card-small { height: 160px; }
        }
    </style>
</head>
<body>

<!-- Navbar - Simple without dropdowns -->
<nav class="navbar fixed top-0 left-0 w-full z-50 transition-all duration-300" id="navbar">
    <div class="container mx-auto px-6 lg:px-10 py-3 flex justify-between items-center">
        <a href="index.php" class="flex items-center gap-2 font-bold text-xl tracking-tight">
            <span class="logo-text">ACCESS THE<span class="text-amber-600"> HIMALAYAS</span></span>
        </a>
        
        <!-- Desktop Navigation - Simple without dropdowns -->
        <ul class="hidden lg:flex items-center space-x-6">
            <li><a href="index.php" class="nav-link">Home</a></li>
            <li><a href="packages.php" class="nav-link active">Packages</a></li>
            <li><a href="blog.php" class="nav-link">Blog</a></li>
            <li><a href="gallery.php" class="nav-link">Gallery</a></li>
            <li><a href="about.php" class="nav-link">About</a></li>
            <li><a href="contact.php" class="nav-link">Contact</a></li>
            <li>
                <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $contactPhone); ?>" target="_blank" class="flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-full transition text-sm">
                    <i class="fab fa-whatsapp"></i> <span><?php echo $contactPhone; ?></span>
                </a>
            </li>
        </ul>
        
        <button class="lg:hidden text-2xl" id="mobileMenuBtn"><i class="fas fa-bars"></i></button>
    </div>
    
    <!-- Mobile Menu -->
    <div id="mobileMenu" class="fixed inset-0 bg-black/95 backdrop-blur-xl z-40 hidden flex-col justify-center items-center gap-6 text-white text-xl">
        <a href="index.php">Home</a>
        <a href="packages.php">Packages</a>
        <a href="blog.php">Blog</a>
        <a href="gallery.php">Gallery</a>
        <a href="about.php">About</a>
        <a href="contact.php">Contact</a>
        <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $contactPhone); ?>" target="_blank" class="bg-green-600 px-6 py-3 rounded-full"><i class="fab fa-whatsapp mr-2"></i> WhatsApp</a>
    </div>
</nav>

<!-- Hero Section - Styled like About Page -->
<section class="pt-32 pb-12 bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900">
    <div class="container mx-auto px-6">
        <div class="inline-block bg-white/10 backdrop-blur-sm border-l-4 border-amber-500 px-6 py-3 rounded-r-lg">
            <p class="text-amber-400 text-sm font-semibold uppercase tracking-wider mb-1">Adventure Awaits</p>
            <h1 class="text-3xl md:text-4xl font-bold text-white font-playfair"><?php echo $pageTitle; ?></h1>
        </div>
        <p class="text-gray-300 mt-4 max-w-2xl"><?php echo $pageSubtitle; ?></p>
    </div>
</section>

<!-- Smart Search Bar (only on countries page) -->
<?php if($step == 'countries'): ?>
<div class="container mx-auto px-6 -mt-6 relative z-10">
    <div class="search-container">
        <input type="text" id="searchInput" class="search-input" placeholder="Search treks, tours, adventures... Try 'EBC', 'Everest', or 'Annapurna'" autocomplete="off">
        <div id="searchSuggestions" class="search-suggestions"></div>
    </div>
</div>
<?php endif; ?>

<!-- Main Content -->
<div class="container mx-auto px-6 py-8">
    <!-- Back Button -->
    <?php if($step != 'countries'): ?>
    <a href="packages.php<?php echo ($step == 'packages' && $country == 'nepal') ? '?step=categories&country=nepal' : '?step=countries'; ?>" class="back-btn inline-flex mb-8">
        <i class="fas fa-arrow-left"></i> Back
    </a>
    <?php endif; ?>
    
    <!-- Step 1: Countries Selection -->
    <?php if($step == 'countries'): ?>
    <div class="animate-fade-up">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <?php foreach($countries as $countryItem): ?>
                <?php if($countryItem['large']): ?>
                <div class="md:col-span-3 mb-2">
                    <a href="packages.php?step=categories&country=nepal" class="country-card-large cursor-pointer relative block">
                        <div class="country-bg" style="background-image: url('<?php echo $countryItem['image']; ?>');"></div>
                        <div class="country-overlay"></div>
                        <div class="absolute bottom-6 left-6 z-10">
                            <h3 class="text-3xl font-bold text-white"><?php echo $countryItem['name']; ?></h3>
                            <p class="text-gray-200 text-sm mt-1"><?php echo $countryItem['description']; ?></p>
                            <span class="inline-block mt-3 px-4 py-1 bg-amber-600 rounded-full text-xs font-semibold">Explore →</span>
                        </div>
                    </a>
                </div>
                <?php else: ?>
                <div>
                    <a href="packages.php?step=packages&country=<?php echo $countryItem['id']; ?>" class="country-card-small cursor-pointer relative block">
                        <div class="country-bg" style="background-image: url('<?php echo $countryItem['image']; ?>');"></div>
                        <div class="country-overlay"></div>
                        <div class="absolute bottom-4 left-4 z-10">
                            <h3 class="text-xl font-bold text-white"><?php echo $countryItem['name']; ?></h3>
                            <p class="text-gray-200 text-xs"><?php echo $countryItem['description']; ?></p>
                        </div>
                    </a>
                </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
    
    <!-- Step 2: Categories Selection (Nepal only) -->
    <?php if($step == 'categories' && $country == 'nepal'): ?>
    <div class="animate-fade-up">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-5xl mx-auto">
            <?php foreach($categories as $cat): ?>
            <a href="packages.php?step=packages&country=nepal&category=<?php echo $cat['id']; ?>" class="category-card cursor-pointer block">
                <div class="h-48 overflow-hidden">
                    <img src="<?php echo $cat['image']; ?>" alt="<?php echo $cat['name']; ?>" class="w-full h-full object-cover transition duration-500 hover:scale-105">
                </div>
                <div class="p-6 text-center">
                    <h3 class="text-xl font-bold mb-1"><?php echo $cat['name']; ?></h3>
                    <p class="text-gray-500 text-sm"><?php echo $cat['description']; ?></p>
                    <div class="mt-3 text-amber-600 font-semibold">View Packages →</div>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
    
    <!-- Step 3: Packages Display -->
    <?php if($step == 'packages'): ?>
    <div class="animate-fade-up">
        <?php if(count($displayPackages) > 0): ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php foreach($displayPackages as $package): 
                $priceMin = $package['price_min'];
                $priceMax = $package['price_max'];
                $difficulty = isset($package['difficulty']) ? ucfirst($package['difficulty']) : 'Adventure';
                $duration = $package['duration'];
                $desc = $package['short_description'];
                $image = $package['featured_image'] ?: 'https://images.unsplash.com/photo-1544735716-2f4d584ddf55?q=80&w=1170&auto=format';
                $slug = $package['slug'];
                $type = $country == 'nepal' ? $category : 'international';
            ?>
            <div class="package-card group">
                <div class="package-image relative">
                    <img src="<?php echo $image; ?>" alt="<?php echo htmlspecialchars($package['name']); ?>" class="w-full h-full object-cover" loading="lazy">
                    <span class="badge-difficulty"><?php echo $difficulty; ?></span>
                </div>
                <div class="p-5">
                    <h3 class="text-xl font-bold mb-2 line-clamp-1"><?php echo htmlspecialchars($package['name']); ?></h3>
                    <p class="text-gray-500 text-sm mb-3 line-clamp-2"><?php echo htmlspecialchars(substr($desc, 0, 100)); ?>...</p>
                    <div class="flex items-center gap-3 text-sm text-gray-600 mb-3">
                        <span><i class="far fa-clock mr-1"></i> <?php echo $duration; ?></span>
                    </div>
                    <div class="flex justify-between items-center mt-3 pt-3 border-t border-gray-100">
                        <div>
                            <span class="text-xs text-gray-400">Price Range</span>
                            <div class="price-tag">$<?php echo $priceMin; ?>–$<?php echo $priceMax; ?></div>
                        </div>
                        <a href="package-detail.php?type=<?php echo $type; ?>&id=<?php echo $package['id']; ?>&slug=<?php echo $slug; ?>" class="bg-amber-600 hover:bg-amber-700 text-white px-5 py-2 rounded-full text-sm font-semibold transition shadow-md">View Details</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="text-center py-16 bg-white rounded-2xl shadow-sm">
            <i class="fas fa-mountain text-5xl text-gray-300 mb-4"></i>
            <h3 class="text-2xl font-semibold text-gray-600">No packages found</h3>
            <p class="text-gray-400 mt-2">Check back soon for new adventures!</p>
        </div>
        <?php endif; ?>
    </div>
    <?php endif; ?>
</div>

<!-- Call to Action Section -->
<section class="py-16 bg-gradient-to-r from-amber-50 to-orange-50 mt-8">
    <div class="container mx-auto px-6 text-center max-w-3xl">
        <i class="fas fa-calendar-alt text-4xl text-amber-600 mb-4"></i>
        <h2 class="text-3xl font-bold mb-2">Need Help Choosing?</h2>
        <p class="text-gray-600 mb-6">Our travel experts are here to help you find the perfect Himalayan adventure</p>
        <a href="contact.php" class="bg-amber-600 text-white px-8 py-3 rounded-full font-semibold hover:bg-amber-700 transition shadow-md inline-flex items-center gap-2">Contact Our Experts <i class="fas fa-arrow-right"></i></a>
    </div>
</section>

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
            document.body.classList.toggle('mobile-menu-open');
        });
    }
    if(mobileMenu) {
        mobileMenu.addEventListener('click', function(e) {
            if(e.target === this) {
                mobileMenu.classList.add('hidden');
                document.body.classList.remove('mobile-menu-open');
            }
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
    
    <?php if($step == 'countries'): ?>
    // Searchable items from PHP
    const searchableItems = <?php echo json_encode($searchableItems); ?>;
    
    const searchInput = document.getElementById('searchInput');
    const suggestionsDiv = document.getElementById('searchSuggestions');
    
    function highlightText(text, query) {
        if(!query) return text;
        const regex = new RegExp(`(${query.replace(/[.*+?^${}()|[\]\\]/g, '\\$&')})`, 'gi');
        return text.replace(regex, '<mark class="bg-amber-200 text-amber-800 rounded px-0.5">$1</mark>');
    }
    
    function showSuggestions(items) {
        if(items.length === 0) {
            suggestionsDiv.classList.remove('active');
            return;
        }
        suggestionsDiv.innerHTML = items.map(item => `
            <div class="suggestion-item" data-type="${item.type}" data-id="${item.id}" data-slug="${item.slug || ''}">
                <span class="suggestion-text">${highlightText(item.name, searchInput.value)}</span>
                <span class="suggestion-category">${item.category}</span>
            </div>
        `).join('');
        suggestionsDiv.classList.add('active');
        
        document.querySelectorAll('.suggestion-item').forEach(el => {
            el.addEventListener('click', function() {
                const type = this.dataset.type;
                const id = this.dataset.id;
                const slug = this.dataset.slug;
                window.location.href = `package-detail.php?type=${type}&id=${id}&slug=${slug}`;
            });
        });
    }
    
    if(searchInput) {
        searchInput.addEventListener('input', function(e) {
            const query = e.target.value.toLowerCase().trim();
            if(query.length < 2) {
                suggestionsDiv.classList.remove('active');
                return;
            }
            
            const filtered = searchableItems.filter(item => {
                const matchesName = item.name.toLowerCase().includes(query);
                const matchesAbbr = (query === 'ebc' && item.name.toLowerCase().includes('everest')) ||
                                    (query === 'abc' && item.name.toLowerCase().includes('annapurna')) ||
                                    (query === 'lang' && item.name.toLowerCase().includes('langtang'));
                return matchesName || matchesAbbr;
            }).slice(0, 8);
            
            showSuggestions(filtered);
        });
        
        document.addEventListener('click', function(e) {
            if(!searchInput.contains(e.target) && !suggestionsDiv.contains(e.target)) {
                suggestionsDiv.classList.remove('active');
            }
        });
    }
    <?php endif; ?>
    
    // GSAP animations
    if(typeof gsap !== 'undefined') {
        gsap.fromTo('.package-card', 
            { opacity: 0, y: 30 }, 
            { opacity: 1, y: 0, duration: 0.6, stagger: 0.05, delay: 0.2 }
        );
        gsap.fromTo('.category-card', 
            { opacity: 0, y: 30 }, 
            { opacity: 1, y: 0, duration: 0.6, stagger: 0.05, delay: 0.2 }
        );
        gsap.fromTo('.country-card-large, .country-card-small', 
            { opacity: 0, y: 30 }, 
            { opacity: 1, y: 0, duration: 0.6, stagger: 0.05, delay: 0.2 }
        );
    }
</script>
</body>
</html>