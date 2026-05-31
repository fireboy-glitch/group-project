<?php
// package-detail.php - Dynamic Package Detail Page (Handles Trekking, Tours, Adventures, International)
session_start();
require_once 'config/database.php';

$database = new Database();
$db = $database->getConnection();

$type = isset($_GET['type']) ? $_GET['type'] : '';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$slug = isset($_GET['slug']) ? $_GET['slug'] : '';

// Select table based on package type
if($type == 'trekking') {
    $table = 'trekking_packages';
} elseif($type == 'tour') {
    $table = 'tours';
} elseif($type == 'adventure') {
    $table = 'adventures';
} elseif($type == 'international') {
    $table = 'international_packages';
} else {
    header("Location: packages.php");
    exit();
}

$query = "SELECT * FROM $table WHERE id = :id AND status = 'active'";
$stmt = $db->prepare($query);
$stmt->bindParam(':id', $id);
$stmt->execute();

if($stmt->rowCount() == 0) {
    header("Location: packages.php");
    exit();
}

$package = $stmt->fetch(PDO::FETCH_ASSOC);

// Parse JSON fields
$highlights = [];
if(!empty($package['highlights'])) {
    $highlights = json_decode($package['highlights'], true);
    if(!is_array($highlights)) {
        $highlights = explode("\n", $package['highlights']);
    }
}

$includes = [];
if(!empty($package['includes'])) {
    $includes = json_decode($package['includes'], true);
    if(!is_array($includes)) {
        $includes = explode("\n", $package['includes']);
    }
}

$excludes = [];
if(!empty($package['excludes'])) {
    $excludes = json_decode($package['excludes'], true);
    if(!is_array($excludes)) {
        $excludes = explode("\n", $package['excludes']);
    }
}

// Parse itinerary - supports both JSON array and text format
$itinerary = [];
if(!empty($package['itinerary'])) {
    $itinerary = json_decode($package['itinerary'], true);
    if(!is_array($itinerary)) {
        // Try to parse from text format
        $lines = explode("\n", $package['itinerary']);
        foreach($lines as $line) {
            $line = trim($line);
            if(preg_match('/^(?:Day\s*)?(\d+)[\s:.-]+(.*)/i', $line, $matches)) {
                $itinerary[] = [
                    'day' => (int)$matches[1],
                    'title' => trim($matches[2]),
                    'description' => ''
                ];
            } elseif(preg_match('/^([^:]+):?\s*(.*)$/', $line, $matches) && !empty($matches[1])) {
                $itinerary[] = [
                    'day' => count($itinerary) + 1,
                    'title' => trim($matches[1]),
                    'description' => trim($matches[2] ?? '')
                ];
            } elseif(!empty($line)) {
                if(count($itinerary) > 0 && empty($itinerary[count($itinerary)-1]['description'])) {
                    $itinerary[count($itinerary)-1]['description'] = $line;
                } else {
                    $itinerary[] = [
                        'day' => count($itinerary) + 1,
                        'title' => $line,
                        'description' => ''
                    ];
                }
            }
        }
    }
}

// Fetch gallery images for this package
$galleryImages = [];
if(!empty($package['gallery_images'])) {
    $galleryImages = json_decode($package['gallery_images'], true);
    if(!is_array($galleryImages)) {
        $galleryImages = [];
    }
}
// Add featured image to gallery if not already there
if(!empty($package['featured_image']) && !in_array($package['featured_image'], $galleryImages)) {
    array_unshift($galleryImages, $package['featured_image']);
}

// Fetch similar packages of same type
$similarQuery = "SELECT id, name, slug, duration, price_min, price_max, featured_image FROM $table 
                 WHERE status = 'active' AND id != :id LIMIT 3";
$similarStmt = $db->prepare($similarQuery);
$similarStmt->bindParam(':id', $id);
$similarStmt->execute();
$similarPackages = $similarStmt->fetchAll(PDO::FETCH_ASSOC);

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

$image = $package['featured_image'] ?: 'https://images.unsplash.com/photo-1544735716-2f4d584ddf55?q=80&w=1170&auto=format';
$priceMin = $package['price_min'];
$priceMax = $package['price_max'];
$duration = $package['duration'];
$difficulty = isset($package['difficulty']) ? ucfirst($package['difficulty']) : 'Adventure';
$maxAltitude = isset($package['max_altitude']) ? $package['max_altitude'] : '';
$bestSeason = isset($package['best_season']) ? $package['best_season'] : 'All Year Round';
$groupSize = isset($package['group_size']) ? $package['group_size'] : '2-12 persons';
$fullDesc = $package['full_description'];
$shortDesc = htmlspecialchars($package['short_description']);
$typeName = ucfirst($type);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($package['name']); ?> | <?php echo $siteName; ?> - Himalayan Adventure</title>
    <meta name="description" content="<?php echo htmlspecialchars(substr(strip_tags($shortDesc), 0, 160)); ?>">
    <meta name="keywords" content="<?php echo htmlspecialchars($package['name']); ?>, nepal trekking, himalayan adventure, <?php echo strtolower($typeName); ?>">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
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
        
        /* Tab Buttons */
        .tab-btn { padding: 0.7rem 1.5rem; border-radius: 50px; font-weight: 600; transition: all 0.3s; cursor: pointer; background: white; border: 2px solid #e2e8f0; color: #64748b; }
        .tab-btn:hover, .tab-btn.active { background: #d97706; border-color: #d97706; color: white; transform: translateY(-2px); }
        
        /* Booking Card */
        .booking-card { background: white; border-radius: 20px; transition: all 0.3s ease; border: 1px solid #e2e8f0; position: sticky; top: 100px; }
        .booking-card:hover { transform: translateY(-5px); box-shadow: 0 15px 30px -10px rgba(0,0,0,0.1); }
        
        /* Form Inputs */
        .input-field { width: 100%; padding: 0.8rem 1rem; border: 2px solid #e2e8f0; border-radius: 12px; font-size: 0.9rem; transition: all 0.3s; outline: none; background: white; }
        .input-field:focus { border-color: #d97706; box-shadow: 0 0 0 3px rgba(217, 119, 6, 0.1); }
        
        /* Itinerary */
        .itinerary-day { border-left: 3px solid #d97706; padding-left: 1.5rem; margin-bottom: 1.5rem; transition: all 0.3s; }
        .itinerary-day:hover { transform: translateX(5px); }
        
        /* Gallery */
        .gallery-thumb { cursor: pointer; transition: all 0.3s ease; border-radius: 12px; overflow: hidden; border: 2px solid transparent; }
        .gallery-thumb:hover { transform: scale(1.05); box-shadow: 0 5px 15px rgba(0,0,0,0.2); }
        .gallery-thumb.active { border-color: #d97706; }
        
        /* Content Styles */
        .package-content h1, .package-content h2, .package-content h3 { color: #1e293b; margin-top: 1.5rem; margin-bottom: 0.75rem; }
        .package-content p { line-height: 1.7; margin-bottom: 1rem; color: #475569; }
        .package-content ul, .package-content ol { margin: 1rem 0 1rem 1.5rem; }
        .package-content li { margin-bottom: 0.5rem; color: #475569; }
        
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        .animate-fade-up { animation: fadeInUp 0.6s ease forwards; }
        
        @media (max-width: 768px) { 
            .tab-btn { padding: 0.5rem 1rem; font-size: 0.8rem; } 
            .booking-card { position: relative; top: 0; margin-top: 2rem; }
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
        <div class="inline-block bg-white/10 backdrop-blur-sm border-l-4 border-amber-500 px-6 py-3 rounded-r-lg mb-6">
            <p class="text-amber-400 text-sm font-semibold uppercase tracking-wider"><?php echo $typeName; ?> Package</p>
            <h1 class="text-3xl md:text-5xl font-bold text-white font-playfair"><?php echo htmlspecialchars($package['name']); ?></h1>
        </div>
        <div class="flex flex-wrap gap-4 text-white/80 mt-4">
            <span><i class="fas fa-calendar-alt mr-1 text-amber-400"></i> <?php echo $duration; ?></span>
            <?php if($maxAltitude): ?>
            <span><i class="fas fa-mountain mr-1 text-amber-400"></i> Max Alt: <?php echo $maxAltitude; ?>m</span>
            <?php endif; ?>
            <span><i class="fas fa-clock mr-1 text-amber-400"></i> Best Season: <?php echo $bestSeason; ?></span>
            <span><i class="fas fa-user-friends mr-1 text-amber-400"></i> Group: <?php echo $groupSize; ?></span>
        </div>
    </div>
</section>

<!-- Main Content -->
<section class="py-12">
    <div class="container mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left Content -->
            <div class="lg:col-span-2 space-y-8">
                <!-- Main Image -->
                <div class="rounded-2xl overflow-hidden shadow-lg">
                    <img id="mainImage" src="<?php echo $image; ?>" alt="<?php echo htmlspecialchars($package['name']); ?>" class="w-full h-auto">
                </div>
                
                <!-- Gallery Thumbnails -->
                <?php if(count($galleryImages) > 0): ?>
                <div class="flex gap-3 overflow-x-auto pb-2">
                    <?php foreach($galleryImages as $img): ?>
                    <div class="gallery-thumb w-24 h-20 flex-shrink-0" onclick="document.getElementById('mainImage').src='<?php echo $img; ?>'">
                        <img src="<?php echo $img; ?>" class="w-full h-full object-cover">
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
                
                <!-- Tabs -->
                <div class="flex flex-wrap gap-3 border-b pb-3">
                    <button onclick="showTab('overview')" id="tabOverviewBtn" class="tab-btn active">Overview</button>
                    <?php if(count($itinerary) > 0): ?>
                    <button onclick="showTab('itinerary')" id="tabItineraryBtn" class="tab-btn">Itinerary</button>
                    <?php endif; ?>
                    <button onclick="showTab('includes')" id="tabIncludesBtn" class="tab-btn">Inclusions</button>
                    <?php if($type == 'international' && !empty($package['visa_info'])): ?>
                    <button onclick="showTab('visa')" id="tabVisaBtn" class="tab-btn">Visa Info</button>
                    <?php endif; ?>
                </div>
                
                <!-- Overview Tab -->
                <div id="tabOverview" class="tab-content animate-fade-up">
                    <div class="package-content">
                        <?php echo $fullDesc; ?>
                    </div>
                    
                    <?php if(count($highlights) > 0): ?>
                    <h3 class="text-xl font-bold mt-6 mb-3">Trip Highlights</h3>
                    <ul class="grid grid-cols-1 md:grid-cols-2 gap-2">
                        <?php foreach($highlights as $highlight): ?>
                        <li class="flex items-center gap-2 text-gray-600"><i class="fas fa-check-circle text-amber-500"></i> <?php echo htmlspecialchars(trim($highlight)); ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <?php endif; ?>
                    
                    <div class="mt-6 p-5 bg-amber-50 rounded-xl">
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            <div><p class="text-sm text-gray-500">Difficulty</p><p class="font-bold"><?php echo $difficulty; ?></p></div>
                            <div><p class="text-sm text-gray-500">Group Size</p><p class="font-bold"><?php echo $groupSize; ?></p></div>
                            <div><p class="text-sm text-gray-500">Best Season</p><p class="font-bold"><?php echo $bestSeason; ?></p></div>
                            <?php if($maxAltitude): ?><div><p class="text-sm text-gray-500">Max Altitude</p><p class="font-bold"><?php echo $maxAltitude; ?>m</p></div><?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <!-- Itinerary Tab -->
                <div id="tabItinerary" class="tab-content animate-fade-up hidden">
                    <h3 class="text-xl font-bold mb-4">Detailed Itinerary</h3>
                    <?php if(count($itinerary) > 0): ?>
                        <?php foreach($itinerary as $idx => $day): ?>
                        <div class="itinerary-day">
                            <div class="text-amber-600 font-bold text-sm">Day <?php echo is_array($day) ? ($day['day'] ?? $idx+1) : $idx+1; ?></div>
                            <h4 class="font-bold text-lg"><?php echo htmlspecialchars(is_array($day) ? ($day['title'] ?? $day) : $day); ?></h4>
                            <?php if(is_array($day) && !empty($day['description'])): ?>
                            <p class="text-gray-600 text-sm mt-1"><?php echo nl2br(htmlspecialchars($day['description'])); ?></p>
                            <?php endif; ?>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="bg-amber-50 rounded-xl p-6 text-center">
                            <i class="fas fa-calendar-alt text-4xl text-amber-500 mb-3 block"></i>
                            <p class="text-gray-600">Detailed itinerary information is available upon request.</p>
                            <a href="contact.php" class="inline-block mt-4 text-amber-600 font-semibold">Contact us for full itinerary →</a>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- Inclusions Tab -->
                <div id="tabIncludes" class="tab-content animate-fade-up hidden">
                    <div class="grid md:grid-cols-2 gap-6">
                        <?php if(count($includes) > 0): ?>
                        <div>
                            <h3 class="text-lg font-bold text-green-600 mb-3"><i class="fas fa-check-circle mr-2"></i> Included</h3>
                            <ul class="space-y-2">
                                <?php foreach($includes as $item): ?>
                                <li class="flex items-start gap-2 text-gray-600"><i class="fas fa-check text-green-500 mt-1"></i> <?php echo htmlspecialchars(trim($item)); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <?php endif; ?>
                        <?php if(count($excludes) > 0): ?>
                        <div>
                            <h3 class="text-lg font-bold text-red-600 mb-3"><i class="fas fa-times-circle mr-2"></i> Not Included</h3>
                            <ul class="space-y-2">
                                <?php foreach($excludes as $item): ?>
                                <li class="flex items-start gap-2 text-gray-600"><i class="fas fa-times text-red-400 mt-1"></i> <?php echo htmlspecialchars(trim($item)); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="mt-6 p-4 bg-blue-50 rounded-xl">
                        <i class="fas fa-info-circle text-blue-600 mr-2"></i>
                        <span class="text-sm text-gray-700">Travel insurance is mandatory for this package. Please ensure you have adequate coverage.</span>
                    </div>
                </div>
                
                <!-- Visa Info Tab -->
                <div id="tabVisa" class="tab-content animate-fade-up hidden">
                    <div class="package-content">
                        <?php echo nl2br(htmlspecialchars($package['visa_info'] ?? '')); ?>
                    </div>
                    <div class="mt-4 p-4 bg-amber-50 rounded-xl">
                        <i class="fas fa-passport text-amber-600 mr-2"></i>
                        <span class="text-sm text-gray-700">Visa requirements may change. Please verify with local embassy before travel.</span>
                    </div>
                </div>
            </div>
            
            <!-- Right Sidebar - Booking Form -->
            <div>
                <div class="booking-card p-6">
                    <h3 class="text-xl font-bold mb-2">Book This Adventure</h3>
                    <div class="mb-4 pb-3 border-b">
                        <span class="text-3xl font-bold text-amber-600">$<?php echo $priceMin; ?>–$<?php echo $priceMax; ?></span>
                        <span class="text-gray-500 text-sm"> per person</span>
                    </div>
                    
                    <div id="bookingResponse" class="hidden mb-4 p-3 rounded-lg"></div>
                    
                    <form id="bookingForm">
                        <input type="hidden" name="package_id" value="<?php echo $id; ?>">
                        <input type="hidden" name="package_type" value="<?php echo $type; ?>">
                        <input type="hidden" name="package_name" value="<?php echo htmlspecialchars($package['name']); ?>">
                        
                        <div class="space-y-3">
                            <input type="text" name="customer_name" id="customerName" placeholder="Full Name" required class="input-field">
                            <input type="email" name="customer_email" id="customerEmail" placeholder="Email Address" required class="input-field">
                            <input type="tel" name="customer_phone" id="customerPhone" placeholder="Phone Number" required class="input-field">
                            <input type="date" name="start_date" id="startDate" required class="input-field">
                            <input type="number" name="travelers" id="travelers" placeholder="Number of Travelers" min="1" value="2" required class="input-field">
                            <textarea name="special_requests" id="specialRequests" placeholder="Special Requests (dietary, medical conditions, etc.)" rows="3" class="input-field resize-none"></textarea>
                            <button type="submit" id="submitBtn" class="w-full bg-amber-600 text-white py-3 rounded-full font-semibold hover:bg-amber-700 transition">Book Now <i class="fas fa-arrow-right ml-1"></i></button>
                        </div>
                    </form>
                    <p class="text-xs text-gray-400 text-center mt-3"><i class="fas fa-lock mr-1"></i> Secure booking. No hidden fees.</p>
                </div>
                
                <!-- Need Help Card -->
                <div class="mt-6 p-5 bg-gray-50 rounded-xl border border-gray-200 text-center">
                    <i class="fas fa-headset text-3xl text-amber-500 mb-3"></i>
                    <h4 class="font-bold">Need Help?</h4>
                    <p class="text-sm text-gray-500 mt-1">Our travel experts are here to assist you</p>
                    <a href="contact.php" class="inline-block mt-3 text-amber-600 font-semibold text-sm">Contact Us →</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Similar Packages Section -->
<?php if(count($similarPackages) > 0): ?>
<section class="py-12 bg-gradient-to-r from-amber-50 to-orange-50">
    <div class="container mx-auto px-6">
        <div class="text-center mb-8">
            <h2 class="text-2xl md:text-3xl font-bold text-gray-800">You Might Also Like</h2>
            <p class="text-gray-500 mt-2">Explore more amazing adventures in the Himalayas</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <?php foreach($similarPackages as $pkg): ?>
            <div class="bg-white rounded-xl overflow-hidden shadow-md hover:shadow-lg transition group">
                <div class="h-48 overflow-hidden">
                    <img src="<?php echo $pkg['featured_image'] ?: 'https://images.unsplash.com/photo-1544735716-2f4d584ddf55?q=80&w=1170&auto=format'; ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" alt="<?php echo htmlspecialchars($pkg['name']); ?>">
                </div>
                <div class="p-4">
                    <h3 class="font-bold text-lg"><?php echo htmlspecialchars($pkg['name']); ?></h3>
                    <p class="text-gray-500 text-sm mt-1"><?php echo $pkg['duration']; ?> • $<?php echo $pkg['price_min']; ?>–$<?php echo $pkg['price_max']; ?></p>
                    <a href="package-detail.php?type=<?php echo $type; ?>&id=<?php echo $pkg['id']; ?>&slug=<?php echo $pkg['slug']; ?>" class="mt-3 text-amber-600 font-semibold text-sm inline-flex items-center gap-1 hover:gap-2 transition-all">View Details <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Call to Action Section -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-6 text-center max-w-3xl">
        <div class="bg-gradient-to-r from-slate-900 to-slate-800 rounded-2xl p-8 shadow-xl">
            <i class="fas fa-question-circle text-4xl text-amber-500 mb-4"></i>
            <h3 class="text-2xl font-bold text-white mb-2">Still Have Questions?</h3>
            <p class="text-gray-300 mb-6">We're here to help you plan the perfect Himalayan adventure</p>
            <div class="flex flex-wrap gap-4 justify-center">
                <a href="contact.php" class="bg-amber-600 text-white px-6 py-3 rounded-full font-semibold hover:bg-amber-700 transition">Contact Us</a>
                <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $contactPhone); ?>" target="_blank" class="bg-green-600 text-white px-6 py-3 rounded-full font-semibold hover:bg-green-700 transition"><i class="fab fa-whatsapp mr-2"></i> WhatsApp</a>
            </div>
        </div>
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

// Tab switching
function showTab(tabName) {
    const tabContents = document.querySelectorAll('.tab-content');
    tabContents.forEach(tab => tab.classList.add('hidden'));
    
    const targetTab = document.getElementById(`tab${tabName.charAt(0).toUpperCase() + tabName.slice(1)}`);
    if(targetTab) targetTab.classList.remove('hidden');
    
    const tabBtns = document.querySelectorAll('.tab-btn');
    tabBtns.forEach(btn => btn.classList.remove('active'));
    
    const activeBtn = document.getElementById(`tab${tabName.charAt(0).toUpperCase() + tabName.slice(1)}Btn`);
    if(activeBtn) activeBtn.classList.add('active');
}

// Booking form submission
const bookingForm = document.getElementById('bookingForm');
if(bookingForm) {
    bookingForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const submitBtn = document.getElementById('submitBtn');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Processing...';
        submitBtn.disabled = true;
        
        const formData = new FormData(bookingForm);
        
        try {
            const response = await fetch('api/submit-booking.php', {
                method: 'POST',
                body: formData
            });
            
            const result = await response.json();
            const responseDiv = document.getElementById('bookingResponse');
            
            if(result.success) {
                responseDiv.className = 'mb-4 p-3 rounded-lg bg-green-100 border border-green-400 text-green-700';
                responseDiv.innerHTML = '<i class="fas fa-check-circle mr-2"></i> ' + (result.message || 'Booking successful! We will contact you soon.');
                responseDiv.classList.remove('hidden');
                bookingForm.reset();
                setTimeout(() => responseDiv.classList.add('hidden'), 5000);
            } else {
                throw new Error(result.message || 'Booking failed. Please try again.');
            }
        } catch(error) {
            const responseDiv = document.getElementById('bookingResponse');
            responseDiv.className = 'mb-4 p-3 rounded-lg bg-red-100 border border-red-400 text-red-700';
            responseDiv.innerHTML = '<i class="fas fa-exclamation-circle mr-2"></i> ' + error.message;
            responseDiv.classList.remove('hidden');
            setTimeout(() => responseDiv.classList.add('hidden'), 5000);
        } finally {
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        }
    });
}
</script>
</body>
</html>