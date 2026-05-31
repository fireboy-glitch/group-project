<?php
// admin/trekking-packages.php - Working CRUD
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
        $query = "INSERT INTO trekking_packages (name, slug, region, difficulty, duration, price_min, price_max, short_description, featured_image, status) 
                  VALUES (:name, :slug, :region, :difficulty, :duration, :price_min, :price_max, :short_description, :featured_image, 'active')";
        $stmt = $db->prepare($query);
        $stmt->execute([
            ':name' => $_POST['name'],
            ':slug' => $slug,
            ':region' => $_POST['region'],
            ':difficulty' => $_POST['difficulty'],
            ':duration' => $_POST['duration'],
            ':price_min' => $_POST['price_min'],
            ':price_max' => $_POST['price_max'],
            ':short_description' => $_POST['short_description'],
            ':featured_image' => $_POST['featured_image']
        ]);
        $success = "Package added successfully!";
    }
    
    // Handle Delete
    if($_POST['action'] == 'delete') {
        $query = "DELETE FROM trekking_packages WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $_POST['id']);
        $stmt->execute();
        $success = "Package deleted successfully!";
        header("Location: trekking-packages.php");
        exit();
    }
    
    // Handle Update
    if($_POST['action'] == 'update') {
        $query = "UPDATE trekking_packages SET name = :name, region = :region, difficulty = :difficulty, 
                  duration = :duration, price_min = :price_min, price_max = :price_max, 
                  short_description = :short_description, featured_image = :featured_image WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->execute([
            ':name' => $_POST['name'],
            ':region' => $_POST['region'],
            ':difficulty' => $_POST['difficulty'],
            ':duration' => $_POST['duration'],
            ':price_min' => $_POST['price_min'],
            ':price_max' => $_POST['price_max'],
            ':short_description' => $_POST['short_description'],
            ':featured_image' => $_POST['featured_image'],
            ':id' => $_POST['id']
        ]);
        $success = "Package updated successfully!";
    }
}

// Fetch all packages
$query = "SELECT * FROM trekking_packages ORDER BY id DESC";
$stmt = $db->prepare($query);
$stmt->execute();
$packages = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch single package for editing
$editPackage = null;
if(isset($_GET['edit'])) {
    $query = "SELECT * FROM trekking_packages WHERE id = :id";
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
    <title>Manage Trekking Packages</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        <?php include 'includes/sidebar.php'; ?>
        
        <div class="flex-1 ml-64 overflow-y-auto">
            <div class="p-6">
                <h1 class="text-2xl font-bold text-gray-800 mb-6">Manage Trekking Packages</h1>
                
                <?php if(isset($success)): ?>
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4"><?php echo $success; ?></div>
                <?php endif; ?>
                
                <!-- Add/Edit Form -->
                <div class="bg-white rounded-lg shadow p-6 mb-8">
                    <h2 class="text-xl font-bold mb-4"><?php echo $editPackage ? 'Edit Package' : 'Add New Package'; ?></h2>
                    <form method="POST">
                        <input type="hidden" name="action" value="<?php echo $editPackage ? 'update' : 'add'; ?>">
                        <?php if($editPackage): ?>
                            <input type="hidden" name="id" value="<?php echo $editPackage['id']; ?>">
                        <?php endif; ?>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium mb-1">Package Name *</label>
                                <input type="text" name="name" required value="<?php echo $editPackage ? htmlspecialchars($editPackage['name']) : ''; ?>" class="w-full border rounded px-3 py-2">
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Region</label>
                                <input type="text" name="region" value="<?php echo $editPackage ? htmlspecialchars($editPackage['region']) : ''; ?>" class="w-full border rounded px-3 py-2">
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Difficulty</label>
                                <select name="difficulty" class="w-full border rounded px-3 py-2">
                                    <option value="easy" <?php echo ($editPackage && $editPackage['difficulty'] == 'easy') ? 'selected' : ''; ?>>Easy</option>
                                    <option value="moderate" <?php echo ($editPackage && $editPackage['difficulty'] == 'moderate') ? 'selected' : ''; ?>>Moderate</option>
                                    <option value="challenging" <?php echo ($editPackage && $editPackage['difficulty'] == 'challenging') ? 'selected' : ''; ?>>Challenging</option>
                                    <option value="strenuous" <?php echo ($editPackage && $editPackage['difficulty'] == 'strenuous') ? 'selected' : ''; ?>>Strenuous</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Duration</label>
                                <input type="text" name="duration" value="<?php echo $editPackage ? htmlspecialchars($editPackage['duration']) : ''; ?>" class="w-full border rounded px-3 py-2" placeholder="e.g., 12-14 days">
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
                                <textarea name="short_description" rows="3" class="w-full border rounded px-3 py-2"><?php echo $editPackage ? htmlspecialchars($editPackage['short_description']) : ''; ?></textarea>
                            </div>
                            <div class="col-span-2">
                                <label class="block text-sm font-medium mb-1">Featured Image URL</label>
                                <input type="url" name="featured_image" value="<?php echo $editPackage ? htmlspecialchars($editPackage['featured_image']) : ''; ?>" class="w-full border rounded px-3 py-2" placeholder="https://images.unsplash.com/...">
                            </div>
                        </div>
                        <div class="mt-4">
                            <button type="submit" class="bg-amber-600 text-white px-4 py-2 rounded hover:bg-amber-700">
                                <?php echo $editPackage ? 'Update Package' : 'Add Package'; ?>
                            </button>
                            <?php if($editPackage): ?>
                                <a href="trekking-packages.php" class="ml-2 bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Cancel</a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
                
                <!-- Packages List -->
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Duration</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Price</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php foreach($packages as $pkg): ?>
                            <tr>
                                <td class="px-6 py-4 text-sm"><?php echo $pkg['id']; ?></td>
                                <td class="px-6 py-4"><?php echo htmlspecialchars($pkg['name']); ?></td>
                                <td class="px-6 py-4 text-sm"><?php echo $pkg['duration']; ?></td>
                                <td class="px-6 py-4 text-sm">$<?php echo $pkg['price_min']; ?> - $<?php echo $pkg['price_max']; ?></td>
                                <td class="px-6 py-4"><span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Active</span></td>
                                <td class="px-6 py-4">
                                    <a href="?edit=<?php echo $pkg['id']; ?>" class="text-blue-600 hover:text-blue-800 mr-3">Edit</a>
                                    <form method="POST" class="inline" onsubmit="return confirm('Delete this package?')">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?php echo $pkg['id']; ?>">
                                        <button type="submit" class="text-red-600 hover:text-red-800">Delete</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>