<?php
// admin/dashboard.php - Complete Admin Dashboard with Settings Management
session_start();
if(!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

require_once '../config/database.php';
$database = new Database();
$db = $database->getConnection();

// Handle settings update
$message = '';
$messageType = '';

if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_settings'])) {
    $settings = [
        'site_name', 'site_description', 'site_keywords',
        'home_hero_title', 'home_hero_subtitle', 'home_hero_button_text', 'home_hero_button_link',
        'home_section1_title', 'home_section1_subtitle',
        'home_section2_title', 'home_section2_subtitle',
        'home_section3_title', 'home_section3_subtitle',
        'home_section4_title', 'home_section4_subtitle',
        'home_section5_title', 'home_section5_subtitle',
        'home_section6_title', 'home_section6_subtitle',
        'why_us_1_title', 'why_us_1_desc',
        'why_us_2_title', 'why_us_2_desc',
        'why_us_3_title', 'why_us_3_desc',
        'why_us_4_title', 'why_us_4_desc',
        'contact_phone', 'contact_email', 'contact_address',
        'facebook_url', 'instagram_url', 'twitter_url', 'youtube_url',
        'footer_text', 'footer_copyright'
    ];
    
    foreach($settings as $key) {
        $value = isset($_POST[$key]) ? $_POST[$key] : '';
        $query = "INSERT INTO website_settings (setting_key, setting_value) VALUES (:key, :value) 
                  ON DUPLICATE KEY UPDATE setting_value = :value";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':key', $key);
        $stmt->bindParam(':value', $value);
        $stmt->execute();
    }
    
    // Handle hero videos (JSON)
    $heroVideos = isset($_POST['hero_videos']) ? array_filter($_POST['hero_videos']) : [];
    $heroVideosJson = json_encode(array_values($heroVideos));
    $query = "INSERT INTO website_settings (setting_key, setting_value) VALUES ('home_hero_videos', :value) 
              ON DUPLICATE KEY UPDATE setting_value = :value";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':value', $heroVideosJson);
    $stmt->execute();
    
    $message = "Settings updated successfully!";
    $messageType = "success";
}

// Get all settings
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

// Get statistics
$stats = [];

// Total bookings
$query = "SELECT COUNT(*) as total FROM bookings";
$stmt = $db->prepare($query);
$stmt->execute();
$stats['bookings'] = $stmt->fetch(PDO::FETCH_ASSOC);

// Total contacts
$query = "SELECT COUNT(*) as total FROM contacts";
$stmt = $db->prepare($query);
$stmt->execute();
$stats['contacts'] = $stmt->fetch(PDO::FETCH_ASSOC);

// Package counts
$query = "SELECT COUNT(*) as treks FROM trekking_packages WHERE status='active'";
$stmt = $db->prepare($query);
$stmt->execute();
$stats['treks'] = $stmt->fetch(PDO::FETCH_ASSOC);

$query = "SELECT COUNT(*) as tours FROM tours WHERE status='active'";
$stmt = $db->prepare($query);
$stmt->execute();
$stats['tours'] = $stmt->fetch(PDO::FETCH_ASSOC);

$query = "SELECT COUNT(*) as adventures FROM adventures WHERE status='active'";
$stmt = $db->prepare($query);
$stmt->execute();
$stats['adventures'] = $stmt->fetch(PDO::FETCH_ASSOC);

$query = "SELECT COUNT(*) as international FROM international_packages WHERE status='active'";
$stmt = $db->prepare($query);
$stmt->execute();
$stats['international'] = $stmt->fetch(PDO::FETCH_ASSOC);

// Recent bookings
$query = "SELECT * FROM bookings ORDER BY created_at DESC LIMIT 5";
$stmt = $db->prepare($query);
$stmt->execute();
$recentBookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Recent contacts
$query = "SELECT * FROM contacts ORDER BY created_at DESC LIMIT 5";
$stmt = $db->prepare($query);
$stmt->execute();
$recentContacts = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get current settings for form
$siteName = getSetting('site_name', $db) ?: 'Access the Himalayas';
$siteDescription = getSetting('site_description', $db) ?: 'Best Trekking Company in Nepal - Access the Himalayas offers authentic Himalayan adventures';
$siteKeywords = getSetting('site_keywords', $db) ?: 'nepal trekking, everest base camp, annapurna trek';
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
$whyUs1Title = getSetting('why_us_1_title', $db) ?: 'Expert Sherpa Guides';
$whyUs1Desc = getSetting('why_us_1_desc', $db) ?: 'Decades of mountain experience';
$whyUs2Title = getSetting('why_us_2_title', $db) ?: 'Safety Priority';
$whyUs2Desc = getSetting('why_us_2_desc', $db) ?: 'Medical kits & oxygen support';
$whyUs3Title = getSetting('why_us_3_title', $db) ?: 'Community Value';
$whyUs3Desc = getSetting('why_us_3_desc', $db) ?: 'Supporting local villages';
$whyUs4Title = getSetting('why_us_4_title', $db) ?: 'Authentic Routes';
$whyUs4Desc = getSetting('why_us_4_desc', $db) ?: 'Less crowded trails';
$contactPhone = getSetting('contact_phone', $db) ?: '+977 9864535410';
$contactEmail = getSetting('contact_email', $db) ?: 'accessthehimalayas@gmail.com';
$contactAddress = getSetting('contact_address', $db) ?: 'Thamel, Kathmandu, Nepal';
$facebookUrl = getSetting('facebook_url', $db) ?: '#';
$instagramUrl = getSetting('instagram_url', $db) ?: '#';
$twitterUrl = getSetting('twitter_url', $db) ?: '#';
$youtubeUrl = getSetting('youtube_url', $db) ?: '#';
$footerText = getSetting('footer_text', $db) ?: 'Crafting legendary Himalayan journeys since 2006';
$footerCopyright = getSetting('footer_copyright', $db) ?: 'Access the Himalayas — Himalayan Spirit';

$heroVideosSetting = getSetting('home_hero_videos', $db);
$heroVideos = json_decode($heroVideosSetting, true);
if(!$heroVideos || empty($heroVideos)) {
    $heroVideos = [
        "https://player.vimeo.com/external/394747668.hd.mp4?s=6acd2d3e7b7e2b7e9a1b3c5d6e7f8a9b&profile_id=174",
        "https://player.vimeo.com/external/394747669.hd.mp4?s=3e2f1a2b3c4d5e6f7a8b9c0d1e2f3a4b&profile_id=174"
    ];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Access the Himalayas</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <div class="w-64 bg-gray-900 text-white flex flex-col fixed h-full">
            <div class="p-5 border-b border-gray-800">
                <h2 class="text-xl font-bold">Access the <span class="text-amber-500">Himalayas</span></h2>
                <p class="text-xs text-gray-400 mt-1">Admin Panel</p>
            </div>
            <nav class="flex-1 py-4">
                <a href="dashboard.php" class="flex items-center px-5 py-3 bg-amber-600 text-white">
                    <i class="fas fa-tachometer-alt w-5"></i> <span class="ml-3">Dashboard</span>
                </a>
                <a href="trekking-packages.php" class="flex items-center px-5 py-3 hover:bg-gray-800 transition">
                    <i class="fas fa-mountain w-5"></i> <span class="ml-3">Trekking</span>
                </a>
                <a href="tours.php" class="flex items-center px-5 py-3 hover:bg-gray-800 transition">
                    <i class="fas fa-landmark w-5"></i> <span class="ml-3">Tours</span>
                </a>
                <a href="adventures.php" class="flex items-center px-5 py-3 hover:bg-gray-800 transition">
                    <i class="fas fa-parachute-box w-5"></i> <span class="ml-3">Adventures</span>
                </a>
                <a href="international-packages.php" class="flex items-center px-5 py-3 hover:bg-gray-800 transition">
                    <i class="fas fa-globe-asia w-5"></i> <span class="ml-3">International</span>
                </a>
                <div class="border-t border-gray-800 my-3"></div>
                <a href="gallery.php" class="flex items-center px-5 py-3 hover:bg-gray-800 transition">
                    <i class="fas fa-images w-5"></i> <span class="ml-3">Gallery</span>
                </a>
                <a href="testimonials.php" class="flex items-center px-5 py-3 hover:bg-gray-800 transition">
                    <i class="fas fa-star w-5"></i> <span class="ml-3">Testimonials</span>
                </a>
                <a href="team.php" class="flex items-center px-5 py-3 hover:bg-gray-800 transition">
                    <i class="fas fa-users w-5"></i> <span class="ml-3">Team</span>
                </a>
                <div class="border-t border-gray-800 my-3"></div>
                <a href="bookings.php" class="flex items-center px-5 py-3 hover:bg-gray-800 transition">
                    <i class="fas fa-calendar-check w-5"></i> <span class="ml-3">Bookings</span>
                </a>
                <a href="contacts.php" class="flex items-center px-5 py-3 hover:bg-gray-800 transition">
                    <i class="fas fa-envelope w-5"></i> <span class="ml-3">Contacts</span>
                </a>
                <a href="settings.php" class="flex items-center px-5 py-3 hover:bg-gray-800 transition">
                    <i class="fas fa-cog w-5"></i> <span class="ml-3">Settings</span>
                </a>
            </nav>
            <div class="p-5 border-t border-gray-800">
                <a href="logout.php" class="flex items-center text-gray-400 hover:text-white transition">
                    <i class="fas fa-sign-out-alt w-5"></i> <span class="ml-3">Logout</span>
                </a>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="flex-1 ml-64 overflow-y-auto">
            <div class="p-6">
                <!-- Header -->
                <div class="flex justify-between items-center mb-6">
                    <h1 class="text-2xl font-bold text-gray-800">Dashboard</h1>
                    <div class="text-sm text-gray-500">Welcome, Admin</div>
                </div>
                
                <!-- Alert Message -->
                <?php if($message): ?>
                <div class="mb-4 p-4 rounded-lg <?php echo $messageType === 'success' ? 'bg-green-100 text-green-700 border border-green-200' : 'bg-red-100 text-red-700 border border-red-200'; ?>">
                    <?php echo $message; ?>
                </div>
                <?php endif; ?>
                
                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-6 gap-4 mb-8">
                    <div class="bg-white rounded-xl shadow-sm p-4 border-l-4 border-blue-500">
                        <div class="text-2xl font-bold text-blue-600"><?php echo $stats['bookings']['total']; ?></div>
                        <div class="text-gray-500 text-sm">Total Bookings</div>
                    </div>
                    <div class="bg-white rounded-xl shadow-sm p-4 border-l-4 border-green-500">
                        <div class="text-2xl font-bold text-green-600"><?php echo $stats['contacts']['total']; ?></div>
                        <div class="text-gray-500 text-sm">Contact Inquiries</div>
                    </div>
                    <div class="bg-white rounded-xl shadow-sm p-4 border-l-4 border-purple-500">
                        <div class="text-2xl font-bold text-purple-600"><?php echo $stats['treks']['treks']; ?></div>
                        <div class="text-gray-500 text-sm">Trekking</div>
                    </div>
                    <div class="bg-white rounded-xl shadow-sm p-4 border-l-4 border-amber-500">
                        <div class="text-2xl font-bold text-amber-600"><?php echo $stats['tours']['tours']; ?></div>
                        <div class="text-gray-500 text-sm">Tours</div>
                    </div>
                    <div class="bg-white rounded-xl shadow-sm p-4 border-l-4 border-red-500">
                        <div class="text-2xl font-bold text-red-600"><?php echo $stats['adventures']['adventures']; ?></div>
                        <div class="text-gray-500 text-sm">Adventures</div>
                    </div>
                    <div class="bg-white rounded-xl shadow-sm p-4 border-l-4 border-teal-500">
                        <div class="text-2xl font-bold text-teal-600"><?php echo $stats['international']['international']; ?></div>
                        <div class="text-gray-500 text-sm">International</div>
                    </div>
                </div>
                
                <!-- Two Column Layout -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                    <!-- Recent Bookings -->
                    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                            <h3 class="font-bold text-lg">Recent Bookings</h3>
                            <a href="bookings.php" class="text-amber-600 text-sm hover:underline">View All →</a>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-3 text-left">Name</th>
                                        <th class="px-4 py-3 text-left">Package</th>
                                        <th class="px-4 py-3 text-left">Date</th>
                                        <th class="px-4 py-3 text-left">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($recentBookings as $booking): ?>
                                    <tr class="border-b border-gray-100 hover:bg-gray-50">
                                        <td class="px-4 py-3"><?php echo htmlspecialchars($booking['name']); ?></td>
                                        <td class="px-4 py-3"><?php echo htmlspecialchars(substr($booking['package_name'], 0, 30)); ?></td>
                                        <td class="px-4 py-3"><?php echo date('M d, Y', strtotime($booking['created_at'])); ?></td>
                                        <td class="px-4 py-3">
                                            <span class="px-2 py-1 rounded-full text-xs <?php echo $booking['status'] === 'confirmed' ? 'bg-green-100 text-green-700' : ($booking['status'] === 'pending' ? 'bg-yellow-100 text-yellow-700' : 'bg-gray-100 text-gray-700'); ?>">
                                                <?php echo ucfirst($booking['status']); ?>
                                            </span>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                    <?php if(empty($recentBookings)): ?>
                                    <tr><td colspan="4" class="px-4 py-8 text-center text-gray-400">No bookings yet</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <!-- Recent Contacts -->
                    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                            <h3 class="font-bold text-lg">Recent Contact Inquiries</h3>
                            <a href="contacts.php" class="text-amber-600 text-sm hover:underline">View All →</a>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-3 text-left">Name</th>
                                        <th class="px-4 py-3 text-left">Email</th>
                                        <th class="px-4 py-3 text-left">Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($recentContacts as $contact): ?>
                                    <tr class="border-b border-gray-100 hover:bg-gray-50">
                                        <td class="px-4 py-3"><?php echo htmlspecialchars($contact['name']); ?></td>
                                        <td class="px-4 py-3"><?php echo htmlspecialchars($contact['email']); ?></td>
                                        <td class="px-4 py-3"><?php echo date('M d, Y', strtotime($contact['created_at'])); ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                    <?php if(empty($recentContacts)): ?>
                                    <tr><td colspan="3" class="px-4 py-8 text-center text-gray-400">No inquiries yet</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                
                <!-- Website Settings Form -->
                <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="font-bold text-lg">Website Settings</h3>
                        <p class="text-sm text-gray-500 mt-1">Manage homepage content, contact info, and SEO settings</p>
                    </div>
                    
                    <form method="POST" class="p-6">
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                            <!-- SEO Settings -->
                            <div class="space-y-4">
                                <h4 class="font-semibold text-gray-700 border-b pb-2">SEO & Site Info</h4>
                                <div>
                                    <label class="block text-sm font-medium mb-1">Site Name</label>
                                    <input type="text" name="site_name" value="<?php echo htmlspecialchars($siteName); ?>" class="w-full px-3 py-2 border rounded-lg focus:ring-amber-500 focus:border-amber-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium mb-1">Meta Description</label>
                                    <textarea name="site_description" rows="2" class="w-full px-3 py-2 border rounded-lg"><?php echo htmlspecialchars($siteDescription); ?></textarea>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium mb-1">Meta Keywords</label>
                                    <input type="text" name="site_keywords" value="<?php echo htmlspecialchars($siteKeywords); ?>" class="w-full px-3 py-2 border rounded-lg">
                                </div>
                            </div>
                            
                            <!-- Hero Section Settings -->
                            <div class="space-y-4">
                                <h4 class="font-semibold text-gray-700 border-b pb-2">Hero Section</h4>
                                <div>
                                    <label class="block text-sm font-medium mb-1">Hero Title</label>
                                    <input type="text" name="home_hero_title" value="<?php echo htmlspecialchars($heroTitle); ?>" class="w-full px-3 py-2 border rounded-lg">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium mb-1">Hero Subtitle</label>
                                    <input type="text" name="home_hero_subtitle" value="<?php echo htmlspecialchars($heroSubtitle); ?>" class="w-full px-3 py-2 border rounded-lg">
                                </div>
                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-sm font-medium mb-1">Button Text</label>
                                        <input type="text" name="home_hero_button_text" value="<?php echo htmlspecialchars($heroButtonText); ?>" class="w-full px-3 py-2 border rounded-lg">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium mb-1">Button Link</label>
                                        <input type="text" name="home_hero_button_link" value="<?php echo htmlspecialchars($heroButtonLink); ?>" class="w-full px-3 py-2 border rounded-lg">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium mb-1">Hero Videos (URLs - one per line)</label>
                                    <textarea name="hero_videos[]" rows="3" class="w-full px-3 py-2 border rounded-lg" placeholder="Enter video URLs (one per line)"><?php echo implode("\n", $heroVideos); ?></textarea>
                                </div>
                            </div>
                            
                            <!-- Section Titles -->
                            <div class="space-y-4">
                                <h4 class="font-semibold text-gray-700 border-b pb-2">Section Titles</h4>
                                <div><label class="block text-sm font-medium mb-1">Section 1 Title</label><input type="text" name="home_section1_title" value="<?php echo htmlspecialchars($sectionTitle1); ?>" class="w-full px-3 py-2 border rounded-lg"></div>
                                <div><label class="block text-sm font-medium mb-1">Section 1 Subtitle</label><input type="text" name="home_section1_subtitle" value="<?php echo htmlspecialchars($sectionSubtitle1); ?>" class="w-full px-3 py-2 border rounded-lg"></div>
                                <div><label class="block text-sm font-medium mb-1">Section 2 Title</label><input type="text" name="home_section2_title" value="<?php echo htmlspecialchars($sectionTitle2); ?>" class="w-full px-3 py-2 border rounded-lg"></div>
                                <div><label class="block text-sm font-medium mb-1">Section 2 Subtitle</label><input type="text" name="home_section2_subtitle" value="<?php echo htmlspecialchars($sectionSubtitle2); ?>" class="w-full px-3 py-2 border rounded-lg"></div>
                                <div><label class="block text-sm font-medium mb-1">Section 3 Title</label><input type="text" name="home_section3_title" value="<?php echo htmlspecialchars($sectionTitle3); ?>" class="w-full px-3 py-2 border rounded-lg"></div>
                                <div><label class="block text-sm font-medium mb-1">Section 3 Subtitle</label><input type="text" name="home_section3_subtitle" value="<?php echo htmlspecialchars($sectionSubtitle3); ?>" class="w-full px-3 py-2 border rounded-lg"></div>
                                <div><label class="block text-sm font-medium mb-1">Section 4 Title</label><input type="text" name="home_section4_title" value="<?php echo htmlspecialchars($sectionTitle4); ?>" class="w-full px-3 py-2 border rounded-lg"></div>
                                <div><label class="block text-sm font-medium mb-1">Section 4 Subtitle</label><input type="text" name="home_section4_subtitle" value="<?php echo htmlspecialchars($sectionSubtitle4); ?>" class="w-full px-3 py-2 border rounded-lg"></div>
                                <div><label class="block text-sm font-medium mb-1">Section 5 Title</label><input type="text" name="home_section5_title" value="<?php echo htmlspecialchars($sectionTitle5); ?>" class="w-full px-3 py-2 border rounded-lg"></div>
                                <div><label class="block text-sm font-medium mb-1">Section 5 Subtitle</label><input type="text" name="home_section5_subtitle" value="<?php echo htmlspecialchars($sectionSubtitle5); ?>" class="w-full px-3 py-2 border rounded-lg"></div>
                                <div><label class="block text-sm font-medium mb-1">Section 6 Title</label><input type="text" name="home_section6_title" value="<?php echo htmlspecialchars($sectionTitle6); ?>" class="w-full px-3 py-2 border rounded-lg"></div>
                                <div><label class="block text-sm font-medium mb-1">Section 6 Subtitle</label><input type="text" name="home_section6_subtitle" value="<?php echo htmlspecialchars($sectionSubtitle6); ?>" class="w-full px-3 py-2 border rounded-lg"></div>
                            </div>
                            
                            <!-- Why Choose Us -->
                            <div class="space-y-4">
                                <h4 class="font-semibold text-gray-700 border-b pb-2">Why Choose Us</h4>
                                <div class="grid grid-cols-2 gap-3">
                                    <div><label class="block text-sm font-medium">Item 1 Title</label><input type="text" name="why_us_1_title" value="<?php echo htmlspecialchars($whyUs1Title); ?>" class="w-full px-3 py-2 border rounded-lg"></div>
                                    <div><label class="block text-sm font-medium">Item 1 Description</label><input type="text" name="why_us_1_desc" value="<?php echo htmlspecialchars($whyUs1Desc); ?>" class="w-full px-3 py-2 border rounded-lg"></div>
                                    <div><label class="block text-sm font-medium">Item 2 Title</label><input type="text" name="why_us_2_title" value="<?php echo htmlspecialchars($whyUs2Title); ?>" class="w-full px-3 py-2 border rounded-lg"></div>
                                    <div><label class="block text-sm font-medium">Item 2 Description</label><input type="text" name="why_us_2_desc" value="<?php echo htmlspecialchars($whyUs2Desc); ?>" class="w-full px-3 py-2 border rounded-lg"></div>
                                    <div><label class="block text-sm font-medium">Item 3 Title</label><input type="text" name="why_us_3_title" value="<?php echo htmlspecialchars($whyUs3Title); ?>" class="w-full px-3 py-2 border rounded-lg"></div>
                                    <div><label class="block text-sm font-medium">Item 3 Description</label><input type="text" name="why_us_3_desc" value="<?php echo htmlspecialchars($whyUs3Desc); ?>" class="w-full px-3 py-2 border rounded-lg"></div>
                                    <div><label class="block text-sm font-medium">Item 4 Title</label><input type="text" name="why_us_4_title" value="<?php echo htmlspecialchars($whyUs4Title); ?>" class="w-full px-3 py-2 border rounded-lg"></div>
                                    <div><label class="block text-sm font-medium">Item 4 Description</label><input type="text" name="why_us_4_desc" value="<?php echo htmlspecialchars($whyUs4Desc); ?>" class="w-full px-3 py-2 border rounded-lg"></div>
                                </div>
                            </div>
                            
                            <!-- Contact Info -->
                            <div class="space-y-4">
                                <h4 class="font-semibold text-gray-700 border-b pb-2">Contact Information</h4>
                                <div><label class="block text-sm font-medium mb-1">Phone</label><input type="text" name="contact_phone" value="<?php echo htmlspecialchars($contactPhone); ?>" class="w-full px-3 py-2 border rounded-lg"></div>
                                <div><label class="block text-sm font-medium mb-1">Email</label><input type="email" name="contact_email" value="<?php echo htmlspecialchars($contactEmail); ?>" class="w-full px-3 py-2 border rounded-lg"></div>
                                <div><label class="block text-sm font-medium mb-1">Address</label><input type="text" name="contact_address" value="<?php echo htmlspecialchars($contactAddress); ?>" class="w-full px-3 py-2 border rounded-lg"></div>
                            </div>
                            
                            <!-- Social Media -->
                            <div class="space-y-4">
                                <h4 class="font-semibold text-gray-700 border-b pb-2">Social Media</h4>
                                <div><label class="block text-sm font-medium mb-1">Facebook</label><input type="url" name="facebook_url" value="<?php echo htmlspecialchars($facebookUrl); ?>" class="w-full px-3 py-2 border rounded-lg"></div>
                                <div><label class="block text-sm font-medium mb-1">Instagram</label><input type="url" name="instagram_url" value="<?php echo htmlspecialchars($instagramUrl); ?>" class="w-full px-3 py-2 border rounded-lg"></div>
                                <div><label class="block text-sm font-medium mb-1">Twitter</label><input type="url" name="twitter_url" value="<?php echo htmlspecialchars($twitterUrl); ?>" class="w-full px-3 py-2 border rounded-lg"></div>
                                <div><label class="block text-sm font-medium mb-1">YouTube</label><input type="url" name="youtube_url" value="<?php echo htmlspecialchars($youtubeUrl); ?>" class="w-full px-3 py-2 border rounded-lg"></div>
                            </div>
                            
                            <!-- Footer -->
                            <div class="space-y-4">
                                <h4 class="font-semibold text-gray-700 border-b pb-2">Footer Settings</h4>
                                <div><label class="block text-sm font-medium mb-1">Footer Text</label><input type="text" name="footer_text" value="<?php echo htmlspecialchars($footerText); ?>" class="w-full px-3 py-2 border rounded-lg"></div>
                                <div><label class="block text-sm font-medium mb-1">Copyright Text</label><input type="text" name="footer_copyright" value="<?php echo htmlspecialchars($footerCopyright); ?>" class="w-full px-3 py-2 border rounded-lg"></div>
                            </div>
                        </div>
                        
                        <div class="mt-6 pt-4 border-t">
                            <button type="submit" name="update_settings" class="px-6 py-2 bg-amber-600 text-white rounded-lg hover:bg-amber-700 transition">Save All Settings</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>