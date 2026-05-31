<?php
// admin/bookings.php - Complete Booking Management with Customer Details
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
    $booking_id = $_POST['booking_id'];
    $status = $_POST['status'];
    $query = "UPDATE bookings SET status = :status WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':status', $status);
    $stmt->bindParam(':id', $booking_id);
    $stmt->execute();
    
    header("Location: bookings.php");
    exit();
}

// Get filter parameters
$where = "WHERE 1=1";
$params = [];

if(isset($_GET['package_type']) && $_GET['package_type'] != '') {
    $where .= " AND package_type = :package_type";
    $params[':package_type'] = $_GET['package_type'];
}
if(isset($_GET['status']) && $_GET['status'] != '') {
    $where .= " AND status = :status";
    $params[':status'] = $_GET['status'];
}
if(isset($_GET['search']) && $_GET['search'] != '') {
    $where .= " AND (customer_name LIKE :search OR customer_email LIKE :search OR booking_number LIKE :search)";
    $params[':search'] = '%' . $_GET['search'] . '%';
}

// Fetch all bookings
$query = "SELECT * FROM bookings $where ORDER BY created_at DESC";
$stmt = $db->prepare($query);
foreach($params as $key => $value) {
    $stmt->bindValue($key, $value);
}
$stmt->execute();
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get statistics
$statsQuery = "SELECT 
    COUNT(*) as total,
    SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
    SUM(CASE WHEN status = 'confirmed' THEN 1 ELSE 0 END) as confirmed,
    SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled,
    SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed,
    SUM(CASE WHEN package_type = 'trekking' THEN 1 ELSE 0 END) as treks,
    SUM(CASE WHEN package_type = 'tour' THEN 1 ELSE 0 END) as tours,
    SUM(CASE WHEN package_type = 'adventure' THEN 1 ELSE 0 END) as adventures,
    SUM(CASE WHEN package_type = 'international' THEN 1 ELSE 0 END) as international
    FROM bookings";
$statsStmt = $db->prepare($statsQuery);
$statsStmt->execute();
$stats = $statsStmt->fetch(PDO::FETCH_ASSOC);

// Get unique package types for filter
$typeQuery = "SELECT DISTINCT package_type FROM bookings";
$typeStmt = $db->prepare($typeQuery);
$typeStmt->execute();
$packageTypes = $typeStmt->fetchAll(PDO::FETCH_COLUMN);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bookings Management | Access the Himalayas Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        <?php include 'includes/sidebar.php'; ?>
        
        <div class="flex-1 ml-64 overflow-y-auto">
            <div class="p-6">
                <div class="mb-6">
                    <h1 class="text-2xl font-bold text-gray-800">Bookings Management</h1>
                    <p class="text-gray-500">View and manage all customer bookings</p>
                </div>
                
                <!-- Statistics Cards -->
                <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-8 gap-3 mb-6">
                    <div class="bg-white rounded-lg shadow p-3 text-center">
                        <div class="text-xl font-bold text-blue-600"><?php echo $stats['total']; ?></div>
                        <div class="text-xs text-gray-500">Total</div>
                    </div>
                    <div class="bg-white rounded-lg shadow p-3 text-center">
                        <div class="text-xl font-bold text-yellow-600"><?php echo $stats['pending']; ?></div>
                        <div class="text-xs text-gray-500">Pending</div>
                    </div>
                    <div class="bg-white rounded-lg shadow p-3 text-center">
                        <div class="text-xl font-bold text-green-600"><?php echo $stats['confirmed']; ?></div>
                        <div class="text-xs text-gray-500">Confirmed</div>
                    </div>
                    <div class="bg-white rounded-lg shadow p-3 text-center">
                        <div class="text-xl font-bold text-red-600"><?php echo $stats['cancelled']; ?></div>
                        <div class="text-xs text-gray-500">Cancelled</div>
                    </div>
                    <div class="bg-white rounded-lg shadow p-3 text-center">
                        <div class="text-xl font-bold text-purple-600"><?php echo $stats['treks']; ?></div>
                        <div class="text-xs text-gray-500">Treks</div>
                    </div>
                    <div class="bg-white rounded-lg shadow p-3 text-center">
                        <div class="text-xl font-bold text-teal-600"><?php echo $stats['tours']; ?></div>
                        <div class="text-xs text-gray-500">Tours</div>
                    </div>
                    <div class="bg-white rounded-lg shadow p-3 text-center">
                        <div class="text-xl font-bold text-orange-600"><?php echo $stats['adventures']; ?></div>
                        <div class="text-xs text-gray-500">Adventures</div>
                    </div>
                    <div class="bg-white rounded-lg shadow p-3 text-center">
                        <div class="text-xl font-bold text-pink-600"><?php echo $stats['international']; ?></div>
                        <div class="text-xs text-gray-500">International</div>
                    </div>
                </div>
                
                <!-- Filters -->
                <div class="bg-white rounded-lg shadow p-4 mb-6">
                    <form method="GET" class="flex flex-wrap gap-3 items-end">
                        <div>
                            <label class="block text-xs text-gray-500 mb-1">Package Type</label>
                            <select name="package_type" class="border rounded px-3 py-2 w-40">
                                <option value="">All Types</option>
                                <option value="trekking" <?php echo isset($_GET['package_type']) && $_GET['package_type'] == 'trekking' ? 'selected' : ''; ?>>Trekking</option>
                                <option value="tour" <?php echo isset($_GET['package_type']) && $_GET['package_type'] == 'tour' ? 'selected' : ''; ?>>Tours</option>
                                <option value="adventure" <?php echo isset($_GET['package_type']) && $_GET['package_type'] == 'adventure' ? 'selected' : ''; ?>>Adventures</option>
                                <option value="international" <?php echo isset($_GET['package_type']) && $_GET['package_type'] == 'international' ? 'selected' : ''; ?>>International</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs text-gray-500 mb-1">Status</label>
                            <select name="status" class="border rounded px-3 py-2 w-32">
                                <option value="">All Status</option>
                                <option value="pending" <?php echo isset($_GET['status']) && $_GET['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                <option value="confirmed" <?php echo isset($_GET['status']) && $_GET['status'] == 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                <option value="cancelled" <?php echo isset($_GET['status']) && $_GET['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                <option value="completed" <?php echo isset($_GET['status']) && $_GET['status'] == 'completed' ? 'selected' : ''; ?>>Completed</option>
                            </select>
                        </div>
                        <div class="flex-1">
                            <label class="block text-xs text-gray-500 mb-1">Search</label>
                            <input type="text" name="search" placeholder="Name, email or booking #" value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>" class="w-full border rounded px-3 py-2">
                        </div>
                        <div>
                            <button type="submit" class="bg-amber-600 text-white px-4 py-2 rounded hover:bg-amber-700">Filter</button>
                        </div>
                        <div>
                            <a href="bookings.php" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Reset</a>
                        </div>
                    </form>
                </div>
                
                <!-- Bookings Table -->
                <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Booking #</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Package</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Customer</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Phone</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Travelers</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Start Date</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <?php foreach($bookings as $booking): ?>
                                <tr class="hover:bg-gray-50 cursor-pointer" onclick="viewBooking(<?php echo $booking['id']; ?>)">
                                    <td class="px-4 py-3 text-sm"><?php echo $booking['id']; ?></td>
                                    <td class="px-4 py-3 font-mono text-sm font-medium"><?php echo $booking['booking_number']; ?></td>
                                    <td class="px-4 py-3">
                                        <div class="font-medium text-amber-700"><?php echo htmlspecialchars(substr($booking['package_name'], 0, 30)); ?></div>
                                        <div class="text-xs text-gray-400 capitalize"><?php echo $booking['package_type']; ?></div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="font-medium"><?php echo htmlspecialchars($booking['customer_name']); ?></div>
                                        <div class="text-xs text-gray-500"><?php echo htmlspecialchars($booking['customer_email']); ?></div>
                                    </td>
                                    <td class="px-4 py-3 text-sm"><?php echo htmlspecialchars($booking['customer_phone'] ?: 'N/A'); ?></td>
                                    <td class="px-4 py-3 text-sm"><?php echo $booking['travelers']; ?></td>
                                    <td class="px-4 py-3 text-sm"><?php echo date('M d, Y', strtotime($booking['start_date'])); ?></td>
                                    <td class="px-4 py-3">
                                        <form method="POST" class="inline" onclick="event.stopPropagation()">
                                            <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">
                                            <select name="status" onchange="this.form.submit()" class="text-xs border rounded px-2 py-1 <?php echo $booking['status'] == 'pending' ? 'bg-yellow-100' : ($booking['status'] == 'confirmed' ? 'bg-green-100' : ($booking['status'] == 'cancelled' ? 'bg-red-100' : 'bg-blue-100')); ?>">
                                                <option value="pending" <?php echo $booking['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                                <option value="confirmed" <?php echo $booking['status'] == 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                                <option value="cancelled" <?php echo $booking['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                                <option value="completed" <?php echo $booking['status'] == 'completed' ? 'selected' : ''; ?>>Completed</option>
                                            </select>
                                            <input type="hidden" name="action" value="update_status">
                                        </form>
                                    </td>
                                    <td class="px-4 py-3">
                                        <button onclick="event.stopPropagation(); viewBooking(<?php echo $booking['id']; ?>)" class="text-blue-600 hover:text-blue-800 mr-2"><i class="fas fa-eye"></i></button>
                                        <a href="mailto:<?php echo $booking['customer_email']; ?>?subject=Booking Inquiry: <?php echo urlencode($booking['package_name']); ?>" onclick="event.stopPropagation()" class="text-green-600 hover:text-green-800"><i class="fas fa-reply"></i></a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                <?php if(count($bookings) == 0): ?>
                                <tr>
                                    <td colspan="9" class="px-4 py-8 text-center text-gray-500">No bookings found.</td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Booking Details Modal -->
    <div id="bookingModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-xl max-w-3xl w-full max-h-[85vh] overflow-y-auto">
            <div class="sticky top-0 bg-white p-4 border-b flex justify-between items-center">
                <h3 class="text-xl font-bold">Booking Details</h3>
                <button onclick="closeModal()" class="text-gray-500 hover:text-gray-700"><i class="fas fa-times"></i></button>
            </div>
            <div id="bookingDetails" class="p-6"></div>
            <div class="border-t p-4 flex justify-end gap-2">
                <button onclick="closeModal()" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">Close</button>
                <button id="replyBookingBtn" class="bg-amber-600 text-white px-4 py-2 rounded-lg hover:bg-amber-700">Reply to Customer</button>
            </div>
        </div>
    </div>
    
    <script>
        let currentBookingEmail = '';
        let currentBookingPackage = '';
        
        function viewBooking(id) {
            fetch(`api/get-booking.php?id=${id}`)
                .then(response => response.json())
                .then(data => {
                    currentBookingEmail = data.customer_email;
                    currentBookingPackage = data.package_name;
                    
                    const statusColors = {
                        pending: 'bg-yellow-100 text-yellow-800',
                        confirmed: 'bg-green-100 text-green-800',
                        cancelled: 'bg-red-100 text-red-800',
                        completed: 'bg-blue-100 text-blue-800'
                    };
                    
                    document.getElementById('bookingDetails').innerHTML = `
                        <div class="space-y-4">
                            <div class="grid grid-cols-2 gap-4">
                                <div><strong>Booking #:</strong> ${data.booking_number}</div>
                                <div><strong>Submitted:</strong> ${new Date(data.created_at).toLocaleString()}</div>
                                <div><strong>Package:</strong> <span class="font-semibold text-amber-700">${data.package_name}</span></div>
                                <div><strong>Package Type:</strong> <span class="capitalize">${data.package_type}</span></div>
                                <div><strong>Customer Name:</strong> ${data.customer_name}</div>
                                <div><strong>Customer Email:</strong> ${data.customer_email}</div>
                                <div><strong>Customer Phone:</strong> ${data.customer_phone || 'N/A'}</div>
                                <div><strong>Number of Travelers:</strong> ${data.travelers}</div>
                                <div><strong>Start Date:</strong> ${data.start_date}</div>
                                <div><strong>Booking Status:</strong> <span class="px-2 py-1 rounded-full text-xs ${statusColors[data.status]}">${data.status}</span></div>
                            </div>
                            <div class="border-t pt-4">
                                <strong>Special Requests:</strong>
                                <p class="text-gray-700 mt-2 bg-gray-50 p-3 rounded whitespace-pre-wrap">${data.special_requests || 'None'}</p>
                            </div>
                            ${data.notes ? `
                            <div class="border-t pt-4">
                                <strong>Admin Notes:</strong>
                                <p class="text-gray-700 mt-2 bg-blue-50 p-3 rounded">${data.notes}</p>
                            </div>
                            ` : ''}
                            <div class="border-t pt-4">
                                <strong>Actions:</strong>
                                <div class="flex gap-3 mt-2">
                                    <a href="mailto:${data.customer_email}?subject=Booking Confirmation: ${data.package_name}" class="text-amber-600 hover:text-amber-800">✉️ Send Email</a>
                                    <a href="https://wa.me/${data.customer_phone?.replace(/[^0-9]/g, '')}?text=Hello ${data.customer_name}, regarding your booking for ${data.package_name}" target="_blank" class="text-green-600 hover:text-green-800">💬 WhatsApp</a>
                                </div>
                            </div>
                        </div>
                    `;
                    document.getElementById('bookingModal').classList.add('flex');
                });
        }
        
        document.getElementById('replyBookingBtn')?.addEventListener('click', function() {
            window.location.href = `mailto:${currentBookingEmail}?subject=Booking Inquiry: ${currentBookingPackage}`;
        });
        
        function closeModal() {
            document.getElementById('bookingModal').classList.remove('flex');
        }
    </script>
</body>
</html>