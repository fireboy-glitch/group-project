<?php
// admin/contacts.php - Complete Contact Inquiries Management
session_start();
if(!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

require_once '../config/database.php';
$database = new Database();
$db = $database->getConnection();

// Handle status update
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $id = $_POST['id'];
    $status = $_POST['status'];
    
    $query = "UPDATE contacts SET status = :status WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':status', $status);
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    
    header("Location: contacts.php");
    exit();
}

// Handle reply
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['reply_action'])) {
    $id = $_POST['contact_id'];
    $reply_message = $_POST['reply_message'];
    
    $query = "UPDATE contacts SET status = 'replied', reply_message = :reply_message, replied_at = NOW() WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':reply_message', $reply_message);
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    
    // Get customer email
    $getContact = "SELECT email, name FROM contacts WHERE id = :id";
    $getStmt = $db->prepare($getContact);
    $getStmt->bindParam(':id', $id);
    $getStmt->execute();
    $contact = $getStmt->fetch(PDO::FETCH_ASSOC);
    
    // Send email reply
    $to = $contact['email'];
    $subject = "Reply from Access the Himalayas";
    $headers = "From: Access the Himalayas <accessthehimalayas@gmail.com>\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    
    $emailBody = "
    <html>
    <body style='font-family: Arial, sans-serif;'>
        <h2 style='color: #d97706;'>Reply from Access the Himalayas</h2>
        <p>Dear " . htmlspecialchars($contact['name']) . ",</p>
        <p>Thank you for contacting us. Here is our response to your inquiry:</p>
        <div style='background: #f3f4f6; padding: 15px; border-radius: 8px; margin: 15px 0;'>
            " . nl2br(htmlspecialchars($reply_message)) . "
        </div>
        <p>If you have any further questions, please don't hesitate to contact us again.</p>
        <p>Best regards,<br>Access the Himalayas Team</p>
    </body>
    </html>
    ";
    
    mail($to, $subject, $emailBody, $headers);
    
    header("Location: contacts.php");
    exit();
}

// Fetch all contacts
$query = "SELECT * FROM contacts ORDER BY created_at DESC";
$stmt = $db->prepare($query);
$stmt->execute();
$contacts = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Count statistics
$totalContacts = count($contacts);
$unreadCount = 0;
$readCount = 0;
$repliedCount = 0;

foreach($contacts as $c) {
    if($c['status'] == 'unread') $unreadCount++;
    if($c['status'] == 'read') $readCount++;
    if($c['status'] == 'replied') $repliedCount++;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Inquiries | Access the Himalayas Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        <?php include 'includes/sidebar.php'; ?>
        
        <div class="flex-1 ml-64 overflow-y-auto">
            <div class="p-6">
                <div class="mb-6">
                    <h1 class="text-2xl font-bold text-gray-800">Contact Inquiries</h1>
                    <p class="text-gray-500">Manage customer messages and inquiries</p>
                </div>
                
                <!-- Statistics Cards -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                    <div class="bg-white rounded-lg shadow p-4">
                        <div class="text-2xl font-bold text-blue-600"><?php echo $totalContacts; ?></div>
                        <div class="text-sm text-gray-500">Total Messages</div>
                    </div>
                    <div class="bg-white rounded-lg shadow p-4">
                        <div class="text-2xl font-bold text-red-600"><?php echo $unreadCount; ?></div>
                        <div class="text-sm text-gray-500">Unread</div>
                    </div>
                    <div class="bg-white rounded-lg shadow p-4">
                        <div class="text-2xl font-bold text-yellow-600"><?php echo $readCount; ?></div>
                        <div class="text-sm text-gray-500">Read</div>
                    </div>
                    <div class="bg-white rounded-lg shadow p-4">
                        <div class="text-2xl font-bold text-green-600"><?php echo $repliedCount; ?></div>
                        <div class="text-sm text-gray-500">Replied</div>
                    </div>
                </div>
                
                <!-- Contacts Table -->
                <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Phone</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Subject</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <?php foreach($contacts as $contact): ?>
                                <tr class="hover:bg-gray-50 <?php echo $contact['status'] == 'unread' ? 'bg-yellow-50' : ''; ?>">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">#<?php echo $contact['id']; ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap font-medium"><?php echo htmlspecialchars($contact['name']); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm"><?php echo htmlspecialchars($contact['email']); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm"><?php echo htmlspecialchars($contact['phone'] ?: 'N/A'); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm"><?php echo htmlspecialchars($contact['subject']); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <form method="POST" class="inline">
                                            <input type="hidden" name="action" value="update_status">
                                            <input type="hidden" name="id" value="<?php echo $contact['id']; ?>">
                                            <select name="status" onchange="this.form.submit()" class="text-xs border rounded px-2 py-1 <?php echo $contact['status'] == 'unread' ? 'bg-yellow-100 text-yellow-800' : ($contact['status'] == 'read' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800'); ?>">
                                                <option value="unread" <?php echo $contact['status'] == 'unread' ? 'selected' : ''; ?>>Unread</option>
                                                <option value="read" <?php echo $contact['status'] == 'read' ? 'selected' : ''; ?>>Read</option>
                                                <option value="replied" <?php echo $contact['status'] == 'replied' ? 'selected' : ''; ?>>Replied</option>
                                            </select>
                                        </form>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm"><?php echo date('M d, Y H:i', strtotime($contact['created_at'])); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        <button onclick="viewMessage(<?php echo $contact['id']; ?>)" class="text-blue-600 hover:text-blue-800 mr-2">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button onclick="replyMessage(<?php echo $contact['id']; ?>, '<?php echo htmlspecialchars($contact['email']); ?>', '<?php echo htmlspecialchars($contact['name']); ?>')" class="text-green-600 hover:text-green-800">
                                            <i class="fas fa-reply"></i>
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                <?php if(count($contacts) == 0): ?>
                                <tr>
                                    <td colspan="8" class="px-6 py-8 text-center text-gray-500">No inquiries yet.</td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- View Message Modal -->
    <div id="viewModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-xl max-w-2xl w-full max-h-[80vh] overflow-y-auto">
            <div class="sticky top-0 bg-white p-4 border-b flex justify-between items-center">
                <h3 class="text-xl font-bold">Message Details</h3>
                <button onclick="closeViewModal()" class="text-gray-500 hover:text-gray-700"><i class="fas fa-times"></i></button>
            </div>
            <div id="messageDetails" class="p-6"></div>
            <div class="border-t p-4 flex justify-end">
                <button onclick="closeViewModal()" class="bg-amber-600 text-white px-4 py-2 rounded-lg hover:bg-amber-700">Close</button>
            </div>
        </div>
    </div>
    
    <!-- Reply Modal -->
    <div id="replyModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-xl max-w-2xl w-full">
            <div class="sticky top-0 bg-white p-4 border-b flex justify-between items-center">
                <h3 class="text-xl font-bold">Reply to Customer</h3>
                <button onclick="closeReplyModal()" class="text-gray-500 hover:text-gray-700"><i class="fas fa-times"></i></button>
            </div>
            <form method="POST" class="p-6">
                <input type="hidden" name="reply_action" value="send_reply">
                <input type="hidden" name="contact_id" id="replyContactId">
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">Customer Email</label>
                    <input type="email" id="replyEmail" class="w-full border rounded px-3 py-2 bg-gray-50" readonly>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">Your Reply Message</label>
                    <textarea name="reply_message" id="replyMessage" rows="6" required class="w-full border rounded px-3 py-2" placeholder="Type your reply here..."></textarea>
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="closeReplyModal()" class="px-4 py-2 border rounded hover:bg-gray-100">Cancel</button>
                    <button type="submit" class="bg-amber-600 text-white px-4 py-2 rounded hover:bg-amber-700">Send Reply</button>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        function viewMessage(id) {
            fetch(`api/get-contact.php?id=${id}`)
                .then(response => response.json())
                .then(data => {
                    const statusColors = {
                        unread: 'bg-yellow-100 text-yellow-800',
                        read: 'bg-blue-100 text-blue-800',
                        replied: 'bg-green-100 text-green-800'
                    };
                    document.getElementById('messageDetails').innerHTML = `
                        <div class="space-y-4">
                            <div class="grid grid-cols-2 gap-4">
                                <div><strong>Name:</strong> ${data.name}</div>
                                <div><strong>Email:</strong> ${data.email}</div>
                                <div><strong>Phone:</strong> ${data.phone || 'N/A'}</div>
                                <div><strong>Subject:</strong> ${data.subject}</div>
                                <div><strong>Date:</strong> ${new Date(data.created_at).toLocaleString()}</div>
                                <div><strong>Status:</strong> <span class="px-2 py-1 rounded-full text-xs ${statusColors[data.status]}">${data.status}</span></div>
                            </div>
                            <div class="border-t pt-3">
                                <strong>Message:</strong>
                                <p class="text-gray-700 mt-2 bg-gray-50 p-3 rounded whitespace-pre-wrap">${data.message}</p>
                            </div>
                            ${data.reply_message ? `
                            <div class="border-t pt-3">
                                <strong>Your Reply:</strong>
                                <p class="text-gray-700 mt-2 bg-green-50 p-3 rounded whitespace-pre-wrap">${data.reply_message}</p>
                                <p class="text-xs text-gray-400 mt-1">Replied on: ${new Date(data.replied_at).toLocaleString()}</p>
                            </div>
                            ` : ''}
                        </div>
                    `;
                    document.getElementById('viewModal').classList.add('flex');
                    
                    // Mark as read if unread
                    if(data.status === 'unread') {
                        fetch('api/mark-contact-read.php', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({ id: id })
                        }).then(() => setTimeout(() => location.reload(), 500));
                    }
                });
        }
        
        function replyMessage(id, email, name) {
            document.getElementById('replyContactId').value = id;
            document.getElementById('replyEmail').value = email;
            document.getElementById('replyMessage').value = `Dear ${name},\n\nThank you for contacting Access the Himalayas.\n\n`;
            document.getElementById('replyModal').classList.add('flex');
        }
        
        function closeViewModal() {
            document.getElementById('viewModal').classList.remove('flex');
        }
        
        function closeReplyModal() {
            document.getElementById('replyModal').classList.remove('flex');
        }
    </script>
</body>
</html>