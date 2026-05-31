<?php
// privacy.php - Privacy Policy Page
session_start();
require_once 'config/database.php';

$database = new Database();
$db = $database->getConnection();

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
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Privacy Policy | <?php echo $siteName; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&display=swap" rel="stylesheet">
</head>
<body class="bg-gray-100">

<!-- Navbar -->
<nav class="navbar fixed top-0 left-0 w-full z-50 transition-all duration-500 bg-white shadow-sm" id="navbar">
    <div class="container mx-auto px-6 lg:px-10 py-3 flex justify-between items-center">
        <a href="index.php" class="flex items-center gap-2 text-gray-800 font-bold text-xl tracking-tight">
            <span class="logo-text">ACCESS THE<span class="text-amber-600"> HIMALAYAS</span></span>
        </a>
        <ul class="hidden lg:flex space-x-7 items-center">
            <li><a href="index.php" class="nav-link text-gray-800">Home</a></li>
            <li><a href="packages.php" class="nav-link">Packages</a></li>
            <li><a href="blog.php" class="nav-link">Blog</a></li>
            <li><a href="gallery.php" class="nav-link">Gallery</a></li>
            <li><a href="about.php" class="nav-link">About</a></li>
            <li><a href="contact.php" class="nav-link">Contact</a></li>
            <li><a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $contactPhone); ?>" target="_blank" class="flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-full transition"><i class="fab fa-whatsapp"></i> <span class="text-sm"><?php echo $contactPhone; ?></span></a></li>
        </ul>
        <button class="lg:hidden text-2xl" id="mobileMenuBtn"><i class="fas fa-bars"></i></button>
    </div>
    <div id="mobileMenu" class="fixed inset-0 bg-black/95 backdrop-blur-xl z-40 hidden flex-col justify-center items-center gap-6 text-white text-xl">
        <a href="index.php">Home</a><a href="packages.php">Packages</a><a href="blog.php">Blog</a><a href="gallery.php">Gallery</a><a href="about.php">About</a><a href="contact.php">Contact</a>
    </div>
</nav>

<!-- Hero Section -->
<section class="pt-32 pb-12 bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 text-white">
    <div class="container mx-auto px-6">
        <div class="inline-block bg-white/10 backdrop-blur-sm border-l-4 border-amber-500 px-6 py-3 rounded-r-lg">
            <p class="text-amber-400 text-sm font-semibold uppercase tracking-wider mb-1">Legal</p>
            <h1 class="text-3xl md:text-4xl font-bold text-white font-playfair">Privacy Policy</h1>
        </div>
    </div>
</section>

<!-- Content Section -->
<section class="py-12">
    <div class="container mx-auto px-6">
        <div class="max-w-4xl mx-auto bg-white rounded-2xl shadow-sm p-6 md:p-8">
            <div class="prose max-w-none">
                <p class="text-gray-600 mb-4">Last updated: <?php echo date('F d, Y'); ?></p>
                
                <h2 class="text-2xl font-bold text-gray-800 mt-6 mb-4">1. Information We Collect</h2>
                <p class="text-gray-600 mb-4">At Access the Himalayas, we collect information that you voluntarily provide to us when you:</p>
                <ul class="list-disc pl-6 text-gray-600 mb-4">
                    <li>Book a trekking package or tour</li>
                    <li>Contact us through our contact form</li>
                    <li>Subscribe to our newsletter</li>
                    <li>Create an account on our website</li>
                </ul>
                <p class="text-gray-600 mb-4">The information we collect may include your name, email address, phone number, postal address, passport information, and payment details.</p>
                
                <h2 class="text-2xl font-bold text-gray-800 mt-6 mb-4">2. How We Use Your Information</h2>
                <p class="text-gray-600 mb-4">We use the information we collect to:</p>
                <ul class="list-disc pl-6 text-gray-600 mb-4">
                    <li>Process and confirm your bookings</li>
                    <li>Communicate with you about your trip</li>
                    <li>Send you important updates and safety information</li>
                    <li>Improve our services and customer experience</li>
                    <li>Send you promotional materials (you can opt out at any time)</li>
                </ul>
                
                <h2 class="text-2xl font-bold text-gray-800 mt-6 mb-4">3. Information Sharing</h2>
                <p class="text-gray-600 mb-4">We do not sell, trade, or rent your personal information to third parties. We may share your information with:</p>
                <ul class="list-disc pl-6 text-gray-600 mb-4">
                    <li>Our local partners and guides (for trip logistics)</li>
                    <li>Government authorities (as required by law)</li>
                    <li>Payment processors (for booking transactions)</li>
                </ul>
                
                <h2 class="text-2xl font-bold text-gray-800 mt-6 mb-4">4. Data Security</h2>
                <p class="text-gray-600 mb-4">We implement appropriate technical and organizational measures to protect your personal information against unauthorized access, alteration, disclosure, or destruction. All payment transactions are encrypted using SSL technology.</p>
                
                <h2 class="text-2xl font-bold text-gray-800 mt-6 mb-4">5. Your Rights</h2>
                <p class="text-gray-600 mb-4">You have the right to:</p>
                <ul class="list-disc pl-6 text-gray-600 mb-4">
                    <li>Access your personal information</li>
                    <li>Correct inaccurate information</li>
                    <li>Request deletion of your information</li>
                    <li>Opt out of marketing communications</li>
                </ul>
                <p class="text-gray-600 mb-4">To exercise these rights, please contact us at <a href="mailto:<?php echo $contactEmail; ?>" class="text-amber-600 hover:underline"><?php echo $contactEmail; ?></a>.</p>
                
                <h2 class="text-2xl font-bold text-gray-800 mt-6 mb-4">6. Cookies</h2>
                <p class="text-gray-600 mb-4">Our website uses cookies to enhance your browsing experience. Cookies are small text files stored on your device that help us understand how you use our site and improve our services. You can disable cookies through your browser settings.</p>
                
                <h2 class="text-2xl font-bold text-gray-800 mt-6 mb-4">7. Third-Party Links</h2>
                <p class="text-gray-600 mb-4">Our website may contain links to third-party websites. We are not responsible for the privacy practices or content of these external sites. We encourage you to read their privacy policies.</p>
                
                <h2 class="text-2xl font-bold text-gray-800 mt-6 mb-4">8. Children's Privacy</h2>
                <p class="text-gray-600 mb-4">Our services are not directed to individuals under the age of 18. We do not knowingly collect personal information from children. If you believe a child has provided us with personal information, please contact us.</p>
                
                <h2 class="text-2xl font-bold text-gray-800 mt-6 mb-4">9. Changes to This Policy</h2>
                <p class="text-gray-600 mb-4">We may update this Privacy Policy from time to time. We will notify you of any changes by posting the new Privacy Policy on this page and updating the "Last updated" date.</p>
                
                <h2 class="text-2xl font-bold text-gray-800 mt-6 mb-4">10. Contact Us</h2>
                <p class="text-gray-600 mb-4">If you have any questions about this Privacy Policy, please contact us at:</p>
                <p class="text-gray-600 mb-2"><strong>Access the Himalayas</strong></p>
                <p class="text-gray-600 mb-1">Email: <a href="mailto:<?php echo $contactEmail; ?>" class="text-amber-600 hover:underline"><?php echo $contactEmail; ?></a></p>
                <p class="text-gray-600 mb-1">Phone: <?php echo $contactPhone; ?></p>
                <p class="text-gray-600">Address: <?php echo $contactAddress; ?></p>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="relative bg-[#0b1a2e] text-white mt-8 pt-16 pb-8">
    <div class="container mx-auto px-6">
        <div class="grid md:grid-cols-4 gap-10">
            <div><h3 class="font-bold text-xl mb-3">ACCESS THE<span class="text-amber-500"> HIMALAYAS</span></h3><p class="text-sm text-gray-300"><?php echo $footerText; ?></p><div class="flex gap-4 mt-5"><a href="<?php echo $facebookUrl; ?>" class="hover:text-amber-400"><i class="fab fa-facebook-f"></i></a><a href="<?php echo $instagramUrl; ?>" class="hover:text-amber-400"><i class="fab fa-instagram"></i></a><a href="<?php echo $twitterUrl; ?>" class="hover:text-amber-400"><i class="fab fa-twitter"></i></a><a href="<?php echo $youtubeUrl; ?>" class="hover:text-amber-400"><i class="fab fa-youtube"></i></a></div></div>
            <div><h4 class="font-bold text-lg">Expeditions</h4><ul class="mt-4 space-y-2 text-sm text-gray-300"><li>Everest Base Camp</li><li>Annapurna Circuit</li><li>Manaslu Trek</li><li>Langtang Valley</li></ul></div>
            <div><h4 class="font-bold text-lg">Company</h4><ul class="mt-4 space-y-2 text-sm text-gray-300"><li><a href="about.php" class="hover:text-amber-400">About Us</a></li><li><a href="team.php" class="hover:text-amber-400">Our Guides</a></li><li><a href="legal.php" class="hover:text-amber-400">Legal Documents</a></li></ul></div>
            <div><h4 class="font-bold text-lg">Legal</h4><ul class="mt-4 space-y-2 text-sm"><li><a href="privacy.php" class="hover:text-amber-400">Privacy Policy</a></li><li><a href="terms.php" class="hover:text-amber-400">Terms of Service</a></li></ul></div>
        </div>
        <div class="border-t border-white/20 mt-12 pt-6 text-center text-xs text-gray-400">© 2025 Access the Himalayas — Himalayan Spirit</div>
    </div>
</footer>

<script>
    document.getElementById('mobileMenuBtn')?.addEventListener('click', function() {
        document.getElementById('mobileMenu').classList.toggle('hidden');
    });
</script>
</body>
</html>