<?php
// admin/testimonials.php - Complete Working Testimonials Management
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
        $query = "INSERT INTO testimonials (name, location, rating, content, image, status, display_order, created_at) 
                  VALUES (:name, :location, :rating, :content, :image, 'approved', :display_order, NOW())";
        $stmt = $db->prepare($query);
        $stmt->execute([
            ':name' => $_POST['name'],
            ':location' => $_POST['location'],
            ':rating' => $_POST['rating'],
            ':content' => $_POST['content'],
            ':image' => $_POST['image'],
            ':display_order' => $_POST['display_order']
        ]);
        header("Location: testimonials.php");
        exit();
    }
    
    // Handle Delete
    if($_POST['action'] == 'delete') {
        $query = "DELETE FROM testimonials WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $_POST['id']);
        $stmt->execute();
        header("Location: testimonials.php");
        exit();
    }
    
    // Handle Update
    if($_POST['action'] == 'update') {
        $query = "UPDATE testimonials SET 
                  name = :name,
                  location = :location,
                  rating = :rating,
                  content = :content,
                  image = :image,
                  display_order = :display_order
                  WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->execute([
            ':name' => $_POST['name'],
            ':location' => $_POST['location'],
            ':rating' => $_POST['rating'],
            ':content' => $_POST['content'],
            ':image' => $_POST['image'],
            ':display_order' => $_POST['display_order'],
            ':id' => $_POST['id']
        ]);
        header("Location: testimonials.php");
        exit();
    }
    
    // Handle Status Update (approve/reject)
    if($_POST['action'] == 'update_status') {
        $query = "UPDATE testimonials SET status = :status WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->execute([
            ':status' => $_POST['status'],
            ':id' => $_POST['id']
        ]);
        header("Location: testimonials.php");
        exit();
    }
}

// Fetch all testimonials
$query = "SELECT * FROM testimonials ORDER BY display_order ASC, id DESC";
$stmt = $db->prepare($query);
$stmt->execute();
$testimonials = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get testimonial for editing
$editTestimonial = null;
if(isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $query = "SELECT * FROM testimonials WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $_GET['edit']);
    $stmt->execute();
    $editTestimonial = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Testimonials</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        <?php include 'includes/sidebar.php'; ?>
        
        <div class="flex-1 ml-64 overflow-y-auto">
            <div class="p-6">
                <h1 class="text-2xl font-bold text-gray-800 mb-6">Manage Testimonials</h1>
                
                <!-- Add/Edit Form -->
                <div class="bg-white rounded-lg shadow p-6 mb-8">
                    <h2 class="text-xl font-bold mb-4"><?php echo $editTestimonial ? 'Edit Testimonial' : 'Add New Testimonial'; ?></h2>
                    <form method="POST">
                        <input type="hidden" name="action" value="<?php echo $editTestimonial ? 'update' : 'add'; ?>">
                        <?php if($editTestimonial): ?>
                            <input type="hidden" name="id" value="<?php echo $editTestimonial['id']; ?>">
                        <?php endif; ?>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium mb-1">Customer Name *</label>
                                <input type="text" name="name" required value="<?php echo $editTestimonial ? htmlspecialchars($editTestimonial['name']) : ''; ?>" class="w-full border rounded px-3 py-2">
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Location</label>
                                <input type="text" name="location" value="<?php echo $editTestimonial ? htmlspecialchars($editTestimonial['location']) : ''; ?>" class="w-full border rounded px-3 py-2" placeholder="e.g., United Kingdom, Singapore">
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Rating (1-5)</label>
                                <select name="rating" class="w-full border rounded px-3 py-2">
                                    <option value="5" <?php echo ($editTestimonial && $editTestimonial['rating'] == 5) ? 'selected' : ''; ?>>5 Stars - Excellent</option>
                                    <option value="4" <?php echo ($editTestimonial && $editTestimonial['rating'] == 4) ? 'selected' : ''; ?>>4 Stars - Very Good</option>
                                    <option value="3" <?php echo ($editTestimonial && $editTestimonial['rating'] == 3) ? 'selected' : ''; ?>>3 Stars - Good</option>
                                    <option value="2" <?php echo ($editTestimonial && $editTestimonial['rating'] == 2) ? 'selected' : ''; ?>>2 Stars - Fair</option>
                                    <option value="1" <?php echo ($editTestimonial && $editTestimonial['rating'] == 1) ? 'selected' : ''; ?>>1 Star - Poor</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Display Order</label>
                                <input type="number" name="display_order" value="<?php echo $editTestimonial ? $editTestimonial['display_order'] : '0'; ?>" class="w-full border rounded px-3 py-2">
                            </div>
                            <div class="col-span-2">
                                <label class="block text-sm font-medium mb-1">Customer Image URL</label>
                                <input type="url" name="image" value="<?php echo $editTestimonial ? htmlspecialchars($editTestimonial['image']) : ''; ?>" class="w-full border rounded px-3 py-2" placeholder="https://randomuser.me/api/portraits/women/68.jpg">
                            </div>
                            <div class="col-span-2">
                                <label class="block text-sm font-medium mb-1">Testimonial Content *</label>
                                <textarea name="content" rows="4" required class="w-full border rounded px-3 py-2"><?php echo $editTestimonial ? htmlspecialchars($editTestimonial['content']) : ''; ?></textarea>
                            </div>
                        </div>
                        <div class="mt-4 flex gap-2">
                            <button type="submit" class="bg-amber-600 text-white px-4 py-2 rounded hover:bg-amber-700">
                                <?php echo $editTestimonial ? 'Update Testimonial' : 'Add Testimonial'; ?>
                            </button>
                            <?php if($editTestimonial): ?>
                                <a href="testimonials.php" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Cancel</a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
                
                <!-- Testimonials List -->
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Image</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Location</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Rating</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Content</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php foreach($testimonials as $testimonial): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm"><?php echo $testimonial['id']; ?></td>
                                <td class="px-6 py-4">
                                    <?php if($testimonial['image']): ?>
                                        <img src="<?php echo $testimonial['image']; ?>" class="w-10 h-10 rounded-full object-cover">
                                    <?php else: ?>
                                        <div class="w-10 h-10 bg-gray-200 rounded-full flex items-center justify-center text-gray-500 text-xs">No img</div>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 font-medium"><?php echo htmlspecialchars($testimonial['name']); ?></td>
                                <td class="px-6 py-4 text-sm"><?php echo htmlspecialchars($testimonial['location']); ?></td>
                                <td class="px-6 py-4">
                                    <div class="flex text-yellow-400 text-sm">
                                        <?php for($i = 1; $i <= 5; $i++): ?>
                                            <?php if($i <= $testimonial['rating']): ?>
                                                <i class="fas fa-star"></i>
                                            <?php else: ?>
                                                <i class="far fa-star"></i>
                                            <?php endif; ?>
                                        <?php endfor; ?>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm max-w-xs">
                                    <?php echo htmlspecialchars(substr($testimonial['content'], 0, 80)); ?>...
                                </td>
                                <td class="px-6 py-4">
                                    <form method="POST" class="inline">
                                        <input type="hidden" name="action" value="update_status">
                                        <input type="hidden" name="id" value="<?php echo $testimonial['id']; ?>">
                                        <select name="status" onchange="this.form.submit()" class="text-xs border rounded px-2 py-1 <?php echo $testimonial['status'] == 'approved' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800'; ?>">
                                            <option value="approved" <?php echo $testimonial['status'] == 'approved' ? 'selected' : ''; ?>>Approved</option>
                                            <option value="pending" <?php echo $testimonial['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                            <option value="rejected" <?php echo $testimonial['status'] == 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                                        </select>
                                    </form>
                                </td>
                                <td class="px-6 py-4">
                                    <a href="?edit=<?php echo $testimonial['id']; ?>" class="text-blue-600 hover:text-blue-800 mr-3">Edit</a>
                                    <form method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this testimonial?')">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?php echo $testimonial['id']; ?>">
                                        <button type="submit" class="text-red-600 hover:text-red-800">Delete</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <!-- Sample Testimonials Data (if empty) -->
                <?php if(count($testimonials) == 0): ?>
                <div class="mt-4 p-4 bg-blue-50 rounded-lg">
                    <p class="text-sm text-blue-700">No testimonials yet. Add your first testimonial using the form above.</p>
                    <p class="text-xs text-blue-600 mt-1">Sample testimonial data will be added automatically when you submit the form.</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>