<?php
// api/submit-contact.php - Complete Working Contact API
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config/database.php';

$response = ['success' => false, 'message' => ''];

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);
    
    if(!$data) {
        $data = $_POST;
    }
    
    if(empty($data['name']) || empty($data['email']) || empty($data['message'])) {
        $response['message'] = 'Please fill all required fields';
        echo json_encode($response);
        exit();
    }
    
    $database = new Database();
    $db = $database->getConnection();
    
    $query = "INSERT INTO contacts (name, email, phone, subject, message, status, created_at) 
              VALUES (:name, :email, :phone, :subject, :message, 'unread', NOW())";
    
    $stmt = $db->prepare($query);
    $stmt->bindParam(':name', $data['name']);
    $stmt->bindParam(':email', $data['email']);
    $stmt->bindParam(':phone', $data['phone']);
    $stmt->bindParam(':subject', $data['subject']);
    $stmt->bindParam(':message', $data['message']);
    
    if($stmt->execute()) {
        $response['success'] = true;
        $response['message'] = 'Message sent successfully! We will get back to you soon.';
    } else {
        $response['message'] = 'Failed to send message. Please try again.';
    }
}

echo json_encode($response);
?>