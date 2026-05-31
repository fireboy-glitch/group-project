<?php
// admin/settings.php - Complete Working Website Settings
session_start();
if(!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

require_once '../config/database.php';
$database = new Database();
$db = $database->getConnection();

// Handle settings update
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    foreach($_POST as $key => $value) {
        if($key != 'submit') {
            // Check if setting exists
            $check = "SELECT id FROM website_settings WHERE setting_key = :key";
            $checkStmt = $db->prepare($check);
            $checkStmt->bindParam(':key', $key);
            $checkStmt->execute();
            
            if($checkStmt->rowCount() > 0) {
                // Update existing
                $query = "UPDATE website_settings SET setting_value = :value WHERE setting_key = :key";
                $stmt = $db->prepare($query);
                $stmt->bindParam(':value', $value);
                $stmt->bindParam(':key', $key);
                $stmt->execute();
            } else {
                // Insert new
                $insert = "INSERT INTO website_settings (setting_key, setting_value) VALUES (:key, :value)";
                $stmt = $db->prepare($insert);
                $stmt->bindParam(':key', $key);
                $stmt->bindParam(':value', $value);
                $stmt->execute();
            }
        }
    }
    $success = "Settings saved successfully!";
}

// Fetch all settings
$query = "SELECT * FROM website_settings";
$stmt = $db->prepare($query);
$stmt->execute();
$settings = $stmt->fetchAll(PDO::FETCH_ASSOC);

$settingsMap = [];
foreach($settings as $s) {
    $settingsMap[$s['setting_key']] = $s['setting_value'];
}

// Set defaults if not exist
$defaults = [
    'site_name' => 'Access the Himalayas',
    'contact_phone' => '+977 9864535410',
    'contact_email' => 'accessthehimalayas@gmail.com',
    'contact_address' => 'Thamel, Kathmandu, Nepal',
    'footer_text' => 'Crafting legendary Himalayan journeys since 2006',
    'facebook_url' => '#',
    'instagram_url' => '#',
    'twitter_url' => '#',
    'youtube_url' => '#',
    'home_hero_title' => 'Access the Himalayas',
    'home_hero_subtitle' => 'Experience the Himalayas with Local Experts',
    'about_text_1' => 'Access the Himalayas is a premier trekking and adventure travel company established with the mission to showcase the beauty, culture, and wilderness of the Himalayas to the world.',
    'about_text_2' => 'From the Everest Base Camp to the Annapurna Circuit and remote hidden valleys, we specialize in safe, authentic, and well-organized trekking adventures.',
    'about_text_3' => 'What sets us apart is our deep-rooted local knowledge, commitment to sustainable tourism, and genuine passion for sharing our homeland.',
    'mission_1' => 'Reliable & Trustworthy',
    'mission_desc_1' => 'We prioritize safety, transparency, and responsible tourism.',
    'mission_2' => 'Adventure With Purpose',
    'mission_desc_2' => 'Connecting you deeply with nature, culture, and landscapes.',
    'mission_3' => 'Community First',
    'mission_desc_3' => 'Supporting local communities through fair employment.'
];

foreach($defaults as $key => $value) {
    if(!isset($settingsMap[$key])) {
        $settingsMap[$key] = $value;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website Settings</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        <?php include 'includes/sidebar.php'; ?>
        
        <div class="flex-1 ml-64 overflow-y-auto">
            <div class="p-6">
                <h1 class="text-2xl font-bold text-gray-800 mb-6">Website Settings</h1>
                
                <?php if(isset($success)): ?>
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4"><?php echo $success; ?></div>
                <?php endif; ?>
                
                <form method="POST" class="bg-white rounded-lg shadow p-6">
                    <div class="border-b pb-4 mb-4">
                        <h2 class="text-lg font-semibold text-gray-800">General Settings</h2>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium mb-1">Site Name</label>
                            <input type="text" name="site_name" value="<?php echo htmlspecialchars($settingsMap['site_name']); ?>" class="w-full border rounded px-3 py-2">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Contact Phone</label>
                            <input type="text" name="contact_phone" value="<?php echo htmlspecialchars($settingsMap['contact_phone']); ?>" class="w-full border rounded px-3 py-2">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Contact Email</label>
                            <input type="email" name="contact_email" value="<?php echo htmlspecialchars($settingsMap['contact_email']); ?>" class="w-full border rounded px-3 py-2">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Contact Address</label>
                            <input type="text" name="contact_address" value="<?php echo htmlspecialchars($settingsMap['contact_address']); ?>" class="w-full border rounded px-3 py-2">
                        </div>
                    </div>
                    
                    <div class="border-b pb-4 mb-4 mt-6">
                        <h2 class="text-lg font-semibold text-gray-800">Social Media Links</h2>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium mb-1">Facebook URL</label>
                            <input type="url" name="facebook_url" value="<?php echo htmlspecialchars($settingsMap['facebook_url']); ?>" class="w-full border rounded px-3 py-2">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Instagram URL</label>
                            <input type="url" name="instagram_url" value="<?php echo htmlspecialchars($settingsMap['instagram_url']); ?>" class="w-full border rounded px-3 py-2">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Twitter URL</label>
                            <input type="url" name="twitter_url" value="<?php echo htmlspecialchars($settingsMap['twitter_url']); ?>" class="w-full border rounded px-3 py-2">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">YouTube URL</label>
                            <input type="url" name="youtube_url" value="<?php echo htmlspecialchars($settingsMap['youtube_url']); ?>" class="w-full border rounded px-3 py-2">
                        </div>
                    </div>
                    
                    <div class="border-b pb-4 mb-4 mt-6">
                        <h2 class="text-lg font-semibold text-gray-800">Homepage Settings</h2>
                    </div>
                    <div class="grid grid-cols-1 gap-6">
                        <div>
                            <label class="block text-sm font-medium mb-1">Hero Title</label>
                            <input type="text" name="home_hero_title" value="<?php echo htmlspecialchars($settingsMap['home_hero_title']); ?>" class="w-full border rounded px-3 py-2">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Hero Subtitle</label>
                            <input type="text" name="home_hero_subtitle" value="<?php echo htmlspecialchars($settingsMap['home_hero_subtitle']); ?>" class="w-full border rounded px-3 py-2">
                        </div>
                    </div>
                    
                    <div class="border-b pb-4 mb-4 mt-6">
                        <h2 class="text-lg font-semibold text-gray-800">About Page Settings</h2>
                    </div>
                    <div class="grid grid-cols-1 gap-6">
                        <div>
                            <label class="block text-sm font-medium mb-1">About Text 1</label>
                            <textarea name="about_text_1" rows="3" class="w-full border rounded px-3 py-2"><?php echo htmlspecialchars($settingsMap['about_text_1']); ?></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">About Text 2</label>
                            <textarea name="about_text_2" rows="3" class="w-full border rounded px-3 py-2"><?php echo htmlspecialchars($settingsMap['about_text_2']); ?></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">About Text 3</label>
                            <textarea name="about_text_3" rows="3" class="w-full border rounded px-3 py-2"><?php echo htmlspecialchars($settingsMap['about_text_3']); ?></textarea>
                        </div>
                    </div>
                    
                    <div class="border-b pb-4 mb-4 mt-6">
                        <h2 class="text-lg font-semibold text-gray-800">Mission & Values</h2>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium mb-1">Mission 1 Title</label>
                            <input type="text" name="mission_1" value="<?php echo htmlspecialchars($settingsMap['mission_1']); ?>" class="w-full border rounded px-3 py-2">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Mission 1 Description</label>
                            <input type="text" name="mission_desc_1" value="<?php echo htmlspecialchars($settingsMap['mission_desc_1']); ?>" class="w-full border rounded px-3 py-2">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Mission 2 Title</label>
                            <input type="text" name="mission_2" value="<?php echo htmlspecialchars($settingsMap['mission_2']); ?>" class="w-full border rounded px-3 py-2">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Mission 2 Description</label>
                            <input type="text" name="mission_desc_2" value="<?php echo htmlspecialchars($settingsMap['mission_desc_2']); ?>" class="w-full border rounded px-3 py-2">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Mission 3 Title</label>
                            <input type="text" name="mission_3" value="<?php echo htmlspecialchars($settingsMap['mission_3']); ?>" class="w-full border rounded px-3 py-2">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Mission 3 Description</label>
                            <input type="text" name="mission_desc_3" value="<?php echo htmlspecialchars($settingsMap['mission_desc_3']); ?>" class="w-full border rounded px-3 py-2">
                        </div>
                    </div>
                    
                    <div class="border-b pb-4 mb-4 mt-6">
                        <h2 class="text-lg font-semibold text-gray-800">Footer Settings</h2>
                    </div>
                    <div class="grid grid-cols-1 gap-6">
                        <div>
                            <label class="block text-sm font-medium mb-1">Footer Text</label>
                            <textarea name="footer_text" rows="2" class="w-full border rounded px-3 py-2"><?php echo htmlspecialchars($settingsMap['footer_text']); ?></textarea>
                        </div>
                    </div>
                    
                    <div class="mt-6">
                        <button type="submit" name="submit" class="bg-amber-600 text-white px-6 py-2 rounded hover:bg-amber-700">Save All Settings</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>