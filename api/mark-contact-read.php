<?php
// api/mark-contact-read.php - Mark Contact as Read
require_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents('php://input'), true);
$id = isset($data['id']) ? (int)$data['id'] : 0;

$query = "UPDATE contacts SET status = 'read' WHERE id = :id AND status = 'unread'";
$stmt = $db->prepare($query);
$stmt->bindParam(':id', $id);
$stmt->execute();

echo json_encode(['success' => true]);
?>