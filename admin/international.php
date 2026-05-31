<?php
// admin/international.php - Manage International Packages
session_start();
if(!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

require_once '../config/database.php';
$database = new Database();
$db = $database->getConnection();

// Handle Add
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    if($_POST['action'] == 'add') {
        $slug = strtolower(str_replace(' ', '-', $_POST['name']));
        $query = "INSERT INTO international_packages (name, slug, country, duration, price_min, price_max, short_description, highlights, includes, excludes, visa_info, best_season, featured_image, status) 
                  VALUES (:name, :slug, :country, :duration, :price_min, :price_max, :short_description, :highlights, :includes, :excludes, :visa_info, :best_season, :featured_image, 'active')";
        $stmt = $db->prepare($query);
        $stmt->execute([
            ':name' => $_POST['name'],
            ':slug' => $slug,
            ':country' => $_POST['country'],
            ':duration' => $_POST['duration'],
            ':price_min' => $_POST['price_min'],
            ':price_max' => $_POST['price_max'],
            ':short_description' => $_POST['short_description'],
            ':highlights' => $_POST['highlights'],
            ':includes' => $_POST['includes'],
            ':excludes' => $_POST['excludes'],
            ':visa_info' => $_POST['visa_info'],
            ':best_season' => $_POST['best_season'],
            ':featured_image' => $_POST['featured_image']
        ]);
        header("Location: international.php");
        exit();
    }
    
    if($_POST['action'] == 'delete') {
        $query = "DELETE FROM international_packages WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $_POST['id']);
        $stmt->execute();
        header("Location: international.php");
        exit();
    }
    
    if($_POST['action'] == 'update') {
        $query = "UPDATE international_packages SET 
                  name = :name,
                  country = :country,
                  duration = :duration,
                  price_min = :price_min,
                  price_max = :price_max,
                  short_description = :short_description,
                  highlights = :highlights,
                  includes = :includes,
                  excludes = :excludes,
                  visa_info = :visa_info,
                  best_season = :best_season,
                  featured_image = :featured_image
                  WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->execute([
            ':name' => $_POST['name'],
            ':country' => $_POST['country'],
            ':duration' => $_POST['duration'],
            ':price_min' => $_POST['price_min'],
            ':price_max' => $_POST['price_max'],
            ':short_description' => $_POST['short_description'],
            ':highlights' => $_POST['highlights'],
            ':includes' => $_POST['includes'],
            ':excludes' => $_POST['excludes'],
            ':visa_info' => $_POST['visa_info'],
            ':best_season' => $_POST['best_season'],
            ':featured_image' => $_POST['featured_image'],
            ':id' => $_POST['id']
        ]);
        header("Location: international.php");
        exit();
    }
}

$query = "SELECT * FROM international_packages ORDER BY id DESC";
$stmt = $db->prepare($query);
$stmt->execute();
$packages = $stmt->fetchAll(PDO::FETCH_ASSOC);

$editPackage = null;
if(isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $query = "SELECT * FROM international_packages WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $_GET['edit']);
    $stmt->execute();
    $editPackage = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage International Packages</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        <?php include 'includes/sidebar.php'; ?>
        
        <div class="flex-1 ml-64 overflow-y-auto">
            <div class="p-6">
                <h1 class="text-2xl font-bold text-gray-800 mb-6">Manage International Packages (India, Bhutan, Tibet)</h1>
                
                <div class="bg-white rounded-lg shadow p-6 mb-8">
                    <h2 class="text-xl font-bold mb-4"><?php echo $editPackage ? 'Edit Package' : 'Add New Package'; ?></h2>
                    <form method="POST">
                        <input type="hidden" name="action" value="<?php echo $editPackage ? 'update' : 'add'; ?>">
                        <?php if($editPackage): ?>
                            <input type="hidden" name="id" value="<?php echo $editPackage['id']; ?>">
                        <?php endif; ?>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="col-span-2">
                                <label class="block text-sm font-medium mb-1">Package Name *</label>
                                <input type="text" name="name" required value="<?php echo $editPackage ? htmlspecialchars($editPackage['name']) : ''; ?>" class="w-full border rounded px-3 py-2">
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Country</label>
                                <select name="country" class="w-full border rounded px-3 py-2">
                                    <option value="india" <?php echo ($editPackage && $editPackage['country'] == 'india') ? 'selected' : ''; ?>>India</option>
                                    <option value="bhutan" <?php echo ($editPackage && $editPackage['country'] == 'bhutan') ? 'selected' : ''; ?>>Bhutan</option>
                                    <option value="tibet" <?php echo ($editPackage && $editPackage['country'] == 'tibet') ? 'selected' : ''; ?>>Tibet</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Duration</label>
                                <input type="text" name="duration" value="<?php echo $editPackage ? htmlspecialchars($editPackage['duration']) : ''; ?>" class="w-full border rounded px-3 py-2">
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Best Season</label>
                                <input type="text" name="best_season" value="<?php echo $editPackage ? htmlspecialchars($editPackage['best_season']) : ''; ?>" class="w-full border rounded px-3 py-2">
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Min Price ($)</label>
                                <input type="number" name="price_min" value="<?php echo $editPackage ? $editPackage['price_min'] : ''; ?>" class="w-full border rounded px-3 py-2">
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Max Price ($)</label>
                                <input type="number" name="price_max" value="<?php echo $editPackage ? $editPackage['price_max'] : ''; ?>" class="w-full border rounded px-3 py-2">
                            </div>
                            <div class="col-span-2">
                                <label class="block text-sm font-medium mb-1">Short Description</label>
                                <textarea name="short_description" rows="2" class="w-full border rounded px-3 py-2"><?php echo $editPackage ? htmlspecialchars($editPackage['short_description']) : ''; ?></textarea>
                            </div>
                            <div class="col-span-2">
                                <label class="block text-sm font-medium mb-1">Highlights (One per line)</label>
                                <textarea name="highlights" rows="3" class="w-full border rounded px-3 py-2"><?php echo $editPackage ? htmlspecialchars($editPackage['highlights']) : ''; ?></textarea>
                            </div>
                            <div class="col-span-2">
                                <label class="block text-sm font-medium mb-1">Includes (One per line)</label>
                                <textarea name="includes" rows="3" class="w-full border rounded px-3 py-2"><?php echo $editPackage ? htmlspecialchars($editPackage['includes']) : ''; ?></textarea>
                            </div>
                            <div class="col-span-2">
                                <label class="block text-sm font-medium mb-1">Excludes (One per line)</label>
                                <textarea name="excludes" rows="3" class="w-full border rounded px-3 py-2"><?php echo $editPackage ? htmlspecialchars($editPackage['excludes']) : ''; ?></textarea>
                            </div>
                            <div class="col-span-2">
                                <label class="block text-sm font-medium mb-1">Visa Information</label>
                                <textarea name="visa_info" rows="3" class="w-full border rounded px-3 py-2"><?php echo $editPackage ? htmlspecialchars($editPackage['visa_info']) : ''; ?></textarea>
                            </div>
                            <div class="col-span-2">
                                <label class="block text-sm font-medium mb-1">Featured Image URL</label>
                                <input type="url" name="featured_image" value="<?php echo $editPackage ? htmlspecialchars($editPackage['featured_image']) : ''; ?>" class="w-full border rounded px-3 py-2">
                            </div>
                        </div>
                        <div class="mt-4 flex gap-2">
                            <button type="submit" class="bg-amber-600 text-white px-4 py-2 rounded hover:bg-amber-700"><?php echo $editPackage ? 'Update Package' : 'Add Package'; ?></button>
                            <?php if($editPackage): ?>
                                <a href="international.php" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Cancel</a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
                
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr><th class="px-6 py-3 text-left text-xs font-medium text-gray-500">ID</th><th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Image</th><th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Name</th><th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Country</th><th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Duration</th><th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Price</th><th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Actions</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach($packages as $pkg): ?>
                            <tr class="border-b"><td class="px-6 py-4"><?php echo $pkg['id']; ?><tr><td class="px-6 py-4"><?php if($pkg['featured_image']): ?><img src="<?php echo $pkg['featured_image']; ?>" class="w-12 h-12 object-cover rounded"><?php else: ?>No img<?php endif; ?></td><td class="px-6 py-4"><?php echo htmlspecialchars($pkg['name']); ?></td><td class="px-6 py-4 capitalize"><?php echo $pkg['country']; ?></td><td class="px-6 py-4"><?php echo $pkg['duration']; ?></td><td class="px-6 py-4">$<?php echo $pkg['price_min']; ?> - $<?php echo $pkg['price_max']; ?></td><td class="px-6 py-4"><a href="?edit=<?php echo $pkg['id']; ?>" class="text-blue-600 mr-3">Edit</a><form method="POST" class="inline" onsubmit="return confirm('Delete?')"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?php echo $pkg['id']; ?>"><button type="submit" class="text-red-600">Delete</button></form></td>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>