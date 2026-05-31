<?php
// gallery.php - Main Website Gallery Page
require_once 'config/database.php';

$database = new Database();
$db = $database->getConnection();

// Get category filter
$category = isset($_GET['category']) ? $_GET['category'] : 'all';

// Build query
if($category == 'all') {
    $query = "SELECT * FROM galleries WHERE status = 'active' ORDER BY sort_order ASC, created_at DESC";
} else {
    $query = "SELECT * FROM galleries WHERE status = 'active' AND category = :category ORDER BY sort_order ASC, created_at DESC";
}

$stmt = $db->prepare($query);
if($category != 'all') {
    $stmt->bindParam(':category', $category);
}
$stmt->execute();
$galleryImages = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get unique categories for filter
$catQuery = "SELECT DISTINCT category FROM galleries WHERE status = 'active' ORDER BY category ASC";
$catStmt = $db->prepare($catQuery);
$catStmt->execute();
$categories = $catStmt->fetchAll(PDO::FETCH_COLUMN);

// Category display names
$categoryNames = [
    'everest' => 'Everest Region',
    'annapurna' => 'Annapurna',
    'trekking' => 'Trekking',
    'culture' => 'Culture',
    'wildlife' => 'Wildlife',
    'adventure' => 'Adventure',
    'landscape' => 'Landscape'
];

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

$siteName = getSetting('site_name', $db) ?: 'Access the Himalayas';
$contactPhone = getSetting('contact_phone', $db) ?: '+977 9864535410';
$contactEmail = getSetting('contact_email', $db) ?: 'accessthehimalayas@gmail.com';
$contactAddress = getSetting('contact_address', $db) ?: 'Thamel, Kathmandu, Nepal';
$facebookUrl = getSetting('facebook_url', $db) ?: '#';
$instagramUrl = getSetting('instagram_url', $db) ?: '#';
$twitterUrl = getSetting('twitter_url', $db) ?: '#';
$youtubeUrl = getSetting('youtube_url', $db) ?: '#';
$footerText = getSetting('footer_text', $db) ?: 'Crafting legendary Himalayan journeys since 2006';
$footerCopyright = getSetting('footer_copyright', $db) ?: 'Access the Himalayas — Himalayan Spirit';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery | <?php echo $siteName; ?> - Himalayan Visual Journey</title>
    <meta name="description" content="Explore the Himalayas through our stunning photo gallery - Everest Base Camp, Annapurna Circuit, cultural moments, and breathtaking landscapes from Nepal and Tibet.">
    <meta name="keywords" content="himalayan gallery, nepal photos, everest images, annapurna pictures, himalayan photography">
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
        
        /* Dropdown Menu */
        .dropdown { position: relative; }
        .dropdown-menu { 
            position: absolute; top: 100%; left: 0; min-width: 220px; background: white; border-radius: 8px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.1); opacity: 0; visibility: hidden; transform: translateY(10px); 
            transition: all 0.2s ease; z-index: 100;
        }
        .dropdown:hover .dropdown-menu { opacity: 1; visibility: visible; transform: translateY(0); }
        .dropdown-menu a { display: block; padding: 10px 20px; color: #333; text-decoration: none; transition: background 0.2s; }
        .dropdown-menu a:hover { background: #fef3c7; color: #d97706; }
        
        /* Gallery Grid Styles */
        .gallery-item { position: relative; overflow: hidden; border-radius: 16px; cursor: pointer; transition: all 0.4s ease; }
        .gallery-item:hover { transform: translateY(-5px); box-shadow: 0 20px 30px -12px rgba(0,0,0,0.15); }
        .gallery-item img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease; }
        .gallery-item:hover img { transform: scale(1.05); }
        .gallery-overlay { position: absolute; inset: 0; background: linear-gradient(to top, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0.3) 50%, transparent 100%); opacity: 0; transition: opacity 0.3s ease; display: flex; flex-direction: column; justify-content: flex-end; padding: 1.5rem; }
        .gallery-item:hover .gallery-overlay { opacity: 1; }
        .gallery-overlay h4 { color: white; font-size: 1rem; font-weight: 600; transform: translateY(20px); transition: transform 0.3s ease; }
        .gallery-overlay p { color: rgba(255,255,255,0.8); font-size: 0.75rem; transform: translateY(20px); transition: transform 0.3s ease 0.05s; }
        .gallery-item:hover .gallery-overlay h4,
        .gallery-item:hover .gallery-overlay p { transform: translateY(0); }
        
        /* Filter Buttons */
        .filter-btn { padding: 0.6rem 1.5rem; border-radius: 50px; font-weight: 600; transition: all 0.3s; cursor: pointer; background: white; border: 2px solid #e2e8f0; color: #64748b; }
        .filter-btn:hover, .filter-btn.active { background: #d97706; border-color: #d97706; color: white; transform: translateY(-2px); }
        
        /* Masonry Layout */
        .gallery-grid { column-count: 3; column-gap: 1.5rem; }
        .gallery-grid > div { break-inside: avoid; margin-bottom: 1.5rem; }
        
        /* Lightbox Modal */
        .lightbox { position: fixed; inset: 0; background: rgba(0,0,0,0.95); z-index: 1000; display: flex; align-items: center; justify-content: center; opacity: 0; visibility: hidden; transition: all 0.4s ease; }
        .lightbox.active { opacity: 1; visibility: visible; }
        .lightbox-content { max-width: 90vw; max-height: 85vh; position: relative; }
        .lightbox-content img { width: auto; height: auto; max-width: 100%; max-height: 85vh; object-fit: contain; border-radius: 12px; }
        .lightbox-caption { position: absolute; bottom: -60px; left: 0; right: 0; text-align: center; color: white; font-size: 1rem; }
        .lightbox-close { position: absolute; top: -40px; right: -40px; background: white; border: none; width: 40px; height: 40px; border-radius: 50%; cursor: pointer; font-size: 1.2rem; transition: all 0.3s; }
        .lightbox-close:hover { background: #d97706; color: white; transform: rotate(90deg); }
        .lightbox-prev, .lightbox-next { position: absolute; top: 50%; transform: translateY(-50%); background: rgba(255,255,255,0.2); border: none; width: 50px; height: 50px; border-radius: 50%; cursor: pointer; font-size: 1.5rem; transition: all 0.3s; color: white; display: flex; align-items: center; justify-content: center; }
        .lightbox-prev:hover, .lightbox-next:hover { background: #d97706; transform: translateY(-50%) scale(1.1); }
        .lightbox-prev { left: -70px; }
        .lightbox-next { right: -70px; }
        
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        .animate-fade-up { animation: fadeInUp 0.6s ease forwards; }
        
        @media (max-width: 1024px) { .gallery-grid { column-count: 2; } }
        @media (max-width: 640px) { 
            .gallery-grid { column-count: 1; } 
            .lightbox-prev { left: 10px; } 
            .lightbox-next { right: 10px; } 
            .lightbox-close { top: 10px; right: 10px; }
            .filter-btn { padding: 0.4rem 1rem; font-size: 0.8rem; }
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
        
        <!-- Desktop Navigation -->
        <ul class="hidden lg:flex items-center space-x-6">
            <li><a href="index.php" class="nav-link">Home</a></li>
                <a href="packages.php" class="nav-link flex items-center gap-1">Packages </a>
        
            </li>
            <li><a href="blog.php" class="nav-link">Blog</a></li>
            <li><a href="gallery.php" class="nav-link active">Gallery</a></li>
           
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
    
    <!-- Mobile Menu -->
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

<!-- Hero Section - Styled like About Page -->
<section class="pt-32 pb-12 bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900">
    <div class="container mx-auto px-6">
        <div class="inline-block bg-white/10 backdrop-blur-sm border-l-4 border-amber-500 px-6 py-3 rounded-r-lg">
            <p class="text-amber-400 text-sm font-semibold uppercase tracking-wider mb-1">Through Our Lens</p>
            <h1 class="text-3xl md:text-4xl font-bold text-white font-playfair">Visual Journey</h1>
        </div>
    </div>
</section>

<!-- Gallery Section -->
<section class="py-12">
    <div class="container mx-auto px-6">
        <!-- Stats Banner -->
        <div class="bg-gradient-to-r from-amber-50 to-orange-50 rounded-2xl p-6 mb-10 text-center">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div><div class="text-2xl md:text-3xl font-bold text-amber-600"><?php echo count($galleryImages); ?></div><div class="text-xs md:text-sm text-gray-600">Photos</div></div>
                <div><div class="text-2xl md:text-3xl font-bold text-amber-600"><?php echo count($categories); ?>+</div><div class="text-xs md:text-sm text-gray-600">Categories</div></div>
                <div><div class="text-2xl md:text-3xl font-bold text-amber-600"><?php echo count($galleryImages); ?></div><div class="text-xs md:text-sm text-gray-600">Moments</div></div>
                <div><div class="text-2xl md:text-3xl font-bold text-amber-600">∞</div><div class="text-xs md:text-sm text-gray-600">Memories</div></div>
            </div>
        </div>
        
        <!-- Category Filters -->
        <div class="flex flex-wrap justify-center gap-3 mb-12">
            <a href="gallery.php?category=all" class="filter-btn <?php echo $category == 'all' ? 'active' : ''; ?>">
                <i class="fas fa-images mr-2"></i> All Photos
            </a>
            <?php foreach($categories as $cat): 
                $displayName = isset($categoryNames[$cat]) ? $categoryNames[$cat] : ucfirst($cat);
            ?>
            <a href="gallery.php?category=<?php echo urlencode($cat); ?>" class="filter-btn <?php echo $category == $cat ? 'active' : ''; ?>">
                <?php echo htmlspecialchars($displayName); ?>
            </a>
            <?php endforeach; ?>
        </div>

        <!-- Masonry Gallery Grid -->
        <?php if(count($galleryImages) > 0): ?>
        <div class="gallery-grid">
            <?php 
            // Split into 3 columns for masonry
            $columns = [[], [], []];
            foreach($galleryImages as $index => $image) {
                $columns[$index % 3][] = $image;
            }
            
            for($col = 0; $col < 3; $col++): 
            ?>
            <div class="gallery-column">
                <?php foreach($columns[$col] as $index => $image): ?>
                <div class="gallery-item animate-fade-up" data-id="<?php echo $image['id']; ?>" style="animation-delay: <?php echo ($index * 0.05); ?>s" onclick="openLightbox(<?php echo $image['id']; ?>)">
                    <img src="<?php echo htmlspecialchars($image['image_url']); ?>" alt="<?php echo htmlspecialchars($image['title']); ?>" loading="lazy">
                    <div class="gallery-overlay">
                        <h4><?php echo htmlspecialchars($image['title']); ?></h4>
                        <p><i class="fas fa-map-marker-alt mr-1"></i> <?php echo htmlspecialchars($image['location'] ?: 'Himalayas'); ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endfor; ?>
        </div>
        <?php else: ?>
        <div class="text-center py-16 bg-white rounded-2xl shadow-sm">
            <i class="fas fa-image text-5xl text-gray-300 mb-4"></i>
            <h3 class="text-2xl font-semibold text-gray-600">No images found</h3>
            <p class="text-gray-400 mt-2">Check back later for new photos</p>
        </div>
        <?php endif; ?>

        <!-- Call to Action -->
        <div class="mt-16 text-center">
            <div class="bg-white rounded-2xl shadow-lg p-8 max-w-2xl mx-auto border border-gray-100">
                <i class="fas fa-camera-retro text-4xl text-amber-600 mb-3 block"></i>
                <h3 class="text-2xl font-bold mb-2">Plan Your Photo Expedition</h3>
                <p class="text-gray-600 mb-4">Join our photography tours led by professional Himalayan photographers</p>
                <a href="contact.php" class="bg-amber-600 text-white px-8 py-3 rounded-full font-semibold hover:bg-amber-700 transition shadow-md inline-block">Request a Custom Tour →</a>
            </div>
        </div>
    </div>
</section>

<!-- Lightbox Modal -->
<div id="lightbox" class="lightbox">
    <button class="lightbox-close" id="lightboxClose"><i class="fas fa-times"></i></button>
    <button class="lightbox-prev" id="lightboxPrev"><i class="fas fa-chevron-left"></i></button>
    <div class="lightbox-content">
        <img id="lightboxImage" src="" alt="">
        <div class="lightbox-caption">
            <h3 id="lightboxTitle" class="text-xl font-semibold"></h3>
            <p id="lightboxDesc" class="text-gray-300"></p>
        </div>
    </div>
    <button class="lightbox-next" id="lightboxNext"><i class="fas fa-chevron-right"></i></button>
</div>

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

// Gallery images data for lightbox
const galleryImages = <?php echo json_encode($galleryImages); ?>;
let currentIndex = 0;

function openLightbox(id) {
    const index = galleryImages.findIndex(img => img.id == id);
    if(index !== -1) {
        currentIndex = index;
        updateLightbox();
        document.getElementById('lightbox').classList.add('active');
        document.body.style.overflow = 'hidden';
    }
}

function updateLightbox() {
    const image = galleryImages[currentIndex];
    if(image) {
        document.getElementById('lightboxImage').src = image.image_url;
        document.getElementById('lightboxTitle').textContent = image.title;
        document.getElementById('lightboxDesc').innerHTML = '<i class="fas fa-map-marker-alt mr-1"></i> ' + (image.location || 'Himalayas');
    }
}

function closeLightbox() {
    document.getElementById('lightbox').classList.remove('active');
    document.body.style.overflow = '';
}

function prevImage() {
    currentIndex = (currentIndex - 1 + galleryImages.length) % galleryImages.length;
    updateLightbox();
}

function nextImage() {
    currentIndex = (currentIndex + 1) % galleryImages.length;
    updateLightbox();
}

// Lightbox event listeners
document.getElementById('lightboxClose')?.addEventListener('click', closeLightbox);
document.getElementById('lightboxPrev')?.addEventListener('click', prevImage);
document.getElementById('lightboxNext')?.addEventListener('click', nextImage);

// Close lightbox on background click
document.getElementById('lightbox')?.addEventListener('click', function(e) {
    if(e.target === this) closeLightbox();
});

// Keyboard navigation for lightbox
document.addEventListener('keydown', function(e) {
    const lightbox = document.getElementById('lightbox');
    if(lightbox && lightbox.classList.contains('active')) {
        if(e.key === 'Escape') closeLightbox();
        if(e.key === 'ArrowLeft') prevImage();
        if(e.key === 'ArrowRight') nextImage();
    }
});

// GSAP animations
if(typeof gsap !== 'undefined') {
    gsap.fromTo('.gallery-item', 
        { opacity: 0, y: 30 }, 
        { opacity: 1, y: 0, duration: 0.5, stagger: 0.05, delay: 0.2 }
    );
}
</script>
</body>
</html>