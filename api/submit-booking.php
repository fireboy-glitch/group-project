<?php
// api/submit-booking.php - Complete Working Booking API
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config/database.php';

$response = ['success' => false, 'message' => ''];

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get POST data (both JSON and form-data)
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);
    
    if(!$data) {
        $data = $_POST;
    }
    
    // Validate required fields
    if(empty($data['customer_name']) || empty($data['customer_email']) || empty($data['start_date'])) {
        $response['message'] = 'Please fill all required fields';
        echo json_encode($response);
        exit();
    }
    
    $database = new Database();
    $db = $database->getConnection();
    
    // Generate unique booking number
    $booking_number = 'BK' . date('Ymd') . rand(1000, 9999);
    
    $query = "INSERT INTO bookings (booking_number, package_id, package_type, package_name, 
              customer_name, customer_email, customer_phone, travelers, start_date, special_requests, status, created_at) 
              VALUES (:booking_number, :package_id, :package_type, :package_name, 
              :customer_name, :customer_email, :customer_phone, :travelers, :start_date, :special_requests, 'pending', NOW())";
    
    $stmt = $db->prepare($query);
    
    $stmt->bindParam(':booking_number', $booking_number);
    $stmt->bindParam(':package_id', $data['package_id']);
    $stmt->bindParam(':package_type', $data['package_type']);
    $stmt->bindParam(':package_name', $data['package_name']);
    $stmt->bindParam(':customer_name', $data['customer_name']);
    $stmt->bindParam(':customer_email', $data['customer_email']);
    $stmt->bindParam(':customer_phone', $data['customer_phone']);
    $stmt->bindParam(':travelers', $data['travelers']);
    $stmt->bindParam(':start_date', $data['start_date']);
    $stmt->bindParam(':special_requests', $data['special_requests']);
    
    if($stmt->execute()) {
        $response['success'] = true;
        $response['message'] = 'Booking submitted successfully!';
        $response['booking_number'] = $booking_number;
    } else {
        $response['message'] = 'Failed to submit booking. Please try again.';
    }
}

echo json_encode($response);
?>