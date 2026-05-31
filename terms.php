<?php
// terms.php - Terms of Service Page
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
    <title>Terms of Service | <?php echo $siteName; ?></title>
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
            <h1 class="text-3xl md:text-4xl font-bold text-white font-playfair">Terms of Service</h1>
        </div>
    </div>
</section>

<!-- Content Section -->
<section class="py-12">
    <div class="container mx-auto px-6">
        <div class="max-w-4xl mx-auto bg-white rounded-2xl shadow-sm p-6 md:p-8">
            <div class="prose max-w-none">
                <p class="text-gray-600 mb-4">Last updated: <?php echo date('F d, Y'); ?></p>
                
                <h2 class="text-2xl font-bold text-gray-800 mt-6 mb-4">1. Acceptance of Terms</h2>
                <p class="text-gray-600 mb-4">By accessing and using the Access the Himalayas website and services, you agree to be bound by these Terms of Service. If you do not agree to these terms, please do not use our services.</p>
                
                <h2 class="text-2xl font-bold text-gray-800 mt-6 mb-4">2. Booking and Payment</h2>
                <p class="text-gray-600 mb-4">To secure your booking, a deposit is required at the time of reservation. The deposit amount varies by package and will be communicated during the booking process. Full payment is required prior to the start of your trek or tour.</p>
                <ul class="list-disc pl-6 text-gray-600 mb-4">
                    <li>All prices are quoted in US Dollars (USD) unless otherwise specified</li>
                    <li>Payments can be made via bank transfer, credit card, or PayPal</li>
                    <li>Booking confirmations are sent via email after payment is received</li>
                    <li>Please review your booking confirmation carefully and notify us of any errors immediately</li>
                </ul>
                
                <h2 class="text-2xl font-bold text-gray-800 mt-6 mb-4">3. Cancellation and Refund Policy</h2>
                <p class="text-gray-600 mb-4">Cancellation fees apply as follows:</p>
                <ul class="list-disc pl-6 text-gray-600 mb-4">
                    <li>Cancellation 60+ days before departure: Full refund minus $100 administrative fee</li>
                    <li>Cancellation 30-59 days before departure: 50% refund</li>
                    <li>Cancellation 15-29 days before departure: 25% refund</li>
                    <li>Cancellation less than 15 days before departure: No refund</li>
                </ul>
                <p class="text-gray-600 mb-4">No refunds are provided for unused services, including accommodations, meals, or transportation, due to voluntary withdrawal from the trek.</p>
                
                <h2 class="text-2xl font-bold text-gray-800 mt-6 mb-4">4. Travel Insurance</h2>
                <p class="text-gray-600 mb-4">Travel insurance is mandatory for all our treks and tours. Your insurance must cover:</p>
                <ul class="list-disc pl-6 text-gray-600 mb-4">
                    <li>Emergency evacuation (minimum $50,000 coverage)</li>
                    <li>Medical expenses (including helicopter rescue)</li>
                    <li>Trip cancellation and interruption</li>
                    <li>Lost or stolen baggage</li>
                </ul>
                <p class="text-gray-600 mb-4">You are responsible for purchasing your own travel insurance. We reserve the right to request proof of insurance before allowing participation in any trek.</p>
                
                <h2 class="text-2xl font-bold text-gray-800 mt-6 mb-4">5. Health and Fitness Requirements</h2>
                <p class="text-gray-600 mb-4">Our treks take place at high altitudes and require good physical condition. By booking with us, you confirm that:</p>
                <ul class="list-disc pl-6 text-gray-600 mb-4">
                    <li>You have no medical conditions that would prevent you from completing the trek safely</li>
                    <li>You are physically fit and have trained appropriately for the trek</li>
                    <li>You understand the risks associated with high-altitude trekking</li>
                    <li>You will disclose any relevant medical conditions to your guide</li>
                </ul>
                <p class="text-gray-600 mb-4">We reserve the right to refuse participation or remove participants from the trek if we believe their health or safety is at risk.</p>
                
                <h2 class="text-2xl font-bold text-gray-800 mt-6 mb-4">6. Itinerary Changes</h2>
                <p class="text-gray-600 mb-4">While we make every effort to follow the published itinerary, we reserve the right to modify the itinerary due to:</p>
                <ul class="list-disc pl-6 text-gray-600 mb-4">
                    <li>Weather conditions</li>
                    <li>Flight delays or cancellations</li>
                    <li>Trail conditions or closures</li>
                    <li>Health or safety concerns</li>
                    <li>Government restrictions or permits</li>
                </ul>
                <p class="text-gray-600 mb-4">No refunds will be provided for itinerary changes made for safety reasons.</p>
                
                <h2 class="text-2xl font-bold text-gray-800 mt-6 mb-4">7. Liability Waiver</h2>
                <p class="text-gray-600 mb-4">All participants must sign a liability waiver before commencing any trek or tour. You acknowledge that trekking in the Himalayas involves inherent risks, including but not limited to:</p>
                <ul class="list-disc pl-6 text-gray-600 mb-4">
                    <li>Altitude sickness</li>
                    <li>Injury from falls or accidents</li>
                    <li>Extreme weather conditions</li>
                    <li>Rockfalls, avalanches, or landslides</li>
                    <li>Delays or cancellations due to unforeseen circumstances</li>
                </ul>
                <p class="text-gray-600 mb-4">Access the Himalayas is not liable for any personal injury, property damage, or loss incurred during your trek or tour.</p>
                
                <h2 class="text-2xl font-bold text-gray-800 mt-6 mb-4">8. Code of Conduct</h2>
                <p class="text-gray-600 mb-4">We expect all participants to:</p>
                <ul class="list-disc pl-6 text-gray-600 mb-4">
                    <li>Respect local customs, traditions, and environment</li>
                    <li>Follow the instructions of your guide at all times</li>
                    <li>Treat fellow trekkers, guides, and porters with respect</li>
                    <li>Pack out all trash and minimize environmental impact</li>
                    <li>Refrain from illegal drug use or excessive alcohol consumption</li>
                </ul>
                <p class="text-gray-600 mb-4">We reserve the right to remove any participant who violates this code of conduct without refund.</p>
                
                <h2 class="text-2xl font-bold text-gray-800 mt-6 mb-4">9. Intellectual Property</h2>
                <p class="text-gray-600 mb-4">All content on our website, including text, images, logos, and designs, is the property of Access the Himalayas and is protected by copyright laws. You may not reproduce, distribute, or modify any content without our prior written consent.</p>
                
                <h2 class="text-2xl font-bold text-gray-800 mt-6 mb-4">10. Governing Law</h2>
                <p class="text-gray-600 mb-4">These terms are governed by the laws of Nepal. Any disputes arising from these terms or your use of our services shall be resolved in the courts of Kathmandu, Nepal.</p>
                
                <h2 class="text-2xl font-bold text-gray-800 mt-6 mb-4">11. Contact Us</h2>
                <p class="text-gray-600 mb-4">If you have any questions about these Terms of Service, please contact us at:</p>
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