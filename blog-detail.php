<?php
// blog-detail.php - Single Blog Post Page
require_once 'config/database.php';

$database = new Database();
$db = $database->getConnection();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$query = "SELECT * FROM blog_posts WHERE id = :id AND status = 'published'";
$stmt = $db->prepare($query);
$stmt->bindParam(':id', $id);
$stmt->execute();

if($stmt->rowCount() == 0) {
    header("Location: blog.php");
    exit();
}

$post = $stmt->fetch(PDO::FETCH_ASSOC);

// Update view count
$update = "UPDATE blog_posts SET views = views + 1 WHERE id = :id";
$updateStmt = $db->prepare($update);
$updateStmt->bindParam(':id', $id);
$updateStmt->execute();

// Get related posts
$relatedQuery = "SELECT id, title, slug, featured_image, published_date FROM blog_posts 
                 WHERE status = 'published' AND id != :id AND category = :category LIMIT 3";
$relatedStmt = $db->prepare($relatedQuery);
$relatedStmt->bindParam(':id', $id);
$relatedStmt->bindParam(':category', $post['category']);
$relatedStmt->execute();
$relatedPosts = $relatedStmt->fetchAll(PDO::FETCH_ASSOC);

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
    <title><?php echo htmlspecialchars($post['title']); ?> | <?php echo $siteName; ?> - Himalayan Travel Blog</title>
    <meta name="description" content="<?php echo htmlspecialchars(substr(strip_tags($post['excerpt'] ?: $post['content']), 0, 160)); ?>">
    <meta name="keywords" content="<?php echo htmlspecialchars($post['category']); ?>, nepal trekking, himalayan adventure, travel blog">
    <meta property="og:title" content="<?php echo htmlspecialchars($post['title']); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars(substr(strip_tags($post['excerpt'] ?: $post['content']), 0, 160)); ?>">
    <meta property="og:image" content="<?php echo $post['featured_image']; ?>">
    <meta property="og:type" content="article">
    <meta name="twitter:card" content="summary_large_image">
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
        
        /* Blog Content Styles */
        .blog-content h1 { font-size: 1.8rem; font-weight: 700; margin: 1.5rem 0 1rem; color: #1e293b; }
        .blog-content h2 { font-size: 1.5rem; font-weight: 700; margin: 1.5rem 0 1rem; color: #d97706; }
        .blog-content h3 { font-size: 1.25rem; font-weight: 600; margin: 1rem 0 0.5rem; color: #334155; }
        .blog-content p { line-height: 1.8; margin-bottom: 1rem; color: #475569; }
        .blog-content ul, .blog-content ol { margin: 1rem 0 1rem 2rem; }
        .blog-content li { margin-bottom: 0.5rem; color: #475569; }
        .blog-content img { max-width: 100%; border-radius: 16px; margin: 1.5rem 0; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .blog-content blockquote { border-left: 4px solid #d97706; padding-left: 1.5rem; margin: 1.5rem 0; font-style: italic; color: #475569; }
        .blog-content a { color: #d97706; text-decoration: underline; }
        .blog-content a:hover { color: #b45309; }
        
        /* Related Card */
        .related-card { transition: all 0.3s ease; cursor: pointer; background: white; border-radius: 16px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .related-card:hover { transform: translateY(-5px); box-shadow: 0 20px 30px -12px rgba(0,0,0,0.15); }
        .category-badge { background: #d97706; color: white; padding: 4px 12px; border-radius: 30px; font-size: 0.7rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; }
        
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        .animate-fade-up { animation: fadeInUp 0.6s ease forwards; }
        
        @media (max-width: 768px) {
            .mobile-menu-open { overflow: hidden; }
            .blog-content h1 { font-size: 1.5rem; }
            .blog-content h2 { font-size: 1.3rem; }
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
            <li><a href="packages.php" class="nav-link">Packages</a></li>
            <li><a href="blog.php" class="nav-link active">Blog</a></li>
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
            <p class="text-amber-400 text-sm font-semibold uppercase tracking-wider mb-1"><?php echo htmlspecialchars($post['category'] ?: 'Travel'); ?></p>
            <h1 class="text-3xl md:text-4xl font-bold text-white font-playfair"><?php echo htmlspecialchars($post['title']); ?></h1>
        </div>
    </div>
</section>

<!-- Blog Content Section -->
<section class="py-12">
    <div class="container mx-auto px-6">
        <div class="max-w-4xl mx-auto">
            <!-- Meta Info -->
            <div class="flex flex-wrap items-center gap-4 text-gray-500 text-sm mb-6 pb-4 border-b border-gray-200">
                <span><i class="far fa-calendar mr-1"></i> <?php echo date('F d, Y', strtotime($post['published_date'])); ?></span>
                <span><i class="far fa-clock mr-1"></i> <?php echo $post['read_time'] ?: '5 min read'; ?></span>
                <span><i class="far fa-eye mr-1"></i> <?php echo number_format($post['views']); ?> views</span>
                <span><i class="fas fa-user mr-1"></i> <?php echo htmlspecialchars($post['author'] ?: 'Admin'); ?></span>
            </div>
            
            <!-- Featured Image -->
            <?php if($post['featured_image']): ?>
            <img src="<?php echo $post['featured_image']; ?>" alt="<?php echo htmlspecialchars($post['title']); ?>" class="w-full rounded-2xl shadow-lg mb-8 animate-fade-up">
            <?php endif; ?>
            
            <!-- Content -->
            <div class="blog-content bg-white rounded-2xl p-6 md:p-8 shadow-sm animate-fade-up">
                <?php echo $post['content']; ?>
            </div>
            
            <!-- Share Section -->
            <div class="mt-8 flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <span class="text-gray-500 font-medium">Share this article:</span>
                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode('http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>" target="_blank" class="w-9 h-9 bg-[#1877f2] text-white rounded-full flex items-center justify-center hover:bg-[#145dbf] transition shadow-sm"><i class="fab fa-facebook-f text-sm"></i></a>
                    <a href="https://twitter.com/intent/tweet?text=<?php echo urlencode($post['title']); ?>&url=<?php echo urlencode('http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>" target="_blank" class="w-9 h-9 bg-[#1da1f2] text-white rounded-full flex items-center justify-center hover:bg-[#1a8cd8] transition shadow-sm"><i class="fab fa-twitter text-sm"></i></a>
                    <a href="https://wa.me/?text=<?php echo urlencode($post['title'] . ' - ' . 'http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>" target="_blank" class="w-9 h-9 bg-[#25d366] text-white rounded-full flex items-center justify-center hover:bg-[#20bd5a] transition shadow-sm"><i class="fab fa-whatsapp text-sm"></i></a>
                    <a href="https://www.linkedin.com/shareArticle?mini=true&url=<?php echo urlencode('http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>&title=<?php echo urlencode($post['title']); ?>" target="_blank" class="w-9 h-9 bg-[#0a66c2] text-white rounded-full flex items-center justify-center hover:bg-[#084d8f] transition shadow-sm"><i class="fab fa-linkedin-in text-sm"></i></a>
                </div>
                <a href="blog.php" class="text-amber-600 hover:text-amber-700 font-semibold flex items-center gap-1 transition-all hover:gap-2">← Back to Blog</a>
            </div>
        </div>
    </div>
</section>

<!-- Related Posts -->
<?php if(count($relatedPosts) > 0): ?>
<section class="py-12 bg-gradient-to-r from-amber-50 to-orange-50">
    <div class="container mx-auto px-6">
        <div class="text-center mb-10">
            <h2 class="text-2xl md:text-3xl font-bold text-gray-800">You Might Also Like</h2>
            <p class="text-gray-500 mt-2">More stories from the Himalayas</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <?php foreach($relatedPosts as $related): ?>
            <div class="related-card cursor-pointer" onclick="location.href='blog-detail.php?id=<?php echo $related['id']; ?>'">
                <div class="h-48 overflow-hidden">
                    <img src="<?php echo $related['featured_image'] ?: 'https://images.unsplash.com/photo-1544735716-2f4d584ddf55?q=80&w=1170&auto=format'; ?>" class="w-full h-full object-cover transition duration-500 hover:scale-105" alt="<?php echo htmlspecialchars($related['title']); ?>">
                </div>
                <div class="p-5">
                    <h3 class="font-bold text-lg line-clamp-2 hover:text-amber-600 transition"><?php echo htmlspecialchars($related['title']); ?></h3>
                    <p class="text-gray-500 text-sm mt-2"><i class="far fa-calendar mr-1"></i> <?php echo date('M d, Y', strtotime($related['published_date'])); ?></p>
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
            <i class="fas fa-mountain text-4xl text-amber-500 mb-4"></i>
            <h3 class="text-2xl font-bold text-white mb-2">Ready for Your Own Adventure?</h3>
            <p class="text-gray-300 mb-6">Let us help you plan the perfect Himalayan journey tailored to your dreams.</p>
            <a href="contact.php" class="inline-block bg-amber-600 text-white px-8 py-3 rounded-full font-semibold hover:bg-amber-700 transition shadow-md">Plan Your Trip →</a>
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

// GSAP animations
if(typeof gsap !== 'undefined') {
    gsap.fromTo('.blog-content', 
        { opacity: 0, y: 30 }, 
        { opacity: 1, y: 0, duration: 0.6, delay: 0.2 }
    );
}
</script>
</body>
</html>