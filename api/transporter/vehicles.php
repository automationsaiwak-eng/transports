<?php
// api/transporter/vehicles.php
header("Content-Type: application/json; charset=UTF-8");
include_once '../config/database.php';
include_once '../middleware/auth.php';

apiRequireRole('transporter');

$database = new Database();
$db = $database->getConnection();

$user_id = $_SESSION['user_id'];

// Get Transporter ID
$q_t = "SELECT id FROM transporters WHERE user_id = :user_id";
$s_t = $db->prepare($q_t);
$s_t->bindParam(":user_id", $user_id);
$s_t->execute();
$transporter = $s_t->fetch(PDO::FETCH_ASSOC);

if (!$transporter) {
    http_response_code(404);
    echo json_encode(["message" => "Transporter not found."]);
    exit();
}

$t_id = $transporter['id'];
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        $query = "SELECT * FROM vehicles WHERE transporter_id = :t_id ORDER BY id DESC";
        $stmt = $db->prepare($query);
        $stmt->bindParam(":t_id", $t_id);
        $stmt->execute();
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
        break;

    case 'POST':
        $data = json_decode(file_get_contents("php://input"));
        if (!empty($data->vehicle_number) && !empty($data->vehicle_type) && !empty($data->capacity)) {
            $query = "INSERT INTO vehicles (transporter_id, vehicle_number, vehicle_type, capacity, status) 
                      VALUES (:t_id, :vehicle_number, :vehicle_type, :capacity, 'available')";
            $stmt = $db->prepare($query);
            $stmt->bindParam(":t_id", $t_id);
            $stmt->bindParam(":vehicle_number", $data->vehicle_number);
            $stmt->bindParam(":vehicle_type", $data->vehicle_type);
            $stmt->bindParam(":capacity", $data->capacity);

            if ($stmt->execute()) {
                http_response_code(201);
                echo json_encode(["message" => "Vehicle added successfully."]);
            }
        }
        break;

    case 'DELETE':
        $data = json_decode(file_get_contents("php://input"));
        if (!empty($data->id)) {
            $query = "DELETE FROM vehicles WHERE id = :id AND transporter_id = :t_id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(":id", $data->id);
            $stmt->bindParam(":t_id", $t_id);
            $stmt->execute();
            echo json_encode(["message" => "Vehicle removed."]);
        }
        break;
}
?>
