<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

$blood_group = isset($_GET['blood_group']) ? $_GET['blood_group'] : '';

try {
    if ($blood_group && $blood_group !== 'all') {
        $query = "SELECT * FROM donors WHERE blood_group = :blood_group AND status = 'active' ORDER BY registration_date DESC";
        $stmt = $db->prepare($query);
        $stmt->bindParam(":blood_group", $blood_group);
    } else {
        $query = "SELECT * FROM donors WHERE status = 'active' ORDER BY registration_date DESC";
        $stmt = $db->prepare($query);
    }
    
    $stmt->execute();
    $donors = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'success' => true,
        'data' => $donors,
        'count' => count($donors)
    ]);
} catch(PDOException $e) {
    http_response_code(503);
    echo json_encode([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage()
    ]);
}
?>