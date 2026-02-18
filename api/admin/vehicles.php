<?php
// api/admin/vehicles.php
header("Content-Type: application/json; charset=UTF-8");
include_once '../config/database.php';
include_once '../middleware/auth.php';

apiRequireRole('admin');

$database = new Database();
$db = $database->getConnection();

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        if (isset($_GET['id'])) {
            $query = "SELECT v.*, t.company_name FROM vehicles v 
                      JOIN transporters t ON v.transporter_id = t.id 
                      WHERE v.id = :id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(":id", $_GET['id']);
            $stmt->execute();
            echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));
        } else {
            $query = "SELECT v.*, t.company_name FROM vehicles v 
                      JOIN transporters t ON v.transporter_id = t.id 
                      ORDER BY v.id DESC";
            $stmt = $db->prepare($query);
            $stmt->execute();
            echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
        }
        break;

    case 'POST':
        $data = json_decode(file_get_contents("php://input"));
        if (!empty($data->transporter_id) && !empty($data->vehicle_number) && !empty($data->vehicle_type) && !empty($data->capacity)) {
            $query = "INSERT INTO vehicles (transporter_id, vehicle_number, vehicle_type, capacity, status) 
                      VALUES (:transporter_id, :vehicle_number, :vehicle_type, :capacity, :status)";
            $stmt = $db->prepare($query);
            
            $stmt->bindParam(":transporter_id", $data->transporter_id);
            $stmt->bindParam(":vehicle_number", $data->vehicle_number);
            $stmt->bindParam(":vehicle_type", $data->vehicle_type);
            $stmt->bindParam(":capacity", $data->capacity);
            $stmt->bindParam(":status", $data->status);

            if ($stmt->execute()) {
                http_response_code(201);
                echo json_encode(["message" => "Vehicle added successfully."]);
            } else {
                http_response_code(503);
                echo json_encode(["message" => "Unable to add vehicle."]);
            }
        } else {
            http_response_code(400);
            echo json_encode(["message" => "Incomplete data."]);
        }
        break;

    case 'PUT':
        $data = json_decode(file_get_contents("php://input"));
        if (!empty($data->id) && !empty($data->vehicle_number)) {
            $query = "UPDATE vehicles SET transporter_id = :transporter_id, vehicle_number = :vehicle_number, 
                      vehicle_type = :vehicle_type, capacity = :capacity, status = :status WHERE id = :id";
            $stmt = $db->prepare($query);
            
            $stmt->bindParam(":transporter_id", $data->transporter_id);
            $stmt->bindParam(":vehicle_number", $data->vehicle_number);
            $stmt->bindParam(":vehicle_type", $data->vehicle_type);
            $stmt->bindParam(":capacity", $data->capacity);
            $stmt->bindParam(":status", $data->status);
            $stmt->bindParam(":id", $data->id);

            if ($stmt->execute()) {
                echo json_encode(["message" => "Vehicle updated successfully."]);
            } else {
                http_response_code(503);
                echo json_encode(["message" => "Unable to update vehicle."]);
            }
        }
        break;

    case 'DELETE':
        $data = json_decode(file_get_contents("php://input"));
        if (!empty($data->id)) {
            $query = "DELETE FROM vehicles WHERE id = :id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(":id", $data->id);
            if ($stmt->execute()) {
                echo json_encode(["message" => "Vehicle deleted successfully."]);
            } else {
                http_response_code(503);
                echo json_encode(["message" => "Unable to delete vehicle."]);
            }
        }
        break;
}
?>
