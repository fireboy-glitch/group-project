<?php
// contact.php - Dynamic Contact Page with Email
session_start();
require_once 'config/database.php';

$database = new Database();
$db = $database->getConnection();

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
    <title>Contact | <?php echo $siteName; ?> - Get in Touch with Himalayan Experts</title>
    <meta name="description" content="Contact Access the Himalayas for expert advice on trekking in Nepal, custom tour planning, and Himalayan adventures. Our team is ready to help you plan your dream journey.">
    <meta name="keywords" content="contact nepal trekking, himalayan tour planner, everest base camp booking, nepal travel agency">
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
        
        /* Contact Cards */
        .contact-card { background: white; border-radius: 20px; transition: all 0.3s ease; border: 1px solid #e2e8f0; }
        .contact-card:hover { transform: translateY(-5px); box-shadow: 0 15px 30px -10px rgba(0,0,0,0.1); }
        
        /* Form Inputs */
        .input-field { width: 100%; padding: 1rem 1.25rem; border: 2px solid #e2e8f0; border-radius: 12px; font-size: 0.95rem; transition: all 0.3s; outline: none; background: white; }
        .input-field:focus { border-color: #d97706; box-shadow: 0 0 0 3px rgba(217, 119, 6, 0.1); }
        
        .submit-btn { background: #d97706; color: white; padding: 1rem 2rem; border-radius: 50px; font-weight: 700; transition: all 0.3s; cursor: pointer; border: none; width: 100%; font-size: 1rem; }
        .submit-btn:hover { background: #b45309; transform: translateY(-2px); box-shadow: 0 8px 20px rgba(217, 119, 6, 0.3); }
        .submit-btn:disabled { opacity: 0.6; cursor: not-allowed; transform: none; }
        
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        .animate-fade-up { animation: fadeInUp 0.6s ease forwards; }
        
        @media (max-width: 768px) { 
            .contact-card { padding: 1.5rem; } 
            .input-field { padding: 0.8rem 1rem; }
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
            <li><a href="packages.php" class="nav-link">Packages</a></li>
            <li><a href="blog.php" class="nav-link">Blog</a></li>
            <li><a href="gallery.php" class="nav-link">Gallery</a></li>
            <li><a href="about.php" class="nav-link">About</a></li>
            <li><a href="contact.php" class="nav-link active">Contact</a></li>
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
        <div class="inline-block bg-white/10 backdrop-blur-sm border-l-4 border-amber-500 px-6 py-3 rounded-r-lg">
            <p class="text-amber-400 text-sm font-semibold uppercase tracking-wider">Get in Touch</p>
            <h1 class="text-3xl md:text-4xl font-bold text-white font-playfair">Contact Us</h1>
        </div>
        <p class="text-gray-300 mt-4 max-w-2xl">Our Himalayan experts are ready to help you plan your perfect adventure. Reach out to us for any questions or custom trip planning.</p>
    </div>
</section>

<!-- Contact Section -->
<section class="py-12">
    <div class="container mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Contact Information Card -->
            <div class="contact-card p-6 md:p-8 animate-fade-up">
                <h2 class="text-2xl font-bold text-gray-800 mb-6">Contact Information</h2>
                
                <div class="space-y-6">
                    <div class="flex gap-4 items-start">
                        <div class="w-12 h-12 bg-amber-100 rounded-full flex items-center justify-center text-amber-600 flex-shrink-0"><i class="fas fa-map-marker-alt text-xl"></i></div>
                        <div>
                            <h3 class="font-semibold text-gray-800">Office Location</h3>
                            <p class="text-gray-500 text-sm"><?php echo $contactAddress; ?></p>
                        </div>
                    </div>
                    
                    <div class="flex gap-4 items-start">
                        <div class="w-12 h-12 bg-amber-100 rounded-full flex items-center justify-center text-amber-600 flex-shrink-0"><i class="fas fa-phone-alt text-xl"></i></div>
                        <div>
                            <h3 class="font-semibold text-gray-800">Phone Number</h3>
                            <p class="text-gray-500 text-sm"><?php echo $contactPhone; ?></p>
                            <p class="text-gray-400 text-xs mt-1">Available 9 AM - 6 PM (NPT)</p>
                        </div>
                    </div>
                    
                    <div class="flex gap-4 items-start">
                        <div class="w-12 h-12 bg-amber-100 rounded-full flex items-center justify-center text-amber-600 flex-shrink-0"><i class="fas fa-envelope text-xl"></i></div>
                        <div>
                            <h3 class="font-semibold text-gray-800">Email Address</h3>
                            <p class="text-gray-500 text-sm"><?php echo $contactEmail; ?></p>
                            <p class="text-gray-400 text-xs mt-1">We respond within 24 hours</p>
                        </div>
                    </div>
                    
                    <div class="flex gap-4 items-start">
                        <div class="w-12 h-12 bg-amber-100 rounded-full flex items-center justify-center text-amber-600 flex-shrink-0"><i class="fab fa-whatsapp text-xl"></i></div>
                        <div>
                            <h3 class="font-semibold text-gray-800">WhatsApp</h3>
                            <p class="text-gray-500 text-sm"><?php echo $contactPhone; ?></p>
                            <p class="text-gray-400 text-xs mt-1">Fastest response channel</p>
                        </div>
                    </div>
                </div>
                
                <div class="mt-8 pt-6 border-t border-gray-100">
                    <h3 class="font-semibold text-gray-800 mb-4">Connect With Us</h3>
                    <div class="flex gap-3">
                        <a href="<?php echo $facebookUrl; ?>" class="w-10 h-10 bg-amber-600 text-white rounded-full flex items-center justify-center hover:bg-amber-700 transition"><i class="fab fa-facebook-f"></i></a>
                        <a href="<?php echo $instagramUrl; ?>" class="w-10 h-10 bg-amber-600 text-white rounded-full flex items-center justify-center hover:bg-amber-700 transition"><i class="fab fa-instagram"></i></a>
                        <a href="<?php echo $twitterUrl; ?>" class="w-10 h-10 bg-amber-600 text-white rounded-full flex items-center justify-center hover:bg-amber-700 transition"><i class="fab fa-twitter"></i></a>
                        <a href="<?php echo $youtubeUrl; ?>" class="w-10 h-10 bg-amber-600 text-white rounded-full flex items-center justify-center hover:bg-amber-700 transition"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>

            <!-- Contact Form Card -->
            <div class="contact-card p-6 md:p-8 animate-fade-up" style="animation-delay: 0.1s">
                <h2 class="text-2xl font-bold text-gray-800 mb-6">Send Us a Message</h2>
                
                <div id="formResponse" class="hidden mb-4 p-3 rounded-lg"></div>
                
                <form id="contactForm" class="space-y-5">
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2 text-sm">Full Name *</label>
                        <input type="text" name="name" id="contactName" required class="input-field" placeholder="Enter your full name">
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2 text-sm">Email Address *</label>
                        <input type="email" name="email" id="contactEmail" required class="input-field" placeholder="Enter your email address">
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2 text-sm">Phone Number</label>
                        <input type="tel" name="phone" id="contactPhone" class="input-field" placeholder="Enter your phone number (optional)">
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2 text-sm">Subject *</label>
                        <select name="subject" id="contactSubject" required class="input-field appearance-none cursor-pointer">
                            <option value="">Select a topic</option>
                            <option value="Everest Base Camp Trek">Everest Base Camp Trek</option>
                            <option value="Annapurna Circuit Trek">Annapurna Circuit Trek</option>
                            <option value="Langtang Valley Trek">Langtang Valley Trek</option>
                            <option value="Custom Trek Planning">Custom Trek Planning</option>
                            <option value="Booking Inquiry">Booking Inquiry</option>
                            <option value="General Question">General Question</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2 text-sm">Your Message *</label>
                        <textarea name="message" id="contactMessage" required rows="5" class="input-field resize-none" placeholder="Tell us about your trekking plans, questions, or any special requirements..."></textarea>
                    </div>
                    
                    <button type="submit" id="submitBtn" class="submit-btn">Send Message <i class="fas fa-paper-plane ml-2"></i></button>
                </form>
                <p class="text-xs text-gray-400 mt-4 text-center">We'll respond within 24 hours. Your information is secure with us.</p>
            </div>
        </div>

        <!-- Map Section -->
        <div class="mt-12 animate-fade-up" style="animation-delay: 0.2s">
            <div class="bg-white rounded-2xl overflow-hidden shadow-md border border-gray-100">
                <div class="h-96 w-full">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3532.312345678901!2d85.3115!3d27.7153!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39eb190476ab0f9d%3A0x57672364b3b5a7c2!2sThamel%2C%20Kathmandu%2044600%2C%20Nepal!5e0!3m2!1sen!2s!4v1700000000000!5m2!1sen!2s" 
                        width="100%" 
                        height="100%" 
                        style="border:0;" 
                        allowFullScreen 
                        loading="lazy" 
                        referrerPolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
            <p class="text-center text-gray-500 text-sm mt-3">Thamel, Kathmandu — Our central location in the heart of the tourist district</p>
        </div>

        <!-- Trust Badges -->
        <div class="mt-12">
            <div class="bg-gradient-to-r from-amber-50 to-orange-50 rounded-2xl p-6">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
                    <div>
                        <i class="fas fa-shield-alt text-2xl text-amber-600 mb-2 block"></i>
                        <p class="font-semibold text-gray-800 text-sm">Secure Communication</p>
                        <p class="text-xs text-gray-500">Your data is protected</p>
                    </div>
                    <div>
                        <i class="fas fa-clock text-2xl text-amber-600 mb-2 block"></i>
                        <p class="font-semibold text-gray-800 text-sm">Quick Response</p>
                        <p class="text-xs text-gray-500">Within 24 hours</p>
                    </div>
                    <div>
                        <i class="fas fa-globe text-2xl text-amber-600 mb-2 block"></i>
                        <p class="font-semibold text-gray-800 text-sm">Global Service</p>
                        <p class="text-xs text-gray-500">Travelers worldwide</p>
                    </div>
                    <div>
                        <i class="fas fa-handshake text-2xl text-amber-600 mb-2 block"></i>
                        <p class="font-semibold text-gray-800 text-sm">Local Experts</p>
                        <p class="text-xs text-gray-500">100% Nepali team</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action Section -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-6 text-center max-w-3xl">
        <div class="bg-gradient-to-r from-slate-900 to-slate-800 rounded-2xl p-8 shadow-xl">
            <i class="fas fa-phone-alt text-4xl text-amber-500 mb-4"></i>
            <h3 class="text-2xl font-bold text-white mb-2">Prefer to Talk?</h3>
            <p class="text-gray-300 mb-6">Call us directly for immediate assistance with your travel plans</p>
            <div class="flex flex-wrap gap-4 justify-center">
                <a href="tel:<?php echo $contactPhone; ?>" class="bg-amber-600 text-white px-6 py-3 rounded-full font-semibold hover:bg-amber-700 transition">Call Now</a>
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

// Contact form submission
const contactForm = document.getElementById('contactForm');
if(contactForm) {
    contactForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const submitBtn = document.getElementById('submitBtn');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Sending...';
        submitBtn.disabled = true;
        
        const formData = {
            name: document.getElementById('contactName').value,
            email: document.getElementById('contactEmail').value,
            phone: document.getElementById('contactPhone').value,
            subject: document.getElementById('contactSubject').value,
            message: document.getElementById('contactMessage').value
        };
        
        try {
            const response = await fetch('api/submit-contact.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(formData)
            });
            
            const result = await response.json();
            const responseDiv = document.getElementById('formResponse');
            
            if(result.success) {
                responseDiv.className = 'mb-4 p-3 rounded-lg bg-green-100 border border-green-400 text-green-700';
                responseDiv.innerHTML = '<i class="fas fa-check-circle mr-2"></i> ' + (result.message || 'Message sent successfully! We will contact you soon.');
                responseDiv.classList.remove('hidden');
                contactForm.reset();
                setTimeout(() => responseDiv.classList.add('hidden'), 5000);
            } else {
                throw new Error(result.message || 'Failed to send message. Please try again.');
            }
        } catch(error) {
            const responseDiv = document.getElementById('formResponse');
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