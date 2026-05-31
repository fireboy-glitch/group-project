<?php
// admin/adventures.php - Complete Working Adventures Management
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
        $query = "INSERT INTO adventures (name, slug, activity_type, duration, difficulty, price_min, price_max, short_description, safety_info, requirements, includes, excludes, featured_image, status, created_at) 
                  VALUES (:name, :slug, :activity_type, :duration, :difficulty, :price_min, :price_max, :short_description, :safety_info, :requirements, :includes, :excludes, :featured_image, 'active', NOW())";
        $stmt = $db->prepare($query);
        $stmt->execute([
            ':name' => $_POST['name'],
            ':slug' => $slug,
            ':activity_type' => $_POST['activity_type'],
            ':duration' => $_POST['duration'],
            ':difficulty' => $_POST['difficulty'],
            ':price_min' => $_POST['price_min'],
            ':price_max' => $_POST['price_max'],
            ':short_description' => $_POST['short_description'],
            ':safety_info' => $_POST['safety_info'],
            ':requirements' => $_POST['requirements'],
            ':includes' => $_POST['includes'],
            ':excludes' => $_POST['excludes'],
            ':featured_image' => $_POST['featured_image']
        ]);
        header("Location: adventures.php");
        exit();
    }
    
    // Handle Delete
    if($_POST['action'] == 'delete') {
        $query = "DELETE FROM adventures WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $_POST['id']);
        $stmt->execute();
        header("Location: adventures.php");
        exit();
    }
    
    // Handle Update
    if($_POST['action'] == 'update') {
        $query = "UPDATE adventures SET 
                  name = :name,
                  activity_type = :activity_type,
                  duration = :duration,
                  difficulty = :difficulty,
                  price_min = :price_min,
                  price_max = :price_max,
                  short_description = :short_description,
                  safety_info = :safety_info,
                  requirements = :requirements,
                  includes = :includes,
                  excludes = :excludes,
                  featured_image = :featured_image
                  WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->execute([
            ':name' => $_POST['name'],
            ':activity_type' => $_POST['activity_type'],
            ':duration' => $_POST['duration'],
            ':difficulty' => $_POST['difficulty'],
            ':price_min' => $_POST['price_min'],
            ':price_max' => $_POST['price_max'],
            ':short_description' => $_POST['short_description'],
            ':safety_info' => $_POST['safety_info'],
            ':requirements' => $_POST['requirements'],
            ':includes' => $_POST['includes'],
            ':excludes' => $_POST['excludes'],
            ':featured_image' => $_POST['featured_image'],
            ':id' => $_POST['id']
        ]);
        header("Location: adventures.php");
        exit();
    }
}

// Fetch all adventures
$query = "SELECT * FROM adventures ORDER BY id DESC";
$stmt = $db->prepare($query);
$stmt->execute();
$adventures = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get adventure for editing
$editAdventure = null;
if(isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $query = "SELECT * FROM adventures WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $_GET['edit']);
    $stmt->execute();
    $editAdventure = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Adventure Activities</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        <?php include 'includes/sidebar.php'; ?>
        
        <div class="flex-1 ml-64 overflow-y-auto">
            <div class="p-6">
                <h1 class="text-2xl font-bold text-gray-800 mb-6">Manage Adventure Activities</h1>
                
                <!-- Add/Edit Form -->
                <div class="bg-white rounded-lg shadow p-6 mb-8">
                    <h2 class="text-xl font-bold mb-4"><?php echo $editAdventure ? 'Edit Adventure' : 'Add New Adventure'; ?></h2>
                    <form method="POST">
                        <input type="hidden" name="action" value="<?php echo $editAdventure ? 'update' : 'add'; ?>">
                        <?php if($editAdventure): ?>
                            <input type="hidden" name="id" value="<?php echo $editAdventure['id']; ?>">
                        <?php endif; ?>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="col-span-2">
                                <label class="block text-sm font-medium mb-1">Activity Name *</label>
                                <input type="text" name="name" required value="<?php echo $editAdventure ? htmlspecialchars($editAdventure['name']) : ''; ?>" class="w-full border rounded px-3 py-2">
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Activity Type</label>
                                <input type="text" name="activity_type" value="<?php echo $editAdventure ? htmlspecialchars($editAdventure['activity_type']) : ''; ?>" class="w-full border rounded px-3 py-2" placeholder="Air Adventure, Water Adventure, Extreme">
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Difficulty</label>
                                <select name="difficulty" class="w-full border rounded px-3 py-2">
                                    <option value="easy" <?php echo ($editAdventure && $editAdventure['difficulty'] == 'easy') ? 'selected' : ''; ?>>Easy</option>
                                    <option value="moderate" <?php echo ($editAdventure && $editAdventure['difficulty'] == 'moderate') ? 'selected' : ''; ?>>Moderate</option>
                                    <option value="challenging" <?php echo ($editAdventure && $editAdventure['difficulty'] == 'challenging') ? 'selected' : ''; ?>>Challenging</option>
                                    <option value="extreme" <?php echo ($editAdventure && $editAdventure['difficulty'] == 'extreme') ? 'selected' : ''; ?>>Extreme</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Duration</label>
                                <input type="text" name="duration" value="<?php echo $editAdventure ? htmlspecialchars($editAdventure['duration']) : ''; ?>" class="w-full border rounded px-3 py-2" placeholder="1-3 days, 20-45 minutes">
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Min Price ($)</label>
                                <input type="number" name="price_min" value="<?php echo $editAdventure ? $editAdventure['price_min'] : ''; ?>" class="w-full border rounded px-3 py-2">
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Max Price ($)</label>
                                <input type="number" name="price_max" value="<?php echo $editAdventure ? $editAdventure['price_max'] : ''; ?>" class="w-full border rounded px-3 py-2">
                            </div>
                            <div class="col-span-2">
                                <label class="block text-sm font-medium mb-1">Short Description</label>
                                <textarea name="short_description" rows="2" class="w-full border rounded px-3 py-2"><?php echo $editAdventure ? htmlspecialchars($editAdventure['short_description']) : ''; ?></textarea>
                            </div>
                            <div class="col-span-2">
                                <label class="block text-sm font-medium mb-1">Safety Information</label>
                                <textarea name="safety_info" rows="2" class="w-full border rounded px-3 py-2"><?php echo $editAdventure ? htmlspecialchars($editAdventure['safety_info']) : ''; ?></textarea>
                            </div>
                            <div class="col-span-2">
                                <label class="block text-sm font-medium mb-1">Requirements</label>
                                <textarea name="requirements" rows="2" class="w-full border rounded px-3 py-2"><?php echo $editAdventure ? htmlspecialchars($editAdventure['requirements']) : ''; ?></textarea>
                            </div>
                            <div class="col-span-2">
                                <label class="block text-sm font-medium mb-1">Includes (One per line)</label>
                                <textarea name="includes" rows="3" class="w-full border rounded px-3 py-2"><?php echo $editAdventure ? htmlspecialchars($editAdventure['includes']) : ''; ?></textarea>
                            </div>
                            <div class="col-span-2">
                                <label class="block text-sm font-medium mb-1">Excludes (One per line)</label>
                                <textarea name="excludes" rows="3" class="w-full border rounded px-3 py-2"><?php echo $editAdventure ? htmlspecialchars($editAdventure['excludes']) : ''; ?></textarea>
                            </div>
                            <div class="col-span-2">
                                <label class="block text-sm font-medium mb-1">Featured Image URL</label>
                                <input type="url" name="featured_image" value="<?php echo $editAdventure ? htmlspecialchars($editAdventure['featured_image']) : ''; ?>" class="w-full border rounded px-3 py-2" placeholder="https://images.unsplash.com/...">
                            </div>
                        </div>
                        <div class="mt-4 flex gap-2">
                            <button type="submit" class="bg-amber-600 text-white px-4 py-2 rounded hover:bg-amber-700">
                                <?php echo $editAdventure ? 'Update Adventure' : 'Add Adventure'; ?>
                            </button>
                            <?php if($editAdventure): ?>
                                <a href="adventures.php" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Cancel</a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
                
                <!-- Adventures List -->
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Image</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Duration</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Price</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Difficulty</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php foreach($adventures as $adv): ?>
                            <tr>
                                <td class="px-6 py-4 text-sm"><?php echo $adv['id']; ?></td>
                                <td class="px-6 py-4">
                                    <?php if($adv['featured_image']): ?>
                                        <img src="<?php echo $adv['featured_image']; ?>" class="w-12 h-12 object-cover rounded">
                                    <?php else: ?>
                                        <div class="w-12 h-12 bg-gray-200 rounded flex items-center justify-center text-gray-400 text-xs">No img</div>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 font-medium"><?php echo htmlspecialchars($adv['name']); ?></td>
                                <td class="px-6 py-4 text-sm"><?php echo htmlspecialchars($adv['activity_type']); ?></td>
                                <td class="px-6 py-4 text-sm"><?php echo $adv['duration']; ?></td>
                                <td class="px-6 py-4 text-sm">$<?php echo $adv['price_min']; ?> - $<?php echo $adv['price_max']; ?></td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 text-xs rounded-full <?php 
                                        echo $adv['difficulty'] == 'easy' ? 'bg-green-100 text-green-800' : 
                                            ($adv['difficulty'] == 'moderate' ? 'bg-yellow-100 text-yellow-800' : 
                                            ($adv['difficulty'] == 'challenging' ? 'bg-orange-100 text-orange-800' : 'bg-red-100 text-red-800')); ?>">
                                        <?php echo ucfirst($adv['difficulty']); ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <a href="?edit=<?php echo $adv['id']; ?>" class="text-blue-600 hover:text-blue-800 mr-3">Edit</a>
                                    <form method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this adventure?')">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?php echo $adv['id']; ?>">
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