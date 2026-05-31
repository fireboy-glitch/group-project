<?php
// admin/edit-package.php - Edit Package (Trekking/Tours/Adventures/International)
session_start();
if(!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

require_once '../config/database.php';
$database = new Database();
$db = $database->getConnection();

$type = isset($_GET['type']) ? $_GET['type'] : '';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Select table based on type
if($type == 'trekking') {
    $table = 'trekking_packages';
} elseif($type == 'tour') {
    $table = 'tours';
} elseif($type == 'adventure') {
    $table = 'adventures';
} elseif($type == 'international') {
    $table = 'international_packages';
} else {
    header("Location: dashboard.php");
    exit();
}

// Fetch package
$query = "SELECT * FROM $table WHERE id = :id";
$stmt = $db->prepare($query);
$stmt->bindParam(':id', $id);
$stmt->execute();

if($stmt->rowCount() == 0) {
    header("Location: dashboard.php");
    exit();
}

$package = $stmt->fetch(PDO::FETCH_ASSOC);

// Handle update
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $slug = strtolower(str_replace(' ', '-', $_POST['name']));
    
    $updateQuery = "UPDATE $table SET name = :name, slug = :slug, duration = :duration, price_min = :price_min, 
                    price_max = :price_max, short_description = :short_description, full_description = :full_description,
                    highlights = :highlights, includes = :includes, excludes = :excludes, featured_image = :featured_image,
                    featured = :featured, status = :status, sort_order = :sort_order";
    
    // Add type-specific fields
    if($type == 'trekking') {
        $updateQuery .= ", region = :region, difficulty = :difficulty, max_altitude = :max_altitude, best_season = :best_season, group_size = :group_size";
    } elseif($type == 'adventure') {
        $updateQuery .= ", activity_type = :activity_type, difficulty = :difficulty, safety_info = :safety_info, requirements = :requirements";
    } elseif($type == 'international') {
        $updateQuery .= ", country = :country, visa_info = :visa_info, best_season = :best_season";
    } elseif($type == 'tour') {
        $updateQuery .= ", tour_type = :tour_type";
    }
    
    $updateQuery .= " WHERE id = :id";
    
    $updateStmt = $db->prepare($updateQuery);
    $updateStmt->bindParam(':name', $_POST['name']);
    $updateStmt->bindParam(':slug', $slug);
    $updateStmt->bindParam(':duration', $_POST['duration']);
    $updateStmt->bindParam(':price_min', $_POST['price_min']);
    $updateStmt->bindParam(':price_max', $_POST['price_max']);
    $updateStmt->bindParam(':short_description', $_POST['short_description']);
    $updateStmt->bindParam(':full_description', $_POST['full_description']);
    $updateStmt->bindParam(':highlights', $_POST['highlights']);
    $updateStmt->bindParam(':includes', $_POST['includes']);
    $updateStmt->bindParam(':excludes', $_POST['excludes']);
    $updateStmt->bindParam(':featured_image', $_POST['featured_image']);
    $updateStmt->bindValue(':featured', isset($_POST['featured']) ? 1 : 0, PDO::PARAM_INT);
    $updateStmt->bindParam(':status', $_POST['status']);
    $updateStmt->bindParam(':sort_order', $_POST['sort_order']);
    $updateStmt->bindParam(':id', $id);
    
    if($type == 'trekking') {
        $updateStmt->bindParam(':region', $_POST['region']);
        $updateStmt->bindParam(':difficulty', $_POST['difficulty']);
        $updateStmt->bindParam(':max_altitude', $_POST['max_altitude']);
        $updateStmt->bindParam(':best_season', $_POST['best_season']);
        $updateStmt->bindParam(':group_size', $_POST['group_size']);
    } elseif($type == 'adventure') {
        $updateStmt->bindParam(':activity_type', $_POST['activity_type']);
        $updateStmt->bindParam(':difficulty', $_POST['difficulty']);
        $updateStmt->bindParam(':safety_info', $_POST['safety_info']);
        $updateStmt->bindParam(':requirements', $_POST['requirements']);
    } elseif($type == 'international') {
        $updateStmt->bindParam(':country', $_POST['country']);
        $updateStmt->bindParam(':visa_info', $_POST['visa_info']);
        $updateStmt->bindParam(':best_season', $_POST['best_season']);
    } elseif($type == 'tour') {
        $updateStmt->bindParam(':tour_type', $_POST['tour_type']);
    }
    
    $updateStmt->execute();
    $success = "Package updated successfully!";
    
    // Refresh package data
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $package = $stmt->fetch(PDO::FETCH_ASSOC);
}

$contactPhone = getSetting('contact_phone', $db) ?: '+977 9864535410';
$contactEmail = getSetting('contact_email', $db) ?: 'accessthehimalayas@gmail.com';
$contactAddress = getSetting('contact_address', $db) ?: 'Thamel, Kathmandu, Nepal';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit <?php echo ucfirst($type); ?> Package | Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        <?php include 'includes/sidebar.php'; ?>
        <div class="flex-1 ml-64 overflow-y-auto">
            <div class="p-6">
                <div class="mb-6 flex justify-between items-center">
                    <div><h1 class="text-2xl font-bold text-gray-800">Edit <?php echo ucfirst($type); ?> Package</h1><p class="text-gray-500">Update package details</p></div>
                    <a href="<?php echo $type; ?>s.php" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">← Back</a>
                </div>
                
                <?php if(isset($success)): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4"><?php echo $success; ?></div>
                <?php endif; ?>
                
                <form method="POST" class="bg-white rounded-xl shadow-sm p-6">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="col-span-2"><label class="block text-sm font-medium mb-1">Name *</label><input type="text" name="name" value="<?php echo htmlspecialchars($package['name']); ?>" required class="w-full border rounded px-3 py-2"></div>
                        
                        <?php if($type == 'trekking'): ?>
                        <div><label class="block text-sm font-medium mb-1">Region</label><input type="text" name="region" value="<?php echo htmlspecialchars($package['region']); ?>" class="w-full border rounded px-3 py-2"></div>
                        <div><label class="block text-sm font-medium mb-1">Difficulty</label>
                            <select name="difficulty" class="w-full border rounded px-3 py-2">
                                <option value="easy" <?php echo $package['difficulty'] == 'easy' ? 'selected' : ''; ?>>Easy</option>
                                <option value="moderate" <?php echo $package['difficulty'] == 'moderate' ? 'selected' : ''; ?>>Moderate</option>
                                <option value="challenging" <?php echo $package['difficulty'] == 'challenging' ? 'selected' : ''; ?>>Challenging</option>
                                <option value="strenuous" <?php echo $package['difficulty'] == 'strenuous' ? 'selected' : ''; ?>>Strenuous</option>
                                <option value="extreme" <?php echo $package['difficulty'] == 'extreme' ? 'selected' : ''; ?>>Extreme</option>
                            </select>
                        </div>
                        <div><label class="block text-sm font-medium mb-1">Max Altitude</label><input type="text" name="max_altitude" value="<?php echo htmlspecialchars($package['max_altitude']); ?>" class="w-full border rounded px-3 py-2"></div>
                        <div><label class="block text-sm font-medium mb-1">Best Season</label><input type="text" name="best_season" value="<?php echo htmlspecialchars($package['best_season']); ?>" class="w-full border rounded px-3 py-2"></div>
                        <div><label class="block text-sm font-medium mb-1">Group Size</label><input type="text" name="group_size" value="<?php echo htmlspecialchars($package['group_size']); ?>" class="w-full border rounded px-3 py-2"></div>
                        <?php elseif($type == 'tour'): ?>
                        <div><label class="block text-sm font-medium mb-1">Tour Type</label><input type="text" name="tour_type" value="<?php echo htmlspecialchars($package['tour_type']); ?>" class="w-full border rounded px-3 py-2"></div>
                        <?php elseif($type == 'adventure'): ?>
                        <div><label class="block text-sm font-medium mb-1">Activity Type</label><input type="text" name="activity_type" value="<?php echo htmlspecialchars($package['activity_type']); ?>" class="w-full border rounded px-3 py-2"></div>
                        <div><label class="block text-sm font-medium mb-1">Difficulty</label>
                            <select name="difficulty" class="w-full border rounded px-3 py-2">
                                <option value="easy" <?php echo $package['difficulty'] == 'easy' ? 'selected' : ''; ?>>Easy</option>
                                <option value="moderate" <?php echo $package['difficulty'] == 'moderate' ? 'selected' : ''; ?>>Moderate</option>
                                <option value="challenging" <?php echo $package['difficulty'] == 'challenging' ? 'selected' : ''; ?>>Challenging</option>
                                <option value="extreme" <?php echo $package['difficulty'] == 'extreme' ? 'selected' : ''; ?>>Extreme</option>
                            </select>
                        </div>
                        <div><label class="block text-sm font-medium mb-1">Safety Info</label><textarea name="safety_info" rows="2" class="w-full border rounded px-3 py-2"><?php echo htmlspecialchars($package['safety_info']); ?></textarea></div>
                        <div><label class="block text-sm font-medium mb-1">Requirements</label><textarea name="requirements" rows="2" class="w-full border rounded px-3 py-2"><?php echo htmlspecialchars($package['requirements']); ?></textarea></div>
                        <?php elseif($type == 'international'): ?>
                        <div><label class="block text-sm font-medium mb-1">Country</label>
                            <select name="country" class="w-full border rounded px-3 py-2">
                                <option value="india" <?php echo $package['country'] == 'india' ? 'selected' : ''; ?>>India</option>
                                <option value="bhutan" <?php echo $package['country'] == 'bhutan' ? 'selected' : ''; ?>>Bhutan</option>
                                <option value="tibet" <?php echo $package['country'] == 'tibet' ? 'selected' : ''; ?>>Tibet</option>
                            </select>
                        </div>
                        <div><label class="block text-sm font-medium mb-1">Best Season</label><input type="text" name="best_season" value="<?php echo htmlspecialchars($package['best_season']); ?>" class="w-full border rounded px-3 py-2"></div>
                        <div class="col-span-2"><label class="block text-sm font-medium mb-1">Visa Info</label><textarea name="visa_info" rows="3" class="w-full border rounded px-3 py-2"><?php echo htmlspecialchars($package['visa_info']); ?></textarea></div>
                        <?php endif; ?>
                        
                        <div><label class="block text-sm font-medium mb-1">Duration *</label><input type="text" name="duration" value="<?php echo htmlspecialchars($package['duration']); ?>" required class="w-full border rounded px-3 py-2"></div>
                        <div><label class="block text-sm font-medium mb-1">Price Min ($)</label><input type="number" name="price_min" value="<?php echo $package['price_min']; ?>" required class="w-full border rounded px-3 py-2"></div>
                        <div><label class="block text-sm font-medium mb-1">Price Max ($)</label><input type="number" name="price_max" value="<?php echo $package['price_max']; ?>" required class="w-full border rounded px-3 py-2"></div>
                        <div><label class="block text-sm font-medium mb-1">Sort Order</label><input type="number" name="sort_order" value="<?php echo $package['sort_order']; ?>" class="w-full border rounded px-3 py-2"></div>
                        <div><label class="block text-sm font-medium mb-1">Status</label>
                            <select name="status" class="w-full border rounded px-3 py-2">
                                <option value="active" <?php echo $package['status'] == 'active' ? 'selected' : ''; ?>>Active</option>
                                <option value="inactive" <?php echo $package['status'] == 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                            </select>
                        </div>
                        
                        <div class="col-span-2"><label class="block text-sm font-medium mb-1">Short Description</label><textarea name="short_description" rows="2" class="w-full border rounded px-3 py-2"><?php echo htmlspecialchars($package['short_description']); ?></textarea></div>
                        <div class="col-span-2"><label class="block text-sm font-medium mb-1">Full Description</label><textarea name="full_description" rows="5" class="w-full border rounded px-3 py-2"><?php echo htmlspecialchars($package['full_description']); ?></textarea></div>
                        <div class="col-span-2"><label class="block text-sm font-medium mb-1">Highlights (JSON format)</label><textarea name="highlights" rows="3" class="w-full border rounded px-3 py-2"><?php echo htmlspecialchars($package['highlights']); ?></textarea></div>
                        <div class="col-span-2"><label class="block text-sm font-medium mb-1">Includes (JSON format)</label><textarea name="includes" rows="3" class="w-full border rounded px-3 py-2"><?php echo htmlspecialchars($package['includes']); ?></textarea></div>
                        <div class="col-span-2"><label class="block text-sm font-medium mb-1">Excludes (JSON format)</label><textarea name="excludes" rows="3" class="w-full border rounded px-3 py-2"><?php echo htmlspecialchars($package['excludes']); ?></textarea></div>
                        <div class="col-span-2"><label class="block text-sm font-medium mb-1">Itinerary (JSON format)</label><textarea name="itinerary" rows="5" class="w-full border rounded px-3 py-2"><?php echo htmlspecialchars($package['itinerary']); ?></textarea></div>
                        <div class="col-span-2"><label class="block text-sm font-medium mb-1">Featured Image URL</label><input type="url" name="featured_image" value="<?php echo htmlspecialchars($package['featured_image']); ?>" class="w-full border rounded px-3 py-2"></div>
                        <div class="col-span-2"><label><input type="checkbox" name="featured" value="1" <?php echo $package['featured'] ? 'checked' : ''; ?>> Featured Package</label></div>
                    </div>
                    <div class="flex justify-end space-x-3 mt-6">
                        <a href="<?php echo $type; ?>s.php" class="px-4 py-2 border rounded hover:bg-gray-100">Cancel</a>
                        <button type="submit" class="px-4 py-2 bg-amber-600 text-white rounded hover:bg-amber-700">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>