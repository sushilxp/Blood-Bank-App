<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

if (!empty($data->name) && !empty($data->blood_group) && !empty($data->phone)) {
    try {
        $query = "INSERT INTO donors (name, blood_group, age, phone, email, city, last_donation_date) 
                  VALUES (:name, :blood_group, :age, :phone, :email, :city, :last_donation)";
        
        $stmt = $db->prepare($query);
        
        $stmt->bindParam(":name", $data->name);
        $stmt->bindParam(":blood_group", $data->blood_group);
        $stmt->bindParam(":age", $data->age);
        $stmt->bindParam(":phone", $data->phone);
        $stmt->bindParam(":email", $data->email);
        $stmt->bindParam(":city", $data->city);
        $stmt->bindParam(":last_donation", $data->last_donation);
        
        if ($stmt->execute()) {
            http_response_code(201);
            echo json_encode([
                'success' => true,
                'message' => 'Donor registered successfully',
                'donor_id' => $db->lastInsertId()
            ]);
        }
    } catch(PDOException $e) {
        http_response_code(503);
        echo json_encode([
            'success' => false,
            'message' => 'Registration failed: ' . $e->getMessage()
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