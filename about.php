<?php
// about.php - Dynamic About Page
session_start();
require_once 'config/database.php';

$database = new Database();
$db = $database->getConnection();

// Fetch team members
$query = "SELECT * FROM team_members WHERE status = 'active' ORDER BY display_order ASC";
$stmt = $db->prepare($query);
$stmt->execute();
$teamMembers = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch legal documents
$query = "SELECT * FROM legal_documents WHERE status = 'active' ORDER BY display_order ASC";
$stmt = $db->prepare($query);
$stmt->execute();
$legalDocuments = $stmt->fetchAll(PDO::FETCH_ASSOC);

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

$aboutText1 = getSetting('about_text_1', $db) ?: 'Access the Himalayas is a premier trekking and adventure travel company established with the mission to showcase the beauty, culture, and wilderness of the Himalayas to the world.';
$aboutText2 = getSetting('about_text_2', $db) ?: 'From the Everest Base Camp to the Annapurna Circuit and remote hidden valleys like Upper Mustang and Manaslu, we specialize in safe, authentic, and well-organized trekking adventures.';
$aboutText3 = getSetting('about_text_3', $db) ?: 'What sets us apart is our deep-rooted local knowledge, commitment to sustainable tourism, and genuine passion for sharing our homeland.';
$mission1 = getSetting('mission_1', $db) ?: 'Reliable & Trustworthy';
$missionDesc1 = getSetting('mission_desc_1', $db) ?: 'We prioritize safety, transparency, and responsible tourism.';
$mission2 = getSetting('mission_2', $db) ?: 'Adventure With Purpose';
$missionDesc2 = getSetting('mission_desc_2', $db) ?: 'Connecting you deeply with nature, culture, and landscapes.';
$mission3 = getSetting('mission_3', $db) ?: 'Community First';
$missionDesc3 = getSetting('mission_desc_3', $db) ?: 'Supporting local communities through fair employment.';

$contactPhone = getSetting('contact_phone', $db) ?: '+977 9864535410';
$contactEmail = getSetting('contact_email', $db) ?: 'accessthehimalayas@gmail.com';
$contactAddress = getSetting('contact_address', $db) ?: 'Thamel, Kathmandu, Nepal';
$facebookUrl = getSetting('facebook_url', $db) ?: '#';
$instagramUrl = getSetting('instagram_url', $db) ?: '#';
$twitterUrl = getSetting('twitter_url', $db) ?: '#';
$youtubeUrl = getSetting('youtube_url', $db) ?: '#';
$footerText = getSetting('footer_text', $db) ?: 'Crafting legendary Himalayan journeys since 2006';
$siteName = getSetting('site_name', $db) ?: 'Access the Himalayas';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About | <?php echo $siteName; ?> - Himalayan Expedition Company</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; overflow-x: hidden; background: #f8fafc; }
        
        .glass-nav { background: rgba(255, 255, 255, 0.92); backdrop-filter: blur(12px); border-bottom: 1px solid rgba(0,0,0,0.05); transition: all 0.3s ease; }
        .glass-nav.scrolled { background: rgba(10, 20, 35, 0.92); backdrop-filter: blur(16px); border-bottom: 1px solid rgba(255,255,255,0.1); }
        .glass-nav.scrolled .nav-link, .glass-nav.scrolled .logo-text { color: white; }
        .navbar { background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px); border-bottom: 1px solid rgba(0,0,0,0.05); transition: all 0.3s ease; }
        .navbar.scrolled { background: rgba(10, 20, 35, 0.95); backdrop-filter: blur(10px); border-bottom: 1px solid rgba(255,255,255,0.1); }
        .navbar.scrolled .nav-link, .navbar.scrolled .logo-text, .navbar.scrolled .logo-text span { color: white !important; }
        .navbar.scrolled .nav-link::after { background: #f59e0b; }
        .nav-link { position: relative; transition: color 0.2s; font-weight: 500; }
        .nav-link::after { content: ''; position: absolute; bottom: -5px; left: 0; width: 0; height: 2px; background: #d97706; transition: width 0.3s ease; }
        .nav-link:hover::after, .nav-link.active::after { width: 100%; }
        
        .tab-btn { padding: 0.75rem 2rem; border-radius: 50px; font-weight: 600; transition: all 0.3s; cursor: pointer; background: white; border: 2px solid #e2e8f0; color: #64748b; }
        .tab-btn:hover, .tab-btn.active { background: #d97706; border-color: #d97706; color: white; transform: translateY(-2px); }
        
        .guide-card { background: white; border-radius: 24px; overflow: hidden; transition: all 0.4s cubic-bezier(0.2, 0.9, 0.4, 1.1); box-shadow: 0 8px 20px rgba(0,0,0,0.08); border: 1px solid rgba(0,0,0,0.05); }
        .guide-card:hover { transform: translateY(-10px); box-shadow: 0 25px 40px -15px rgba(0,0,0,0.2); }
        .guide-image { height: 280px; overflow: hidden; position: relative; }
        .guide-image img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.7s ease; }
        .guide-card:hover .guide-image img { transform: scale(1.08); }
        
        .legal-card { background: white; border-radius: 20px; overflow: hidden; transition: all 0.3s ease; border: 1px solid #e2e8f0; }
        .legal-card:hover { transform: translateY(-5px); box-shadow: 0 15px 30px -10px rgba(0,0,0,0.15); border-color: #d97706; }
        
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        .animate-fade-up { animation: fadeInUp 0.6s ease forwards; }
        
        @media (max-width: 768px) { .tab-btn { padding: 0.5rem 1rem; font-size: 0.8rem; } .guide-image { height: 220px; } }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar fixed top-0 left-0 w-full z-50 transition-all duration-500" id="navbar">
    <div class="container mx-auto px-6 lg:px-10 py-3 flex justify-between items-center">
        <a href="index.php" class="flex items-center gap-2 text-gray-800 font-bold text-xl tracking-tight">
            <span class="logo-text">ACCESS THE<span class="text-amber-600"> HIMALAYAS</span></span>
        </a>
        <ul class="hidden lg:flex space-x-7 items-center">
            <li><a href="index.php" class="nav-link">Home</a></li>
            <li><a href="packages.php" class="nav-link">Packages</a></li>
            <li><a href="blog.php" class="nav-link">Blog</a></li>
            <li><a href="gallery.php" class="nav-link">Gallery</a></li>
            <li><a href="about.php" class="nav-link active text-amber-600 font-semibold">About</a></li>
            <li><a href="contact.php" class="nav-link">Contact</a></li>
            <li><a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $contactPhone); ?>" target="_blank" class="flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-full transition"><i class="fab fa-whatsapp"></i> <span class="text-sm"><?php echo $contactPhone; ?></span></a></li>
        </ul>
        <button class="lg:hidden text-2xl" id="mobileMenuBtn"><i class="fas fa-bars"></i></button>
    </div>
    <div id="mobileMenu" class="fixed inset-0 bg-black/95 backdrop-blur-xl z-40 hidden flex-col justify-center items-center gap-6 text-white text-xl">
        <a href="index.php">Home</a><a href="packages.php">Packages</a><a href="blog.php">Blog</a><a href="gallery.php">Gallery</a><a href="about.php">About</a><a href="contact.php">Contact</a>
        <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $contactPhone); ?>" target="_blank" class="bg-green-600 px-6 py-3 rounded-full"><i class="fab fa-whatsapp mr-2"></i> WhatsApp</a>
    </div>
</nav>

<!-- Hero Section -->
<section class="pt-32 pb-12 bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900">
    <div class="container mx-auto px-6">
        <div class="inline-block bg-white/10 backdrop-blur-sm border-l-4 border-amber-500 px-6 py-3 rounded-r-lg">
            <p class="text-amber-400 text-sm font-semibold uppercase tracking-wider mb-1">Know About Us</p>
            <h1 class="text-3xl md:text-4xl font-bold text-white font-playfair"><?php echo $siteName; ?></h1>
        </div>
    </div>
</section>

<!-- About Content Section -->
<section class="py-12">
    <div class="container mx-auto px-6">
        <!-- Tab Buttons -->
        <div class="flex flex-wrap justify-center gap-4 mb-12">
            <button onclick="showTab('company')" id="tabCompanyBtn" class="tab-btn active"><i class="fas fa-building mr-2"></i> Company Info</button>
            <button onclick="showTab('legal')" id="tabLegalBtn" class="tab-btn"><i class="fas fa-gavel mr-2"></i> Legal Documents</button>
            <button onclick="showTab('team')" id="tabTeamBtn" class="tab-btn"><i class="fas fa-users mr-2"></i> Meet Our Team</button>
        </div>

        <!-- Tab Content - Company Info -->
        <div id="tabCompany" class="tab-content animate-fade-up">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 mb-16">
                <div>
                    <p class="text-gray-600 leading-relaxed mb-4"><?php echo nl2br(htmlspecialchars($aboutText1)); ?></p>
                    <p class="text-gray-600 leading-relaxed mb-4"><?php echo nl2br(htmlspecialchars($aboutText2)); ?></p>
                    <p class="text-gray-600 leading-relaxed"><?php echo nl2br(htmlspecialchars($aboutText3)); ?></p>
                </div>
                <div class="bg-gradient-to-br from-amber-50 to-orange-50 rounded-2xl p-8">
                    <h3 class="text-2xl font-bold text-gray-800 mb-6">Our Mission & Values</h3>
                    <div class="space-y-6">
                        <div class="flex gap-4"><div class="w-12 h-12 bg-amber-100 rounded-full flex items-center justify-center text-amber-600"><i class="fas fa-shield-alt text-xl"></i></div><div><h4 class="font-bold"><?php echo htmlspecialchars($mission1); ?></h4><p class="text-gray-600 text-sm"><?php echo htmlspecialchars($missionDesc1); ?></p></div></div>
                        <div class="flex gap-4"><div class="w-12 h-12 bg-amber-100 rounded-full flex items-center justify-center text-amber-600"><i class="fas fa-mountain text-xl"></i></div><div><h4 class="font-bold"><?php echo htmlspecialchars($mission2); ?></h4><p class="text-gray-600 text-sm"><?php echo htmlspecialchars($missionDesc2); ?></p></div></div>
                        <div class="flex gap-4"><div class="w-12 h-12 bg-amber-100 rounded-full flex items-center justify-center text-amber-600"><i class="fas fa-hand-holding-heart text-xl"></i></div><div><h4 class="font-bold"><?php echo htmlspecialchars($mission3); ?></h4><p class="text-gray-600 text-sm"><?php echo htmlspecialchars($missionDesc3); ?></p></div></div>
                    </div>
                </div>
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <?php
                $stats = [
                    ['value' => '18+', 'label' => 'Years of Excellence', 'icon' => 'fa-calendar-check'],
                    ['value' => '5000+', 'label' => 'Happy Travelers', 'icon' => 'fa-smile'],
                    ['value' => count($teamMembers) . '+', 'label' => 'Expert Guides', 'icon' => 'fa-users'],
                    ['value' => '30+', 'label' => 'Trekking Routes', 'icon' => 'fa-mountain']
                ];
                foreach($stats as $stat): ?>
                <div class="text-center p-6 bg-white rounded-xl shadow-md border border-gray-100">
                    <div class="w-16 h-16 bg-amber-100 rounded-full flex items-center justify-center mx-auto mb-3"><i class="fas <?php echo $stat['icon']; ?> text-2xl text-amber-600"></i></div>
                    <div class="text-3xl font-bold text-amber-600"><?php echo $stat['value']; ?></div>
                    <div class="text-gray-500 text-sm"><?php echo $stat['label']; ?></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Tab Content - Legal Documents -->
        <div id="tabLegal" class="tab-content animate-fade-up hidden">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach($legalDocuments as $doc): ?>
                <div class="legal-card cursor-pointer" onclick="openLegalModal(<?php echo $doc['id']; ?>)">
                    <img src="<?php echo htmlspecialchars($doc['image_url']); ?>" alt="<?php echo htmlspecialchars($doc['title']); ?>" class="w-full h-48 object-cover">
                    <div class="p-5">
                        <h3 class="font-bold text-lg mb-1"><?php echo htmlspecialchars($doc['title']); ?></h3>
                        <p class="text-gray-500 text-sm"><?php echo htmlspecialchars($doc['issuer']); ?></p>
                        <p class="text-gray-400 text-xs mt-2">Issued: <?php echo date('Y', strtotime($doc['issue_date'])); ?></p>
                        <div class="mt-3 text-amber-600 text-sm font-semibold flex items-center gap-1">View Document <i class="fas fa-arrow-right text-xs"></i></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="mt-8 p-5 bg-amber-50 rounded-xl border-l-4 border-amber-500">
                <i class="fas fa-gavel text-amber-600 mr-2"></i>
                <strong class="text-gray-700">Legal Notice:</strong>
                <p class="text-gray-600 text-sm mt-1 inline ml-2">All documents displayed are authentic legal records issued by the Government of Nepal and authorized tourism associations.</p>
            </div>
        </div>

        <!-- Tab Content - Meet Our Team -->
        <div id="tabTeam" class="tab-content animate-fade-up hidden">
            <p class="text-gray-600 text-center mb-10 max-w-2xl mx-auto">Our guides are the heart of Access the Himalayas. Each brings years of experience, certified training, and an authentic passion for the mountains.</p>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach($teamMembers as $member): ?>
                <div class="guide-card group">
                    <div class="guide-image"><img src="<?php echo htmlspecialchars($member['image']); ?>" alt="<?php echo htmlspecialchars($member['name']); ?>" loading="lazy"></div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold mb-1"><?php echo htmlspecialchars($member['name']); ?></h3>
                        <p class="text-amber-600 text-sm font-semibold mb-2"><?php echo htmlspecialchars($member['position']); ?></p>
                        <p class="text-gray-500 text-sm mb-3"><i class="fas fa-clock mr-1"></i> <?php echo $member['experience_years']; ?>+ years experience</p>
                        <p class="text-gray-600 text-sm mb-3 line-clamp-2"><?php echo htmlspecialchars(substr($member['bio'], 0, 120)); ?>...</p>
                        <div class="flex flex-wrap gap-2">
                            <?php 
                            $expertise = explode(',', $member['expertise']);
                            foreach($expertise as $exp): ?>
                            <span class="bg-gray-100 text-gray-600 text-xs px-3 py-1 rounded-full"><?php echo trim(htmlspecialchars($exp)); ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Call to Action -->
        <div class="mt-12 text-center">
            <div class="bg-gradient-to-r from-amber-50 to-orange-50 rounded-2xl p-8">
                <i class="fas fa-envelope text-4xl text-amber-600 mb-3 block"></i>
                <h3 class="text-2xl font-bold mb-2">Ready for Your Himalayan Adventure?</h3>
                <p class="text-gray-600 mb-4">Contact our expert team to start planning your dream trek</p>
                <a href="contact.php" class="bg-amber-600 text-white px-8 py-3 rounded-full font-semibold hover:bg-amber-700 transition shadow-md inline-block">Plan Your Trip →</a>
            </div>
        </div>
    </div>
</section>

<!-- Legal Document Modal -->
<div id="legalModal" class="fixed inset-0 bg-black/80 z-[200] hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-2xl w-full max-h-[85vh] overflow-auto">
        <div class="sticky top-0 bg-white p-4 border-b flex justify-between items-center">
            <h3 id="modalTitle" class="font-bold text-xl"></h3>
            <button onclick="closeLegalModal()" class="w-8 h-8 rounded-full bg-gray-100 hover:bg-gray-200"><i class="fas fa-times"></i></button>
        </div>
        <img id="modalImage" src="" alt="" class="w-full p-4">
        <div class="p-4 pt-0">
            <p id="modalIssuer" class="text-gray-600 text-sm mb-2"></p>
            <p id="modalDate" class="text-gray-600 text-sm"></p>
        </div>
        <div class="p-4 border-t flex justify-end">
            <button onclick="closeLegalModal()" class="bg-amber-600 text-white px-6 py-2 rounded-full">Close</button>
        </div>
    </div>
</div>

<!-- Footer -->
<footer class="relative bg-[#0b1a2e] text-white mt-8 pt-16 pb-8">
    <div class="container mx-auto px-6">
        <div class="grid md:grid-cols-4 gap-10">
            <div><h3 class="font-bold text-xl mb-3">ACCESS THE<span class="text-amber-500"> HIMALAYAS</span></h3><p class="text-sm text-gray-300"><?php echo $footerText; ?></p><div class="flex gap-4 mt-5"><a href="<?php echo $facebookUrl; ?>" class="hover:text-amber-400"><i class="fab fa-facebook-f"></i></a><a href="<?php echo $instagramUrl; ?>" class="hover:text-amber-400"><i class="fab fa-instagram"></i></a><a href="<?php echo $twitterUrl; ?>" class="hover:text-amber-400"><i class="fab fa-twitter"></i></a><a href="<?php echo $youtubeUrl; ?>" class="hover:text-amber-400"><i class="fab fa-youtube"></i></a></div></div>
            <div><h4 class="font-bold text-lg">Expeditions</h4><ul class="mt-4 space-y-2 text-sm text-gray-300"><li>Everest Base Camp</li><li>Annapurna Circuit</li><li>Manaslu Trek</li><li>Langtang Valley</li></ul></div>
            <div><h4 class="font-bold text-lg">Company</h4><ul class="mt-4 space-y-2 text-sm text-gray-300"><li>About Us</li><li>Our Guides</li><li>Legal Documents</li></ul></div>
            <div><h4 class="font-bold text-lg">Contact</h4><ul class="mt-4 space-y-2 text-sm"><li><i class="fas fa-phone-alt mr-2"></i> <?php echo $contactPhone; ?></li><li><i class="fab fa-whatsapp mr-2"></i> <?php echo $contactPhone; ?></li><li><i class="fas fa-envelope mr-2"></i> <?php echo $contactEmail; ?></li><li><i class="fas fa-map-marker-alt mr-2"></i> <?php echo $contactAddress; ?></li></ul></div>
        </div>
        <div class="border-t border-white/20 mt-12 pt-6 text-center text-xs text-gray-400">© 2025 Access the Himalayas — Himalayan Spirit | <a href="privacy.php" class="hover:underline">Privacy</a> | <a href="terms.php" class="hover:underline">Terms</a></div>
    </div>
</footer>

<script>
    // Mobile menu toggle
    document.getElementById('mobileMenuBtn')?.addEventListener('click', function() {
        document.getElementById('mobileMenu').classList.toggle('hidden');
    });
    
    // Navbar scroll effect
    window.addEventListener('scroll', function() {
        const navbar = document.getElementById('navbar');
        if(window.scrollY > 50) navbar.classList.add('scrolled');
        else navbar.classList.remove('scrolled');
    });
    
    // Tab switching
    function showTab(tabName) {
        document.querySelectorAll('.tab-content').forEach(tab => tab.classList.add('hidden'));
        document.getElementById(`tab${tabName.charAt(0).toUpperCase() + tabName.slice(1)}`).classList.remove('hidden');
        
        document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
        if(tabName === 'company') document.getElementById('tabCompanyBtn').classList.add('active');
        else if(tabName === 'legal') document.getElementById('tabLegalBtn').classList.add('active');
        else if(tabName === 'team') document.getElementById('tabTeamBtn').classList.add('active');
    }
    
    // Legal document modal
    const legalDocs = <?php echo json_encode($legalDocuments); ?>;
    
    function openLegalModal(id) {
        const doc = legalDocs.find(d => d.id == id);
        if(doc) {
            document.getElementById('modalTitle').textContent = doc.title;
            document.getElementById('modalImage').src = doc.image_url;
            document.getElementById('modalIssuer').innerHTML = '<strong>Issuing Authority:</strong> ' + doc.issuer;
            document.getElementById('modalDate').innerHTML = '<strong>Issue Date:</strong> ' + new Date(doc.issue_date).toLocaleDateString();
            document.getElementById('legalModal').classList.remove('hidden');
            document.getElementById('legalModal').style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }
    }
    
    function closeLegalModal() {
        document.getElementById('legalModal').classList.add('hidden');
        document.getElementById('legalModal').style.display = 'none';
        document.body.style.overflow = '';
    }
    
    // Close modal on background click
    document.getElementById('legalModal')?.addEventListener('click', function(e) {
        if(e.target === this) closeLegalModal();
    });
    
    // Initial animation
    gsap.fromTo('.tab-content', 
        { opacity: 0, y: 30 }, 
        { opacity: 1, y: 0, duration: 0.6, stagger: 0.1 }
    );
</script>
</body>
</html>