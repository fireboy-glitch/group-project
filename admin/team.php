<?php
// admin/team.php - Manage Team Members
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
        $query = "INSERT INTO team_members (name, position, bio, expertise, experience_years, image, email, phone, display_order, status) 
                  VALUES (:name, :position, :bio, :expertise, :experience_years, :image, :email, :phone, :display_order, 'active')";
        $stmt = $db->prepare($query);
        $stmt->execute([
            ':name' => $_POST['name'],
            ':position' => $_POST['position'],
            ':bio' => $_POST['bio'],
            ':expertise' => $_POST['expertise'],
            ':experience_years' => $_POST['experience_years'],
            ':image' => $_POST['image'],
            ':email' => $_POST['email'],
            ':phone' => $_POST['phone'],
            ':display_order' => $_POST['display_order']
        ]);
        header("Location: team.php");
        exit();
    }
    
    if($_POST['action'] == 'delete') {
        $query = "DELETE FROM team_members WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $_POST['id']);
        $stmt->execute();
        header("Location: team.php");
        exit();
    }
    
    if($_POST['action'] == 'update') {
        $query = "UPDATE team_members SET name = :name, position = :position, bio = :bio, 
                  expertise = :expertise, experience_years = :experience_years, image = :image, 
                  email = :email, phone = :phone, display_order = :display_order WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->execute([
            ':name' => $_POST['name'],
            ':position' => $_POST['position'],
            ':bio' => $_POST['bio'],
            ':expertise' => $_POST['expertise'],
            ':experience_years' => $_POST['experience_years'],
            ':image' => $_POST['image'],
            ':email' => $_POST['email'],
            ':phone' => $_POST['phone'],
            ':display_order' => $_POST['display_order'],
            ':id' => $_POST['id']
        ]);
        header("Location: team.php");
        exit();
    }
}

$query = "SELECT * FROM team_members ORDER BY display_order ASC";
$stmt = $db->prepare($query);
$stmt->execute();
$team = $stmt->fetchAll(PDO::FETCH_ASSOC);

$editMember = null;
if(isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $query = "SELECT * FROM team_members WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $_GET['edit']);
    $stmt->execute();
    $editMember = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Team Members</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        <?php include 'includes/sidebar.php'; ?>
        
        <div class="flex-1 ml-64 overflow-y-auto">
            <div class="p-6">
                <h1 class="text-2xl font-bold text-gray-800 mb-6">Manage Team Members</h1>
                
                <div class="bg-white rounded-lg shadow p-6 mb-8">
                    <h2 class="text-xl font-bold mb-4"><?php echo $editMember ? 'Edit Team Member' : 'Add New Team Member'; ?></h2>
                    <form method="POST">
                        <input type="hidden" name="action" value="<?php echo $editMember ? 'update' : 'add'; ?>">
                        <?php if($editMember): ?>
                            <input type="hidden" name="id" value="<?php echo $editMember['id']; ?>">
                        <?php endif; ?>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium mb-1">Name *</label>
                                <input type="text" name="name" required value="<?php echo $editMember ? htmlspecialchars($editMember['name']) : ''; ?>" class="w-full border rounded px-3 py-2">
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Position</label>
                                <input type="text" name="position" value="<?php echo $editMember ? htmlspecialchars($editMember['position']) : ''; ?>" class="w-full border rounded px-3 py-2">
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Email</label>
                                <input type="email" name="email" value="<?php echo $editMember ? htmlspecialchars($editMember['email']) : ''; ?>" class="w-full border rounded px-3 py-2">
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Phone</label>
                                <input type="text" name="phone" value="<?php echo $editMember ? htmlspecialchars($editMember['phone']) : ''; ?>" class="w-full border rounded px-3 py-2">
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Experience (years)</label>
                                <input type="number" name="experience_years" value="<?php echo $editMember ? $editMember['experience_years'] : ''; ?>" class="w-full border rounded px-3 py-2">
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Display Order</label>
                                <input type="number" name="display_order" value="<?php echo $editMember ? $editMember['display_order'] : '0'; ?>" class="w-full border rounded px-3 py-2">
                            </div>
                            <div class="col-span-2">
                                <label class="block text-sm font-medium mb-1">Expertise (comma separated)</label>
                                <input type="text" name="expertise" value="<?php echo $editMember ? htmlspecialchars($editMember['expertise']) : ''; ?>" class="w-full border rounded px-3 py-2" placeholder="Everest Base Camp, Peak Climbing, High Altitude">
                            </div>
                            <div class="col-span-2">
                                <label class="block text-sm font-medium mb-1">Bio</label>
                                <textarea name="bio" rows="4" class="w-full border rounded px-3 py-2"><?php echo $editMember ? htmlspecialchars($editMember['bio']) : ''; ?></textarea>
                            </div>
                            <div class="col-span-2">
                                <label class="block text-sm font-medium mb-1">Image URL</label>
                                <input type="url" name="image" value="<?php echo $editMember ? htmlspecialchars($editMember['image']) : ''; ?>" class="w-full border rounded px-3 py-2" placeholder="https://images.unsplash.com/...">
                            </div>
                        </div>
                        <div class="mt-4 flex gap-2">
                            <button type="submit" class="bg-amber-600 text-white px-4 py-2 rounded hover:bg-amber-700"><?php echo $editMember ? 'Update Member' : 'Add Member'; ?></button>
                            <?php if($editMember): ?>
                                <a href="team.php" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Cancel</a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
                
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr><th class="px-6 py-3 text-left text-xs font-medium text-gray-500">ID</th><th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Image</th><th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Name</th><th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Position</th><th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Experience</th><th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Actions</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach($team as $member): ?>
                            <tr class="border-b"><td class="px-6 py-4"><?php echo $member['id']; ?></td><td class="px-6 py-4"><?php if($member['image']): ?><img src="<?php echo $member['image']; ?>" class="w-12 h-12 object-cover rounded-full"><?php else: ?>No img<?php endif; ?></td><td class="px-6 py-4 font-medium"><?php echo htmlspecialchars($member['name']); ?></td><td class="px-6 py-4"><?php echo htmlspecialchars($member['position']); ?></td><td class="px-6 py-4"><?php echo $member['experience_years']; ?>+ years</td><td class="px-6 py-4"><a href="?edit=<?php echo $member['id']; ?>" class="text-blue-600 mr-3">Edit</a><form method="POST" class="inline" onsubmit="return confirm('Delete?')"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?php echo $member['id']; ?>"><button type="submit" class="text-red-600">Delete</button></form></td>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>