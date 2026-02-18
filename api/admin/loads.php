<?php
// api/admin/loads.php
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
            $query = "SELECT l.*, t.company_name, u_d.name as driver_name, v.vehicle_number 
                      FROM loads l 
                      JOIN transporters t ON l.transporter_id = t.id 
                      LEFT JOIN drivers d ON l.driver_id = d.id 
                      LEFT JOIN users u_d ON d.user_id = u_d.id 
                      LEFT JOIN vehicles v ON l.vehicle_id = v.id 
                      WHERE l.id = :id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(":id", $_GET['id']);
            $stmt->execute();
            echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));
        } else {
            $query = "SELECT l.*, t.company_name, u_d.name as driver_name, v.vehicle_number 
                      FROM loads l 
                      JOIN transporters t ON l.transporter_id = t.id 
                      LEFT JOIN drivers d ON l.driver_id = d.id 
                      LEFT JOIN users u_d ON d.user_id = u_d.id 
                      LEFT JOIN vehicles v ON l.vehicle_id = v.id 
                      ORDER BY l.created_at DESC";
            $stmt = $db->prepare($query);
            $stmt->execute();
            echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
        }
        break;

    case 'POST':
        $data = json_decode(file_get_contents("php://input"));
        if (!empty($data->transporter_id) && !empty($data->source) && !empty($data->destination) && !empty($data->amount)) {
            $query = "INSERT INTO loads (transporter_id, driver_id, vehicle_id, source, destination, material_type, weight, amount, status) 
                      VALUES (:transporter_id, :driver_id, :vehicle_id, :source, :destination, :material_type, :weight, :amount, :status)";
            $stmt = $db->prepare($query);
            
            $driver_id = !empty($data->driver_id) ? $data->driver_id : null;
            $vehicle_id = !empty($data->vehicle_id) ? $data->vehicle_id : null;
            $status = !empty($data->status) ? $data->status : 'pending';

            $stmt->bindParam(":transporter_id", $data->transporter_id);
            $stmt->bindParam(":driver_id", $driver_id);
            $stmt->bindParam(":vehicle_id", $vehicle_id);
            $stmt->bindParam(":source", $data->source);
            $stmt->bindParam(":destination", $data->destination);
            $stmt->bindParam(":material_type", $data->material_type);
            $stmt->bindParam(":weight", $data->weight);
            $stmt->bindParam(":amount", $data->amount);
            $stmt->bindParam(":status", $status);

            if ($stmt->execute()) {
                http_response_code(201);
                echo json_encode(["message" => "Load added successfully."]);
            } else {
                http_response_code(503);
                echo json_encode(["message" => "Unable to add load."]);
            }
        }
        break;

    case 'PUT':
         $data = json_decode(file_get_contents("php://input"));
         if (!empty($data->id)) {
            $query = "UPDATE loads SET transporter_id = :transporter_id, driver_id = :driver_id, vehicle_id = :vehicle_id, 
                      source = :source, destination = :destination, material_type = :material_type, 
                      weight = :weight, amount = :amount, status = :status WHERE id = :id";
            $stmt = $db->prepare($query);
            
            $driver_id = !empty($data->driver_id) ? $data->driver_id : null;
            $vehicle_id = !empty($data->vehicle_id) ? $data->vehicle_id : null;

            $stmt->bindParam(":transporter_id", $data->transporter_id);
            $stmt->bindParam(":driver_id", $driver_id);
            $stmt->bindParam(":vehicle_id", $vehicle_id);
            $stmt->bindParam(":source", $data->source);
            $stmt->bindParam(":destination", $data->destination);
            $stmt->bindParam(":material_type", $data->material_type);
            $stmt->bindParam(":weight", $data->weight);
            $stmt->bindParam(":amount", $data->amount);
            $stmt->bindParam(":status", $data->status);
            $stmt->bindParam(":id", $data->id);

            if ($stmt->execute()) {
                echo json_encode(["message" => "Load updated successfully."]);
            } else {
                http_response_code(503);
                echo json_encode(["message" => "Unable to update load."]);
            }
         }
         break;

    case 'DELETE':
        $data = json_decode(file_get_contents("php://input"));
        if (!empty($data->id)) {
            $query = "DELETE FROM loads WHERE id = :id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(":id", $data->id);
            if ($stmt->execute()) {
                echo json_encode(["message" => "Load deleted successfully."]);
            } else {
                 http_response_code(503);
                echo json_encode(["message" => "Unable to delete load."]);
            }
        }
        break;
}
?>
