<?php
// admin/gallery.php - Complete Working Gallery Management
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
        $query = "INSERT INTO galleries (title, category, description, location, image_url, featured, status, sort_order, created_at) 
                  VALUES (:title, :category, :description, :location, :image_url, :featured, 'active', :sort_order, NOW())";
        $stmt = $db->prepare($query);
        $stmt->execute([
            ':title' => $_POST['title'],
            ':category' => $_POST['category'],
            ':description' => $_POST['description'],
            ':location' => $_POST['location'],
            ':image_url' => $_POST['image_url'],
            ':featured' => isset($_POST['featured']) ? 1 : 0,
            ':sort_order' => $_POST['sort_order']
        ]);
        header("Location: gallery.php");
        exit();
    }
    
    if($_POST['action'] == 'delete') {
        $query = "DELETE FROM galleries WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $_POST['id']);
        $stmt->execute();
        header("Location: gallery.php");
        exit();
    }
    
    if($_POST['action'] == 'update') {
        $query = "UPDATE galleries SET 
                  title = :title,
                  category = :category,
                  description = :description,
                  location = :location,
                  image_url = :image_url,
                  featured = :featured,
                  sort_order = :sort_order
                  WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->execute([
            ':title' => $_POST['title'],
            ':category' => $_POST['category'],
            ':description' => $_POST['description'],
            ':location' => $_POST['location'],
            ':image_url' => $_POST['image_url'],
            ':featured' => isset($_POST['featured']) ? 1 : 0,
            ':sort_order' => $_POST['sort_order'],
            ':id' => $_POST['id']
        ]);
        header("Location: gallery.php");
        exit();
    }
}

$query = "SELECT * FROM galleries ORDER BY sort_order ASC, id DESC";
$stmt = $db->prepare($query);
$stmt->execute();
$images = $stmt->fetchAll(PDO::FETCH_ASSOC);

$editImage = null;
if(isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $query = "SELECT * FROM galleries WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $_GET['edit']);
    $stmt->execute();
    $editImage = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Gallery</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        <?php include 'includes/sidebar.php'; ?>
        
        <div class="flex-1 ml-64 overflow-y-auto">
            <div class="p-6">
                <h1 class="text-2xl font-bold text-gray-800 mb-6">Manage Gallery</h1>
                
                <div class="bg-white rounded-lg shadow p-6 mb-8">
                    <h2 class="text-xl font-bold mb-4"><?php echo $editImage ? 'Edit Image' : 'Add New Image'; ?></h2>
                    <form method="POST">
                        <input type="hidden" name="action" value="<?php echo $editImage ? 'update' : 'add'; ?>">
                        <?php if($editImage): ?>
                            <input type="hidden" name="id" value="<?php echo $editImage['id']; ?>">
                        <?php endif; ?>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="col-span-2">
                                <label class="block text-sm font-medium mb-1">Title</label>
                                <input type="text" name="title" value="<?php echo $editImage ? htmlspecialchars($editImage['title']) : ''; ?>" class="w-full border rounded px-3 py-2">
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Category</label>
                                <select name="category" class="w-full border rounded px-3 py-2">
                                    <option value="everest" <?php echo ($editImage && $editImage['category'] == 'everest') ? 'selected' : ''; ?>>Everest Region</option>
                                    <option value="annapurna" <?php echo ($editImage && $editImage['category'] == 'annapurna') ? 'selected' : ''; ?>>Annapurna Region</option>
                                    <option value="trekking" <?php echo ($editImage && $editImage['category'] == 'trekking') ? 'selected' : ''; ?>>Trekking</option>
                                    <option value="culture" <?php echo ($editImage && $editImage['category'] == 'culture') ? 'selected' : ''; ?>>Culture</option>
                                    <option value="wildlife" <?php echo ($editImage && $editImage['category'] == 'wildlife') ? 'selected' : ''; ?>>Wildlife</option>
                                    <option value="adventure" <?php echo ($editImage && $editImage['category'] == 'adventure') ? 'selected' : ''; ?>>Adventure</option>
                                    <option value="landscape" <?php echo ($editImage && $editImage['category'] == 'landscape') ? 'selected' : ''; ?>>Landscape</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Location</label>
                                <input type="text" name="location" value="<?php echo $editImage ? htmlspecialchars($editImage['location']) : ''; ?>" class="w-full border rounded px-3 py-2">
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Sort Order</label>
                                <input type="number" name="sort_order" value="<?php echo $editImage ? $editImage['sort_order'] : '0'; ?>" class="w-full border rounded px-3 py-2">
                            </div>
                            <div class="col-span-2">
                                <label class="block text-sm font-medium mb-1">Description</label>
                                <textarea name="description" rows="2" class="w-full border rounded px-3 py-2"><?php echo $editImage ? htmlspecialchars($editImage['description']) : ''; ?></textarea>
                            </div>
                            <div class="col-span-2">
                                <label class="block text-sm font-medium mb-1">Image URL *</label>
                                <input type="url" name="image_url" required value="<?php echo $editImage ? htmlspecialchars($editImage['image_url']) : ''; ?>" class="w-full border rounded px-3 py-2" placeholder="https://images.unsplash.com/...">
                            </div>
                            <div class="col-span-2">
                                <label class="inline-flex items-center">
                                    <input type="checkbox" name="featured" value="1" <?php echo ($editImage && $editImage['featured']) ? 'checked' : ''; ?> class="mr-2">
                                    <span class="text-sm">Feature this image (show on homepage)</span>
                                </label>
                            </div>
                        </div>
                        <div class="mt-4 flex gap-2">
                            <button type="submit" class="bg-amber-600 text-white px-4 py-2 rounded hover:bg-amber-700"><?php echo $editImage ? 'Update Image' : 'Add Image'; ?></button>
                            <?php if($editImage): ?>
                                <a href="gallery.php" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Cancel</a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
                
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                    <?php foreach($images as $img): ?>
                    <div class="bg-white rounded-lg shadow overflow-hidden">
                        <img src="<?php echo $img['image_url']; ?>" class="w-full h-40 object-cover" alt="<?php echo $img['title']; ?>">
                        <div class="p-3">
                            <p class="font-medium text-sm truncate"><?php echo htmlspecialchars($img['title'] ?: 'Untitled'); ?></p>
                            <p class="text-xs text-gray-500"><?php echo ucfirst($img['category']); ?></p>
                            <div class="flex justify-between mt-2">
                                <a href="?edit=<?php echo $img['id']; ?>" class="text-blue-600 text-sm hover:text-blue-800">Edit</a>
                                <form method="POST" class="inline" onsubmit="return confirm('Delete this image?')">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?php echo $img['id']; ?>">
                                    <button type="submit" class="text-red-600 text-sm hover:text-red-800">Delete</button>
                                </form>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>