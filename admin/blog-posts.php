<?php
// admin/blog-posts.php - Manage Blog Posts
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
        $slug = strtolower(str_replace(' ', '-', $_POST['title']));
        $query = "INSERT INTO blog_posts (title, slug, category, excerpt, content, featured_image, author, read_time, status, published_date) 
                  VALUES (:title, :slug, :category, :excerpt, :content, :image, :author, :read_time, 'published', NOW())";
        $stmt = $db->prepare($query);
        $stmt->execute([
            ':title' => $_POST['title'],
            ':slug' => $slug,
            ':category' => $_POST['category'],
            ':excerpt' => $_POST['excerpt'],
            ':content' => $_POST['content'],
            ':image' => $_POST['featured_image'],
            ':author' => 'Admin',
            ':read_time' => $_POST['read_time']
        ]);
        $success = "Blog post added successfully!";
    }
    
    if($_POST['action'] == 'delete') {
        $query = "DELETE FROM blog_posts WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $_POST['id']);
        $stmt->execute();
        $success = "Blog post deleted!";
        header("Location: blog-posts.php");
        exit();
    }
}

// Fetch all posts
$query = "SELECT * FROM blog_posts ORDER BY id DESC";
$stmt = $db->prepare($query);
$stmt->execute();
$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Blog Posts</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        <?php include 'includes/sidebar.php'; ?>
        
        <div class="flex-1 ml-64 overflow-y-auto">
            <div class="p-6">
                <h1 class="text-2xl font-bold text-gray-800 mb-6">Manage Blog Posts</h1>
                
                <?php if(isset($success)): ?>
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4"><?php echo $success; ?></div>
                <?php endif; ?>
                
                <!-- Add Post Form -->
                <div class="bg-white rounded-lg shadow p-6 mb-8">
                    <h2 class="text-xl font-bold mb-4">Add New Post</h2>
                    <form method="POST">
                        <input type="hidden" name="action" value="add">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="col-span-2">
                                <label class="block text-sm font-medium mb-1">Title *</label>
                                <input type="text" name="title" required class="w-full border rounded px-3 py-2">
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Category</label>
                                <input type="text" name="category" class="w-full border rounded px-3 py-2" placeholder="Trekking Tips, Culture, News">
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Read Time</label>
                                <input type="text" name="read_time" class="w-full border rounded px-3 py-2" placeholder="5 min read">
                            </div>
                            <div class="col-span-2">
                                <label class="block text-sm font-medium mb-1">Excerpt (Short Description)</label>
                                <textarea name="excerpt" rows="2" class="w-full border rounded px-3 py-2"></textarea>
                            </div>
                            <div class="col-span-2">
                                <label class="block text-sm font-medium mb-1">Full Content (HTML allowed)</label>
                                <textarea name="content" rows="8" class="w-full border rounded px-3 py-2"></textarea>
                            </div>
                            <div class="col-span-2">
                                <label class="block text-sm font-medium mb-1">Featured Image URL</label>
                                <input type="url" name="featured_image" class="w-full border rounded px-3 py-2" placeholder="https://images.unsplash.com/...">
                            </div>
                        </div>
                        <button type="submit" class="mt-4 bg-amber-600 text-white px-4 py-2 rounded hover:bg-amber-700">Publish Post</button>
                    </form>
                </div>
                
                <!-- Posts List -->
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr><th class="px-4 py-3 text-left text-xs font-medium text-gray-500">ID</th><th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Title</th><th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Category</th><th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Date</th><th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Views</th><th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Actions</th></tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php foreach($posts as $post): ?>
                            <tr>
                                <td class="px-4 py-3 text-sm"><?php echo $post['id']; ?></td>
                                <td class="px-4 py-3 font-medium"><?php echo htmlspecialchars($post['title']); ?></td>
                                <td class="px-4 py-3 text-sm"><?php echo htmlspecialchars($post['category']); ?></td>
                                <td class="px-4 py-3 text-sm"><?php echo date('M d, Y', strtotime($post['published_date'])); ?></td>
                                <td class="px-4 py-3 text-sm"><?php echo number_format($post['views']); ?></td>
                                <td class="px-4 py-3">
                                    <a href="../blog-detail.php?id=<?php echo $post['id']; ?>" target="_blank" class="text-blue-600 hover:text-blue-800 mr-3">View</a>
                                    <form method="POST" class="inline" onsubmit="return confirm('Delete this post?')">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?php echo $post['id']; ?>">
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