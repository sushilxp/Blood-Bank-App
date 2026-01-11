<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

if (!empty($data->patient_name) && !empty($data->blood_group) && !empty($data->units_required)) {
    try {
        $check_query = "SELECT units_available FROM blood_stock WHERE blood_group = :blood_group";
        $check_stmt = $db->prepare($check_query);
        $check_stmt->bindParam(":blood_group", $data->blood_group);
        $check_stmt->execute();
        $stock = $check_stmt->fetch(PDO::FETCH_ASSOC);
        
        $query = "INSERT INTO blood_requests 
                  (patient_name, blood_group, units_required, hospital_name, contact_phone, urgency_level, notes) 
                  VALUES (:patient_name, :blood_group, :units, :hospital, :phone, :urgency, :notes)";
        
        $stmt = $db->prepare($query);
        
        $stmt->bindParam(":patient_name", $data->patient_name);
        $stmt->bindParam(":blood_group", $data->blood_group);
        $stmt->bindParam(":units", $data->units_required);
        $stmt->bindParam(":hospital", $data->hospital_name);
        $stmt->bindParam(":phone", $data->contact_phone);
        $stmt->bindParam(":urgency", $data->urgency_level);
        $stmt->bindParam(":notes", $data->notes);
        
        if ($stmt->execute()) {
            $request_id = $db->lastInsertId();
            
            if ($stock && $stock['units_available'] >= $data->units_required) {
                $update_query = "UPDATE blood_stock 
                                SET units_available = units_available - :units 
                                WHERE blood_group = :blood_group";
                $update_stmt = $db->prepare($update_query);
                $update_stmt->bindParam(":units", $data->units_required);
                $update_stmt->bindParam(":blood_group", $data->blood_group);
                $update_stmt->execute();
            }
            
            http_response_code(201);
            echo json_encode([
                'success' => true,
                'message' => 'Blood request submitted successfully',
                'request_id' => $request_id,
                'stock_available' => $stock['units_available'] ?? 0
            ]);
        }
    } catch(PDOException $e) {
        http_response_code(503);
        echo json_encode([
            'success' => false,
            'message' => 'Request failed: ' . $e->getMessage()
        ]);
    }
} else {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Incomplete data'
    ]);
}
?>