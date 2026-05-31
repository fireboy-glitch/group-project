<?php
// admin/tours.php - Manage Tours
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
        $query = "INSERT INTO tours (name, slug, tour_type, duration, price_min, price_max, short_description, featured_image, status) 
                  VALUES (:name, :slug, :tour_type, :duration, :price_min, :price_max, :short_description, :featured_image, 'active')";
        $stmt = $db->prepare($query);
        $stmt->execute([
            ':name' => $_POST['name'],
            ':slug' => $slug,
            ':tour_type' => $_POST['tour_type'],
            ':duration' => $_POST['duration'],
            ':price_min' => $_POST['price_min'],
            ':price_max' => $_POST['price_max'],
            ':short_description' => $_POST['short_description'],
            ':featured_image' => $_POST['featured_image']
        ]);
        header("Location: tours.php");
        exit();
    }
    
    if($_POST['action'] == 'delete') {
        $query = "DELETE FROM tours WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $_POST['id']);
        $stmt->execute();
        header("Location: tours.php");
        exit();
    }
    
    if($_POST['action'] == 'update') {
        $query = "UPDATE tours SET name = :name, tour_type = :tour_type, duration = :duration, 
                  price_min = :price_min, price_max = :price_max, short_description = :short_description, 
                  featured_image = :featured_image WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->execute([
            ':name' => $_POST['name'],
            ':tour_type' => $_POST['tour_type'],
            ':duration' => $_POST['duration'],
            ':price_min' => $_POST['price_min'],
            ':price_max' => $_POST['price_max'],
            ':short_description' => $_POST['short_description'],
            ':featured_image' => $_POST['featured_image'],
            ':id' => $_POST['id']
        ]);
        header("Location: tours.php");
        exit();
    }
}

$query = "SELECT * FROM tours ORDER BY id DESC";
$stmt = $db->prepare($query);
$stmt->execute();
$tours = $stmt->fetchAll(PDO::FETCH_ASSOC);

$editTour = null;
if(isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $query = "SELECT * FROM tours WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $_GET['edit']);
    $stmt->execute();
    $editTour = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Tours</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        <?php include 'includes/sidebar.php'; ?>
        
        <div class="flex-1 ml-64 overflow-y-auto">
            <div class="p-6">
                <h1 class="text-2xl font-bold text-gray-800 mb-6">Manage Tours</h1>
                
                <div class="bg-white rounded-lg shadow p-6 mb-8">
                    <h2 class="text-xl font-bold mb-4"><?php echo $editTour ? 'Edit Tour' : 'Add New Tour'; ?></h2>
                    <form method="POST">
                        <input type="hidden" name="action" value="<?php echo $editTour ? 'update' : 'add'; ?>">
                        <?php if($editTour): ?>
                            <input type="hidden" name="id" value="<?php echo $editTour['id']; ?>">
                        <?php endif; ?>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="col-span-2">
                                <label class="block text-sm font-medium mb-1">Tour Name *</label>
                                <input type="text" name="name" required value="<?php echo $editTour ? htmlspecialchars($editTour['name']) : ''; ?>" class="w-full border rounded px-3 py-2">
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Tour Type</label>
                                <input type="text" name="tour_type" value="<?php echo $editTour ? htmlspecialchars($editTour['tour_type']) : ''; ?>" class="w-full border rounded px-3 py-2" placeholder="Cultural, Sightseeing, Wildlife">
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Duration</label>
                                <input type="text" name="duration" value="<?php echo $editTour ? htmlspecialchars($editTour['duration']) : ''; ?>" class="w-full border rounded px-3 py-2">
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Min Price ($)</label>
                                <input type="number" name="price_min" value="<?php echo $editTour ? $editTour['price_min'] : ''; ?>" class="w-full border rounded px-3 py-2">
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Max Price ($)</label>
                                <input type="number" name="price_max" value="<?php echo $editTour ? $editTour['price_max'] : ''; ?>" class="w-full border rounded px-3 py-2">
                            </div>
                            <div class="col-span-2">
                                <label class="block text-sm font-medium mb-1">Short Description</label>
                                <textarea name="short_description" rows="3" class="w-full border rounded px-3 py-2"><?php echo $editTour ? htmlspecialchars($editTour['short_description']) : ''; ?></textarea>
                            </div>
                            <div class="col-span-2">
                                <label class="block text-sm font-medium mb-1">Featured Image URL</label>
                                <input type="url" name="featured_image" value="<?php echo $editTour ? htmlspecialchars($editTour['featured_image']) : ''; ?>" class="w-full border rounded px-3 py-2">
                            </div>
                        </div>
                        <div class="mt-4 flex gap-2">
                            <button type="submit" class="bg-amber-600 text-white px-4 py-2 rounded hover:bg-amber-700"><?php echo $editTour ? 'Update Tour' : 'Add Tour'; ?></button>
                            <?php if($editTour): ?>
                                <a href="tours.php" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Cancel</a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
                
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr><th class="px-6 py-3 text-left text-xs font-medium text-gray-500">ID</th><th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Image</th><th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Name</th><th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Duration</th><th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Price</th><th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Actions</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach($tours as $tour): ?>
                            <tr class="border-b"><td class="px-6 py-4"><?php echo $tour['id']; ?></td><td class="px-6 py-4"><?php if($tour['featured_image']): ?><img src="<?php echo $tour['featured_image']; ?>" class="w-12 h-12 object-cover rounded"><?php else: ?>No img<?php endif; ?></td><td class="px-6 py-4"><?php echo htmlspecialchars($tour['name']); ?></td><td class="px-6 py-4"><?php echo $tour['duration']; ?><td><td class="px-6 py-4">$<?php echo $tour['price_min']; ?> - $<?php echo $tour['price_max']; ?></td><td class="px-6 py-4"><a href="?edit=<?php echo $tour['id']; ?>" class="text-blue-600 mr-3">Edit</a><form method="POST" class="inline" onsubmit="return confirm('Delete?')"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?php echo $tour['id']; ?>"><button type="submit" class="text-red-600">Delete</button></form></tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>