<?php
// api/transporter/loads.php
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
        if (isset($_GET['id'])) {
            $query = "SELECT l.*, u_d.name as driver_name, v.vehicle_number 
                      FROM loads l 
                      LEFT JOIN drivers d ON l.driver_id = d.id 
                      LEFT JOIN users u_d ON d.user_id = u_d.id 
                      LEFT JOIN vehicles v ON l.vehicle_id = v.id 
                      WHERE l.id = :id AND l.transporter_id = :t_id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(":id", $_GET['id']);
            $stmt->bindParam(":t_id", $t_id);
            $stmt->execute();
            echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));
        } else {
            $query = "SELECT l.*, u_d.name as driver_name, v.vehicle_number 
                      FROM loads l 
                      LEFT JOIN drivers d ON l.driver_id = d.id 
                      LEFT JOIN users u_d ON d.user_id = u_d.id 
                      LEFT JOIN vehicles v ON l.vehicle_id = v.id 
                      WHERE l.transporter_id = :t_id 
                      ORDER BY l.created_at DESC";
            $stmt = $db->prepare($query);
            $stmt->bindParam(":t_id", $t_id);
            $stmt->execute();
            echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
        }
        break;

    case 'POST':
        // Transporter can add a new load for themselves
        $data = json_decode(file_get_contents("php://input"));
        if (!empty($data->source) && !empty($data->destination) && !empty($data->amount)) {
            $query = "INSERT INTO loads (transporter_id, source, destination, material_type, weight, amount, status) 
                      VALUES (:t_id, :source, :destination, :material_type, :weight, :amount, 'pending')";
            $stmt = $db->prepare($query);
            
            $stmt->bindParam(":t_id", $t_id);
            $stmt->bindParam(":source", $data->source);
            $stmt->bindParam(":destination", $data->destination);
            $stmt->bindParam(":material_type", $data->material_type);
            $stmt->bindParam(":weight", $data->weight);
            $stmt->bindParam(":amount", $data->amount);

            if ($stmt->execute()) {
                http_response_code(201);
                echo json_encode(["message" => "Load posted successfully."]);
            } else {
                http_response_code(503);
                echo json_encode(["message" => "Unable to post load."]);
            }
        }
        break;
}
?>
