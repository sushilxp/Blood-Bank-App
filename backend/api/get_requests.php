<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

$status = isset($_GET['status']) ? $_GET['status'] : '';

try {
    if ($status && $status !== 'all') {
        $query = "SELECT * FROM blood_requests WHERE status = :status ORDER BY request_date DESC";
        $stmt = $db->prepare($query);
        $stmt->bindParam(":status", $status);
    } else {
        $query = "SELECT * FROM blood_requests ORDER BY request_date DESC";
        $stmt = $db->prepare($query);
    }
    
    $stmt->execute();
    $requests = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'success' => true,
        'data' => $requests,
        'count' => count($requests)
    ]);
} catch(PDOException $e) {
    http_response_code(503);
    echo json_encode([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage()
    ]);
}
?>